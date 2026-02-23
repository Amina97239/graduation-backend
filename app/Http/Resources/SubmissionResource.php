<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class SubmissionResource extends JsonResource {
    public function toArray(Request $request): array {
        return [
            'id' => $this->id,
            'task_id' => $this->task_id,
            'student' => new UserResource($this->whenLoaded('student')),
            'file_url' => $this->file_url,
            'submitted_at' => $this->submitted_at,
            'created_at' => $this->created_at
        ];
    }
}
