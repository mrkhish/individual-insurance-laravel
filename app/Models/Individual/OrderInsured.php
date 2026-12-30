<?php

namespace App\Models\Individual;

use Illuminate\Database\Eloquent\Model;

class OrderInsured extends Model
{
    protected $table = 'insurance_order_insureds';

    protected $fillable = [
        'order_id', 'nin', 'nin_hash', 'first_name', 'last_name', 'father_name', 'birth_date',
        'gender', 'marital', 'height_cm', 'weight_kg', 'bmi', 'contact_mobile', 'province',
        'address', 'sheba', 'sheba_verified_at',
    ];

    protected $hidden = ['nin', 'nin_hash', 'sheba', 'address'];

    protected $casts = [
        'nin' => 'encrypted', 'first_name' => 'encrypted', 'last_name' => 'encrypted',
        'father_name' => 'encrypted', 'address' => 'encrypted', 'sheba' => 'encrypted',
        'sheba_verified_at' => 'datetime',
    ];

    public static function ninHash(string $nin): string
    {
        return hash_hmac('sha256', $nin, (string) config('app.key'));
    }
}
