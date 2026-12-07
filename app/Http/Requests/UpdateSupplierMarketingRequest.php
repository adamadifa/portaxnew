<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSupplierMarketingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_supplier' => ['required', 'string', 'max:100'],
            'contact_person' => ['nullable', 'string', 'max:100'],
            'no_hp_supplier' => ['nullable', 'string', 'max:100'],
            'alamat_supplier' => ['nullable', 'string', 'max:255'],
            'email_supplier' => ['nullable', 'email', 'max:255'],
            'no_rekening_supplier' => ['nullable', 'string', 'max:30'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_supplier.required' => 'Nama supplier wajib diisi.',
            'email_supplier.email' => 'Format email supplier tidak valid.',
        ];
    }
}
