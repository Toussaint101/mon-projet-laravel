<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;


class CategorieRequest extends FormRequest
{
public function authorize(): bool
{
    return Auth::check() && Auth::user()?->role === 'admin';
}

    public function rules(): array
    {
        // En cas d'update, on exclut la catégorie courante du unique
        $categorieId = $this->route('category')?->id ?? null;

        return [
            'nom'         => [
                'required',
                'string',
                'max:255',
                'unique:categories,nom,' . $categorieId,
            ],
            'description' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom de la catégorie est obligatoire.',
            'nom.unique'   => 'Une catégorie avec ce nom existe déjà.',
            'nom.max'      => 'Le nom ne peut pas dépasser 255 caractères.',
        ];
    }
}
