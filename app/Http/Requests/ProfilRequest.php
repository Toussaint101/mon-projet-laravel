<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class ProfilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'name'  => ['required', 'string', 'min:2', 'max:255'],
            'email' => [
                'required',
                'email:rfc',
                'max:255',
                'unique:users,email,' . Auth::id(),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => 'Le nom est obligatoire.',
            'name.min'       => 'Le nom doit contenir au moins 2 caractères.',
            'email.required' => "L'email est obligatoire.",
            'email.email'    => "L'adresse email est invalide.",
            'email.unique'   => 'Cet email est déjà utilisé par un autre compte.',
        ];
    }
}
