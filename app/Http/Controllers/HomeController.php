<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $produitsMisEnAvant = Produit::with('category')
            ->where('stock', '>', 0)
            ->latest()
            ->take(3)
            ->get();

        return view('pages.home', compact('produitsMisEnAvant'));
    }
}
