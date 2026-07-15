<?php

namespace App\Services;

use App\Models\User;
use App\Models\Weapon;
use App\Models\WeaponMovement;

class WeaponMovementService
{
    public function log(Weapon $weapon, string $type, array $data = [], ?User $performer = null): WeaponMovement
    {
        return WeaponMovement::create([
            'weapon_id' => $weapon->id,
            'movement_type' => $type,
            'from_status' => $data['from_status'] ?? null,
            'to_status' => $data['to_status'] ?? null,
            'reference_type' => $data['reference_type'] ?? null,
            'reference_id' => $data['reference_id'] ?? null,
            'notes' => $data['notes'] ?? null,
            'performed_by' => ($performer ?? auth()->user())?->id,
            'created_at' => now(),
        ]);
    }
}
