<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RoleRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required'],
            'permissions' => ['required', 'array']
        ];
    }

    public function messages(): array
    {
        return [
            "name.required" => "الحقل اجباري اسم الدور",
            "permissions.required" => " الحقل اجباري الصلاحيات",
            "permissions.array" => " الحقل اجباري الصلاحيات"
        ];
    }
    
    public function attributes(): array
    {
        return [
            'name' => 'اسم الدور',
            'permissions' => 'صلاحية الدور ',
        ];
    }
}
