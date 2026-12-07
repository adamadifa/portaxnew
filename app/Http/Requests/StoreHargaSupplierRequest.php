<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreHargaSupplierRequest extends FormRequest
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
            'kode_produk' => ['required', 'string', 'exists:produk,kode_produk', 'unique:harga_supplier,kode_produk'],
            'harga' => ['required', 'integer', 'min:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kode_produk.required' => 'Silahkan pilih produk.',
            'kode_produk.exists' => 'Produk tidak valid.',
            'kode_produk.unique' => 'Harga supplier untuk produk ini sudah terdaftar.',
            'harga.required' => 'Nominal harga supplier wajib diisi.',
            'harga.integer' => 'Harga supplier harus berupa angka.',
            'harga.min' => 'Harga supplier tidak boleh negatif.',
        ];
    }
}
