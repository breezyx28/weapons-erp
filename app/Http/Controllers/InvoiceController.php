<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Models\Customer;
use App\Models\Invoice;
use App\Support\Currency;
use App\Models\Trader;
use App\Models\Weapon;
use App\Services\InvoicePdfService;
use App\Services\InvoiceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use InvalidArgumentException;

class InvoiceController extends Controller
{
    public function __construct(
        private InvoiceService $invoiceService,
        private InvoicePdfService $pdfService,
    ) {}

    public function index(Request $request): InertiaResponse
    {
        $this->authorize('viewAny', Invoice::class);

        $search = $request->string('search')->toString();
        $type = $request->string('type')->toString();
        $status = $request->string('status')->toString();
        $sort = $request->string('sort')->toString();
        $direction = $request->string('direction')->toString();

        $sortable = ['invoice_number', 'invoice_date', 'recipient_name', 'total', 'status', 'created_at'];
        if (! in_array($sort, $sortable, true)) {
            $sort = 'created_at';
        }
        if (! in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'desc';
        }

        $invoices = Invoice::query()
            ->search($search ?: null)
            ->typeFilter($type ?: null)
            ->statusFilter($status ?: null)
            ->orderBy($sort, $direction)
            ->paginate(15)
            ->withQueryString()
            ->through(fn (Invoice $invoice) => $this->formatInvoice($invoice));

        $monthStart = now()->startOfMonth();

        return Inertia::render('Invoices/Index', [
            'invoices' => $invoices,
            'filters' => [
                'search' => $search,
                'type' => $type,
                'status' => $status,
                'sort' => $sort,
                'direction' => $direction,
            ],
            'types' => Invoice::TYPES,
            'statuses' => Invoice::STATUSES,
            'summary' => [
                ['label' => 'إجمالي الفواتير', 'value' => Invoice::count()],
                ['label' => 'مسودات', 'value' => Invoice::where('status', 'draft')->count()],
                [
                    'label' => 'إيرادات الشهر',
                    'value' => (float) Invoice::query()
                        ->where('status', 'confirmed')
                        ->where('invoice_type', 'sale')
                        ->where('invoice_date', '>=', $monthStart)
                        ->sum('total'),
                    'format' => 'currency',
                ],
                ['label' => 'مؤرشفة', 'value' => Invoice::where('status', 'archived')->count()],
            ],
        ]);
    }

    public function create(): InertiaResponse
    {
        $this->authorize('create', Invoice::class);

        return Inertia::render('Invoices/Create', [
            'types' => Invoice::TYPES,
            'customers' => Customer::query()->active()->orderBy('name')->get(['id', 'name']),
            'traders' => Trader::query()->active()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(StoreInvoiceRequest $request): RedirectResponse
    {
        $invoice = $this->invoiceService->create(
            $request->validated(),
            $request->input('lines'),
            $request->user(),
        );

        return redirect()->route('invoices.show', $invoice)->with('success', 'تم إنشاء الفاتورة بنجاح');
    }

    public function show(Invoice $invoice): InertiaResponse
    {
        $this->authorize('view', $invoice);

        $invoice->load(['lines.weapon.weaponType', 'customer', 'trader', 'creator']);

        return Inertia::render('Invoices/Show', [
            'invoice' => $this->formatInvoiceDetail($invoice),
        ]);
    }

    public function edit(Invoice $invoice): InertiaResponse
    {
        $this->authorize('update', $invoice);

        $invoice->load('lines.weapon');

        return Inertia::render('Invoices/Edit', [
            'invoice' => $this->formatInvoiceDetail($invoice),
            'types' => Invoice::TYPES,
            'customers' => Customer::query()->active()->orderBy('name')->get(['id', 'name']),
            'traders' => Trader::query()->active()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(UpdateInvoiceRequest $request, Invoice $invoice): RedirectResponse
    {
        $this->invoiceService->updateDraft(
            $invoice,
            $request->validated(),
            $request->input('lines'),
        );

        return redirect()->route('invoices.show', $invoice)->with('success', 'تم تحديث الفاتورة بنجاح');
    }

    public function confirm(Invoice $invoice): RedirectResponse
    {
        $this->authorize('confirm', $invoice);

        try {
            $this->invoiceService->confirm($invoice, request()->user());
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['confirm' => $e->getMessage()]);
        }

        return redirect()->route('invoices.show', $invoice)->with('success', 'تم تأكيد الفاتورة بنجاح');
    }

    public function archive(Invoice $invoice): RedirectResponse
    {
        $this->authorize('archive', $invoice);

        try {
            $this->invoiceService->archive($invoice);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['archive' => $e->getMessage()]);
        }

        return redirect()->route('invoices.show', $invoice)->with('success', 'تم أرشفة الفاتورة بنجاح');
    }

    public function print(Invoice $invoice): Response
    {
        $this->authorize('print', $invoice);

        return $this->pdfService->generate($invoice);
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        $this->authorize('delete', $invoice);

        $invoice->lines()->delete();
        $invoice->delete();

        return redirect()->route('invoices.index')->with('success', 'تم حذف الفاتورة بنجاح');
    }

    public function searchCustomers(Request $request): JsonResponse
    {
        $search = $request->string('q')->toString();

        $customers = Customer::query()
            ->search($search ?: null)
            ->active()
            ->limit(10)
            ->get(['id', 'name', 'phone']);

        return response()->json(
            $customers->map(fn (Customer $c) => [
                'id' => $c->id,
                'label' => $c->name.($c->phone ? " — {$c->phone}" : ''),
            ]),
        );
    }

    public function searchTraders(Request $request): JsonResponse
    {
        $search = $request->string('q')->toString();

        $traders = Trader::query()
            ->search($search ?: null)
            ->active()
            ->limit(10)
            ->get(['id', 'name', 'phone']);

        return response()->json(
            $traders->map(fn (Trader $t) => [
                'id' => $t->id,
                'label' => $t->name.($t->phone ? " — {$t->phone}" : ''),
            ]),
        );
    }

    private function formatInvoice(Invoice $invoice): array
    {
        return [
            'id' => $invoice->id,
            'invoice_number' => $invoice->invoice_number,
            'invoice_type' => $invoice->invoice_type,
            'type_label' => $invoice->typeLabel(),
            'invoice_date' => $invoice->invoice_date->format('Y-m-d'),
            'recipient_name' => $invoice->recipient_name,
            'status' => $invoice->status,
            'status_label' => $invoice->statusLabel(),
            'total' => Currency::formatNumber($invoice->total),
            'total_formatted' => Currency::format($invoice->total),
        ];
    }

    private function formatInvoiceDetail(Invoice $invoice): array
    {
        return [
            ...$this->formatInvoice($invoice),
            'customer_id' => $invoice->customer_id,
            'trader_id' => $invoice->trader_id,
            'recipient_phone' => $invoice->recipient_phone,
            'recipient_national_id' => $invoice->recipient_national_id,
            'recipient_address' => $invoice->recipient_address,
            'subtotal' => (float) $invoice->subtotal,
            'tax' => (float) $invoice->tax,
            'total_raw' => (float) $invoice->total,
            'notes' => $invoice->notes,
            'archived_at' => $invoice->archived_at?->format('Y-m-d H:i'),
            'creator' => $invoice->creator?->name,
            'lines' => $invoice->lines->map(fn ($line) => [
                'id' => $line->id,
                'weapon_id' => $line->weapon_id,
                'weapon_serial' => $line->weapon?->serial_number,
                'description' => $line->description,
                'unit_price' => (float) $line->unit_price,
                'quantity' => $line->quantity,
                'line_total' => (float) $line->line_total,
            ]),
        ];
    }
}
