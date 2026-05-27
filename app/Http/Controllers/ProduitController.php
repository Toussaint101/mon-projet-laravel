<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProduitController extends Controller
{
    public function index(Request $request): View
    {
        $query = Produit::with('category')->where('stock', '>', 0);

        // Filtre par catégorie
        if ($request->filled('categorie')) {
            $query->where('categorie_id', $request->categorie);
        }

        // Recherche
        if ($request->filled('search')) {
            $query->where('nom', 'like', '%' . $request->search . '%');
        }

        // Tri
        match($request->get('tri', 'recent')) {
            'prix_asc'  => $query->orderBy('prix', 'asc'),
            'prix_desc' => $query->orderBy('prix', 'desc'),
            'nom'       => $query->orderBy('nom', 'asc'),
            default     => $query->latest(),
        };

        $produits   = $query->paginate(12)->withQueryString();
        $categories = Category::withCount('produits')->get();

        return view('pages.produits', compact('produits', 'categories'));
    }

    public function show(Produit $produit): View
    {
        $produit->load('category');

        // Produits similaires
        $similaires = Produit::with('category')
            ->where('categorie_id', $produit->categorie_id)
            ->where('id', '!=', $produit->id)
            ->where('stock', '>', 0)
            ->take(3)
            ->get();

        return view('pages.produit', compact('produit', 'similaires'));
    }
}
