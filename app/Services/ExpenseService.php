<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class ExpenseService
{
    public function create(array $data, User $user): Expense
    {
        $expense = Expense::create([
            ...$this->attributes($data),
            'created_by' => $user->id,
        ]);

        $this->clearDashboardCache();

        return $expense;
    }

    public function update(Expense $expense, array $data): Expense
    {
        $expense->update($this->attributes($data));

        $this->clearDashboardCache();

        return $expense->fresh();
    }

    public function delete(Expense $expense): void
    {
        $expense->delete();

        $this->clearDashboardCache();
    }

    private function attributes(array $data): array
    {
        return [
            'title' => $data['title'],
            'amount' => $data['amount'],
            'expense_date' => $data['expense_date'],
            'category' => $data['category'],
            'payment_method' => $data['payment_method'] ?? null,
            'notes' => $data['notes'] ?? null,
        ];
    }

    private function clearDashboardCache(): void
    {
        Cache::forget('dashboard.kpis');
        Cache::forget('dashboard.charts');
    }
}
