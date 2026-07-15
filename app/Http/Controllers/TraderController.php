<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTraderRequest;
use App\Http\Requests\UpdateTraderRequest;
use App\Models\Trader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TraderController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Trader::class);

        $search = $request->string('search')->toString();
        [$sort, $direction] = $this->resolveSort(
            $request,
            ['name', 'phone', 'city', 'national_id', 'created_at'],
            'name',
            'asc',
        );

        return Inertia::render('Traders/Index', [
            'traders' => Trader::query()
                ->search($search ?: null)
                ->orderBy($sort, $direction)
                ->paginate(15)
                ->withQueryString()
                ->through(fn (Trader $trader) => $this->formatTrader($trader)),
            'filters' => ['search' => $search, 'sort' => $sort, 'direction' => $direction],
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Trader::class);

        return Inertia::render('Traders/Create');
    }

    public function store(StoreTraderRequest $request): RedirectResponse
    {
        Trader::create($this->contactAttributes($request));

        return redirect()->route('traders.index')->with('success', 'تم إنشاء التاجر بنجاح');
    }

    public function show(Trader $trader): Response
    {
        $this->authorize('view', $trader);

        $invoices = $trader->invoices()
            ->latest()
            ->limit(20)
            ->get()
            ->map(fn ($invoice) => [
                'id' => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
                'type' => $invoice->typeLabel(),
                'status' => $invoice->statusLabel(),
                'total' => number_format($invoice->total, 2),
                'created_at' => $invoice->created_at?->format('Y-m-d'),
            ]);

        return Inertia::render('Traders/Show', [
            'trader' => $this->formatTrader($trader),
            'invoices' => $invoices,
        ]);
    }

    public function edit(Trader $trader): Response
    {
        $this->authorize('update', $trader);

        return Inertia::render('Traders/Edit', [
            'trader' => $this->formatTrader($trader),
        ]);
    }

    public function update(UpdateTraderRequest $request, Trader $trader): RedirectResponse
    {
        $trader->update($this->contactAttributes($request));

        return redirect()->route('traders.index')->with('success', 'تم تحديث التاجر بنجاح');
    }

    public function destroy(Trader $trader): RedirectResponse
    {
        $this->authorize('delete', $trader);

        $trader->delete();

        return redirect()->route('traders.index')->with('success', 'تم حذف التاجر بنجاح');
    }

    private function contactAttributes(StoreTraderRequest|UpdateTraderRequest $request): array
    {
        return [
            'name' => $request->string('name')->toString(),
            'phone' => $request->input('phone'),
            'national_id' => $request->input('national_id'),
            'address' => $request->input('address'),
            'city' => $request->input('city'),
            'email' => $request->input('email'),
            'notes' => $request->input('notes'),
            'is_active' => $request->boolean('is_active', true),
        ];
    }

    private function formatTrader(Trader $trader): array
    {
        return [
            'id' => $trader->id,
            'name' => $trader->name,
            'phone' => $trader->phone,
            'national_id' => $trader->national_id,
            'address' => $trader->address,
            'city' => $trader->city,
            'email' => $trader->email,
            'notes' => $trader->notes,
            'is_active' => $trader->is_active,
        ];
    }
}
