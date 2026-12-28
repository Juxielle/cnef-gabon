<?php

namespace App\Http\Requests;

use App\Models\MediateurCandidature;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StoreMediateurCandidatureRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'prenom' => ['required', 'string', 'max:100'],
            'nom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'telephone' => ['nullable', 'string', 'max:30'],
            'branche' => ['required', 'string', Rule::in(array_keys(MediateurCandidature::BRANCHES))],
            'lettre_motivation' => ['nullable', 'string', 'max:5000'],
            'pieces' => ['nullable', 'array', 'max:13'],
            'pieces.*' => ['file', 'max:15360', 'mimes:pdf,jpg,jpeg,png,doc,docx'],
        ];
    }

    public function messages(): array
    {
        return [
            'prenom.required' => 'Le prénom est obligatoire.',
            'nom.required' => 'Le nom est obligatoire.',
            'email.required' => "L'email est obligatoire.",
            'email.email' => 'Veuillez saisir une adresse email valide.',
            'branche.required' => 'Merci de sélectionner la branche visée.',
            'pieces.*.max' => 'Chaque fichier ne doit pas dépasser 15 Mo.',
            'pieces.*.mimes' => 'Formats acceptés : PDF, JPG, PNG, DOC et DOCX.',
            'pieces.max' => '13 fichiers maximum.',
        ];
    }
}
