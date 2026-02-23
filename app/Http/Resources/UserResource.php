<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'username' => $this->username,
            'email' => $this->email,
            'role' => $this->role,
            'national_id' => $this->national_id,
            'department_id' => $this->department_id,
            'section' => $this->section,
            'created_at' => $this->created_at,
        ];
    }
}
