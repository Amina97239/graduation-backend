<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $user = $this->route('user');
        return [
            'username' => ['sometimes', 'string', Rule::unique('users')->ignore($user->id)],
            'email' => ['sometimes', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => 'sometimes|min:8',
            'role' => ['sometimes', Rule::in(['student', 'doctor', 'assistant', 'it'])],
            'national_id' => 'nullable|string',
            'department_id' => 'nullable|exists:departments,id',
            'section' => 'nullable|string',
        ];
    }
}
