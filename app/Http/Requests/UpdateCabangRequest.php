<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCabangRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_cabang' => ['required', 'string', 'max:50'],
            'alamat_cabang' => ['required', 'string', 'max:255'],
            'telepon_cabang' => ['required', 'string', 'max:13'],
            'lokasi_cabang' => ['required', 'string', 'max:255'],
            'radius_cabang' => ['required', 'numeric', 'min:1'],
            'kode_regional' => ['required', 'string', 'exists:regional,kode_regional'],
            'kode_pt' => ['required', 'string', 'size:3'],
            'nama_pt' => ['required', 'string', 'max:255'],
            'domain' => ['nullable', 'string', 'max:255'],
            'urutan' => ['required', 'integer', 'min:1'],
            'color_marker' => ['nullable', 'string', 'max:20'],
        ];
    }

    /**
     * Custom validation error messages in Indonesian.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_cabang.required' => 'Nama cabang wajib diisi.',
            'alamat_cabang.required' => 'Alamat cabang wajib diisi.',
            'telepon_cabang.required' => 'Nomor telepon cabang wajib diisi.',
            'lokasi_cabang.required' => 'Titik lokasi koordinat cabang wajib diisi.',
            'radius_cabang.required' => 'Radius cabang wajib diisi.',
            'kode_regional.required' => 'Silahkan pilih regional cabang.',
            'kode_regional.exists' => 'Regional yang dipilih tidak valid.',
            'kode_pt.required' => 'Kode PT wajib diisi.',
            'kode_pt.size' => 'Kode PT harus 3 karakter.',
            'nama_pt.required' => 'Nama PT wajib diisi.',
            'urutan.required' => 'Urutan wajib diisi.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->kode_pt) {
            $this->merge([
                'kode_pt' => strtoupper($this->kode_pt),
            ]);
        }
    }
}
