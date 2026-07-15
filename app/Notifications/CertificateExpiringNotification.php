<?php

namespace App\Notifications;

use App\Models\WeaponCertificate;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class CertificateExpiringNotification extends Notification
{
    use Queueable;

    public function __construct(
        public WeaponCertificate $certificate,
        public int $daysRemaining,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'certificate_id' => $this->certificate->id,
            'certificate_number' => $this->certificate->certificate_number,
            'weapon_serial' => $this->certificate->weapon?->serial_number,
            'expires_at' => $this->certificate->expires_at->format('Y-m-d'),
            'days_remaining' => $this->daysRemaining,
            'message' => "تصديق {$this->certificate->certificate_number} ينتهي خلال {$this->daysRemaining} يوم",
            'url' => route('certificates.show', $this->certificate),
        ];
    }
}
