<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class CreateBatchRequest extends FormRequest {
    public function authorize() { return true; }
    public function rules() {
        return [
            'year_id' => 'required|exists:academic_years,id',
            'department_id' => 'required|exists:departments,id',
            'name' => 'nullable|string'
        ];
    }
}
