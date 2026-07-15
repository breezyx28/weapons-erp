<?php

namespace App\Http\Requests;

use App\Models\Invoice;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Invoice::class);
    }

    public function rules(): array
    {
        return [
            'invoice_type' => ['required', Rule::in(array_keys(Invoice::TYPES))],
            'invoice_date' => ['required', 'date', 'before_or_equal:today'],
            'customer_id' => ['required_if:invoice_type,sale', 'nullable', 'exists:customers,id'],
            'trader_id' => ['required_if:invoice_type,receiving', 'nullable', 'exists:traders,id'],
            'tax' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'pdf_template' => ['nullable', Rule::in(array_keys(Invoice::PDF_TEMPLATES))],
            'payment_method' => ['nullable', Rule::in(array_keys(Invoice::PAYMENT_METHODS))],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.weapon_id' => ['required', 'exists:weapons,id'],
            'lines.*.unit_price' => ['required', 'numeric', 'min:0'],
            'lines.*.quantity' => ['nullable', 'integer', 'min:1'],
            'lines.*.description' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'invoice_type.required' => 'نوع الفاتورة مطلوب',
            'invoice_date.required' => 'تاريخ الفاتورة مطلوب',
            'customer_id.required_if' => 'العميل مطلوب لفاتورة البيع',
            'trader_id.required_if' => 'التاجر مطلوب لفاتورة الاستلام',
            'lines.required' => 'يجب إضافة سلاح واحد على الأقل',
            'lines.min' => 'يجب إضافة سلاح واحد على الأقل',
        ];
    }
}
