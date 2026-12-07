<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreHargaRequest extends FormRequest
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
            'kode_harga' => ['required', 'string', 'max:7', 'unique:produk_harga,kode_harga'],
            'kode_produk' => ['required', 'string', 'exists:produk,kode_produk'],
            'harga_dus' => ['required', 'integer', 'min:0'],
            'harga_pack' => ['required', 'integer', 'min:0'],
            'harga_pcs' => ['required', 'integer', 'min:0'],
            'harga_retur_dus' => ['required', 'integer', 'min:0'],
            'harga_retur_pack' => ['required', 'integer', 'min:0'],
            'harga_retur_pcs' => ['required', 'integer', 'min:0'],
            'status_aktif_harga' => ['required', 'in:0,1'],
            'status_ppn' => ['nullable', 'in:EX,IN'],
            'status_promo' => ['required', 'in:0,1'],
            'kode_kategori_salesman' => ['required', 'string', 'exists:salesman_kategori,kode_kategori_salesman'],
            'kode_cabang' => ['required', 'string', 'exists:cabang,kode_cabang'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kode_harga.required' => 'Kode harga wajib diisi.',
            'kode_harga.max' => 'Kode harga maksimal 7 karakter.',
            'kode_harga.unique' => 'Kode harga sudah terdaftar di sistem.',
            'kode_produk.required' => 'Silahkan pilih produk.',
            'kode_produk.exists' => 'Produk tidak valid.',
            'harga_dus.required' => 'Harga dus wajib diisi.',
            'harga_pack.required' => 'Harga pack wajib diisi.',
            'harga_pcs.required' => 'Harga pcs wajib diisi.',
            'harga_retur_dus.required' => 'Harga retur dus wajib diisi.',
            'harga_retur_pack.required' => 'Harga retur pack wajib diisi.',
            'harga_retur_pcs.required' => 'Harga retur pcs wajib diisi.',
            'status_aktif_harga.required' => 'Status aktif wajib dipilih.',
            'status_promo.required' => 'Status promo wajib dipilih.',
            'kode_kategori_salesman.required' => 'Silahkan pilih kategori salesman.',
            'kode_cabang.required' => 'Silahkan pilih cabang.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->kode_harga) {
            $this->merge([
                'kode_harga' => strtoupper($this->kode_harga),
            ]);
        }
    }
}
