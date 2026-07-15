<?php

namespace App\Http\Requests;

use App\Models\WeaponCertificate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreWeaponCertificateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', WeaponCertificate::class);
    }

    public function rules(): array
    {
        return [
            'weapon_id' => ['required', 'exists:weapons,id'],
            'certificate_number' => ['required', 'string', 'max:100', 'unique:weapon_certificates,certificate_number'],
            'issued_at' => ['required', 'date'],
            'expires_at' => ['required', 'date', 'after:issued_at'],
            'status' => ['nullable', Rule::in(array_keys(WeaponCertificate::STATUSES))],
            'issuing_authority' => ['nullable', 'string', 'max:255'],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'weapon_id.required' => 'السلاح مطلوب',
            'certificate_number.required' => 'رقم التصديق مطلوب',
            'certificate_number.unique' => 'رقم التصديق مسجل مسبقاً',
            'expires_at.after' => 'تاريخ الانتهاء يجب أن يكون بعد تاريخ البداية',
        ];
    }
}
