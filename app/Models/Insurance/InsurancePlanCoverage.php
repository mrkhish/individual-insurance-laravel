<?php

namespace App\Models\Insurance;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InsurancePlanCoverage extends Model
{
    protected $table = 'insurance_coverage_plan';
    protected $fillable = ['plan_id', 'coverage_id', 'amount'];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(InsurancePlan::class, 'plan_id');
    }

    public function coverage(): BelongsTo
    {
        return $this->belongsTo(InsuranceCoverage::class, 'coverage_id');
    }
}
