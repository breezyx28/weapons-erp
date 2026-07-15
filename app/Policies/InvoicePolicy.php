<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Invoice $invoice): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Invoice $invoice): bool
    {
        return $invoice->isEditable();
    }

    public function confirm(User $user, Invoice $invoice): bool
    {
        return $invoice->status === 'draft';
    }

    public function archive(User $user, Invoice $invoice): bool
    {
        return $user->isAdmin() && $invoice->status === 'confirmed';
    }

    public function print(User $user, Invoice $invoice): bool
    {
        return in_array($invoice->status, ['confirmed', 'archived'], true);
    }

    public function delete(User $user, Invoice $invoice): bool
    {
        return $user->isAdmin() && $invoice->status === 'draft';
    }
}
