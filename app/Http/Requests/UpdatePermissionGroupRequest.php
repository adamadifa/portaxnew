<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePermissionGroupRequest extends FormRequest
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
        $group = $this->route('permission_group');
        $groupId = is_object($group) ? $group->id : $group;

        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
                Rule::unique('permission_groups', 'name')->ignore($groupId),
            ],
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
            'name.required' => 'Nama grup hak akses wajib diisi.',
            'name.min' => 'Nama grup hak akses minimal 2 karakter.',
            'name.max' => 'Nama grup hak akses maksimal 100 karakter.',
            'name.unique' => 'Nama grup hak akses sudah terdaftar.',
        ];
    }
}
