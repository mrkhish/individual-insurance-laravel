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
}
