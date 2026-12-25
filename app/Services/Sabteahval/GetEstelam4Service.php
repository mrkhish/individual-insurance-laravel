<?php

namespace App\Services\Sabteahval;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Civil-registry inquiry through the government services gateway (getEstelam4).
 * Required input to find a person: national ID + 8-digit Jalali birth date (e.g. 13680318).
 */
class GetEstelam4Service
{
    public function inquire(string $nin, string $birthDate): Estelam4Result
    {
        $nin = Estelam4Support::normalizeNin($nin)
            ?? throw new Estelam4Exception('invalid nin', 'کد ملی واردشده معتبر نیست.');
        $birthDate = Estelam4Support::normalizeBirthDate($birthDate)
            ?? throw new Estelam4Exception('invalid birthDate', 'تاریخ تولد معتبر نیست. نمونه: 1368/03/18');

        $cfg = config('sabteahval');
        foreach (['user_key', 'bundle_id', 'username', 'password', 'kayhan_user_id', 'kayhan_serial_key'] as $k) {
            if (empty($cfg[$k])) {
                Log::error('sabteahval config missing', ['key' => $k]);
                throw new Estelam4Exception("config missing: {$k}", 'سرویس استعلام موقتاً در دسترس نیست.', null, null, true);
            }
        }

        $body = [
            'arg0' => (string) $cfg['username'],
            'arg1' => (string) $cfg['password'],
            'arg2' => (string) $cfg['kayhan_user_id'],
            'arg3' => (string) $cfg['kayhan_serial_key'],
            'nin' => $nin,                       // 10-digit string with leading zeros
            'birthDate' => (int) $birthDate,     // 8-digit number
        ];

        try {
            $res = Http::withHeaders([
                    'USER_KEY' => $cfg['user_key'],
                    'bundle-id' => $cfg['bundle_id'],
                ])
                ->acceptJson()->asJson()
                ->connectTimeout($cfg['connect_timeout'])->timeout($cfg['timeout'])
                ->post(rtrim($cfg['base_url'], '/') . '/' . ltrim($cfg['path'], '/'), $body);
        } catch (ConnectionException $e) {
            Log::warning('sabteahval connection failed', ['nin' => Estelam4Support::maskNin($nin)]);
            throw new Estelam4Exception('connection failed', 'ارتباط با سرویس استعلام برقرار نشد. لطفاً دوباره تلاش کنید.', null, null, true);
        }

        $trace = $res->header('x-trace-id') ?: null;   // kept for reconciling the transaction with the provider
        $json = $res->json();

        if (!$res->successful() || !is_array($json)) {
            Log::warning('sabteahval http error', [
                'http' => $res->status(), 'trace' => $trace, 'nin' => Estelam4Support::maskNin($nin),
            ]);
            throw new Estelam4Exception(
                'http ' . $res->status(),
                'سرویس استعلام در دسترس نیست. لطفاً بعداً تلاش کنید.',
                (string) $res->status(), $trace, $res->status() >= 500 || $res->status() === 429
            );
        }

        try {
            return Estelam4Support::parseResponse($json, $nin, $trace);
        } catch (Estelam4Exception $e) {
            Log::info('sabteahval inquiry failed', [
                'trace' => $trace, 'code' => $e->errorCode, 'nin' => Estelam4Support::maskNin($nin),
            ]);
            throw $e;
        }
    }
}
