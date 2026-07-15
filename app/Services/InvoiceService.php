<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceLine;
use App\Models\Trader;
use App\Models\User;
use App\Models\Weapon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class InvoiceService
{
    public function __construct(
        private InvoiceNumberGenerator $numberGenerator,
        private WeaponMovementService $movementService,
    ) {}

    public function create(array $data, array $lines, User $user): Invoice
    {
        return DB::transaction(function () use ($data, $lines, $user) {
            $recipient = $this->resolveRecipient($data);

            $invoice = Invoice::create([
                'invoice_number' => $this->numberGenerator->generate(),
                'invoice_type' => $data['invoice_type'],
                'invoice_date' => $data['invoice_date'],
                'trader_id' => $data['trader_id'] ?? null,
                'customer_id' => $data['customer_id'] ?? null,
                'recipient_name' => $recipient['name'],
                'recipient_phone' => $recipient['phone'],
                'recipient_national_id' => $recipient['national_id'],
                'recipient_address' => $recipient['address'],
                'tax' => $data['tax'] ?? 0,
                'notes' => $data['notes'] ?? null,
                'pdf_template' => $data['pdf_template'] ?? 'classic',
                'payment_method' => $data['payment_method'] ?? null,
                'status' => 'draft',
                'created_by' => $user->id,
            ]);

            $this->syncLines($invoice, $lines);
            $invoice->recalculateTotals();

            return $invoice->fresh(['lines.weapon']);
        });
    }

    public function updateDraft(Invoice $invoice, array $data, array $lines): Invoice
    {
        if (! $invoice->isEditable()) {
            throw new InvalidArgumentException('لا يمكن تعديل فاتورة غير مسودة');
        }

        return DB::transaction(function () use ($invoice, $data, $lines) {
            $recipient = $this->resolveRecipient($data);

            $invoice->update([
                'invoice_type' => $data['invoice_type'],
                'invoice_date' => $data['invoice_date'],
                'trader_id' => $data['trader_id'] ?? null,
                'customer_id' => $data['customer_id'] ?? null,
                'recipient_name' => $recipient['name'],
                'recipient_phone' => $recipient['phone'],
                'recipient_national_id' => $recipient['national_id'],
                'recipient_address' => $recipient['address'],
                'tax' => $data['tax'] ?? 0,
                'notes' => $data['notes'] ?? null,
                'pdf_template' => $data['pdf_template'] ?? $invoice->pdf_template,
                'payment_method' => $data['payment_method'] ?? null,
            ]);

            $invoice->lines()->delete();
            $this->syncLines($invoice, $lines);
            $invoice->recalculateTotals();

            return $invoice->fresh(['lines.weapon']);
        });
    }

    public function confirm(Invoice $invoice, User $user): Invoice
    {
        if ($invoice->status !== 'draft') {
            throw new InvalidArgumentException('يمكن تأكيد المسودات فقط');
        }

        return DB::transaction(function () use ($invoice, $user) {
            $invoice->load('lines.weapon');

            foreach ($invoice->lines as $line) {
                $weapon = $line->weapon;
                $fromStatus = $weapon->status;

                if ($invoice->invoice_type === 'sale') {
                    if (! in_array($weapon->status, ['in_stock', 'reserved'], true)) {
                        throw new InvalidArgumentException("السلاح {$weapon->serial_number} غير متاح للبيع");
                    }
                    $weapon->update(['status' => 'sold']);
                    $this->movementService->log($weapon, 'sale', [
                        'from_status' => $fromStatus,
                        'to_status' => 'sold',
                        'reference_type' => Invoice::class,
                        'reference_id' => $invoice->id,
                        'notes' => "فاتورة بيع {$invoice->invoice_number}",
                    ], $user);
                } else {
                    $weapon->update(['status' => 'in_stock']);
                    $this->movementService->log($weapon, 'receiving', [
                        'from_status' => $fromStatus,
                        'to_status' => 'in_stock',
                        'reference_type' => Invoice::class,
                        'reference_id' => $invoice->id,
                        'notes' => "فاتورة استلام {$invoice->invoice_number}",
                    ], $user);
                }
            }

            $invoice->update(['status' => 'confirmed']);

            return $invoice->fresh(['lines.weapon']);
        });
    }

    public function archive(Invoice $invoice): Invoice
    {
        if ($invoice->status !== 'confirmed') {
            throw new InvalidArgumentException('يمكن أرشفة الفواتير المؤكدة فقط');
        }

        $invoice->update([
            'status' => 'archived',
            'archived_at' => now(),
        ]);

        return $invoice;
    }

    private function resolveRecipient(array $data): array
    {
        if ($data['invoice_type'] === 'sale') {
            $customer = Customer::findOrFail($data['customer_id']);

            return [
                'name' => $customer->name,
                'phone' => $customer->phone,
                'national_id' => $customer->national_id,
                'address' => trim(($customer->address ?? '').' '.($customer->city ?? '')),
            ];
        }

        $trader = Trader::findOrFail($data['trader_id']);

        return [
            'name' => $trader->name,
            'phone' => $trader->phone,
            'national_id' => $trader->national_id,
            'address' => trim(($trader->address ?? '').' '.($trader->city ?? '')),
        ];
    }

    private function syncLines(Invoice $invoice, array $lines): void
    {
        foreach ($lines as $lineData) {
            $quantity = (int) ($lineData['quantity'] ?? 1);
            $unitPrice = (float) $lineData['unit_price'];

            InvoiceLine::create([
                'invoice_id' => $invoice->id,
                'weapon_id' => $lineData['weapon_id'],
                'description' => $lineData['description'] ?? null,
                'unit_price' => $unitPrice,
                'quantity' => $quantity,
                'line_total' => InvoiceLine::computeLineTotal($unitPrice, $quantity),
            ]);
        }
    }
}
