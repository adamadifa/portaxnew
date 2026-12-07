<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreSalesmanRequest extends FormRequest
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
            'kode_salesman' => ['required', 'string', 'max:7', 'unique:salesman,kode_salesman'],
            'nama_salesman' => ['required', 'string', 'max:50'],
            'alamat_salesman' => ['required', 'string', 'max:255'],
            'no_hp_salesman' => ['required', 'string', 'max:13'],
            'kode_kategori_salesman' => ['required', 'string', 'exists:salesman_kategori,kode_kategori_salesman'],
            'kode_cabang' => ['required', 'string', 'exists:cabang,kode_cabang'],
            'status_komisi_salesman' => ['required', 'in:0,1'],
            'status_aktif_salesman' => ['required', 'in:0,1'],
            'kode_sales' => ['nullable', 'string', 'max:20'],
            'nik' => ['nullable', 'string', 'max:9'],
            'marker' => ['nullable', 'image', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kode_salesman.required' => 'Kode salesman wajib diisi.',
            'kode_salesman.max' => 'Kode salesman maksimal 7 karakter.',
            'kode_salesman.unique' => 'Kode salesman sudah terdaftar di sistem.',
            'nama_salesman.required' => 'Nama salesman wajib diisi.',
            'alamat_salesman.required' => 'Alamat salesman wajib diisi.',
            'no_hp_salesman.required' => 'Nomor HP salesman wajib diisi.',
            'kode_kategori_salesman.required' => 'Silahkan pilih kategori salesman.',
            'kode_kategori_salesman.exists' => 'Kategori salesman tidak valid.',
            'kode_cabang.required' => 'Silahkan pilih cabang.',
            'kode_cabang.exists' => 'Cabang yang dipilih tidak valid.',
            'status_komisi_salesman.required' => 'Status komisi wajib dipilih.',
            'status_aktif_salesman.required' => 'Status aktif wajib dipilih.',
            'marker.image' => 'Marker harus berupa file gambar.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->kode_salesman) {
            $this->merge([
                'kode_salesman' => strtoupper($this->kode_salesman),
            ]);
        }
    }
}
