@extends('layouts.app')

@section('title', 'Mes commandes')

@section('content')
    <div class="max-w-5xl mx-auto px-6 py-10">

        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Mes commandes</h1>
                <p class="text-gray-400 mt-1">Historique complet de vos achats</p>
            </div>
            <a href="{{ route('compte.dashboard') }}" class="text-sm text-gray-500 hover:text-orange-600 transition">
                ← Tableau de bord
            </a>
        </div>

        @if ($commandes->isEmpty())
            <div class="bg-white rounded-3xl shadow-sm text-center py-20">
                <div class="text-7xl mb-4">📦</div>
                <p class="text-xl font-semibold text-gray-700 mb-2">Aucune commande</p>
                <p class="text-gray-400 mb-6">Vous n'avez pas encore passé de commande.</p>
                <a href="{{ route('produits.index') }}"
                    class="bg-primary-500 hover:bg-primary-600 text-white px-8 py-3 rounded-2xl font-semibold transition">
                    Voir la boutique
                </a>
            </div>
        @else
            <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
                <div class="divide-y divide-gray-50">
                    @foreach ($commandes as $commande)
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
                        <div class="p-6 hover:bg-gray-50 transition">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-3">
                                    <span class="font-bold text-gray-900">
                                        Commande #{{ str_pad($commande->id, 5, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <span
                                        class="px-3 py-1 rounded-full text-xs font-semibold {{ $couleurs[$commande->statut] ?? 'bg-gray-100 text-gray-600' }}">
                                        {{ $labels[$commande->statut] ?? $commande->statut }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-6">
                                    <span class="font-bold text-orange-600">
                                        {{ number_format($commande->total, 0, ',', ' ') }} Ar
                                    </span>
                                    <a href="{{ route('compte.commandes.show', $commande) }}"
                                        class="text-sm bg-orange-50 hover:bg-orange-100 text-orange-600 px-4 py-2 rounded-xl font-medium transition">
                                        Voir le détail →
                                    </a>
                                </div>
                            </div>

                            {{-- Produits --}}
                            <div class="flex items-center gap-3 mt-2">
                                @foreach ($commande->produits->take(3) as $produit)
                                    <div
                                        class="flex items-center gap-2 bg-gray-50 rounded-xl px-3 py-1.5 text-xs text-gray-600">
                                        <img src="{{ $produit->image_url }}" class="w-6 h-6 rounded-lg object-cover">
                                        {{ $produit->nom }}
                                        <span class="text-gray-400">×{{ $produit->pivot->quantite }}</span>
                                    </div>
                                @endforeach
                                @if ($commande->produits->count() > 3)
                                    <span class="text-xs text-gray-400">
                                        +{{ $commande->produits->count() - 3 }} autre(s)
                                    </span>
                                @endif
                            </div>

                            <p class="text-xs text-gray-400 mt-2">
                                {{ $commande->date_commande->format('d/m/Y à H:i') }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Pagination --}}
            <div class="mt-6">
                {{ $commandes->links() }}
            </div>
        @endif
    </div>
@endsection
