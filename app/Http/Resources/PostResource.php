<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user' => new UserResource($this->whenLoaded('user')),
            'content' => $this->content,
            // Use collection count to avoid N+1 if reactions are loaded
            'reactions_count' => $this->relationLoaded('reactions') ? $this->reactions->count() : $this->reactions()->count(),
            'created_at' => $this->created_at
        ];
    }
}
