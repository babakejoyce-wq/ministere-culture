<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AppelProjetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titre' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'date_ouverture' => ['required', 'date'],
            'date_limite' => ['required', 'date', 'after_or_equal:date_ouverture'],
            'statut' => ['required', 'in:ouvert,clos'],
            'direction_id' => ['required', 'exists:directions,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'titre.required' => 'Le titre est obligatoire.',
            'titre.max' => 'Le titre ne doit pas dépasser 255 caractères.',
            'description.required' => 'La description est obligatoire.',
            'date_ouverture.required' => 'La date d\'ouverture est obligatoire.',
            'date_ouverture.date' => 'La date d\'ouverture n\'est pas valide.',
            'date_limite.required' => 'La date limite est obligatoire.',
            'date_limite.date' => 'La date limite n\'est pas valide.',
            'date_limite.after_or_equal' => 'La date limite doit être après la date d\'ouverture.',
            'statut.required' => 'Choisissez un statut.',
            'statut.in' => 'Le statut doit être « ouvert » ou « clos ».',
            'direction_id.required' => 'Choisissez une direction.',
            'direction_id.exists' => 'Cette direction n\'existe pas.',
        ];
    }
}
