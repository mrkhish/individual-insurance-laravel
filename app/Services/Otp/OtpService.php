<?php

namespace App\Services\Otp;

use App\Models\OtpCode;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OtpService
{
    public const TTL = 120;          // code lifetime (seconds)
    public const RESEND_AFTER = 120; // minimum gap between sends (seconds)
    public const MAX_ATTEMPTS = 5;   // allowed verification attempts per code
    public const DAILY_LIMIT = 10;   // max sends per mobile per 24 hours

    /** @var OtpChannel[] */
    private array $channels;

    public function __construct(BaleOtpChannel $bale, SmsOtpChannel $sms)
    {
        $this->channels = [$bale, $sms];
    }

    public static function hash(string $code): string
    {
        return hash_hmac('sha256', $code, (string) config('app.key'));
    }

    public function send(string $mobile, ?string $ip = null): array
    {
        $last = OtpCode::where('mobile', $mobile)->latest('id')->first();
        if ($last && $last->created_at->gt(now()->subSeconds(self::RESEND_AFTER))) {
            $wait = self::RESEND_AFTER - (int) $last->created_at->diffInSeconds(now());
            throw new OtpException('لطفاً ' . max($wait, 1) . ' ثانیه دیگر دوباره تلاش کنید.', 429, max($wait, 1));
        }
        if (OtpCode::where('mobile', $mobile)->where('created_at', '>', now()->subDay())->count() >= self::DAILY_LIMIT) {
            throw new OtpException('تعداد درخواست کد برای این شماره بیش از حد مجاز است. فردا دوباره تلاش کنید.', 429);
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $otp = OtpCode::create([
            'mobile' => $mobile, 'code_hash' => self::hash($code),
            'expires_at' => now()->addSeconds(self::TTL), 'ip' => $ip,
        ]);

        // Send through every enabled channel (SMS + Bale); at least one must succeed
        $sent = [];
        foreach ($this->channels as $ch) {
            if (!$ch->enabled()) { continue; }
            try {
                $ch->send($mobile, $code);
                $sent[] = $ch->name();
            } catch (\Throwable $e) {
                Log::info('OTP channel failed: ' . $ch->name());
            }
        }
        if (!$sent) {
            $otp->delete();
            throw new OtpException('ارسال کد با خطا مواجه شد. لطفاً چند لحظه بعد دوباره تلاش کنید.', 503);
        }

        return ['channels' => $sent, 'expires_in' => self::TTL, 'resend_in' => self::RESEND_AFTER];
    }

    public function verify(string $mobile, string $code): void
    {
        DB::transaction(function () use ($mobile, $code) {
            $otp = OtpCode::where('mobile', $mobile)->whereNull('consumed_at')->latest('id')->lockForUpdate()->first();
            if (!$otp || $otp->expires_at->isPast()) {
                throw new OtpException('کد منقضی شده است. کد جدید دریافت کنید.', 422);
            }
            if ($otp->attempts >= self::MAX_ATTEMPTS) {
                throw new OtpException('تعداد تلاش‌های ناموفق زیاد بود. کد جدید دریافت کنید.', 429);
            }
            $otp->increment('attempts');
            if (!hash_equals($otp->code_hash, self::hash($code))) {
                throw new OtpException('کد واردشده صحیح نیست.', 422);
            }
            $otp->update(['consumed_at' => now()]);
        });
    }
}
