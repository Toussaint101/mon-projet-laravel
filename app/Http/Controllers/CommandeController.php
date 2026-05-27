<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommandeRequest;
use App\Models\Commande;
use App\Models\Produit;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CommandeController extends Controller
{
    public function __construct(protected CartService $cart) {}

    public function create(): View|RedirectResponse
    {
        $items = $this->cart->items();

        if (empty($items)) {
            return redirect()->route('panier.index')
                ->with('error', 'Votre panier est vide.');
        }

        $total = $this->cart->total();
        $user  = Auth::user();

        return view('pages.checkout', compact('items', 'total', 'user'));
    }

    public function store(StoreCommandeRequest $request): RedirectResponse
    {
        $items = $this->cart->items();

        // ✅ CORRECTION 1 : bloc vide séparé SANS $commande
        if (empty($items)) {
            return redirect()
                ->route('panier.index')
                ->with('error', 'Votre panier est vide.');
        }

        // Vérification stock avant transaction
        foreach ($items as $item) {
            $produit = Produit::find($item['produit_id']);
            if (!$produit || $produit->stock < $item['quantite']) {
                return redirect()->route('panier.index')
                    ->with('error', "Stock insuffisant pour « {$item['nom']} ».");
            }
        }

        $total = $this->cart->total();

        try {
            $commande = DB::transaction(function () use ($request, $items, $total) {

                $adresse = implode("\n", array_filter([
                    $request->nom_complet,
                    $request->telephone,
                    $request->adresse_livraison,
                    $request->note,
                ]));

                $commande = Commande::create([
                    'user_id'           => Auth::id(),
                    'total'             => $total,
                    'statut'            => 'en_attente',
                    'adresse_livraison' => $adresse,
                    'date_commande'     => now(),
                ]);

                foreach ($items as $item) {
                    $commande->produits()->attach($item['produit_id'], [
                        'quantite'      => $item['quantite'],
                        'prix_unitaire' => $item['prix'],
                    ]);

                    Produit::where('id', $item['produit_id'])
                        ->decrement('stock', $item['quantite']);
                }

                return $commande;
            });

            // ✅ CORRECTION 2 : NE PAS vider le panier ici
            // Le panier sera vidé dans PaymentController@confirm
            // après confirmation du paiement mobile

            return redirect()
                ->route('payment.index', $commande)
                ->with('success', 'Commande créée ! Choisissez votre mode de paiement.');
        } catch (\Exception $e) {
            return redirect()->route('checkout.create')
                ->with('error', 'Une erreur est survenue. Veuillez réessayer.');
        }
    }

    public function show(Commande $commande): View|RedirectResponse
    {
        if (Auth::id() !== $commande->user_id) {
            abort(403);
        }

        $commande->load('produits');

        return view('pages.commande-confirmation', compact('commande'));
    }

    // ✅ CORRECTION 3 : ajout relation commandes() manquante via User
    // (déjà dans le bon controller, mais historique() nécessite
    //  que User::commandes() existe dans app/Models/User.php)
    public function historique(): View
    {
        $commandes = Auth::user()
            ->commandes()
            ->with('produits')
            ->latest('date_commande')
            ->paginate(10);

        return view('compte.commandes', compact('commandes'));
    }
}
