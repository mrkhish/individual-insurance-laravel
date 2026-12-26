<?php

namespace App\Models\Individual;

use Illuminate\Database\Eloquent\Model;

class OrderHealth extends Model
{
    protected $table = 'insurance_order_health';

    protected $fillable = ['order_id', 'answers', 'passed'];

    protected $casts = ['answers' => 'encrypted:array', 'passed' => 'boolean'];
}
