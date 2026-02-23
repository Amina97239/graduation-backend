<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class NotificationResource extends JsonResource {
    public function toArray(Request $request): array {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'body' => $this->body,
            'deep_link' => $this->deep_link,
            'is_read' => $this->is_read,
            'sender_type' => $this->sender_type,
            'created_at' => $this->created_at
        ];
    }
}
