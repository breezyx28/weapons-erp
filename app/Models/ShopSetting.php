<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopSetting extends Model
{
    protected $fillable = [
        'shop_name',
        'address',
        'phone',
        'license_number',
        'logo_path',
    ];

    public static function current(): self
    {
        return static::query()->first() ?? static::create([
            'shop_name' => 'محل الفريد للأسلحة',
            'address' => 'السودان',
            'phone' => null,
            'license_number' => null,
            'logo_path' => null,
        ]);
    }
}
