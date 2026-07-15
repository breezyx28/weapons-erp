<?php

namespace App\Services;

use App\Models\WeaponCertificate;
use Carbon\Carbon;

class CertificateStatusService
{
    public function computeStatus(WeaponCertificate $certificate, int $expiringSoonDays = 30): string
    {
        if (in_array($certificate->status, ['revoked', 'pending'], true)) {
            return $certificate->status;
        }

        $today = now()->startOfDay();
        $expiresAt = Carbon::parse($certificate->expires_at)->startOfDay();

        if ($expiresAt->lt($today)) {
            return 'expired';
        }

        if ($expiresAt->lte($today->copy()->addDays($expiringSoonDays))) {
            return 'expiring_soon';
        }

        return 'active';
    }

    public function syncAll(int $expiringSoonDays = 30): int
    {
        $updated = 0;

        WeaponCertificate::query()->chunkById(100, function ($certificates) use ($expiringSoonDays, &$updated) {
            foreach ($certificates as $certificate) {
                $oldStatus = $certificate->status;
                $certificate->syncStatus($expiringSoonDays);

                if ($certificate->status !== $oldStatus) {
                    $updated++;
                }
            }
        });

        return $updated;
    }

    public function daysUntilExpiry(WeaponCertificate $certificate): int
    {
        return (int) now()->startOfDay()->diffInDays(
            Carbon::parse($certificate->expires_at)->startOfDay(),
            false,
        );
    }
}
