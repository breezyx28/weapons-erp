<?php

namespace App\Observers;

use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Database\Eloquent\Model;

class UserObserver
{
    public function created(User $user): void
    {
        $this->log('created', $user, null, $user->getAttributes());
    }

    public function updated(User $user): void
    {
        $this->log('updated', $user, $user->getOriginal(), $user->getAttributes());
    }

    public function deleted(User $user): void
    {
        $this->log('deleted', $user, $user->getAttributes(), null);
    }

    private function log(string $action, Model $subject, ?array $old, ?array $new): void
    {
        ActivityLogService::log($action, $subject, $old, $new);
    }
}
