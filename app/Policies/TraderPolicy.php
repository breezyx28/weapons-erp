<?php

namespace App\Policies;

use App\Models\Trader;
use App\Models\User;

class TraderPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Trader $trader): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Trader $trader): bool
    {
        return true;
    }

    public function delete(User $user, Trader $trader): bool
    {
        return $user->isAdmin();
    }
}
