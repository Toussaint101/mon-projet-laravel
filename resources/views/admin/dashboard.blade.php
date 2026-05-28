@extends('admin.layouts.app')

@section('title', 'Tableau de bord')
@section('subtitle', 'Vue d\'ensemble de FromaGasy')

@section('content')

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Commandes</p>
            <p class="text-3xl font-bold text-gray-900">{{ $stats['total_commandes'] }}</p>
            <p class="text-xs text-[#D99018] mt-1"><i class="fas fa-hourglass-half"></i> {{ $stats['commandes_en_attente'] }}
                en attente</p>
        </div>
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Produits</p>
            <p class="text-3xl font-bold text-gray-900">{{ $stats['total_produits'] }}</p>
            <p class="text-xs text-gray-500 mt-1">{{ $stats['total_categories'] }} catégories</p>
        </div>
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Clients</p>
            <p class="text-3xl font-bold text-gray-900">{{ $stats['total_clients'] }}</p>
            <p class="text-xs text-gray-500 mt-1">Comptes enregistrés</p>
        </div>
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-[#D99018] bg-[#FDF8F3]">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Chiffre d'affaires</p>
            <p class="text-2xl font-bold text-[#D99018]">{{ number_format($stats['chiffre_affaires'], 0, ',', ' ') }} Ar
            </p>
            <p class="text-xs text-red-500 mt-1">✉️ {{ $stats['contacts_non_lus'] }} message(s) non lu(s)</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Dernières commandes --}}
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
            <div class="flex justify-between items-center px-6 py-4 border-b border-gray-100 bg-[#FAF6F1]">
                <h2 class="font-bold text-gray-900">Dernières commandes</h2>
                <a href="{{ route('admin.commandes.index') }}"
                    class="text-xs text-[#D99018] hover:text-[#C08010] font-semibold hover:underline">Voir tout
                    →</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($dernieresCommandes as $commande)
                    @php
                        $couleurs = [
                            'en_attente' => 'bg-yellow-100 text-yellow-700',
                            'payée' => 'bg-blue-100 text-blue-700',
                            'expédiée' => 'bg-purple-100 text-purple-700',
                            'livrée' => 'bg-green-100 text-green-700',
                            'annulée' => 'bg-red-100 text-red-600',
                        ];
                        $labels = [
                            'en_attente' => 'En attente',
                            'payée' => 'Payée',
                            'expédiée' => 'Expédiée',
                            'livrée' => 'Livrée',
                            'annulée' => 'Annulée',
                        ];
                    @endphp
                    <div class="flex items-center justify-between px-6 py-3 hover:bg-[#FAF6F1] transition">
                        <div>
                            <p class="text-sm font-semibold">#{{ str_pad($commande->id, 5, '0', STR_PAD_LEFT) }}</p>
                            <p class="text-xs text-gray-500">{{ $commande->user->name ?? 'Invité' }}</p>
                        </div>
                        <span class="px-2 py-1 rounded-lg text-xs font-medium {{ $couleurs[$commande->statut] ?? '' }}">
                            {{ $labels[$commande->statut] ?? $commande->statut }}
                        </span>
                        <span class="text-sm font-bold text-gray-900">{{ number_format($commande->total, 0, ',', ' ') }}
                            Ar</span>
                        <a href="{{ route('admin.commandes.show', $commande) }}"
                            class="text-xs text-[#D99018] hover:text-[#C08010] font-semibold hover:underline">Détail</a>
                    </div>
                @empty
                    <p class="px-6 py-8 text-center text-gray-500 text-sm">Aucune commande</p>
                @endforelse
            </div>
        </div>

        {{-- Messages non lus --}}
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
            <div class="flex justify-between items-center px-6 py-4 border-b border-gray-100 bg-[#FAF6F1]">
                <h2 class="font-bold text-gray-900">Messages non lus</h2>
                <a href="{{ route('admin.contacts.index') }}"
                    class="text-xs text-[#000000] hover:text-[#C08010] font-semibold hover:underline">Voir tout
                    →</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($derniersContacts as $contact)
                    <div class="px-6 py-4 hover:bg-[#FAF6F1] transition">
                        <p class="text-sm font-semibold text-gray-900">{{ $contact->nom }}</p>
                        <p class="text-xs text-gray-500 mb-1">{{ $contact->email }}</p>
                        <p class="text-xs text-gray-600 line-clamp-2">{{ $contact->message }}</p>
                    </div>
                @empty
                    <p class="px-6 py-8 text-center text-gray-500 text-sm"><i class="fas fa-check-circle"></i> Aucun message
                        non lu</p>
                @endforelse
            </div>
        </div>

    </div>
@endsection
