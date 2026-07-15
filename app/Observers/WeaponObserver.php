<?php

namespace App\Observers;

use App\Models\Weapon;
use App\Services\ActivityLogService;
use Illuminate\Database\Eloquent\Model;

class WeaponObserver
{
    public function created(Weapon $weapon): void
    {
        $this->log('created', $weapon, null, $weapon->getAttributes());
    }

    public function updated(Weapon $weapon): void
    {
        $this->log('updated', $weapon, $weapon->getOriginal(), $weapon->getAttributes());
    }

    public function deleted(Weapon $weapon): void
    {
        $this->log('deleted', $weapon, $weapon->getAttributes(), null);
    }

    private function log(string $action, Model $subject, ?array $old, ?array $new): void
    {
        ActivityLogService::log($action, $subject, $old, $new);
    }
}
