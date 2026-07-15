<?php

namespace App\Console\Commands;

use App\Models\CertificateAlert;
use App\Models\User;
use App\Models\WeaponCertificate;
use App\Notifications\CertificateExpiringNotification;
use App\Services\CertificateStatusService;
use Illuminate\Console\Command;

class CheckCertificateExpiry extends Command
{
    protected $signature = 'certificates:check-expiry';

    protected $description = 'Update certificate statuses and send expiry alerts';

    public function handle(CertificateStatusService $statusService): int
    {
        $updated = $statusService->syncAll();
        $this->info("Updated {$updated} certificate statuses.");

        $users = User::query()->where('is_active', true)->get();
        $alertsSent = 0;

        foreach (WeaponCertificate::ALERT_DAYS as $alertDays) {
            $targetDate = now()->startOfDay()->addDays($alertDays);

            $certificates = WeaponCertificate::query()
                ->with('weapon')
                ->whereNotIn('status', ['revoked', 'pending', 'expired'])
                ->whereDate('expires_at', $targetDate)
                ->get();

            foreach ($certificates as $certificate) {
                $alreadySent = CertificateAlert::query()
                    ->where('weapon_certificate_id', $certificate->id)
                    ->where('alert_days', $alertDays)
                    ->exists();

                if ($alreadySent) {
                    continue;
                }

                $notifiedIds = [];
                foreach ($users as $user) {
                    $user->notify(new CertificateExpiringNotification($certificate, $alertDays));
                    $notifiedIds[] = $user->id;
                }

                CertificateAlert::create([
                    'weapon_certificate_id' => $certificate->id,
                    'alert_days' => $alertDays,
                    'sent_at' => now(),
                    'notified_users' => $notifiedIds,
                ]);

                $alertsSent++;
            }
        }

        $this->info("Sent {$alertsSent} expiry alerts.");

        return self::SUCCESS;
    }
}
