<?php

namespace App\Services\Otp;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/** Sends the code through Bale "Safir" (safir.bale.ai) using an approved template. */
class BaleOtpChannel implements OtpChannel
{
    public function name(): string
    {
        return 'bale';
    }

    public function enabled(): bool
    {
        return filled(config('services.bale.key')) && filled(config('services.bale.bot_id')) && filled(config('services.bale.otp_template'));
    }

    /** 09121234567 → 989121234567 */
    public static function toInternational(string $mobile): string
    {
        return '98' . substr($mobile, 1);
    }

    public function send(string $mobile, string $code): void
    {
        $res = Http::baseUrl(rtrim(config('services.bale.base_url'), '/') . '/')
            ->withHeaders(['api-access-key' => config('services.bale.key')])
            ->acceptJson()->asJson()          // JSON body + Content-Type: application/json header
            ->connectTimeout(5)->timeout(10)  // no retry: repeating the POST could send two messages
            ->post('send_message', [
                'bot_id'       => (int) config('services.bale.bot_id'),
                'phone_number' => self::toInternational($mobile),
                'message_data' => [
                    'template_message' => [
                        'template_id' => config('services.bale.otp_template'),
                        'text_fields' => ['code' => $code],
                    ],
                ],
            ]);

        if ($res->failed()) {
            // the code and the API key are never logged
            Log::warning('Bale OTP send failed', [
                'status' => $res->status(),
                'mobile' => substr($mobile, 0, 4) . '***' . substr($mobile, -2),
                'body'   => Str::limit($res->body(), 400),
            ]);
            throw new \RuntimeException('Bale send failed: HTTP ' . $res->status());
        }
    }
}
