<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OperationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                  => $this->id,
            'quotation_id'        => $this->quotation_id,
            'client_id'           => $this->client_id,
            'user_id'             => $this->user_id,
            'operation_code'      => $this->operation_code,
            'shipping_company'    => $this->shipping_company,
            'international_agent' => $this->international_agent,
            'bl_number'           => $this->bl_number,
            'dam_number'          => $this->dam_number,
            'status'              => $this->status,
            'notes'               => $this->notes,
            'client'              => new ClientResource($this->whenLoaded('client')),
            'quotation'           => new QuotationResource($this->whenLoaded('quotation')),
            'documents'           => DocumentResource::collection($this->whenLoaded('documents')),
            'invoice'             => new InvoiceResource($this->whenLoaded('invoice')),
            'timeline_events'     => TimelineEventResource::collection($this->whenLoaded('timelineEvents')),
            'created_at'          => $this->created_at?->toDateTimeString(),
            'updated_at'          => $this->updated_at?->toDateTimeString(),
        ];
    }
}
