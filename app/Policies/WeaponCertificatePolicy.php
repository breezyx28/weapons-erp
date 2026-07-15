<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WeaponCertificate;

class WeaponCertificatePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, WeaponCertificate $certificate): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, WeaponCertificate $certificate): bool
    {
        return true;
    }

    public function delete(User $user, WeaponCertificate $certificate): bool
    {
        return $user->isAdmin();
    }
}
