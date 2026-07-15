<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CertificateAlert extends Model
{
    protected $fillable = [
        'weapon_certificate_id',
        'alert_days',
        'sent_at',
        'notified_users',
    ];

    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
            'notified_users' => 'array',
        ];
    }

    public function certificate(): BelongsTo
    {
        return $this->belongsTo(WeaponCertificate::class, 'weapon_certificate_id');
    }
}
