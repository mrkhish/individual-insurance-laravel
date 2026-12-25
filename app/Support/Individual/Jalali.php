<?php

namespace App\Support\Individual;

/** Jalali ↔ Gregorian conversion and age calculation — pure, no Laravel dependency. */
final class Jalali
{
    public static function g2j(int $gy, int $gm, int $gd): array
    {
        $gdm = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
        $jy = ($gy <= 1600) ? 0 : 979;
        $gy -= ($gy <= 1600) ? 621 : 1600;
        $gy2 = ($gm > 2) ? ($gy + 1) : $gy;
        $days = (365 * $gy) + intdiv($gy2 + 3, 4) - intdiv($gy2 + 99, 100) + intdiv($gy2 + 399, 400) - 80 + $gd + $gdm[$gm - 1];
        $jy += 33 * intdiv($days, 12053);
        $days %= 12053;
        $jy += 4 * intdiv($days, 1461);
        $days %= 1461;
        if ($days > 365) { $jy += intdiv($days - 1, 365); $days = ($days - 1) % 365; }
        $jm = ($days < 186) ? 1 + intdiv($days, 31) : 7 + intdiv($days - 186, 30);
        $jd = 1 + (($days < 186) ? ($days % 31) : (($days - 186) % 30));
        return [$jy, $jm, $jd];
    }

    public static function j2g(int $jy, int $jm, int $jd): array
    {
        $gy = ($jy <= 979) ? 621 : 1600;
        $jy -= ($jy <= 979) ? 0 : 979;
        $days = (365 * $jy) + (intdiv($jy, 33) * 8) + intdiv(($jy % 33) + 3, 4) + 78 + $jd + (($jm < 7) ? ($jm - 1) * 31 : (($jm - 7) * 30) + 186);
        $gy += 400 * intdiv($days, 146097);
        $days %= 146097;
        if ($days > 36524) {
            $gy += 100 * intdiv(--$days, 36524);
            $days %= 36524;
            if ($days >= 365) $days++;
        }
        $gy += 4 * intdiv($days, 1461);
        $days %= 1461;
        if ($days > 365) { $gy += intdiv($days - 1, 365); $days = ($days - 1) % 365; }
        $gd = $days + 1;
        $sa = [0, 31, (($gy % 4 == 0 && $gy % 100 != 0) || ($gy % 400 == 0)) ? 29 : 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
        for ($gm = 0; $gm < 13; $gm++) { if ($gd <= $sa[$gm]) break; $gd -= $sa[$gm]; }
        return [$gy, $gm, $gd];
    }

    /** Is this a valid Jalali date? (checked by round trip, so leap Esfand is handled) */
    public static function valid(int $y, int $m, int $d): bool
    {
        if ($y < 1200 || $y > 1600 || $m < 1 || $m > 12 || $d < 1 || $d > 31) return false;
        [$gy, $gm, $gd] = self::j2g($y, $m, $d);
        return self::g2j($gy, $gm, $gd) === [$y, $m, $d];
    }

    /** Completed years of age on the Jalali date "today" */
    public static function age(int $by, int $bm, int $bd, array $todayJ): int
    {
        [$ty, $tm, $td] = $todayJ;
        $age = $ty - $by;
        if ($tm < $bm || ($tm === $bm && $td < $bd)) $age--;
        return $age;
    }

    public static function today(?\DateTimeInterface $now = null): array
    {
        $now ??= new \DateTimeImmutable('now', new \DateTimeZone('Asia/Tehran'));
        return self::g2j((int) $now->format('Y'), (int) $now->format('n'), (int) $now->format('j'));
    }
}
