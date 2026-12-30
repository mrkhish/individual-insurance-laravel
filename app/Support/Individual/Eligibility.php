<?php

namespace App\Support\Individual;

/** Individual-insurance eligibility rules — pure and testable. */
final class Eligibility
{
    public const BMI_MAX = 35.0;

    public static function ageGroup(int $age): ?string
    {
        return match (true) {
            $age < 0 => null,
            $age <= 18 => '0-18',
            $age <= 50 => '19-50',
            $age <= 65 => '51-65',
            default => null,
        };
    }

    public static function bmi(int $heightCm, int $weightKg): float
    {
        return $heightCm > 0 ? round($weightKg / (($heightCm / 100) ** 2), 1) : 0.0;
    }

    public static function bmiBlocked(int $heightCm, int $weightKg): bool
    {
        return self::bmi($heightCm, $weightKg) > self::BMI_MAX;
    }

    /** Questionnaire groups relevant to a gender ('مرد' male | 'زن' female) */
    public static function groupsFor(array $groups, string $gender): array
    {
        return array_keys(array_filter($groups, fn ($g) =>
            empty($g['sex']) || ($g['sex'] === 'm' && $gender === 'مرد') || ($g['sex'] === 'f' && $gender === 'زن')));
    }

    /**
     * @param array<string,string> $answers  id => '0'|'1'
     * @return array{complete:bool, blocked:array<int,string>}
     */
    public static function health(array $groups, string $gender, array $answers): array
    {
        $ids = self::groupsFor($groups, $gender);
        $blocked = [];
        foreach ($ids as $id) {
            if (!isset($answers[$id]) || !in_array((string) $answers[$id], ['0', '1'], true)) {
                return ['complete' => false, 'blocked' => []];
            }
            if ((string) $answers[$id] === '1') $blocked[] = $id;
        }
        return ['complete' => true, 'blocked' => $blocked];
    }

    public static function validSheba(string $v): bool
    {
        $v = strtoupper($v);
        if (!preg_match('/^IR\d{24}$/', $v)) return false;
        $t = substr($v, 4) . '1827' . substr($v, 2, 2);
        $r = 0;
        foreach (str_split($t) as $ch) $r = ($r * 10 + (int) $ch) % 97;
        return $r === 1;
    }

    /**
     * Re-runs every eligibility rule against the stored data (used right before contract acceptance and, later, payment:
     * the data, the date or the catalog may have changed since steps 1–3).
     *
     * @param array{age_group:string,birth:string,gender:string,height:int,weight:int,answers:array,guardian_sheba:?string,today:array} $f
     * @return array{message:string,step:int}|null  null = still eligible; "step" = wizard step to send the customer back to
     */
    public static function recheck(array $f, array $groups): ?array
    {
        $bd = preg_replace('/\D/', '', (string) $f['birth']);
        if (strlen($bd) !== 8) return ['message' => 'تاریخ تولد معتبر نیست.', 'step' => 2];
        [$by, $bm, $bday] = [(int) substr($bd, 0, 4), (int) substr($bd, 4, 2), (int) substr($bd, 6, 2)];
        if (!Jalali::valid($by, $bm, $bday)) return ['message' => 'تاریخ تولد معتبر نیست.', 'step' => 2];

        $group = self::ageGroup(Jalali::age($by, $bm, $bday, $f['today']));
        if (!$group) return ['message' => 'سن بیمه‌شده خارج از محدوده‌ی قابل صدور آنلاین (تا ۶۵ سال) است.', 'step' => 2];
        if ($group !== $f['age_group']) {
            return ['message' => 'گروه سنی سفارش با سن فعلی بیمه‌شده مطابقت ندارد. طرح را دوباره انتخاب کنید.', 'step' => 1];
        }
        if ($group === '0-18' && !self::validSheba((string) ($f['guardian_sheba'] ?? ''))) {
            return ['message' => 'شماره شبای سرپرست معتبر نیست.', 'step' => 1];
        }
        if (self::bmiBlocked((int) $f['height'], (int) $f['weight'])) {
            return ['message' => 'با توجه به شاخص توده بدنی امکان صدور بیمه‌نامه آنلاین وجود ندارد.', 'step' => 2];
        }
        $h = self::health($groups, (string) $f['gender'], $f['answers']);
        if (!$h['complete'] || $h['blocked'] !== []) {
            return ['message' => 'پرسشنامه سلامت تکمیل نشده یا امکان صدور آنلاین را ندارد.', 'step' => 3];
        }
        return null;
    }

    /** Is the accepted contract/quote still inside its validity window? */
    public static function contractFresh(?int $acceptedAt, int $now, int $hours): bool
    {
        return $acceptedAt !== null && $acceptedAt <= $now && ($now - $acceptedAt) <= $hours * 3600;
    }
}
