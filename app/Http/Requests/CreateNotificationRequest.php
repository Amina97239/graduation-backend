<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class CreateNotificationRequest extends FormRequest {
    public function authorize() { return true; }
    public function rules() {
        return [
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:users,id,role,student',
            'title' => 'required|string',
            'body' => 'required|string',
            'deep_link' => 'nullable|string',
        ];
    }
}
