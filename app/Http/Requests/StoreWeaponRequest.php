<?php

namespace App\Http\Requests;

use App\Models\Weapon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreWeaponRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Weapon::class);
    }

    public function rules(): array
    {
        return [
            'serial_number' => ['required', 'string', 'max:100', 'unique:weapons,serial_number'],
            'weapon_type_id' => ['required', 'exists:weapon_types,id'],
            'make' => ['nullable', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'caliber' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(array_keys(Weapon::STATUSES))],
            'purchase_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'serial_number.required' => 'رقم السلاح مطلوب',
            'serial_number.unique' => 'رقم السلاح مسجل مسبقاً',
            'weapon_type_id.required' => 'نوع السلاح مطلوب',
            'status.required' => 'حالة السلاح مطلوبة',
        ];
    }
}
