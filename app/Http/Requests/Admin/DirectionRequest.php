<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class DirectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:255'],
            'sigle' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom de la direction est obligatoire.',
            'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'sigle.max' => 'Le sigle ne doit pas dépasser 20 caractères.',
        ];
    }
}
