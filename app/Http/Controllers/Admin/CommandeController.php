<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateCommandeStatutRequest;
use App\Models\Commande;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CommandeController extends Controller
{
    public function index(): View
    {
        $commandes = Commande::with('user')
            ->latest('date_commande')
            ->paginate(15);

        return view('admin.commandes.index', compact('commandes'));
    }

    public function show(Commande $commande): View
    {
        $commande->load('user', 'produits');
        return view('admin.commandes.show', compact('commande'));
    }

    public function updateStatut(UpdateCommandeStatutRequest $request, Commande $commande): RedirectResponse
    {
        $commande->update(['statut' => $request->statut]);

        return redirect()->back()
            ->with('success', 'Statut mis à jour → ' . $request->statut);
    }
}
