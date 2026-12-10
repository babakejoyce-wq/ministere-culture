<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class DocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titre' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:guide,reglement,rapport,communique'],
            'date_publication' => ['nullable', 'date'],
            'direction_id' => ['nullable', 'exists:directions,id'],
            // Fichier obligatoire à la création, facultatif à la modification
            'fichier' => [
                $this->isMethod('post') ? 'required' : 'nullable',
                'file',
                'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx',
                'max:5120',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'titre.required' => 'Le titre est obligatoire.',
            'titre.max' => 'Le titre ne doit pas dépasser 255 caractères.',
            'type.required' => 'Choisissez un type de document.',
            'type.in' => 'Ce type de document n\'existe pas.',
            'date_publication.date' => 'La date de publication n\'est pas valide.',
            'direction_id.exists' => 'Cette direction n\'existe pas.',
            'fichier.required' => 'Le fichier est obligatoire.',
            'fichier.file' => 'Le fichier n\'a pas pu être envoyé.',
            'fichier.mimes' => 'Le fichier doit être un PDF, Word, Excel ou PowerPoint.',
            'fichier.max' => 'Le fichier ne doit pas dépasser 5 Mo.',
        ];
    }
}
