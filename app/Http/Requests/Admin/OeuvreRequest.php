<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class OeuvreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titre' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'annee' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'artiste_id' => ['required', 'exists:artistes,id'],
            // Image obligatoire à la création (une galerie sans image n'a pas de sens)
            'image' => [
                $this->isMethod('post') ? 'required' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'titre.required' => 'Le titre est obligatoire.',
            'titre.max' => 'Le titre ne doit pas dépasser 255 caractères.',
            'annee.integer' => 'L\'année doit être un nombre.',
            'annee.min' => 'L\'année doit être supérieure ou égale à 1900.',
            'annee.max' => 'L\'année doit être inférieure ou égale à 2100.',
            'artiste_id.required' => 'Choisissez un artiste.',
            'artiste_id.exists' => 'Cet artiste n\'existe pas.',
            'image.required' => 'L\'image est obligatoire.',
            'image.image' => 'Le fichier doit être une image.',
            'image.mimes' => 'L\'image doit être au format jpg, jpeg, png ou webp.',
            'image.max' => 'L\'image ne doit pas dépasser 4 Mo.',
        ];
    }
}
