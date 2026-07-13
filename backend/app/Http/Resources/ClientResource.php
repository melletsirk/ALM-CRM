<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClientResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'company_name' => $this->company_name,
            'ruc'          => $this->ruc,
            'contact_name' => $this->contact_name,
            'email'        => $this->email,
            'phone'        => $this->phone,
            'address'      => $this->address,
            'lead_id'      => $this->lead_id,
            'lead'         => new LeadResource($this->whenLoaded('lead')),
            'quotations'   => QuotationResource::collection($this->whenLoaded('quotations')),
            'operations'   => OperationResource::collection($this->whenLoaded('operations')),
            'created_at'   => $this->created_at?->toDateTimeString(),
            'updated_at'   => $this->updated_at?->toDateTimeString(),
        ];
    }
}
