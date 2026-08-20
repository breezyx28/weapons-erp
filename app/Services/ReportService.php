<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Weapon;
use App\Models\WeaponCertificate;
use App\Models\WeaponMovement;
use App\Models\WeaponType;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ReportService
{
    private const MOVEMENT_TYPES = [
        'sale' => 'بيع',
        'receiving' => 'استلام',
        'registered' => 'تسجيل',
        'status_change' => 'تغيير حالة',
    ];

    public function dashboardStats(): array
    {
        return Cache::remember('dashboard.kpis', 300, function () {
            $startOfMonth = now()->startOfMonth();
            $endOfMonth = now()->endOfMonth();

            $revenue = (float) Invoice::query()
                ->where('invoice_type', 'sale')
                ->whereIn('status', ['confirmed', 'archived'])
                ->whereBetween('invoice_date', [$startOfMonth, $endOfMonth])
                ->sum('total');

            $expenses = (float) Expense::query()
                ->whereBetween('expense_date', [$startOfMonth, $endOfMonth])
                ->sum('amount');

            return [
                'total_weapons' => Weapon::count(),
                'in_stock' => Weapon::where('status', 'in_stock')->count(),
                'sold' => Weapon::where('status', 'sold')->count(),
                'invoices_this_month' => Invoice::query()
                    ->whereIn('status', ['confirmed', 'archived'])
                    ->whereBetween('invoice_date', [$startOfMonth, $endOfMonth])
                    ->count(),
                'revenue_this_month' => $revenue,
                'expenses_this_month' => $expenses,
                'net_this_month' => $revenue - $expenses,
                'expiring_certificates' => WeaponCertificate::query()->expiringSoon(30)->count(),
                'movements_today' => WeaponMovement::query()->whereDate('created_at', today())->count(),
            ];
        });
    }

    public function dashboardCharts(): array
    {
        return Cache::remember('dashboard.charts', 300, function () {
            return [
                'salesTrend' => $this->salesTrend(),
                'expensesTrend' => $this->expensesTrend(),
                'expensesByCategory' => $this->expensesByCategory(),
                'weaponsByStatus' => $this->weaponsByStatus(),
                'invoicesByType' => $this->invoicesByType(),
                'recentMovements' => $this->recentMovements(),
                'expiringSoon' => $this->expiringSoon(),
            ];
        });
    }

    public function weapons(Request $request): array
    {
        [$sort, $direction] = $this->resolveSort(
            $request,
            ['serial_number', 'make', 'model', 'status', 'created_at'],
            'serial_number',
            'asc',
        );

        $query = Weapon::query()
            ->with('weaponType')
            ->search($request->string('search')->toString() ?: null)
            ->when($request->filled('status') && $request->status !== 'all', fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('weapon_type_id'), fn ($q) => $q->where('weapon_type_id', $request->weapon_type_id))
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('created_at', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('created_at', '<=', $request->date_to))
            ->orderBy($sort, $direction);

        return [
            'rows' => $this->paginate($query, $request, fn (Weapon $weapon) => [
                'serial_number' => $weapon->serial_number,
                'weapon_type' => $weapon->weaponType?->name,
                'make' => $weapon->make,
                'model' => $weapon->model,
                'status' => $weapon->statusLabel(),
                'created_at' => $weapon->created_at?->format('Y-m-d'),
            ]),
            'weaponTypes' => WeaponType::query()->orderBy('name')->get(['id', 'name']),
            'statuses' => Weapon::STATUSES,
        ];
    }

    public function sales(Request $request): array
    {
        [$sort, $direction] = $this->resolveSort(
            $request,
            ['invoice_number', 'invoice_date', 'recipient_name', 'total', 'status'],
            'invoice_date',
        );

        $query = Invoice::query()
            ->withCount('lines')
            ->where('invoice_type', 'sale')
            ->search($request->string('search')->toString() ?: null)
            ->when($request->filled('status') && $request->status !== 'all', fn ($q) => $q->where('status', $request->status))
            ->when(! $request->filled('status'), fn ($q) => $q->whereIn('status', ['confirmed', 'archived']))
            ->when($request->filled('customer_id'), fn ($q) => $q->where('customer_id', $request->customer_id))
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('invoice_date', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('invoice_date', '<=', $request->date_to))
            ->orderBy($sort, $direction);

        $summaryQuery = clone $query;

        return [
            'rows' => $this->paginate($query, $request, fn (Invoice $inv) => [
                'invoice_number' => $inv->invoice_number,
                'invoice_date' => $inv->invoice_date->format('Y-m-d'),
                'recipient_name' => $inv->recipient_name,
                'lines_count' => $inv->lines_count,
                'total' => number_format($inv->total, 2),
                'status' => $inv->statusLabel(),
            ]),
            'summary' => [
                'count' => (clone $summaryQuery)->count(),
                'revenue' => number_format((clone $summaryQuery)->sum('total'), 2),
            ],
        ];
    }

    public function expenses(Request $request): array
    {
        [$sort, $direction] = $this->resolveSort(
            $request,
            ['expense_date', 'title', 'category', 'amount'],
            'expense_date',
        );

        $query = Expense::query()
            ->with('creator')
            ->search($request->string('search')->toString() ?: null)
            ->categoryFilter($request->string('category')->toString() ?: null)
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('expense_date', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('expense_date', '<=', $request->date_to))
            ->orderBy($sort, $direction);

        $summaryQuery = clone $query;

        return [
            'rows' => $this->paginate($query, $request, fn (Expense $expense) => [
                'expense_date' => $expense->expense_date->format('Y-m-d'),
                'title' => $expense->title,
                'category' => $expense->categoryLabel(),
                'payment_method' => $expense->paymentMethodLabel() ?? '—',
                'amount' => number_format((float) $expense->amount, 2),
                'created_by' => $expense->creator?->name ?? '—',
            ]),
            'summary' => [
                'count' => (clone $summaryQuery)->count(),
                'total' => number_format((float) (clone $summaryQuery)->sum('amount'), 2),
            ],
            'categories' => Expense::CATEGORIES,
        ];
    }

    public function certificates(Request $request): array
    {
        [$sort, $direction] = $this->resolveSort(
            $request,
            ['certificate_number', 'issued_at', 'expires_at', 'status'],
            'expires_at',
            'asc',
        );

        $query = WeaponCertificate::query()
            ->with('weapon')
            ->search($request->string('search')->toString() ?: null)
            ->when($request->filled('status') && $request->status !== 'all', fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('expires_at', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('expires_at', '<=', $request->date_to))
            ->orderBy($sort, $direction);

        return [
            'rows' => $this->paginate($query, $request, fn (WeaponCertificate $cert) => [
                'certificate_number' => $cert->certificate_number,
                'weapon_serial' => $cert->weapon?->serial_number,
                'issued_at' => $cert->issued_at->format('Y-m-d'),
                'expires_at' => $cert->expires_at->format('Y-m-d'),
                'status' => $cert->statusLabel(),
            ]),
            'statuses' => WeaponCertificate::STATUSES,
        ];
    }

    public function dailyMovements(Request $request): array
    {
        $date = $request->input('date', today()->format('Y-m-d'));
        [$sort, $direction] = $this->resolveSort(
            $request,
            ['created_at', 'movement_type', 'from_status', 'to_status'],
            'created_at',
        );

        $search = $request->string('search')->toString();

        $query = WeaponMovement::query()
            ->with(['weapon', 'performer'])
            ->whereDate('created_at', $date)
            ->when($search, function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->whereHas('weapon', fn ($wq) => $wq->where('serial_number', 'like', "%{$search}%"))
                        ->orWhereHas('performer', fn ($pq) => $pq
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%"))
                        ->orWhere('notes', 'like', "%{$search}%")
                        ->orWhere('movement_type', 'like', "%{$search}%");
                });
            })
            ->orderBy($sort, $direction);

        return [
            'rows' => $this->paginate($query, $request, fn ($movement) => [
                'time' => $movement->created_at?->format('H:i'),
                'weapon_serial' => $movement->weapon?->serial_number,
                'movement_type' => $movement->movement_type,
                'from_status' => $movement->from_status,
                'to_status' => $movement->to_status,
                'performer' => $movement->performer?->name,
                'notes' => $movement->notes,
            ]),
            'date' => $date,
        ];
    }

    private function salesTrend(): array
    {
        $start = now()->subDays(89)->startOfDay();
        $end = now()->endOfDay();

        $totals = Invoice::query()
            ->where('invoice_type', 'sale')
            ->whereIn('status', ['confirmed', 'archived'])
            ->whereBetween('invoice_date', [$start, $end])
            ->selectRaw('DATE(invoice_date) as date, SUM(total) as sales')
            ->groupBy('date')
            ->pluck('sales', 'date');

        $result = [];
        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            $key = $date->format('Y-m-d');
            $result[] = [
                'date' => $key,
                'sales' => (float) ($totals[$key] ?? 0),
            ];
        }

        return $result;
    }

    private function expensesTrend(): array
    {
        $start = now()->subDays(89)->startOfDay();
        $end = now()->endOfDay();

        $totals = Expense::query()
            ->whereBetween('expense_date', [$start, $end])
            ->selectRaw('DATE(expense_date) as date, SUM(amount) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        $result = [];
        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            $key = $date->format('Y-m-d');
            $result[] = [
                'date' => $key,
                'expenses' => (float) ($totals[$key] ?? 0),
            ];
        }

        return $result;
    }

    private function expensesByCategory(): array
    {
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();

        $totals = Expense::query()
            ->whereBetween('expense_date', [$startOfMonth, $endOfMonth])
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        return collect(Expense::CATEGORIES)
            ->map(fn (string $label, string $category) => [
                'category' => $category,
                'label' => $label,
                'total' => (float) ($totals[$category] ?? 0),
            ])
            ->filter(fn (array $item) => $item['total'] > 0)
            ->values()
            ->all();
    }

    private function weaponsByStatus(): array
    {
        $counts = Weapon::query()
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        return collect(Weapon::STATUSES)
            ->map(fn (string $label, string $status) => [
                'status' => $status,
                'label' => $label,
                'count' => (int) ($counts[$status] ?? 0),
            ])
            ->values()
            ->all();
    }

    private function invoicesByType(): array
    {
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();

        $counts = Invoice::query()
            ->whereIn('status', ['confirmed', 'archived'])
            ->whereBetween('invoice_date', [$startOfMonth, $endOfMonth])
            ->selectRaw('invoice_type, COUNT(*) as count')
            ->groupBy('invoice_type')
            ->pluck('count', 'invoice_type');

        return collect(Invoice::TYPES)
            ->map(fn (string $label, string $type) => [
                'type' => $type,
                'label' => $label,
                'count' => (int) ($counts[$type] ?? 0),
            ])
            ->values()
            ->all();
    }

    private function recentMovements(): array
    {
        return WeaponMovement::query()
            ->with(['weapon', 'performer'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get()
            ->map(fn (WeaponMovement $movement) => [
                'time' => $movement->created_at?->format('Y-m-d H:i'),
                'weapon_serial' => $movement->weapon?->serial_number,
                'movement_type' => self::MOVEMENT_TYPES[$movement->movement_type] ?? $movement->movement_type,
                'from_status' => $movement->from_status
                    ? (Weapon::STATUSES[$movement->from_status] ?? $movement->from_status)
                    : null,
                'to_status' => $movement->to_status
                    ? (Weapon::STATUSES[$movement->to_status] ?? $movement->to_status)
                    : null,
                'performer' => $movement->performer?->name,
                'notes' => $movement->notes,
            ])
            ->all();
    }

    private function expiringSoon(): array
    {
        $today = now()->startOfDay();

        return WeaponCertificate::query()
            ->expiringSoon(30)
            ->with('weapon')
            ->orderBy('expires_at')
            ->limit(5)
            ->get()
            ->map(fn (WeaponCertificate $cert) => [
                'certificate_number' => $cert->certificate_number,
                'weapon_serial' => $cert->weapon?->serial_number,
                'expires_at' => $cert->expires_at->format('Y-m-d'),
                'status' => $cert->statusLabel(),
                'days_remaining' => (int) $today->diffInDays($cert->expires_at->startOfDay()),
            ])
            ->all();
    }

    private function paginate($query, Request $request, ?callable $mapper = null): LengthAwarePaginator
    {
        $paginator = $query->paginate(50)->withQueryString();

        if ($mapper) {
            return $paginator->through($mapper);
        }

        return $paginator;
    }

    private function resolveSort(
        Request $request,
        array $sortable,
        string $default = 'created_at',
        string $defaultDirection = 'desc',
    ): array {
        $sort = $request->string('sort')->toString();
        $direction = $request->string('direction')->toString();

        if (! in_array($sort, $sortable, true)) {
            $sort = $default;
        }

        if (! in_array($direction, ['asc', 'desc'], true)) {
            $direction = $defaultDirection;
        }

        return [$sort, $direction];
    }
}
