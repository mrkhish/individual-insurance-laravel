<?php

namespace App\Models\Insurance;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InsuranceRate extends Model
{
    public const AGE_GROUPS = [
        '0-18'  => 'تا ۱۸ سال',
        '19-50' => '۱۹ تا ۵۰ سال',
        '51-65' => '۵۱ تا ۶۵ سال',
    ];
    public const AGE_SUBTITLES = [
        '0-18' => 'کودک و نوجوان', '19-50' => 'بزرگسال', '51-65' => 'میانسال',
    ];
    public const DEFAULT_FRANCHISES = [10, 20, 30];

    protected $table = 'insurance_rates';
    protected $fillable = ['plan_id', 'age_group', 'franchise', 'premium'];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(InsurancePlan::class, 'plan_id');
    }
}
