<?php

namespace App\Models\Individual;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'insurance_orders';
    protected $guarded = ['id'];
    protected $casts = [
        'guardian_sheba' => 'encrypted',
        'has_base_insurance' => 'boolean',
        'discount_verified' => 'boolean',
        'price_verified' => 'boolean',
        'health_passed_at' => 'datetime',
    ];

    public function insured() { return $this->hasOne(OrderInsured::class, 'order_id'); }
    public function health()  { return $this->hasOne(OrderHealth::class, 'order_id'); }

    public static function newTrackingCode(): string
    {
        do {
            $c = 'IN-' . strtoupper(substr(bin2hex(random_bytes(5)), 0, 8));
        } while (static::where('tracking_code', $c)->exists());
        return $c;
    }
}
