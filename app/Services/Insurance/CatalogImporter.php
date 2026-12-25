<?php

namespace App\Services\Insurance;

use App\Models\Insurance\InsuranceCoverage;
use App\Models\Insurance\InsurancePlan;
use App\Models\Insurance\InsurancePlanCoverage;
use App\Models\Insurance\InsuranceRate;
use App\Models\Insurance\InsuranceSetting;
use Illuminate\Support\Facades\DB;

/**
 * Manual import of the individual-insurance package from an Excel file (the 1405 template format).
 * parse() is pure (rows array → data structure) and testable without a database.
 */
class CatalogImporter
{
    /** Read the first sheet as a rows/columns array (requires phpoffice/phpspreadsheet) */
    public static function readFile(string $path): array
    {
        $sheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($path)->getActiveSheet();
        return $sheet->toArray(null, true, false, false);
    }

    private static function digits(string $s): string
    {
        return strtr($s, ['۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9',
                          '٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4','٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9']);
    }

    private static function norm(string $s): string
    {
        return trim(preg_replace('/\s+/u', ' ', str_replace("\u{200C}", ' ', $s)));
    }

    private static function ageKey(string $raw): ?string
    {
        $map = ['0-18' => '0-18', '19-50' => '19-50', '50-65' => '51-65', '51-65' => '51-65'];
        return $map[$raw] ?? null;
    }

    public static function parse(array $rows): array
    {
        $headerIdx = null;
        $planCols = [];
        foreach ($rows as $i => $r) {
            $hits = [];
            foreach ($r as $c => $v) {
                if (is_string($v) && str_contains($v, 'سقف تعهدات')) {
                    $hits[$c] = self::norm(preg_replace('/^.*?سقف تعهدات\s*/u', '', $v));
                }
            }
            if ($hits) { $headerIdx = $i; $planCols = $hits; break; }
        }
        if ($headerIdx === null) {
            throw new \InvalidArgumentException('ردیف عنوان طرح‌ها (ستون‌های «سقف تعهدات …») در فایل پیدا نشد.');
        }

        $coverages = []; $rates = []; $age = null; $surcharge = null; $valid = null;
        foreach (array_slice($rows, $headerIdx + 1) as $r) {
            $title = isset($r[1]) ? trim((string) $r[1]) : '';
            if ($title === '') { continue; }

            if (preg_match('/فرانشیز\s*([\d۰-۹]+)\s*درصد/u', $title, $m)) {
                if (!empty($r[2]) && preg_match('/([\d۰-۹]+)\s*-\s*([\d۰-۹]+)/u', (string) $r[2], $a)) {
                    $age = self::ageKey(self::digits($a[1]) . '-' . self::digits($a[2]));
                    if ($age === null) { throw new \InvalidArgumentException('بازه سنی ناشناخته: ' . $r[2]); }
                }
                if ($age === null) { throw new \InvalidArgumentException('بازه سنی برای ردیف نرخ مشخص نیست: ' . $title); }
                $fr = (int) self::digits($m[1]);
                foreach ($planCols as $c => $pn) {
                    $rates[$age][$fr][$pn] = (int) round((float) ($r[$c] ?? 0));
                }
                continue;
            }
            if (is_numeric($r[0] ?? null)) {
                $amounts = [];
                foreach ($planCols as $c => $pn) { $amounts[$pn] = (int) round((float) ($r[$c] ?? 0)); }
                $coverages[] = ['title' => self::norm($title), 'amounts' => $amounts];
                continue;
            }
            if (preg_match('/([\d۰-۹]+)\s*درصد\s*اضافه\s*نرخ/u', $title, $m)) { $surcharge = (int) self::digits($m[1]); }
            if (preg_match('/تا\s*پایان\s*سال\s*([\d۰-۹]+)/u', $title, $m)) { $valid = self::digits($m[1]); }
        }

        if (!$coverages) { throw new \InvalidArgumentException('هیچ ردیف تعهدی در فایل پیدا نشد.'); }
        if (!$rates)     { throw new \InvalidArgumentException('هیچ ردیف حق بیمه (فرانشیز) در فایل پیدا نشد.'); }

        return ['plans' => array_values($planCols), 'coverages' => $coverages, 'rates' => $rates,
                'surcharge' => $surcharge, 'valid' => $valid];
    }

    /** Apply parsed data to the database (plans are matched by name; missing ones are created). */
    public static function apply(array $d): array
    {
        return DB::transaction(function () use ($d) {
            $planModels = []; $newPlans = 0; $sort = (int) InsurancePlan::max('sort_order');
            foreach ($d['plans'] as $name) {
                $p = InsurancePlan::where('name', $name)->first();
                if (!$p) {
                    $sort++;
                    $p = InsurancePlan::create([
                        'name' => $name, 'slug' => 'plan-' . $sort . '-' . substr(md5($name), 0, 4),
                        'sort_order' => $sort, 'is_active' => true,
                    ]);
                    $newPlans++;
                }
                $planModels[$name] = $p;
            }

            $existing = InsuranceCoverage::all()->keyBy(fn ($c) => self::norm($c->title));
            $newCov = 0; $order = 0;
            foreach ($d['coverages'] as $row) {
                $order++;
                $cov = $existing[$row['title']] ?? null;
                if (!$cov) {
                    $cov = InsuranceCoverage::create(['title' => $row['title'], 'sort_order' => $order]);
                    $newCov++;
                }
                foreach ($row['amounts'] as $pn => $amount) {
                    InsurancePlanCoverage::updateOrCreate(
                        ['plan_id' => $planModels[$pn]->id, 'coverage_id' => $cov->id], ['amount' => $amount]
                    );
                }
            }

            $rateCount = 0;
            foreach ($d['rates'] as $age => $byFr) {
                foreach ($byFr as $fr => $byPlan) {
                    foreach ($byPlan as $pn => $premium) {
                        InsuranceRate::updateOrCreate(
                            ['plan_id' => $planModels[$pn]->id, 'age_group' => $age, 'franchise' => $fr],
                            ['premium' => $premium]
                        );
                        $rateCount++;
                    }
                }
            }

            if ($d['surcharge'] !== null) { InsuranceSetting::put('no_base_surcharge', $d['surcharge']); }
            if ($d['valid'] !== null)     { InsuranceSetting::put('valid_until', $d['valid']); }

            return ['plans' => count($planModels), 'new_plans' => $newPlans, 'coverages' => count($d['coverages']),
                    'new_coverages' => $newCov, 'rates' => $rateCount];
        });
    }
}
