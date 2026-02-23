<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class SubjectResource extends JsonResource {
    public function toArray(Request $request): array {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'department' => new DepartmentResource($this->whenLoaded('department')),
            'doctor' => new UserResource($this->whenLoaded('doctor')),
            'assistant' => new UserResource($this->whenLoaded('assistant')),
            'created_at' => $this->created_at,
        ];
    }
}
