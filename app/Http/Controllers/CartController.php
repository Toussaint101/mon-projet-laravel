<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(protected CartService $cart) {}

    public function index(): View
    {
        $items = $this->cart->items();
        $total = $this->cart->total();
        $count = $this->cart->count();

        return view('pages.panier', compact('items', 'total', 'count'));
    }

    public function add(Request $request, Produit $produit): RedirectResponse
    {
        $request->validate([
            'quantite' => 'nullable|integer|min:1|max:99',
        ]);

        if ($produit->stock <= 0) {
            return redirect()->back()
                ->with('error', 'Ce produit est en rupture de stock.');
        }

        $quantite = max(1, (int) $request->input('quantite', 1));
        $this->cart->add($produit, $quantite);

        return redirect()->back()
            ->with('success', "« {$produit->nom} » ajouté au panier !");
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'rowId'    => 'required',
            'quantite' => 'required|integer|min:0|max:99',
        ]);

        $this->cart->update($request->rowId, $request->quantite);

        return redirect()->route('panier.index')
            ->with('success', 'Panier mis à jour.');
    }

    public function remove(string $rowId): RedirectResponse
    {
        $this->cart->remove($rowId);

        return redirect()->route('panier.index')
            ->with('success', 'Produit retiré du panier.');
    }

    public function vider(): RedirectResponse
    {
        $this->cart->vider();

        return redirect()->route('panier.index')
            ->with('success', 'Panier vidé.');
    }
}
