<?php

namespace App\Http\Requests;

use App\Models\Trader;
use Illuminate\Foundation\Http\FormRequest;

class StoreTraderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Trader::class);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'national_id' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'notes' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم التاجر مطلوب',
            'email.email' => 'البريد الإلكتروني غير صالح',
        ];
    }
}
