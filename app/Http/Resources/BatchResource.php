<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class BatchResource extends JsonResource {
    public function toArray(Request $request): array {
        return [
            'id' => $this->id,
            'year' => new AcademicYearResource($this->whenLoaded('academicYear')),
            'department' => new DepartmentResource($this->whenLoaded('department')),
            'name' => $this->name,
            'created_at' => $this->created_at,
        ];
    }
}
