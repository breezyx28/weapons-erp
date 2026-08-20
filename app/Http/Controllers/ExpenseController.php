<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExpenseRequest;
use App\Http\Requests\UpdateExpenseRequest;
use App\Models\Expense;
use App\Services\ExpenseService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ExpenseController extends Controller
{
    public function __construct(private ExpenseService $expenseService) {}

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Expense::class);

        $search = $request->string('search')->toString();
        $category = $request->string('category')->toString();
        $dateFrom = $request->string('date_from')->toString();
        $dateTo = $request->string('date_to')->toString();
        [$sort, $direction] = $this->resolveSort(
            $request,
            ['expense_date', 'title', 'category', 'amount', 'created_at'],
            'expense_date',
            'desc',
        );

        $query = Expense::query()
            ->with('creator')
            ->search($search ?: null)
            ->categoryFilter($category ?: null)
            ->when($dateFrom, fn ($q) => $q->whereDate('expense_date', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('expense_date', '<=', $dateTo))
            ->orderBy($sort, $direction);

        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();

        $monthTotal = (float) Expense::query()
            ->whereBetween('expense_date', [$monthStart, $monthEnd])
            ->sum('amount');

        $monthCount = Expense::query()
            ->whereBetween('expense_date', [$monthStart, $monthEnd])
            ->count();

        $topCategory = Expense::query()
            ->whereBetween('expense_date', [$monthStart, $monthEnd])
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->first();

        return Inertia::render('Expenses/Index', [
            'expenses' => $query
                ->paginate(15)
                ->withQueryString()
                ->through(fn (Expense $expense) => $this->formatExpense($expense)),
            'filters' => [
                'search' => $search,
                'category' => $category,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
                'sort' => $sort,
                'direction' => $direction,
            ],
            'categories' => Expense::CATEGORIES,
            'paymentMethods' => Expense::PAYMENT_METHODS,
            'summary' => [
                ['label' => 'منصرفات الشهر', 'value' => $monthTotal, 'format' => 'currency'],
                ['label' => 'عدد السجلات هذا الشهر', 'value' => $monthCount],
                [
                    'label' => 'أعلى تصنيف هذا الشهر',
                    'value' => $topCategory
                        ? (Expense::CATEGORIES[$topCategory->category] ?? $topCategory->category)
                        : '—',
                ],
            ],
            'chartData' => [
                'expensesTrend' => $this->expensesTrend(),
                'expensesByCategory' => $this->expensesByCategory($monthStart, $monthEnd),
            ],
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Expense::class);

        return Inertia::render('Expenses/Create', [
            'categories' => Expense::CATEGORIES,
            'paymentMethods' => Expense::PAYMENT_METHODS,
        ]);
    }

    public function store(StoreExpenseRequest $request): RedirectResponse
    {
        $this->expenseService->create($request->validated(), $request->user());

        return redirect()->route('expenses.index')->with('success', 'تم إضافة المنصرف بنجاح');
    }

    public function edit(Expense $expense): Response
    {
        $this->authorize('update', $expense);

        return Inertia::render('Expenses/Edit', [
            'expense' => $this->formatExpense($expense),
            'categories' => Expense::CATEGORIES,
            'paymentMethods' => Expense::PAYMENT_METHODS,
        ]);
    }

    public function update(UpdateExpenseRequest $request, Expense $expense): RedirectResponse
    {
        $this->expenseService->update($expense, $request->validated());

        return redirect()->route('expenses.index')->with('success', 'تم تحديث المنصرف بنجاح');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        $this->authorize('delete', $expense);

        $this->expenseService->delete($expense);

        return redirect()->route('expenses.index')->with('success', 'تم حذف المنصرف بنجاح');
    }

    private function formatExpense(Expense $expense): array
    {
        return [
            'id' => $expense->id,
            'title' => $expense->title,
            'amount' => (float) $expense->amount,
            'expense_date' => $expense->expense_date?->format('Y-m-d'),
            'category' => $expense->category,
            'category_label' => $expense->categoryLabel(),
            'payment_method' => $expense->payment_method,
            'payment_method_label' => $expense->paymentMethodLabel(),
            'notes' => $expense->notes,
            'created_by_name' => $expense->creator?->name,
        ];
    }

    private function expensesTrend(): array
    {
        $start = now()->subMonths(5)->startOfMonth();
        $end = now()->endOfMonth();

        $totals = Expense::query()
            ->whereBetween('expense_date', [$start, $end])
            ->get(['expense_date', 'amount'])
            ->groupBy(fn (Expense $expense) => $expense->expense_date->format('Y-m'))
            ->map(fn ($group) => (float) $group->sum('amount'));

        $result = [];
        for ($date = $start->copy(); $date->lte($end); $date->addMonth()) {
            $key = $date->format('Y-m');
            $result[] = [
                'date' => $key.'-01',
                'expenses' => (float) ($totals[$key] ?? 0),
            ];
        }

        return $result;
    }

    private function expensesByCategory($monthStart, $monthEnd): array
    {
        $totals = Expense::query()
            ->whereBetween('expense_date', [$monthStart, $monthEnd])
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
}
