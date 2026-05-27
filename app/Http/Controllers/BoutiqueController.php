<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class BoutiqueController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('produits.index');
    }
}
