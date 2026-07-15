<?php

namespace App\Observers;

use App\Models\Invoice;
use App\Services\ActivityLogService;
use Illuminate\Database\Eloquent\Model;

class InvoiceObserver
{
    public function created(Invoice $invoice): void
    {
        $this->log('created', $invoice, null, $invoice->getAttributes());
    }

    public function updated(Invoice $invoice): void
    {
        $this->log('updated', $invoice, $invoice->getOriginal(), $invoice->getAttributes());
    }

    public function deleted(Invoice $invoice): void
    {
        $this->log('deleted', $invoice, $invoice->getAttributes(), null);
    }

    private function log(string $action, Model $subject, ?array $old, ?array $new): void
    {
        ActivityLogService::log($action, $subject, $old, $new);
    }
}
