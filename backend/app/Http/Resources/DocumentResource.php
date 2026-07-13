<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DocumentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'operation_id'  => $this->operation_id,
            'user_id'       => $this->user_id,
            'original_name' => $this->original_name,
            'url'           => $this->url, // atributo calculado del modelo
            'file_size'     => $this->file_size,
            'uploaded_by'   => new UserResource($this->whenLoaded('user')),
            'created_at'    => $this->created_at?->toDateTimeString(),
        ];
    }
}
