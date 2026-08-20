<?php

namespace App\Http\Requests;

use App\Models\Expense;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('expense'));
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'expense_date' => ['required', 'date'],
            'category' => ['required', 'string', Rule::in(array_keys(Expense::CATEGORIES))],
            'payment_method' => ['nullable', 'string', Rule::in(array_keys(Expense::PAYMENT_METHODS))],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'عنوان المنصرف مطلوب',
            'amount.required' => 'المبلغ مطلوب',
            'amount.gt' => 'المبلغ يجب أن يكون أكبر من صفر',
            'expense_date.required' => 'تاريخ المنصرف مطلوب',
            'category.required' => 'التصنيف مطلوب',
            'category.in' => 'التصنيف غير صالح',
            'payment_method.in' => 'طريقة الدفع غير صالحة',
        ];
    }
}
