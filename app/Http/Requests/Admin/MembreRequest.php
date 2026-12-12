<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class MembreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:255'],
            'fonction' => ['required', 'string', 'max:255'],
            'direction_id' => ['required', 'exists:directions,id'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom est obligatoire.',
            'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'fonction.required' => 'La fonction est obligatoire.',
            'fonction.max' => 'La fonction ne doit pas dépasser 255 caractères.',
            'direction_id.required' => 'Choisissez une direction.',
            'direction_id.exists' => 'Cette direction n\'existe pas.',
            'photo.image' => 'Le fichier doit être une image.',
            'photo.mimes' => 'La photo doit être au format jpg, jpeg, png ou webp.',
            'photo.max' => 'La photo ne doit pas dépasser 2 Mo.',
        ];
    }
}
