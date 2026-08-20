<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WeaponTypeTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_weapon_type(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('weapon-types.store'), [
            'name' => 'بندقية صيد',
            'description' => 'نوع تجريبي',
        ]);

        $response->assertCreated()
            ->assertJson([
                'name' => 'بندقية صيد',
            ]);

        $this->assertDatabaseHas('weapon_types', [
            'name' => 'بندقية صيد',
            'is_active' => true,
        ]);
    }
}
