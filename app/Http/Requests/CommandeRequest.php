<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;


class CommandeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'nom_complet'       => ['required', 'string', 'min:3', 'max:255'],
            'telephone'         => ['required', 'string', 'regex:/^[+0-9\s\-]{8,20}$/'],
            'adresse_livraison' => ['required', 'string', 'min:10', 'max:500'],
            'note'              => ['nullable', 'string', 'max:300'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom_complet.required'       => 'Le nom complet est obligatoire.',
            'nom_complet.min'            => 'Le nom doit contenir au moins 3 caractères.',
            'telephone.required'         => 'Le numéro de téléphone est obligatoire.',
            'telephone.regex'            => 'Le format du téléphone est invalide.',
            'adresse_livraison.required' => "L'adresse de livraison est obligatoire.",
            'adresse_livraison.min'      => "L'adresse doit contenir au moins 10 caractères.",
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nom_complet'       => strip_tags($this->nom_complet ?? ''),
            'adresse_livraison' => strip_tags($this->adresse_livraison ?? ''),
            'note'              => strip_tags($this->note ?? ''),
        ]);
    }
}
