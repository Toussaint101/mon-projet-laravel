<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProduitRequest;
use App\Http\Requests\UpdateProduitRequest;
use App\Models\Category;
use App\Models\Produit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProduitController extends Controller
{
    public function index(): View
    {
        $produits = Produit::with('category')->latest()->paginate(15);
        return view('admin.produits.index', compact('produits'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('nom')->get();
        return view('admin.produits.create', compact('categories'));
    }

    public function store(StoreProduitRequest $request): RedirectResponse
    {
        $data         = $request->validated();
        $data['slug'] = Str::slug($request->nom);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('produits', 'public');
        }

        Produit::create($data);

        return redirect()->route('admin.produits.index')
            ->with('success', 'Produit « ' . $request->nom . ' » créé avec succès !');
    }

    public function show(Produit $produit): View
    {
        $produit->load('category');
        return view('admin.produits.show', compact('produit'));
    }

    public function edit(Produit $produit): View
    {
        $categories = Category::orderBy('nom')->get();
        return view('admin.produits.edit', compact('produit', 'categories'));
    }

    public function update(UpdateProduitRequest $request, Produit $produit): RedirectResponse
    {
        $data         = $request->validated();
        $data['slug'] = Str::slug($request->nom);

        if ($request->hasFile('image')) {
            // Supprimer ancienne image
            if ($produit->image && !Str::startsWith($produit->image, 'http')) {
                Storage::disk('public')->delete($produit->image);
            }
            $data['image'] = $request->file('image')
                ->store('produits', 'public');
        }

        $produit->update($data);

        return redirect()->route('admin.produits.index')
            ->with('success', 'Produit mis à jour !');
    }

    public function destroy(Produit $produit): RedirectResponse
    {
        if ($produit->image && !Str::startsWith($produit->image, 'http')) {
            Storage::disk('public')->delete($produit->image);
        }

        $produit->delete();

        return redirect()->route('admin.produits.index')
            ->with('success', 'Produit supprimé.');
    }
}
