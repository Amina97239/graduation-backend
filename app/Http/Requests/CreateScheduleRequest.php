<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class CreateScheduleRequest extends FormRequest {
    public function authorize() { return true; }
    public function rules() {
        return [
            'subject_id' => 'required|exists:subjects,id',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
        ];
    }
}
