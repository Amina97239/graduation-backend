<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class CreateAcademicYearRequest extends FormRequest {
    public function authorize() { return true; }
    public function rules() { return ['name' => 'required|unique:academic_years']; }
}
