<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ActivityLog extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'action',
        'subject_type',
        'subject_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    public function subjectLabel(): string
    {
        return match ($this->subject_type) {
            Weapon::class => 'سلاح',
            WeaponCertificate::class => 'تصديق',
            Invoice::class => 'فاتورة',
            User::class => 'مستخدم',
            default => class_basename($this->subject_type),
        };
    }

    public function actionLabel(): string
    {
        return match ($this->action) {
            'created' => 'إنشاء',
            'updated' => 'تحديث',
            'deleted' => 'حذف',
            default => $this->action,
        };
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->whereHas('user', fn (Builder $uq) => $uq
                ->where('name', 'like', "%{$term}%")
                ->orWhere('username', 'like', "%{$term}%"))
                ->orWhere('action', 'like', "%{$term}%")
                ->orWhere('ip_address', 'like', "%{$term}%")
                ->orWhere('subject_id', 'like', "%{$term}%");
        });
    }
}
