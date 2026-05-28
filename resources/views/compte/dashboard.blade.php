@extends('layouts.app')

@section('title', 'Mon tableau de bord')

@section('content')
    <div class="max-w-6xl mx-auto px-6 py-10 bg-[#FDF8F3] min-h-screen">

        {{-- Header --}}
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">
                    Bonjour, {{ $user->name }} 👋
                </h1>
                <p class="text-gray-600 mt-1">Bienvenue dans votre espace personnel</p>
            </div>
            <a href="{{ route('produits.index') }}"
                class="bg-[#D99018] hover:bg-[#C08010] text-white px-6 py-3 rounded-xl font-semibold text-sm transition shadow-md">
                <i class="fas fa-cheese"></i> Boutique
            </a>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-10">
            <div class="bg-white rounded-2xl shadow-sm p-6 border-l-4 border-[#D99018]">
                <p class="text-sm text-gray-500 mb-1">Total commandes</p>
                <p class="text-4xl font-bold text-gray-900">{{ $stats['total_commandes'] }}</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm p-6 border-l-4 border-[#D99018]">
                <p class="text-sm text-gray-500 mb-1">En cours</p>
                <p class="text-4xl font-bold text-gray-900">{{ $stats['commandes_en_cours'] }}</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm p-6 border-l-4 border-[#D99018]">
                <p class="text-sm text-gray-500 mb-1">Total dépensé</p>
                <p class="text-4xl font-bold text-[#D99018]">
                    {{ number_format($stats['total_depense'], 0, ',', ' ') }} Ar
                </p>
            </div>
        </div>

        {{-- Dernières commandes --}}
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
            <div class="flex items-center justify-between px-8 py-5 border-b border-gray-100 bg-[#FAF6F1]">
                <h2 class="text-lg font-bold text-gray-900">Dernières commandes</h2>
                <a href="{{ route('compte.commandes') }}"
                    class="text-sm text-[#D99018] hover:text-[#C08010] font-semibold hover:underline">
                    Voir tout →
                </a>
            </div>

            @if ($dernieresCommandes->isEmpty())
                <div class="text-center py-16">
                    <div class="text-6xl mb-4">🛒</div>
                    <p class="text-gray-500">Vous n'avez pas encore de commandes.</p>
                    <a href="{{ route('produits.index') }}"
                        class="inline-block mt-4 bg-[#D99018] hover:bg-[#C08010] text-white px-6 py-3 rounded-xl text-sm font-semibold transition shadow-md">
                        Commander maintenant
                    </a>
                </div>
            @else
                <div class="divide-y divide-gray-100">
                    @foreach ($dernieresCommandes as $commande)
                        <div class="flex items-center justify-between px-8 py-4 hover:bg-[#FAF6F1] transition">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-10 h-10 bg-[#FDEBD0] rounded-xl flex items-center justify-center text-[#D99018] font-bold text-sm">
                                    #{{ str_pad($commande->id, 3, '0', STR_PAD_LEFT) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900 text-sm">
                                        Commande #{{ str_pad($commande->id, 5, '0', STR_PAD_LEFT) }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        {{ $commande->date_commande->format('d/m/Y à H:i') }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-6">
                                {{-- Statut --}}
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
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-semibold {{ $couleurs[$commande->statut] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ $labels[$commande->statut] ?? $commande->statut }}
                                </span>

                                <span class="font-bold text-gray-900 text-sm">
                                    {{ number_format($commande->total, 0, ',', ' ') }} Ar
                                </span>

                                <a href="{{ route('compte.commandes.show', $commande) }}"
                                    class="text-xs text-[#D99018] hover:text-[#C08010] font-semibold hover:underline">
                                    Détail →
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Liens rapides --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6">
            <a href="{{ route('compte.profil') }}"
                class="bg-white rounded-2xl shadow-sm p-6 flex items-center gap-4 hover:shadow-md transition border border-gray-100 group">
                <div
                    class="w-12 h-12 bg-[#FDEBD0] rounded-xl flex items-center justify-center text-2xl group-hover:bg-[#D99018] group-hover:text-white transition">
                    👤
                </div>
                <div>
                    <p class="font-semibold text-gray-900">Mon profil</p>
                    <p class="text-sm text-gray-500">Modifier mes informations</p>
                </div>
            </a>
            <a href="{{ route('compte.commandes') }}"
                class="bg-white rounded-2xl shadow-sm p-6 flex items-center gap-4 hover:shadow-md transition border border-gray-100 group">
                <div
                    class="w-12 h-12 bg-[#FDEBD0] rounded-xl flex items-center justify-center text-2xl group-hover:bg-[#D99018] group-hover:text-white transition">
                    📦
                </div>
                <div>
                    <p class="font-semibold text-gray-900">Mes commandes</p>
                    <p class="text-sm text-gray-500">Historique complet</p>
                </div>
            </a>
        </div>

    </div>
@endsection
