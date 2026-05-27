<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InviteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "name" => $this->name,
            "email" => $this->email,
            "role" => $this->role,
            "invited_by" => $this->invitedBy->name,
            "organization" => $this->when($this->organization, $this->organization->name, null),
            "invited_at" => $this->created_at,
        ];
    }
}
