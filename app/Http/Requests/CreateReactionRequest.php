<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class CreateReactionRequest extends FormRequest {
    public function authorize() { return true; }
    public function rules() { return ['type' => 'required|in:like,love,haha,wow,sad,angry']; }
}
