<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CustomerController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Customer::class);

        $search = $request->string('search')->toString();
        [$sort, $direction] = $this->resolveSort(
            $request,
            ['name', 'phone', 'city', 'national_id', 'created_at'],
            'name',
            'asc',
        );

        return Inertia::render('Customers/Index', [
            'customers' => Customer::query()
                ->search($search ?: null)
                ->orderBy($sort, $direction)
                ->paginate(15)
                ->withQueryString()
                ->through(fn (Customer $customer) => $this->formatCustomer($customer)),
            'filters' => ['search' => $search, 'sort' => $sort, 'direction' => $direction],
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Customer::class);

        return Inertia::render('Customers/Create');
    }

    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        Customer::create($this->contactAttributes($request));

        return redirect()->route('customers.index')->with('success', 'تم إنشاء العميل بنجاح');
    }

    public function show(Customer $customer): Response
    {
        $this->authorize('view', $customer);

        $invoices = $customer->invoices()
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

        return Inertia::render('Customers/Show', [
            'customer' => $this->formatCustomer($customer),
            'invoices' => $invoices,
        ]);
    }

    public function edit(Customer $customer): Response
    {
        $this->authorize('update', $customer);

        return Inertia::render('Customers/Edit', [
            'customer' => $this->formatCustomer($customer),
        ]);
    }

    public function update(UpdateCustomerRequest $request, Customer $customer): RedirectResponse
    {
        $customer->update($this->contactAttributes($request));

        return redirect()->route('customers.index')->with('success', 'تم تحديث العميل بنجاح');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $this->authorize('delete', $customer);

        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'تم حذف العميل بنجاح');
    }

    private function contactAttributes(StoreCustomerRequest|UpdateCustomerRequest $request): array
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

    private function formatCustomer(Customer $customer): array
    {
        return [
            'id' => $customer->id,
            'name' => $customer->name,
            'phone' => $customer->phone,
            'national_id' => $customer->national_id,
            'address' => $customer->address,
            'city' => $customer->city,
            'email' => $customer->email,
            'notes' => $customer->notes,
            'is_active' => $customer->is_active,
        ];
    }
}
