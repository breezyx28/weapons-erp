<?php

namespace App\Observers;

use App\Models\Expense;
use App\Services\ActivityLogService;
use Illuminate\Database\Eloquent\Model;

class ExpenseObserver
{
    public function created(Expense $expense): void
    {
        $this->log('created', $expense, null, $expense->getAttributes());
    }

    public function updated(Expense $expense): void
    {
        $this->log('updated', $expense, $expense->getOriginal(), $expense->getAttributes());
    }

    public function deleted(Expense $expense): void
    {
        $this->log('deleted', $expense, $expense->getAttributes(), null);
    }

    private function log(string $action, Model $subject, ?array $old, ?array $new): void
    {
        ActivityLogService::log($action, $subject, $old, $new);
    }
}
