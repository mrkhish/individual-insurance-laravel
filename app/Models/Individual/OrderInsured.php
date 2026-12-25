<?php

namespace App\Models\Individual;

use Illuminate\Database\Eloquent\Model;

class OrderInsured extends Model
{
    protected $table = 'insurance_order_insureds';
    protected $guarded = ['id'];
    protected $hidden = ['nin', 'nin_hash', 'sheba', 'address'];
    protected $casts = [
        'nin' => 'encrypted', 'first_name' => 'encrypted', 'last_name' => 'encrypted',
        'father_name' => 'encrypted', 'address' => 'encrypted', 'sheba' => 'encrypted',
    ];

    public static function ninHash(string $nin): string
    {
        return hash_hmac('sha256', $nin, (string) config('app.key'));
    }
}
