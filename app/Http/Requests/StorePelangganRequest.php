<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePelangganRequest extends FormRequest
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
            'kode_pelanggan' => ['required', 'string', 'max:13', 'unique:pelanggan,kode_pelanggan'],
            'tanggal_register' => ['required', 'date'],
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'nik' => ['nullable', 'string', 'max:255'],
            'no_hp_pelanggan' => ['required', 'string', 'max:255'],
            'alamat_pelanggan' => ['nullable', 'string', 'max:255'],
            'alamat_toko' => ['nullable', 'string', 'max:255'],
            'kode_cabang' => ['required', 'string', 'exists:cabang,kode_cabang'],
            'kode_salesman' => ['required', 'string', 'exists:salesman,kode_salesman'],
            'kode_wilayah' => ['nullable', 'string', 'exists:wilayah,kode_wilayah'],
            'limit_pelanggan' => ['nullable', 'integer', 'min:0'],
            'ljt' => ['nullable', 'integer', 'min:0'],
            'status_aktif_pelanggan' => ['required', 'in:0,1'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kode_pelanggan.required' => 'Kode pelanggan wajib diisi.',
            'kode_pelanggan.max' => 'Kode pelanggan maksimal 13 karakter.',
            'kode_pelanggan.unique' => 'Kode pelanggan sudah terdaftar di sistem.',
            'tanggal_register.required' => 'Tanggal register wajib diisi.',
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
            'no_hp_pelanggan.required' => 'Nomor HP pelanggan wajib diisi.',
            'kode_cabang.required' => 'Silahkan pilih cabang.',
            'kode_salesman.required' => 'Silahkan pilih salesman.',
            'status_aktif_pelanggan.required' => 'Status aktif wajib dipilih.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->kode_pelanggan) {
            $this->merge([
                'kode_pelanggan' => strtoupper($this->kode_pelanggan),
            ]);
        }
    }
}
