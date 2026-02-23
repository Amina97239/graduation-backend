<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class QuizResource extends JsonResource {
    public function toArray(Request $request): array {
        return ['id' => $this->id, 'subject_id' => $this->subject_id, 'title' => $this->title, 'start_date' => $this->start_date, 'end_date' => $this->end_date, 'created_at' => $this->created_at];
    }
}
