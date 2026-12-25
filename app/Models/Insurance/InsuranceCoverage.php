<?php

namespace App\Models\Insurance;

use Illuminate\Database\Eloquent\Model;

class InsuranceCoverage extends Model
{
    protected $table = 'insurance_coverages';
    protected $fillable = ['title', 'short_title', 'is_highlight', 'sort_order'];
    protected $casts = ['is_highlight' => 'boolean'];

    protected static function booted(): void
    {
        static::created(function (InsuranceCoverage $c) {
            foreach (InsurancePlan::pluck('id') as $pid) {
                InsurancePlanCoverage::firstOrCreate(['plan_id' => $pid, 'coverage_id' => $c->id], ['amount' => 0]);
            }
        });
    }
}
