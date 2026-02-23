<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class CreateSubjectRequest extends FormRequest {
    public function authorize() { return true; }
    public function rules() {
        return [
            'name' => 'required|string',
            'department_id' => 'required|exists:departments,id',
            'doctor_id' => 'required|exists:users,id,role,doctor',
            'assistant_id' => 'required|exists:users,id,role,assistant',
        ];
    }
}
