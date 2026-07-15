<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class WeaponCertificate extends Model
{
    use SoftDeletes;

    public const STATUSES = [
        'active' => 'نشط',
        'expiring_soon' => 'ينتهي قريباً',
        'expired' => 'منتهي',
        'revoked' => 'ملغى',
        'pending' => 'معلق',
    ];

    public const ALERT_DAYS = [30, 15, 7];

    protected $fillable = [
        'weapon_id',
        'certificate_number',
        'issued_at',
        'expires_at',
        'status',
        'issuing_authority',
        'document_path',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'date',
            'expires_at' => 'date',
        ];
    }

    public function weapon(): BelongsTo
    {
        return $this->belongsTo(Weapon::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(CertificateAlert::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function syncStatus(int $expiringSoonDays = 30): void
    {
        if (in_array($this->status, ['revoked', 'pending'], true)) {
            return;
        }

        $today = now()->startOfDay();
        $expiresAt = $this->expires_at->startOfDay();

        if ($expiresAt->lt($today)) {
            $this->status = 'expired';
        } elseif ($expiresAt->lte($today->copy()->addDays($expiringSoonDays))) {
            $this->status = 'expiring_soon';
        } else {
            $this->status = 'active';
        }

        $this->saveQuietly();
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('certificate_number', 'like', "%{$term}%")
                ->orWhereHas('weapon', fn (Builder $wq) => $wq->where('serial_number', 'like', "%{$term}%"));
        });
    }

    public function scopeStatusFilter(Builder $query, ?string $status): Builder
    {
        if (blank($status) || $status === 'all') {
            return $query;
        }

        return $query->where('status', $status);
    }

    public function scopeExpiringSoon(Builder $query, int $days = 30): Builder
    {
        $today = now()->startOfDay();

        return $query
            ->whereNotIn('status', ['revoked', 'pending'])
            ->whereDate('expires_at', '>=', $today)
            ->whereDate('expires_at', '<=', $today->copy()->addDays($days));
    }
}
