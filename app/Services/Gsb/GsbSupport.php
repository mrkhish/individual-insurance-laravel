<?php

namespace App\Services\Gsb;

/**
 * Pure helpers for the Central Bank "CustomerHasShebaId" reply (no Laravel dependency).
 */
final class GsbSupport
{
    /** Owner types of the provider document: 1 real Iranian, 2 legal Iranian, 3 real foreign, 4 legal foreign. */
    public const OWNER_REAL_IRANIAN = '1';

    /** Booleans arrive as real booleans or as the strings "true"/"false". Returns null when not a boolean. */
    public static function toBool(mixed $v): ?bool
    {
        if (is_bool($v)) return $v;
        if (is_int($v)) return $v === 1 ? true : ($v === 0 ? false : null);
        if (is_string($v)) return filter_var(trim($v), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        return null;
    }

    /**
     * Collects every {ErrorCd, ErrorDsc} pair from "Errors" whatever the list shape is
     * (list of errors, {"Error": {...}} or {"Error": [{...}, {...}]}).
     *
     * @return array<int, array{code:string, description:string}>
     */
    public static function extractErrors(mixed $errors): array
    {
        $out = [];
        $walk = function ($node) use (&$walk, &$out) {
            if (!is_array($node)) return;
            if (array_key_exists('ErrorCd', $node)) {
                $out[] = ['code' => trim((string) $node['ErrorCd']), 'description' => trim((string) ($node['ErrorDsc'] ?? ''))];
                return;
            }
            foreach ($node as $child) $walk($child);
        };
        $walk($errors);
        return $out;
    }

    /**
     * Maps a provider error code to [category, Persian message].
     * Categories: mismatch (IBAN does not belong to this person), input (bad input), unavailable (our/their side).
     *
     * @return array{0:string, 1:string}
     */
    public static function mapErrorCode(string $code): array
    {
        return match ($code) {
            '28', '103', '220' => ['mismatch', 'شماره شبا متعلق به صاحب کد ملی وارد شده نیست. شبای حساب خودتان را وارد کنید.'],
            '11', '30', '40'   => ['input', 'شماره شبا یا کد ملی معتبر نیست.'],
            default            => ['unavailable', 'سرویس استعلام شبا موقتاً در دسترس نیست. لطفاً بعداً تلاش کنید.'],
        };
    }

    /** First 3 digits after "IR" + 2 check digits identify the bank (IBAN positions 5-7). */
    public static function bankCode(string $sheba): string
    {
        return substr($sheba, 4, 3);
    }

    public static function maskSheba(string $sheba): string
    {
        return strlen($sheba) < 10 ? '***' : substr($sheba, 0, 6) . str_repeat('*', strlen($sheba) - 10) . substr($sheba, -4);
    }
}
