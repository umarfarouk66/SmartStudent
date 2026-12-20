<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StudentRegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => is_string($this->name) ? trim($this->name) : $this->name,
            'email' => is_string($this->email) ? strtolower(trim($this->email)) : $this->email,
            'phone' => is_string($this->phone) ? trim($this->phone) : $this->phone,
            'matric_number' => is_string($this->matric_number) ? strtoupper(trim($this->matric_number)) : $this->matric_number,
        ]);
    }

    public function rules(): array
    {
        return [
            'role' => ['prohibited'],
            'role_id' => ['prohibited'],
            'status' => ['prohibited'],
            'is_active' => ['prohibited'],
            'name' => ['required', 'string', 'min:3', 'max:150'],
            'matric_number' => ['required', 'string', 'min:4', 'max:50', 'unique:students,matric_number'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'min:7', 'max:30'],
            'faculty_id' => [
                'required',
                'integer',
                Rule::exists('faculties', 'id')->where('is_active', true),
            ],
            'department_id' => [
                'required',
                'integer',
                Rule::exists('departments', 'id')
                    ->where('faculty_id', $this->input('faculty_id'))
                    ->where('is_active', true),
            ],
            'programme_id' => [
                'required',
                'integer',
                Rule::exists('programmes', 'id')
                    ->where('department_id', $this->input('department_id'))
                    ->where('is_active', true),
            ],
            'level_id' => ['required', 'integer', 'exists:levels,id'],
            'admission_session_id' => [
                'required',
                'integer',
                Rule::exists('academic_sessions', 'id')->where('is_active', true),
            ],
            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }

    public function messages(): array
    {
        return [
            'role.prohibited' => 'Public registration is restricted to student accounts only.',
            'role_id.prohibited' => 'Public registration is restricted to student accounts only.',
            'matric_number.unique' => 'This matriculation number is already registered.',
            'email.unique' => 'An account with this email address already exists.',
            'department_id.exists' => 'The selected department does not belong to the chosen faculty.',
            'programme_id.exists' => 'The selected programme does not belong to the chosen department.',
        ];
    }
}
