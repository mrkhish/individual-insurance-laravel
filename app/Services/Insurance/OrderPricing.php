<?php

namespace App\Services\Insurance;

/**
 * Server-side premium calculation from the database catalog (same logic as planPrice in app.js).
 * If the catalog is unavailable or empty it returns null and the order is stored as "price not verified"
 * (the final price source is meant to be the insurer web service, applicationProducts).
 */
class OrderPricing
{
    /** @return array{full:int,final:int}|null */
    public function price(string $planSlug, string $age, int $franchise, bool $hasBase, bool $discountVerified = false): ?array
    {
        try {
            $cat = app(CatalogService::class)->build();
        } catch (\Throwable $e) {
            return null;
        }
        $idx = collect($cat['plans'] ?? [])->search(fn ($p) => ($p['id'] ?? null) === $planSlug);
        if ($idx === false) return null;
        $base = (int) ($cat['rates'][$age][(string) $franchise][$idx] ?? 0);
        if ($base <= 0) return null;
        $full = (int) round($hasBase ? $base : $base * (1 + (float) ($cat['settings']['noBaseSurcharge'] ?? 0)));
        $final = $discountVerified ? (int) round($full * (1 - (float) ($cat['settings']['discount'] ?? 0))) : $full;
        return ['full' => $full, 'final' => $final];
    }
}
