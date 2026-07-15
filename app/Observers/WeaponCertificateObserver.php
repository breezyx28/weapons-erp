<?php

namespace App\Observers;

use App\Models\WeaponCertificate;
use App\Services\ActivityLogService;
use Illuminate\Database\Eloquent\Model;

class WeaponCertificateObserver
{
    public function created(WeaponCertificate $certificate): void
    {
        $this->log('created', $certificate, null, $certificate->getAttributes());
    }

    public function updated(WeaponCertificate $certificate): void
    {
        $this->log('updated', $certificate, $certificate->getOriginal(), $certificate->getAttributes());
    }

    public function deleted(WeaponCertificate $certificate): void
    {
        $this->log('deleted', $certificate, $certificate->getAttributes(), null);
    }

    private function log(string $action, Model $subject, ?array $old, ?array $new): void
    {
        ActivityLogService::log($action, $subject, $old, $new);
    }
}
