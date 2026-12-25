<?php

namespace App\Services\Insurance;

use App\Models\Insurance\InsuranceCoverage;
use App\Models\Insurance\InsurancePlan;
use App\Models\Insurance\InsurancePlanCoverage;
use App\Models\Insurance\InsuranceRate;
use App\Models\Insurance\InsuranceSetting;

/**
 * Builds the plans/coverages/rates catalog in the structure app.js expects (window.INS_CATALOG).
 * The order of the amounts and rates arrays always matches the order of plans.
 */
class CatalogService
{
    public function build(): array
    {
        $plans = InsurancePlan::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        $planIds = $plans->pluck('id')->all();

        $coverages = InsuranceCoverage::orderBy('sort_order')->orderBy('id')->get();
        $values = InsurancePlanCoverage::whereIn('plan_id', $planIds)->get()
            ->groupBy('coverage_id')->map(fn ($g) => $g->keyBy('plan_id'));

        $rateRows = InsuranceRate::whereIn('plan_id', $planIds)->get();
        $franchises = $rateRows->where('premium', '>', 0)->pluck('franchise')->unique()->sort()->values()->all();
        if (!$franchises) {
            $franchises = InsuranceRate::DEFAULT_FRANCHISES;
        }
        $lookup = $rateRows->groupBy(fn ($r) => $r->age_group . '|' . $r->franchise)->map(fn ($g) => $g->keyBy('plan_id'));

        $rates = [];
        foreach (array_keys(InsuranceRate::AGE_GROUPS) as $age) {
            foreach ($franchises as $fr) {
                $rates[$age][(string) $fr] = $plans->map(
                    fn ($p) => (int) ($lookup->get($age . '|' . $fr)?->get($p->id)?->premium ?? 0)
                )->all();
            }
        }

        $ages = [];
        foreach (InsuranceRate::AGE_GROUPS as $key => $label) {
            $ages[] = [$key, $label, InsuranceRate::AGE_SUBTITLES[$key] ?? ''];
        }

        return [
            'settings' => [
                'noBaseSurcharge' => (float) InsuranceSetting::get('no_base_surcharge') / 100,
                'discount'        => (float) InsuranceSetting::get('discount_percent') / 100,
                'validUntil'      => InsuranceSetting::get('valid_until'),
            ],
            'ages'       => $ages,
            'franchises' => array_map('intval', $franchises),
            'plans'      => $plans->map(fn ($p) => [
                'id' => $p->slug, 'name' => $p->name, 'feat' => (bool) $p->is_featured, 'badge' => $p->badge,
            ])->values()->all(),
            'coverages'  => $coverages->map(fn ($c) => [
                'title'   => preg_replace('/\s+/u', ' ', $c->title),
                'short'   => $c->short_title,
                'hl'      => (bool) $c->is_highlight,
                'amounts' => $plans->map(fn ($p) => (int) ($values->get($c->id)?->get($p->id)?->amount ?? 0))->all(),
            ])->values()->all(),
            'rates'      => $rates,
        ];
    }
}
