<?php

namespace Database\Seeders;

use App\Models\ShopSetting;
use Illuminate\Database\Seeder;

class ShopSettingSeeder extends Seeder
{
    public function run(): void
    {
        ShopSetting::query()->updateOrCreate(
            ['id' => 1],
            [
                'shop_name' => 'محل الفريد للأسلحة والذخيرة',
                'address' => 'الخرطوم، السودان',
                'phone' => '0123456789',
                'license_number' => 'TRD-2026-001',
                'logo_path' => null,
            ],
        );
    }
}
