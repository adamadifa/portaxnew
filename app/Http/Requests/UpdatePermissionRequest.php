<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePermissionRequest extends FormRequest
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
        $permission = $this->route('permission');
        $permissionId = is_object($permission) ? $permission->id : $permission;

        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
                Rule::unique('permissions', 'name')->ignore($permissionId),
            ],
            'id_permission_group' => ['required', 'exists:permission_groups,id'],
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
            'name.required' => 'Nama permission wajib diisi.',
            'name.min' => 'Nama permission minimal 2 karakter.',
            'name.max' => 'Nama permission maksimal 100 karakter.',
            'name.unique' => 'Nama permission sudah terdaftar.',
            'id_permission_group.required' => 'Kelompok / grup hak akses wajib dipilih.',
            'id_permission_group.exists' => 'Kelompok hak akses tidak valid.',
        ];
    }
}
