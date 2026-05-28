<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategorieRequest;
use App\Http\Requests\UpdateCategorieRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategorieController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('produits')->latest()->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(StoreCategorieRequest $request): RedirectResponse
    {
        Category::create([
            'nom'         => $request->nom,
            'slug'        => Str::slug($request->nom),
            'description' => $request->description,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie « ' . $request->nom . ' » créée !');
    }

    public function show(Category $category): View
    {
        $category->load('produits');
        return view('admin.categories.show', compact('category'));
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', ['categorie' => $category]);
    }

    public function update(UpdateCategorieRequest $request, Category $category): RedirectResponse
    {
        $category->update([
            'nom'         => $request->nom,
            'slug'        => Str::slug($request->nom),
            'description' => $request->description,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie mise à jour !');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->produits()->count() > 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Impossible de supprimer : cette catégorie contient des produits.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie supprimée.');
    }
}
