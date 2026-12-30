<?php

namespace App\Models\Individual;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'insurance_orders';

    // $fillable (not $guarded): avoids schema introspection queries and is explicit
    protected $fillable = [
        'tracking_code', 'mobile', 'status', 'plan_slug', 'age_group', 'franchise',
        'has_base_insurance', 'base_insurer', 'guardian_sheba', 'discount_code_claimed',
        'discount_verified', 'premium_full', 'premium_final', 'price_verified', 'health_passed_at',
        'contract_version', 'contract_accepted_at', 'contract_price',
    ];

    protected $casts = [
        'guardian_sheba' => 'encrypted',
        'has_base_insurance' => 'boolean',
        'discount_verified' => 'boolean',
        'price_verified' => 'boolean',
        'health_passed_at' => 'datetime',
        'contract_accepted_at' => 'datetime',
    ];

    public function insured() { return $this->hasOne(OrderInsured::class, 'order_id'); }
    public function health()  { return $this->hasOne(OrderHealth::class, 'order_id'); }

    /** Any change to steps 1–3 invalidates the accepted contract/quote. */
    public function resetCheckout(): void
    {
        $this->update(['contract_accepted_at' => null, 'contract_price' => null]);
    }

    public static function newTrackingCode(): string
    {
        do {
            $c = 'IN-' . strtoupper(substr(bin2hex(random_bytes(5)), 0, 8));
        } while (static::where('tracking_code', $c)->exists());
        return $c;
    }
}
