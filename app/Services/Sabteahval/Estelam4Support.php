<?php

namespace App\Services\Sabteahval;

/** Pure helpers (no Laravel dependency) — independently testable. */
final class Estelam4Support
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
        $max = $mo <= 6 ? 31 : ($mo <= 11 ? 30 : 30); // Esfand has 30 here (leap years are validated by the upstream service)
        if ($d > $max) return null;
        return sprintf('%04d%02d%02d', $y, $mo, $d);
    }

    /** byte[] response value: decode if it is valid UTF-8 base64, otherwise keep the text. */
    public static function decodeText(mixed $v): ?string
    {
        if ($v === null) return null;
        if (is_array($v)) { // array of bytes
            $bin = '';
            foreach ($v as $b) { $bin .= chr(((int) $b) & 0xFF); }
            return mb_check_encoding($bin, 'UTF-8') ? trim($bin) : null;
        }
        $v = trim((string) $v);
        if ($v === '') return null;
        if (preg_match('/^[A-Za-z0-9+\/]+={0,2}$/', $v) && strlen($v) % 4 === 0) {
            $d = base64_decode($v, true);
            if ($d !== false && $d !== '' && mb_check_encoding($d, 'UTF-8') && preg_match('/[\x{0600}-\x{06FF}A-Za-z]/u', $d)) {
                return trim($d);
            }
        }
        return $v;
    }

    /** Safe Persian user message for an error code/message. Returns [userMessage, retryable]. */
    public static function mapError(string $raw): array
    {
        $r = strtolower($raw);
        $map = [
            'err.record.not.found'          => ['اطلاعات واردشده (کد ملی و تاریخ تولد) با هم مطابقت ندارد یا یافت نشد.', false],
            'nin.not.valid'                 => ['کد ملی واردشده معتبر نیست.', false],
            'err.cancellation.nin'          => ['این کد ملی ابطال شده است.', false],
            'is_excepte'                    => ['برای این کد ملی امکان استعلام وجود ندارد. لطفاً با پشتیبانی تماس بگیرید.', false],
            'inquiry.outof.max.daily.request' => ['سرویس موقتاً در دسترس نیست. لطفاً بعداً تلاش کنید.', true],
            'login.holyday.diny'            => ['سرویس استعلام امروز (روز تعطیل) در دسترس نیست. لطفاً در روز کاری تلاش کنید.', true],
            'login.time.deny'               => ['سرویس استعلام خارج از ساعت کاری در دسترس نیست. لطفاً بعداً تلاش کنید.', true],
        ];
        foreach ($map as $k => $v) if (str_contains($r, $k)) return $v;
        return ['استعلام انجام نشد. لطفاً اطلاعات را بررسی کرده و دوباره تلاش کنید.', false];
    }

    /** Raw getEstelam4 response → Estelam4Result; throws Estelam4Exception on errors. */
    public static function parseResponse(array $json, string $nin, ?string $traceId = null): Estelam4Result
    {
        $outer = $json['status']['statusCode'] ?? null;
        $inner = $json['result']['status']['statusCode'] ?? null;
        $okOuter = $outer === null || in_array((string) $outer, ['0', '200', '00'], true);
        $okInner = $inner === null || in_array((string) $inner, ['0', '200', '00'], true);

        $resp = $json['result']['data']['getEstelam4Response'] ?? null;
        $msgs = [];
        if (is_array($resp)) {
            $m = $resp['message'] ?? null;
            if (is_array($m)) $msgs = array_merge($msgs, array_map('strval', $m));
            elseif ($m !== null && $m !== '') $msgs[] = (string) $m;
        }
        $gwMsg = (string) ($json['result']['status']['message'] ?? $json['status']['message'] ?? '');

        if (!is_array($resp) || $msgs !== [] || !$okOuter || !$okInner) {
            $raw = trim(implode(' | ', $msgs) . ' ' . $gwMsg . " [{$outer}/{$inner}]");
            [$user, $retry] = self::mapError($raw);
            if (!is_array($resp) && $msgs === [] && ($okOuter && $okInner)) { $retry = true; }
            throw new Estelam4Exception('getEstelam4 error: ' . $raw, $user, trim($raw), $traceId, $retry);
        }

        // exceptions (martyr / suspended / cancelled / marked national IDs)
        $exceptions = [];
        $em = $resp['exceptionMessage'] ?? null;
        if (is_string($em) && trim($em) !== '') {
            $dec = json_decode($em, true);
            $exceptions = is_array($dec) ? $dec : [['message' => $em]];
        } elseif (is_array($em)) {
            $exceptions = $em;
        }

        return new Estelam4Result(
            nin: $nin,
            name: self::decodeText($resp['name'] ?? null),
            family: self::decodeText($resp['family'] ?? null),
            fatherName: self::decodeText($resp['fatherName'] ?? null),
            gender: isset($resp['gender']) && $resp['gender'] !== '' ? (int) $resp['gender'] : null,
            birthDate: isset($resp['birthDate']) ? (string) $resp['birthDate'] : null,
            deathStatus: isset($resp['deathStatus']) && $resp['deathStatus'] !== '' ? (int) $resp['deathStatus'] : null,
            shenasnameNo: isset($resp['shenasnameNo']) ? (string) $resp['shenasnameNo'] : null,
            officeCode: isset($resp['officeCode']) ? (string) $resp['officeCode'] : null,
            zipcode: isset($resp['zipcode']) ? (string) $resp['zipcode'] : null,
            exceptions: $exceptions,
            traceId: $traceId,
        );
    }

    public static function maskNin(string $nin): string
    {
        return substr($nin, 0, 3) . '****' . substr($nin, -3);
    }
}
