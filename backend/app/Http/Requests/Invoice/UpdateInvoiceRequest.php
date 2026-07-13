<?php

namespace App\Http\Requests\Invoice;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInvoiceRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'invoice_number' => ['nullable', 'string', 'max:100'],
            'amount'         => ['sometimes', 'numeric', 'min:0'],
            'status'         => ['sometimes', 'in:pendiente,facturado,cobrado'],
            'issued_at'      => ['nullable', 'date'],
            'paid_at'        => ['nullable', 'date'],
            'notes'          => ['nullable', 'string'],
        ];
    }
}
