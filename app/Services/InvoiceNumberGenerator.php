<?php

namespace App\Services;

use App\Models\Invoice;
use Illuminate\Support\Facades\DB;

class InvoiceNumberGenerator
{
    public function generate(): string
    {
        return DB::transaction(function () {
            $year = now()->year;
            $prefix = "INV-{$year}-";

            $lastNumber = Invoice::query()
                ->where('invoice_number', 'like', "{$prefix}%")
                ->lockForUpdate()
                ->orderByDesc('invoice_number')
                ->value('invoice_number');

            $sequence = 1;
            if ($lastNumber) {
                $sequence = (int) substr($lastNumber, -5) + 1;
            }

            return $prefix.str_pad((string) $sequence, 5, '0', STR_PAD_LEFT);
        });
    }
}
