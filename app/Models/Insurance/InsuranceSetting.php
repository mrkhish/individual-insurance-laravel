<?php

namespace App\Models\Insurance;

use Illuminate\Database\Eloquent\Model;

class InsuranceSetting extends Model
{
    protected $table = 'insurance_settings';
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];

    public const DEFAULTS = [
        'no_base_surcharge' => '20',   // surcharge % when the customer has no base insurance
        'discount_percent'  => '5',    // discount % for referral / repeat-purchase code
        'valid_until'       => '1405', // rates valid until (Jalali year)
    ];

    public static function get(string $key): string
    {
        $row = static::find($key);
        return (string) ($row?->value ?? self::DEFAULTS[$key] ?? '');
    }

    public static function put(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => (string) $value]);
    }
}
