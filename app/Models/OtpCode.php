<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtpCode extends Model
{
    protected $fillable = ['mobile', 'code_hash', 'expires_at', 'attempts', 'consumed_at', 'ip'];
    protected $casts = ['expires_at' => 'datetime', 'consumed_at' => 'datetime'];
}
