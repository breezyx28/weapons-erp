<?php

namespace App\Http\Controllers;

use App\Models\Weapon;
use App\Models\WeaponType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WeaponTypeController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Weapon::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:weapon_types,name'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $weaponType = WeaponType::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        return response()->json([
            'id' => $weaponType->id,
            'name' => $weaponType->name,
        ], 201);
    }
}
