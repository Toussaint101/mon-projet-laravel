@extends('layouts.app')
@section('title', 'Paiement réussi')
@section('content')
    <div class="max-w-2xl mx-auto px-6 py-20 text-center">
        <div class="text-7xl mb-6">🎉</div>
        <h1 class="text-3xl font-bold text-gray-900 mb-3">Paiement confirmé !</h1>
        <p class="text-gray-500 mb-2">
            Commande <span class="font-bold text-primary-500">#{{ str_pad($commande->id, 5, '0', STR_PAD_LEFT) }}</span>
        </p>
        <p class="text-gray-400 mb-2">Référence : <span class="font-mono font-bold">{{ $commande->payment_reference }}</span>
        </p>
        <p class="text-gray-400 mb-10">Merci pour votre achat. Votre fromage est en préparation <i
                class="fas fa-cheese text-primary-500"></i></p>
        <div class="flex gap-4 justify-center">
            <a href="{{ route('compte.commandes') }}"
                class="bg-primary-500 hover:bg-primary-600 text-white px-8 py-3 rounded-2xl font-semibold transition">
                Mes commandes
            </a>
            <a href="{{ route('produits.index') }}"
                class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-8 py-3 rounded-2xl font-semibold transition">
                Continuer mes achats
            </a>
        </div>
    </div>
@endsection
