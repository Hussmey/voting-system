<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateUserRequest extends FormRequest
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
            "name" => ["required"],
            "email" => ["required", "email", "unique:users,email"],
            "password" => ["required", "min:6"],
            "roles" => ["required", "array"]
        ];
    }

    public function messages(): array
    {
        return [
            "name.required" => "حقل الاسم اجباري",

            "email.required" => "حقل البريد الاكتروني اجباري",
            "email.email" => "حقل البريد الاكتروني اجباري",
            "email.unique" => "حقل التالت اجباري",

            "password.required" => "حقل الرمز السري اجباري",
            "password.min" => " الرمز السري لابد ان يكتكون اكتر من 6 خانات",

            "roles.required" => "حقل الدور اجباري",
            "roles.array" => "حقل الدور اجباري",

        ];
    }

    public function attributes(): array
    {
        return [
            "name" => " الاسم ",

            "email" => " البريد الاكتروني",

            "password" => " الرمز السري",

            "roles" => " الدور",
        ];
    }
}
