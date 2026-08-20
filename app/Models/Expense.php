<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends Model
{
    use SoftDeletes;

    public const CATEGORIES = [
        'rent' => 'إيجار',
        'salaries' => 'رواتب',
        'utilities' => 'خدمات',
        'transport' => 'نقل',
        'maintenance' => 'صيانة',
        'supplies' => 'مستلزمات',
        'government_fees' => 'رسوم حكومية',
        'other' => 'أخرى',
    ];

    public const PAYMENT_METHODS = [
        'cash' => 'نقداً',
        'bank_transfer' => 'تحويل بنكي',
        'check' => 'شيك',
        'card' => 'بطاقة',
    ];

    protected $fillable = [
        'title',
        'amount',
        'expense_date',
        'category',
        'payment_method',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'expense_date' => 'date',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }

    public function paymentMethodLabel(): ?string
    {
        if (blank($this->payment_method)) {
            return null;
        }

        return self::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method;
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
                ->orWhere('notes', 'like', "%{$term}%");
        });
    }

    public function scopeCategoryFilter(Builder $query, ?string $category): Builder
    {
        if (blank($category) || $category === 'all') {
            return $query;
        }

        return $query->where('category', $category);
    }
}
