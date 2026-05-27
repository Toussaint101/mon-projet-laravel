<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Commande;
use App\Models\Contact;
use App\Models\Produit;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_produits'       => Produit::count(),
            'total_categories'     => Category::count(),
            'total_commandes'      => Commande::count(),
            'commandes_en_attente' => Commande::where('statut', 'en_attente')->count(),
            'total_clients'        => User::where('role', 'client')->count(),
            'contacts_non_lus'     => Contact::where('lu', false)->count(),
            'chiffre_affaires'     => Commande::where('statut', '!=', 'annulée')->sum('total'),
        ];

        $dernieresCommandes = Commande::with('user')
            ->latest('date_commande')
            ->take(5)
            ->get();

        $derniersContacts = Contact::where('lu', false)
            ->latest()
            ->take(3)
            ->get();

        return view('admin.dashboard', compact('stats', 'dernieresCommandes', 'derniersContacts'));
    }
}
