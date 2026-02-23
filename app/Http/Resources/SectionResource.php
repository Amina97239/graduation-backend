<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class SectionResource extends JsonResource {
    public function toArray(Request $request): array {
        return ['id' => $this->id, 'subject_id' => $this->subject_id, 'title' => $this->title, 'content' => $this->content, 'created_at' => $this->created_at];
    }
}
