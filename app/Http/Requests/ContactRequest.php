<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Accessible à tous
    }

    public function rules(): array
    {
        return [
            'nom'     => ['required', 'string', 'min:2', 'max:255'],
            'email'   => ['required', 'email:rfc,dns', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required'     => 'Votre nom est obligatoire.',
            'nom.min'          => 'Le nom doit contenir au moins 2 caractères.',
            'email.required'   => 'Votre adresse email est obligatoire.',
            'email.email'      => 'Veuillez entrer une adresse email valide.',
            'message.required' => 'Le message est obligatoire.',
            'message.min'      => 'Le message doit contenir au moins 10 caractères.',
            'message.max'      => 'Le message ne peut pas dépasser 2000 caractères.',
        ];
    }

    // Nettoyer les données avant validation
    protected function prepareForValidation(): void
    {
        $this->merge([
            'nom'     => strip_tags($this->nom ?? ''),
            'message' => strip_tags($this->message ?? ''),
        ]);
    }
}
