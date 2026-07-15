<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceLine;
use App\Models\Trader;
use App\Models\User;
use App\Models\Weapon;
use App\Models\WeaponCertificate;
use App\Models\WeaponType;
use App\Services\InvoiceService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ShopSettingSeeder::class);

        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $userRole = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);

        $admin = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'مدير النظام',
                'email' => 'admin@alfarid.local',
                'password' => Hash::make('password'),
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );
        $admin->syncRoles([$adminRole]);

        $user = User::updateOrCreate(
            ['username' => 'user'],
            [
                'name' => 'مستخدم',
                'email' => 'user@alfarid.local',
                'password' => Hash::make('password'),
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );
        $user->syncRoles([$userRole]);

        $types = ['بندقية', 'مسدس', 'ذخيرة', 'شوزن'];
        $weaponTypes = [];
        foreach ($types as $type) {
            $weaponTypes[] = WeaponType::firstOrCreate(['name' => $type], ['is_active' => true]);
        }

        $trader = Trader::firstOrCreate(
            ['name' => 'تاجر demo'],
            [
                'phone' => '0500000001',
                'city' => 'الرياض',
                'is_active' => true,
            ],
        );

        $customer = Customer::firstOrCreate(
            ['name' => 'عميل demo'],
            [
                'phone' => '0500000002',
                'city' => 'جدة',
                'is_active' => true,
            ],
        );

        $weapons = [];
        foreach (['WPN-001', 'WPN-002', 'WPN-003', 'WPN-004'] as $i => $serial) {
            $weapons[] = Weapon::firstOrCreate(
                ['serial_number' => $serial],
                [
                    'weapon_type_id' => $weaponTypes[$i % count($weaponTypes)]->id,
                    'make' => 'DemoMake',
                    'model' => 'Model-'.($i + 1),
                    'caliber' => '9mm',
                    'status' => 'in_stock',
                    'purchase_date' => now()->subMonths(2),
                    'created_by' => $admin->id,
                ],
            );
        }

        foreach ($weapons as $i => $weapon) {
            WeaponCertificate::firstOrCreate(
                ['certificate_number' => 'CERT-'.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT)],
                [
                    'weapon_id' => $weapon->id,
                    'issued_at' => now()->subYear(),
                    'expires_at' => $i === 0 ? now()->addDays(20) : now()->addMonths(6),
                    'status' => 'active',
                    'issuing_authority' => 'وزارة الداخلية',
                    'created_by' => $admin->id,
                ],
            )->syncStatus();
        }

        $invoiceService = app(InvoiceService::class);

        $draftInvoice = Invoice::firstOrCreate(
            ['invoice_number' => 'INV-'.now()->year.'-00001'],
            [
                'invoice_type' => 'sale',
                'invoice_date' => now(),
                'customer_id' => $customer->id,
                'recipient_name' => $customer->name,
                'recipient_phone' => $customer->phone,
                'subtotal' => 5000,
                'tax' => 0,
                'total' => 5000,
                'status' => 'draft',
                'created_by' => $admin->id,
            ],
        );

        if ($draftInvoice->lines()->count() === 0) {
            InvoiceLine::create([
                'invoice_id' => $draftInvoice->id,
                'weapon_id' => $weapons[2]->id,
                'unit_price' => 5000,
                'quantity' => 1,
                'line_total' => 5000,
            ]);
        }

        $confirmedExists = Invoice::where('status', 'confirmed')->exists();
        if (! $confirmedExists) {
            $saleInvoice = $invoiceService->create([
                'invoice_type' => 'sale',
                'invoice_date' => now()->subDays(3)->format('Y-m-d'),
                'customer_id' => $customer->id,
                'tax' => 0,
            ], [
                ['weapon_id' => $weapons[2]->id, 'unit_price' => 7500, 'quantity' => 1],
            ], $admin);

            $invoiceService->confirm($saleInvoice, $admin);
        }

        $receivingExists = Invoice::where('invoice_type', 'receiving')->where('status', 'confirmed')->exists();
        if (! $receivingExists && isset($weapons[1])) {
            $receiving = $invoiceService->create([
                'invoice_type' => 'receiving',
                'invoice_date' => now()->subWeek()->format('Y-m-d'),
                'trader_id' => $trader->id,
                'tax' => 0,
            ], [
                ['weapon_id' => $weapons[1]->id, 'unit_price' => 3000, 'quantity' => 1],
            ], $user);

            $invoiceService->confirm($receiving, $user);
        }
    }
}
