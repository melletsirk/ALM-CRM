<?php

namespace App\Http\Requests\Quotation;

use Illuminate\Foundation\Http\FormRequest;

class UpdateQuotationRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'client_id'        => ['sometimes', 'exists:clients,id'],
            'incoterm'         => ['sometimes', 'string', 'in:EXW,FCA,FAS,FOB,CFR,CIF,CPT,CIP,DAP,DPU,DDP'],
            'port_origin'      => ['sometimes', 'string', 'max:255'],
            'port_destination' => ['sometimes', 'string', 'max:255'],
            'cargo_type'       => ['sometimes', 'in:FCL,LCL'],
            'weight'           => ['sometimes', 'numeric', 'min:0.01'],
            'volume'           => ['sometimes', 'numeric', 'min:0.01'],
            'price_supplier'   => ['sometimes', 'numeric', 'min:0'],
            'price_client'     => ['sometimes', 'numeric', 'min:0'],
            'status'           => ['sometimes', 'in:nueva,pendiente,aprobada'],
            'notes'            => ['nullable', 'string'],
        ];
    }
}
