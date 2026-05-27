@extends('layouts.app')

@section('title', 'Commande confirmée - FromaMalagas')

@section('content')
    <div class="max-w-3xl mx-auto px-6 py-16">

        {{-- Succès --}}
        <div class="text-center mb-12">
            <div class="text-8xl mb-6"></div>
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Commande confirmée !</h1>
            <p class="text-xl text-gray-500">
                Merci pour votre commande. Nous allons la préparer avec soin.
            </p>
        </div>

        {{-- Carte commande --}}
        <div class="bg-white rounded-3xl shadow-sm overflow-hidden mb-8">

            {{-- Header --}}
            <div class="bg-primary-500 text-white px-8 py-6 flex justify-between items-center">
                <div>
                    <p class="text-orange-200 text-sm font-medium">Numéro de commande</p>
                    <p class="text-3xl font-bold">#{{ str_pad($commande->id, 5, '0', STR_PAD_LEFT) }}</p>
                </div>
                <div class="text-right">
                    <p class="text-orange-200 text-sm">Statut</p>
                    <span class="bg-white text-primary-500 px-4 py-1 rounded-full text-sm font-bold">
                        En attente
                    </span>
                </div>
            </div>

            {{-- Infos --}}
            <div class="px-8 py-6 border-b border-gray-100">
                <div class="grid grid-cols-2 gap-6 text-sm">
                    <div>
                        <p class="text-gray-400 mb-1">Date de commande</p>
                        <p class="font-semibold">{{ $commande->date_commande->format('d/m/Y à H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 mb-1">Paiement</p>
                        <p class="font-semibold">À la livraison</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-gray-400 mb-1">Adresse de livraison</p>
                        <p class="font-semibold whitespace-pre-line">{{ $commande->adresse_livraison }}</p>
                    </div>
                </div>
            </div>

            {{-- Produits --}}
            <div class="px-8 py-6">
                <h3 class="font-bold text-gray-900 mb-4">Produits commandés</h3>
                <div class="space-y-3">
                    @foreach ($commande->produits as $produit)
                        <div class="flex items-center gap-4">
                            <img src="{{ $produit->image_url }}" alt="{{ $produit->nom }}"
                                class="w-14 h-14 rounded-xl object-cover">
                            <div class="flex-1">
                                <p class="font-semibold">{{ $produit->nom }}</p>
                                <p class="text-sm text-gray-400">
                                    Qté : {{ $produit->pivot->quantite }} ×
                                    {{ number_format($produit->pivot->prix_unitaire, 0, ',', ' ') }} Ar
                                </p>
                            </div>
                            <p class="font-bold text-gray-900">
                                {{ number_format($produit->pivot->quantite * $produit->pivot->prix_unitaire, 0, ',', ' ') }}
                                Ar
                            </p>
                        </div>
                    @endforeach
                </div>

                {{-- Total --}}
                <div class="border-t border-gray-100 mt-6 pt-6 flex justify-between text-xl font-bold">
                    <span>Total payé</span>
                    <span class="text-primary-500">{{ number_format($commande->total, 0, ',', ' ') }} Ar</span>
                </div>
            </div>

        </div>

        {{-- Actions --}}
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('home') }}"
                class="text-center bg-gray-100 hover:bg-gray-200 text-gray-700 px-8 py-4 rounded-2xl font-semibold transition">
                Retour à l'accueil
            </a>
            <a href="{{ route('produits.index') }}"
                class="text-center bg-primary-500 hover:bg-primary-600 text-white px-8 py-4 rounded-2xl font-semibold transition">
                Continuer mes achats
            </a>
        </div>

    </div>
@endsection
