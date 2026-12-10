<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ActualiteRequest extends FormRequest
{
    public function authorize(): bool
    {
        // L'accès est déjà protégé par les middlewares « auth » et « admin »
        return true;
    }

    public function rules(): array
    {
        return [
            'titre' => ['required', 'string', 'max:255'],
            'resume' => ['nullable', 'string', 'max:500'],
            'contenu' => ['required', 'string'],
            'categorie_id' => ['required', 'exists:categories,id'],
            'statut' => ['required', 'in:brouillon,publie'],
            'date_publication' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'titre.required' => 'Le titre est obligatoire.',
            'titre.max' => 'Le titre ne doit pas dépasser 255 caractères.',
            'resume.max' => 'Le résumé ne doit pas dépasser 500 caractères.',
            'contenu.required' => 'Le contenu est obligatoire.',
            'categorie_id.required' => 'Choisissez une catégorie.',
            'categorie_id.exists' => 'Cette catégorie n\'existe pas.',
            'statut.required' => 'Choisissez un statut.',
            'statut.in' => 'Le statut doit être « brouillon » ou « publié ».',
            'date_publication.date' => 'La date de publication n\'est pas valide.',
            'image.image' => 'Le fichier doit être une image.',
            'image.mimes' => 'L\'image doit être au format jpg, jpeg, png ou webp.',
            'image.max' => 'L\'image ne doit pas dépasser 2 Mo.',
        ];
    }
}
