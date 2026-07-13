<?php

namespace App\Http\Requests\Document;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            // Solo PDF, máximo 10 MB (10240 KB) — PROJECT_SPEC.md
            'file' => ['required', 'file', 'mimes:pdf', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'file.required' => 'El archivo es obligatorio.',
            'file.mimes'    => 'Solo se permiten archivos en formato PDF.',
            'file.max'      => 'El archivo no puede superar los 10 MB.',
        ];
    }
}
