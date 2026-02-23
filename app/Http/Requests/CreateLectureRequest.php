<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class CreateLectureRequest extends FormRequest {
    public function authorize() { return true; }
    public function rules() { return ['title' => 'required', 'file_url' => 'required']; }
}
