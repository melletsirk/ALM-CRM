<?php

namespace App\Http\Requests\Operation;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOperationRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'shipping_company'    => ['nullable', 'string', 'max:255'],
            'international_agent' => ['nullable', 'string', 'max:255'],
            'bl_number'           => ['nullable', 'string', 'max:255'],
            'dam_number'          => ['nullable', 'string', 'max:255'],
            'status'              => ['sometimes', 'in:preparacion,en_transito,aduanas,entregado,finalizado'],
            'notes'               => ['nullable', 'string'],
        ];
    }
}
