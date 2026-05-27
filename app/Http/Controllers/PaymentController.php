<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function __construct(protected CartService $cart) {}

    // ── Affiche le choix de l'opérateur ───────────────────────────────────
    public function index(Commande $commande)
    {
        abort_if($commande->user_id !== Auth::id(), 403);

        $total = $commande->total;

        return view('pages.payment', compact('commande', 'total'));
    }

    // ── Simule l'envoi de la demande de paiement ──────────────────────────
    public function initiate(Request $request, Commande $commande)
    {
        abort_if($commande->user_id !== Auth::id(), 403);

        $request->validate([
            'operator' => 'required|in:mvola,orange,airtel',
            'phone'    => ['required', 'regex:/^(032|033|034|038)\d{7}$/'],
        ], [
            'operator.required' => 'Veuillez choisir un opérateur.',
            'operator.in'       => 'Opérateur invalide.',
            'phone.required'    => 'Le numéro de téléphone est obligatoire.',
            'phone.regex'       => 'Numéro invalide. Format : 03X XX XXX XX',
        ]);

        // Génère une référence simulée
        $reference = strtoupper($request->operator) . '-' . strtoupper(Str::random(8));

        $commande->update([
            'payment_method'    => $request->operator,
            'payment_phone'     => $request->phone,
            'payment_reference' => $reference,
            'payment_status'    => 'en_attente',
            'statut'            => 'en_attente',
        ]);

        return view('pages.payment-pending', compact('commande', 'reference'));
    }

    // ── Simule la confirmation du paiement (bouton "J'ai payé") ───────────
    public function confirm(Commande $commande)
    {
        abort_if($commande->user_id !== Auth::id(), 403);

        $commande->update([
            'payment_status' => 'payée',
            'statut'         => 'payée',
        ]);

        $this->cart->vider();

        return redirect()->route('payment.success', $commande);
    }

    // ── Page succès ───────────────────────────────────────────────────────
    public function success(Commande $commande)
    {
        abort_if($commande->user_id !== Auth::id(), 403);

        return view('pages.payment-success', compact('commande'));
    }

    // ── Annulation ────────────────────────────────────────────────────────
    public function cancel(Commande $commande)
    {
        abort_if($commande->user_id !== Auth::id(), 403);

        $commande->update([
            'payment_status' => 'annulée',
            'statut'         => 'annulée',
        ]);

        return view('pages.payment-cancel', compact('commande'));
    }
}
