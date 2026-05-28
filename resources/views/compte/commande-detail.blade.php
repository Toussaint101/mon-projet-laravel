@extends('layouts.app')

@section('title', 'Commande #' . str_pad($commande->id, 5, '0', STR_PAD_LEFT))

@section('content')
    <div class="max-w-3xl mx-auto px-6 py-10">

        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl font-bold text-gray-900">
                Commande #{{ str_pad($commande->id, 5, '0', STR_PAD_LEFT) }}
            </h1>
            <a href="{{ route('compte.commandes') }}" class="text-sm text-gray-500 hover:text-orange-600 transition">
                ← Mes commandes
            </a>
        </div>

        @php
            $couleurs = [
                'en_attente' => 'bg-yellow-100 text-yellow-700',
                'payée' => 'bg-blue-100 text-blue-700',
                'expédiée' => 'bg-purple-100 text-purple-700',
                'livrée' => 'bg-green-100 text-green-700',
                'annulée' => 'bg-red-100 text-red-600',
            ];
            $labels = [
                'en_attente' => '<i class="fas fa-hourglass-half"></i> En attente',
                'payée' => '<i class="fas fa-credit-card"></i> Payée',
                'expédiée' => '<i class="fas fa-truck"></i> Expédiée',
                'livrée' => '<i class="fas fa-box-open"></i> Livrée',
                'annulée' => '<i class="fas fa-times-circle"></i> Annulée',
            ];
        @endphp

        <div class="bg-white rounded-3xl shadow-sm overflow-hidden">

            {{-- Header --}}
            <div class="bg-orange-600 text-white px-8 py-6 flex justify-between items-center">
                <div>
                    <p class="text-orange-200 text-sm">Date de commande</p>
                    <p class="font-semibold">{{ $commande->date_commande->format('d/m/Y à H:i') }}</p>
                </div>
                <span class="px-4 py-2 rounded-full text-sm font-bold bg-white text-orange-600">
                    {{ $labels[$commande->statut] ?? $commande->statut }}
                </span>
            </div>

            {{-- Adresse --}}
            <div class="px-8 py-5 border-b border-gray-50">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-2">Livraison</p>
                <p class="text-gray-700 whitespace-pre-line text-sm">{{ $commande->adresse_livraison }}</p>
            </div>

            {{-- Produits --}}
            <div class="px-8 py-5">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-4">Produits</p>
                <div class="space-y-4">
                    @foreach ($commande->produits as $produit)
                        <div class="flex items-center gap-4">
                            <img src="{{ $produit->image_url }}" alt="{{ $produit->nom }}"
                                class="w-14 h-14 rounded-2xl object-cover">
                            <div class="flex-1">
                                <p class="font-semibold text-gray-900">{{ $produit->nom }}</p>
                                <p class="text-sm text-gray-400">
                                    {{ $produit->pivot->quantite }} ×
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
                <div class="border-t border-gray-100 mt-6 pt-5 flex justify-between items-center">
                    <span class="text-gray-400 text-sm">Paiement à la livraison</span>
                    <div class="text-right">
                        <p class="text-sm text-gray-400">Total</p>
                        <p class="text-2xl font-bold text-orange-600">
                            {{ number_format($commande->total, 0, ',', ' ') }} Ar
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
