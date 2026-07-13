<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TimelineEventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'operation_id' => $this->operation_id,
            'title'        => $this->title,
            'description'  => $this->description,
            'user'         => new UserResource($this->whenLoaded('user')),
            'created_at'   => $this->created_at?->toDateTimeString(),
        ];
    }
}
