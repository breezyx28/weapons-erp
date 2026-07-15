<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    public const TYPES = [
        'sale' => 'بيع',
        'receiving' => 'استلام',
    ];

    public const STATUSES = [
        'draft' => 'مسودة',
        'confirmed' => 'مؤكدة',
        'archived' => 'مؤرشفة',
    ];

    public const PDF_TEMPLATES = [
        'classic' => 'كلاسيكي',
        'compact' => 'مضغوط',
    ];

    public const PAYMENT_METHODS = [
        'cash' => 'نقداً',
        'bank_transfer' => 'تحويل بنكي',
        'check' => 'شيك',
        'card' => 'بطاقة',
    ];

    protected $fillable = [
        'invoice_number',
        'invoice_type',
        'invoice_date',
        'trader_id',
        'customer_id',
        'recipient_name',
        'recipient_phone',
        'recipient_national_id',
        'recipient_address',
        'subtotal',
        'tax',
        'total',
        'notes',
        'status',
        'pdf_template',
        'payment_method',
        'archived_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'invoice_date' => 'date',
            'subtotal' => 'decimal:2',
            'tax' => 'decimal:2',
            'total' => 'decimal:2',
            'archived_at' => 'datetime',
        ];
    }

    public function trader(): BelongsTo
    {
        return $this->belongsTo(Trader::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function lines(): HasMany
    {
        return $this->hasMany(InvoiceLine::class);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->invoice_type] ?? $this->invoice_type;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function paymentMethodLabel(): ?string
    {
        if (blank($this->payment_method)) {
            return null;
        }

        return self::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method;
    }

    public function pdfTemplateLabel(): string
    {
        return self::PDF_TEMPLATES[$this->pdf_template] ?? $this->pdf_template;
    }

    public function isEditable(): bool
    {
        return $this->status === 'draft';
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('invoice_number', 'like', "%{$term}%")
                ->orWhere('recipient_name', 'like', "%{$term}%");
        });
    }

    public function scopeTypeFilter(Builder $query, ?string $type): Builder
    {
        if (blank($type) || $type === 'all') {
            return $query;
        }

        return $query->where('invoice_type', $type);
    }

    public function scopeStatusFilter(Builder $query, ?string $status): Builder
    {
        if (blank($status) || $status === 'all') {
            return $query;
        }

        return $query->where('status', $status);
    }

    public function recalculateTotals(): void
    {
        $subtotal = $this->lines()->sum('line_total');
        $this->update([
            'subtotal' => $subtotal,
            'total' => $subtotal + $this->tax,
        ]);
    }
}
