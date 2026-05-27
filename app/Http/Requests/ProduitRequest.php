<?php

namespace App\Http\Requests;

use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;

class ProduitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'nom'          => ['required', 'string', 'max:255'],
            'description'  => ['nullable', 'string', 'max:2000'],
            'prix'         => ['required', 'numeric', 'min:0', 'max:9999999'],
            'stock'        => ['required', 'integer', 'min:0', 'max:99999'],
            'affinage'     => ['nullable', 'string', 'max:255'],
            'origine_lait' => ['nullable', 'string', 'max:255'],
            'categorie_id' => ['required', 'exists:categories,id'],
            'image'        => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required'          => 'Le nom du produit est obligatoire.',
            'prix.required'         => 'Le prix est obligatoire.',
            'prix.numeric'          => 'Le prix doit être un nombre.',
            'prix.min'              => 'Le prix ne peut pas être négatif.',
            'stock.required'        => 'Le stock est obligatoire.',
            'stock.integer'         => 'Le stock doit être un nombre entier.',
            'categorie_id.required' => 'La catégorie est obligatoire.',
            'categorie_id.exists'   => 'La catégorie sélectionnée est invalide.',
            'image.image'           => 'Le fichier doit être une image.',
            'image.mimes'           => 'L\'image doit être en format JPEG, PNG ou WebP.',
            'image.max'             => 'L\'image ne doit pas dépasser 2 Mo.',
        ];
    }
}
