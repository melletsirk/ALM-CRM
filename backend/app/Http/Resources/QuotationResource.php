<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuotationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'client_id'        => $this->client_id,
            'user_id'          => $this->user_id,
            'incoterm'         => $this->incoterm,
            'port_origin'      => $this->port_origin,
            'port_destination' => $this->port_destination,
            'cargo_type'       => $this->cargo_type,
            'weight'           => (float) $this->weight,
            'volume'           => (float) $this->volume,
            'price_supplier'   => (float) $this->price_supplier,
            'price_client'     => (float) $this->price_client,
            'margin'           => $this->margin, // calculado, no persistido
            'status'           => $this->status,
            'notes'            => $this->notes,
            'client'           => new ClientResource($this->whenLoaded('client')),
            'user'             => new UserResource($this->whenLoaded('user')),
            'operation'        => new OperationResource($this->whenLoaded('operation')),
            'created_at'       => $this->created_at?->toDateTimeString(),
            'updated_at'       => $this->updated_at?->toDateTimeString(),
        ];
    }
}
