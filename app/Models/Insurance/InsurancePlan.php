<?php

namespace App\Models\Insurance;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InsurancePlan extends Model
{
    protected $table = 'insurance_plans';
    protected $fillable = ['slug', 'name', 'badge', 'is_featured', 'is_active', 'sort_order'];
    protected $casts = ['is_featured' => 'boolean', 'is_active' => 'boolean'];

    public function rates(): HasMany
    {
        return $this->hasMany(InsuranceRate::class, 'plan_id');
    }

    public function coverageValues(): HasMany
    {
        return $this->hasMany(InsurancePlanCoverage::class, 'plan_id');
    }

    protected static function booted(): void
    {
        // A new plan gets empty coverage/rate rows so the admin panel only needs numbers typed in
        static::created(function (InsurancePlan $plan) {
            foreach (InsuranceCoverage::pluck('id') as $cid) {
                InsurancePlanCoverage::firstOrCreate(['plan_id' => $plan->id, 'coverage_id' => $cid], ['amount' => 0]);
            }
            foreach (array_keys(InsuranceRate::AGE_GROUPS) as $age) {
                foreach (InsuranceRate::DEFAULT_FRANCHISES as $fr) {
                    InsuranceRate::firstOrCreate(
                        ['plan_id' => $plan->id, 'age_group' => $age, 'franchise' => $fr],
                        ['premium' => 0]
                    );
                }
            }
        });
    }
}
