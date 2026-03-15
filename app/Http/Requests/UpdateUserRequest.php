<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "name" => ["required"],
            "email" => ["required", "email", "unique:users,email," . $this->user->id],
            "password" => ["nullable", "min:6"],
            "roles" => ["nullable", "array"],
            "roles.*" => ["exists:roles,name"]
        ];
    }

    public function messages(): array
    {
        return [
            "name.required" => "حقل الاسم اجباري",
            "email.required" => "حقل البريد الاكتروني اجباري",
            "email.email" => "حقل البريد الاكتروني اجباري",
            "email.unique" => "البريد الالكتروني مستخدم من قبل",
            "password.nullable" => "حقل الرمز السري ليس اجباري",
            "password.min" => "الرمز السري لابد ان يكون اكثر من 6 خانات",
            "roles.array" => "حقل الدور يجب أن يكون مصفوفة",
            "roles.*.exists" => "الدور المختار غير موجود"
        ];
    }

    public function attributes(): array
    {
        return [
            "name" => "الاسم",
            "email" => "البريد الاكتروني",
            "password" => "الرمز السري",
            "roles" => "الدور",
        ];
    }
}
