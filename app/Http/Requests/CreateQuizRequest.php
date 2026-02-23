<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class CreateQuizRequest extends FormRequest {
    public function authorize() { return true; }
    public function rules() { return ['title' => 'required', 'start_date' => 'required|date', 'end_date' => 'required|date']; }
}
