<?php

namespace App\Http\Requests;

use App\Models\Weapon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateWeaponRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('weapon'));
    }

    public function rules(): array
    {
        /** @var Weapon $weapon */
        $weapon = $this->route('weapon');

        return [
            'serial_number' => ['required', 'string', 'max:100', Rule::unique('weapons', 'serial_number')->ignore($weapon->id)],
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
