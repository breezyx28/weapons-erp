<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Weapon;
use App\Models\WeaponType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WeaponSearchRouteTest extends TestCase
{
    use RefreshDatabase;

    public function test_weapons_search_is_not_shadowed_by_show_route(): void
    {
        $user = User::factory()->create();
        $type = WeaponType::create([
            'name' => 'مسدس',
            'is_active' => true,
        ]);

        $weapon = Weapon::create([
            'serial_number' => 'SN-SEARCH-001',
            'weapon_type_id' => $type->id,
            'make' => 'Glock',
            'model' => '17',
            'status' => 'in_stock',
            'created_by' => $user->id,
        ]);

        $response = $this->actingAs($user)->getJson(route('weapons.search', ['q' => 'SN-SEARCH']));

        $response->assertOk()
            ->assertJsonFragment([
                'id' => $weapon->id,
            ]);

        $this->assertSame(
            'weapons.search',
            app('router')->getRoutes()->match(
                \Illuminate\Http\Request::create('/weapons/search', 'GET')
            )->getName()
        );
    }

    public function test_weapons_makes_search_returns_distinct_makes(): void
    {
        $user = User::factory()->create();
        $type = WeaponType::create([
            'name' => 'بندقية',
            'is_active' => true,
        ]);

        Weapon::create([
            'serial_number' => 'SN-MAKE-001',
            'weapon_type_id' => $type->id,
            'make' => 'Beretta',
            'model' => '92',
            'status' => 'in_stock',
            'created_by' => $user->id,
        ]);

        $response = $this->actingAs($user)->getJson(route('weapons.makes.search', ['q' => 'Ber']));

        $response->assertOk()
            ->assertJsonFragment([
                'id' => 'Beretta',
                'label' => 'Beretta',
            ]);
    }
}
