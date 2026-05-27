<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreCommandeRequest extends FormRequest
{
    // ✅ true = tout utilisateur connecté peut soumettre
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'nom_complet'       => 'required|string|max:255',
            'telephone'         => 'required|string|max:20',
            'adresse_livraison' => 'required|string|min:10|max:500',
            'note'              => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'nom_complet.required'       => 'Le nom complet est obligatoire.',
            'nom_complet.max'            => 'Le nom ne peut pas dépasser 255 caractères.',
            'telephone.required'         => 'Le numéro de téléphone est obligatoire.',
            'telephone.max'              => 'Le téléphone ne peut pas dépasser 20 caractères.',
            'adresse_livraison.required' => 'L\'adresse de livraison est obligatoire.',
            'adresse_livraison.min'      => 'L\'adresse doit contenir au moins 10 caractères.',
            'adresse_livraison.max'      => 'L\'adresse ne peut pas dépasser 500 caractères.',
        ];
    }
}
