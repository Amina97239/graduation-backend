<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'username' => 'required|string|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role' => ['required', Rule::in(['student', 'doctor', 'assistant', 'it'])],
            'national_id' => 'nullable|string',
            'department_id' => 'nullable|exists:departments,id',
            'section' => 'nullable|string',
        ];
    }
}
