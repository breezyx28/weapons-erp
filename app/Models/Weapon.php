<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Weapon extends Model
{
    use SoftDeletes;

    public const STATUSES = [
        'in_stock' => 'في المخزن',
        'sold' => 'مباع',
        'transferred' => 'منقول',
        'maintenance' => 'صيانة',
        'reserved' => 'محجوز',
    ];

    protected $fillable = [
        'serial_number',
        'weapon_type_id',
        'make',
        'model',
        'caliber',
        'status',
        'purchase_date',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
        ];
    }

    public function weaponType(): BelongsTo
    {
        return $this->belongsTo(WeaponType::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function movements(): HasMany
    {
        return $this->hasMany(WeaponMovement::class)->orderByDesc('created_at');
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(WeaponCertificate::class);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('serial_number', 'like', "%{$term}%")
                ->orWhere('make', 'like', "%{$term}%")
                ->orWhere('model', 'like', "%{$term}%")
                ->orWhereHas('weaponType', fn (Builder $typeQuery) => $typeQuery->where('name', 'like', "%{$term}%"));
        });
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
