<?php

namespace App\Http\Requests\Lead;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLeadRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'company_name' => ['sometimes', 'string', 'max:255'],
            'contact_name' => ['sometimes', 'string', 'max:255'],
            'email'        => ['nullable', 'email', 'max:255'],
            'phone'        => ['nullable', 'string', 'max:20'],
            'status'       => ['sometimes', 'in:nuevo,contactar,cotizar,ganado'],
            'notes'        => ['nullable', 'string'],
            'user_id'      => ['nullable', 'exists:users,id'],
        ];
    }
}
