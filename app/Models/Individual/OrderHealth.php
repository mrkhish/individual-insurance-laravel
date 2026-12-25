<?php

namespace App\Models\Individual;

use Illuminate\Database\Eloquent\Model;

class OrderHealth extends Model
{
    protected $table = 'insurance_order_health';
    protected $guarded = ['id'];
    protected $casts = ['answers' => 'encrypted:array', 'passed' => 'boolean'];
}
