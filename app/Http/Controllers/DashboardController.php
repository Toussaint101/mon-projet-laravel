<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;   // ← AJOUT
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        /** @var \App\Models\User $user */   // ← AJOUT : aide Intelephense
        $user = Auth::user();

        $dernieresCommandes = $user->commandes()
            ->with('produits')
            ->latest('date_commande')
            ->take(5)
            ->get();

        $stats = [
            'total_commandes'    => $user->commandes()->count(),
            'commandes_en_cours' => $user->commandes()
                ->whereIn('statut', ['en_attente', 'payée', 'expédiée'])
                ->count(),
            'total_depense'      => $user->commandes()
                ->where('statut', '!=', 'annulée')
                ->sum('total'),
        ];

        return view('compte.dashboard', compact('user', 'dernieresCommandes', 'stats'));
    }
}
