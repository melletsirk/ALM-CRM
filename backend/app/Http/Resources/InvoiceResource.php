<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'operation_id'   => $this->operation_id,
            'client_id'      => $this->client_id,
            'invoice_number' => $this->invoice_number,
            'amount'         => (float) $this->amount,
            'status'         => $this->status,
            'issued_at'      => $this->issued_at?->toDateString(),
            'paid_at'        => $this->paid_at?->toDateString(),
            'notes'          => $this->notes,
            'client'         => new ClientResource($this->whenLoaded('client')),
            'operation'      => new OperationResource($this->whenLoaded('operation')),
            'created_at'     => $this->created_at?->toDateTimeString(),
            'updated_at'     => $this->updated_at?->toDateTimeString(),
        ];
    }
}
