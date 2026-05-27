<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;


class UpdatePasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'current_password' => 'required|string',
            'password'         => ['required', 'confirmed', Password::min(8)
                ->letters()
                ->numbers()],
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.required' => 'Le mot de passe actuel est obligatoire.',
            'password.required'         => 'Le nouveau mot de passe est obligatoire.',
            'password.confirmed'        => 'La confirmation du mot de passe ne correspond pas.',
        ];
    }
}
