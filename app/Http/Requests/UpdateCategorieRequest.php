<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;


class UpdateCategorieRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()?->role === 'admin';
    }

    public function rules(): array
    {
        // Récupère l'ID de la catégorie depuis la route
        $categorieId = $this->route('category')?->id
            ?? $this->route('categorie')?->id;

        return [
            'nom'         => 'required|string|max:255|unique:categories,nom,' . $categorieId,
            'description' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom de la catégorie est obligatoire.',
            'nom.unique'   => 'Cette catégorie existe déjà.',
        ];
    }
}
