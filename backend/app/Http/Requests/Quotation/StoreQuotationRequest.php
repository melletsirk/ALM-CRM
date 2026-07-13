<?php

namespace App\Http\Requests\Quotation;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuotationRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'client_id'        => ['required', 'exists:clients,id'],
            'incoterm'         => ['required', 'string', 'in:EXW,FCA,FAS,FOB,CFR,CIF,CPT,CIP,DAP,DPU,DDP'],
            'port_origin'      => ['required', 'string', 'max:255'],
            'port_destination' => ['required', 'string', 'max:255'],
            'cargo_type'       => ['required', 'in:FCL,LCL'],
            'weight'           => ['required', 'numeric', 'min:0.01'],
            'volume'           => ['required', 'numeric', 'min:0.01'],
            'price_supplier'   => ['required', 'numeric', 'min:0'],
            'price_client'     => ['required', 'numeric', 'min:0'],
            'notes'            => ['nullable', 'string'],
        ];
    }
}
