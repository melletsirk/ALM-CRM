<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LeadResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'company_name' => $this->company_name,
            'contact_name' => $this->contact_name,
            'email'        => $this->email,
            'phone'        => $this->phone,
            'status'       => $this->status,
            'notes'        => $this->notes,
            'client_id'    => $this->client_id,
            'user_id'      => $this->user_id,
            'client'       => new ClientResource($this->whenLoaded('client')),
            'assigned_user'=> new UserResource($this->whenLoaded('assignedUser')),
            'created_at'   => $this->created_at?->toDateTimeString(),
            'updated_at'   => $this->updated_at?->toDateTimeString(),
        ];
    }
}
