<?php

namespace App\Services;

use App\Models\Panier;
use App\Models\Produit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartService
{
    // ==================== AJOUTER ====================
    public function add(Produit $produit, int $quantite = 1): void
    {
        if (Auth::check()) {
            $this->addToDatabase($produit, $quantite);
        } else {
            $this->addToSession($produit, $quantite);
        }
    }

    // ==================== OBTENIR LES ITEMS ====================
    public function items(): array
    {
        if (Auth::check()) {
            return $this->getFromDatabase();
        }
        return $this->getFromSession();
    }

    // ==================== TOTAL ====================
    public function total(): float
    {
        $total = 0;
        foreach ($this->items() as $item) {
            $total += $item['prix'] * $item['quantite'];
        }
        return $total;
    }

    // ==================== COMPTER ====================
    public function count(): int
    {
        return array_sum(array_column($this->items(), 'quantite'));
    }

    // ==================== METTRE À JOUR ====================
    public function update(string $rowId, int $quantite): void
    {
        if ($quantite <= 0) {
            $this->remove($rowId);
            return;
        }

        if (Auth::check()) {
            Panier::where('id', $rowId)
                ->where('user_id', Auth::id())
                ->update(['quantite' => $quantite]);
        } else {
            $cart = Session::get('cart', []);
            if (isset($cart[$rowId])) {
                $cart[$rowId]['quantite'] = $quantite;
                Session::put('cart', $cart);
            }
        }
    }

    // ==================== SUPPRIMER ====================
    public function remove(string $rowId): void
    {
        if (Auth::check()) {
            Panier::where('id', $rowId)
                ->where('user_id', Auth::id())
                ->delete();
        } else {
            $cart = Session::get('cart', []);
            unset($cart[$rowId]);
            Session::put('cart', $cart);
        }
    }

    // ==================== VIDER ====================
    public function vider(): void
    {
        if (Auth::check()) {
            Panier::where('user_id', Auth::id())->delete();
        } else {
            Session::forget('cart');
        }
    }

    // ==================== SYNCHRONISATION (login) ====================
    public function syncSessionToDatabase(): void
    {
        $sessionCart = Session::get('cart', []);

        foreach ($sessionCart as $item) {
            $produit = Produit::find($item['produit_id']);
            if ($produit) {
                $this->addToDatabase($produit, $item['quantite']);
            }
        }

        Session::forget('cart');
    }

    // ==================== PRIVÉ : SESSION ====================
    private function addToSession(Produit $produit, int $quantite): void
    {
        $cart = Session::get('cart', []);
        $key  = 'produit_' . $produit->id;

        if (isset($cart[$key])) {
            $cart[$key]['quantite'] += $quantite;
        } else {
            $cart[$key] = [
                'rowId'      => $key,
                'produit_id' => $produit->id,
                'nom'        => $produit->nom,
                'prix'       => $produit->prix,
                'image'      => $produit->image,
                'quantite'   => $quantite,
            ];
        }

        Session::put('cart', $cart);
    }

    private function getFromSession(): array
    {
        return Session::get('cart', []);
    }

    // ==================== PRIVÉ : BASE DE DONNÉES ====================
    private function addToDatabase(Produit $produit, int $quantite): void
    {
        $existing = Panier::where('user_id', Auth::id())
            ->where('produit_id', $produit->id)
            ->first();

        if ($existing) {
            $existing->increment('quantite', $quantite);
        } else {
            Panier::create([
                'user_id'    => Auth::id(),
                'produit_id' => $produit->id,
                'quantite'   => $quantite,
            ]);
        }
    }

    private function getFromDatabase(): array
    {
        $items = Panier::with('produit')
            ->where('user_id', Auth::id())
            ->get();

        $result = [];
        foreach ($items as $panier) {
            if (!$panier->produit) continue;
            $result['produit_' . $panier->produit_id] = [
                'rowId'      => $panier->id,
                'produit_id' => $panier->produit_id,
                'nom'        => $panier->produit->nom,
                'prix'       => $panier->produit->prix,
                'image'      => $panier->produit->image,
                'quantite'   => $panier->quantite,
            ];
        }

        return $result;
    }
}
