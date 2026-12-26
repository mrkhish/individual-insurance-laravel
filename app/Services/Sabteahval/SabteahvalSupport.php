<?php

namespace App\Services\Sabteahval;

/** Pure helpers (no Laravel dependency) — independently testable. */
final class SabteahvalSupport
{
    private const FA = ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'];
    private const AR = ['٠','١','٢','٣','٤','٥','٦','٧','٨','٩'];

    public static function digits(?string $s): string
    {
        $s = (string) $s;
        $s = str_replace(self::FA, range(0, 9), $s);
        $s = str_replace(self::AR, range(0, 9), $s);
        return $s;
    }

    /** 10-digit national ID with leading zeros and checksum; null when invalid. */
    public static function normalizeNin(?string $nin): ?string
    {
        $n = preg_replace('/\D/', '', self::digits($nin));
        if ($n === '' || strlen($n) > 10 || strlen($n) < 8) return null;
        $n = str_pad($n, 10, '0', STR_PAD_LEFT);
        if (preg_match('/^(\d)\1{9}$/', $n)) return null;
        $sum = 0;
        for ($i = 0; $i < 9; $i++) $sum += (int) $n[$i] * (10 - $i);
        $r = $sum % 11;
        $c = (int) $n[9];
        return (($r < 2 && $c === $r) || ($r >= 2 && $c === 11 - $r)) ? $n : null;
    }

    /**
     * Jalali birth date → 8-digit YYYYMMDD string (e.g. 13680318).
     * Accepted input: 13680318, 1368/03/18, 1368-3-18, Persian digits.
     */
    public static function normalizeBirthDate(?string $in): ?string
    {
        $s = self::digits(trim((string) $in));
        if (preg_match('/^(\d{4})[\/\-\.\s](\d{1,2})[\/\-\.\s](\d{1,2})$/', $s, $m)) {
            [$y, $mo, $d] = [(int) $m[1], (int) $m[2], (int) $m[3]];
        } elseif (preg_match('/^(\d{4})(\d{2})(\d{2})$/', $s, $m)) {
            [$y, $mo, $d] = [(int) $m[1], (int) $m[2], (int) $m[3]];
        } else {
            return null;
        }
        if ($y < 1250 || $y > 1500 || $mo < 1 || $mo > 12 || $d < 1) return null;
        $max = $mo <= 6 ? 31 : 30;   // leap-year Esfand is validated by the upstream service
        if ($d > $max) return null;
        return sprintf('%04d%02d%02d', $y, $mo, $d);
    }

    /** Safe Persian user message for a provider error code/message. Returns [userMessage, retryable]. */
    public static function mapError(string $raw): array
    {
        $r = strtolower($raw);
        $map = [
            'err.record.not.found'            => ['اطلاعات واردشده (کد ملی و تاریخ تولد) با هم مطابقت ندارد یا یافت نشد.', false],
            'nin.not.valid'                   => ['کد ملی واردشده معتبر نیست.', false],
            'err.cancellation.nin'            => ['این کد ملی ابطال شده است.', false],
            'is_excepte'                      => ['برای این کد ملی امکان استعلام وجود ندارد. لطفاً با پشتیبانی تماس بگیرید.', false],
            'inquiry.outof.max.daily.request' => ['سرویس موقتاً در دسترس نیست. لطفاً بعداً تلاش کنید.', true],
            'login.holyday.diny'              => ['سرویس استعلام امروز (روز تعطیل) در دسترس نیست. لطفاً در روز کاری تلاش کنید.', true],
            'login.time.deny'                 => ['سرویس استعلام خارج از ساعت کاری در دسترس نیست. لطفاً بعداً تلاش کنید.', true],
        ];
        foreach ($map as $k => $v) if (str_contains($r, $k)) return $v;
        return ['استعلام انجام نشد. لطفاً اطلاعات را بررسی کرده و دوباره تلاش کنید.', false];
    }

    public static function maskNin(string $nin): string
    {
        return substr($nin, 0, 3) . '****' . substr($nin, -3);
    }
}
