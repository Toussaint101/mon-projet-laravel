@extends('layouts.app')

@section('title', 'Finaliser ma commande - FromaGasy')

@section('content')
    <div class="max-w-5xl mx-auto px-6 py-12">

        <h1 class="text-4xl font-bold mb-2">Finaliser ma commande</h1>
        <p class="text-gray-500 mb-10">Vérifiez votre panier et entrez votre adresse de livraison</p>

        {{-- Erreurs --}}
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-2xl px-6 py-4 mb-8">
                @foreach ($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-2xl px-6 py-4 mb-8">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- FORMULAIRE LIVRAISON --}}
                <div class="lg:col-span-2 space-y-6">

                    <div class="bg-white rounded-3xl shadow-sm p-8">
                        <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
                            📦 Informations de livraison
                        </h2>

                        <div class="space-y-5">

                            {{-- Nom complet --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Nom complet <span class="text-red-500"></span>
                                </label>
                                <input type="text" name="nom_complet" value="{{ old('nom_complet', $user->name ?? '') }}"
                                    required placeholder="Ex : Jean Rakoto"
                                    class="w-full border border-gray-200 rounded-2xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-400 transition">
                            </div>

                            {{-- Téléphone --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Téléphone <span class="text-red-500"></span>
                                </label>
                                <input type="text" name="telephone" value="{{ old('telephone') }}" required
                                    placeholder="Ex : +261 34 00 000 00"
                                    class="w-full border border-gray-200 rounded-2xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-400 transition">
                            </div>

                            {{-- Adresse --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Adresse de livraison <span class="text-red-500"></span>
                                </label>
                                <textarea name="adresse_livraison" rows="4" required placeholder="Rue, quartier, ville..."
                                    class="w-full border border-gray-200 rounded-2xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-400 transition">{{ old('adresse_livraison') }}</textarea>
                            </div>

                            {{-- Note optionnelle --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Note pour la livraison <span class="text-gray-400">(optionnel)</span>
                                </label>
                                <input type="text" name="note" placeholder="Ex : Sonner au portail bleu"
                                    class="w-full border border-gray-200 rounded-2xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-400 transition">
                            </div>

                        </div>
                    </div>

                    {{-- Récapitulatif produits --}}
                    <div class="bg-white rounded-3xl shadow-sm p-8">
                        <h2 class="text-xl font-bold mb-6"><i class="fas fa-cheese text-primary-500"></i> Récapitulatif de
                            la commande</h2>

                        <div class="space-y-4">
                            @foreach ($items as $item)
                                <div class="flex items-center gap-4 py-3 border-b border-gray-50 last:border-0">
                                    <img src="{{ $item['image'] ? (Str::startsWith($item['image'], 'http') ? $item['image'] : asset('storage/' . $item['image'])) : 'https://picsum.photos/seed/1/60/60' }}"
                                        onerror="this.src='https://picsum.photos/seed/1/60/60'"
                                        class="w-16 h-16 rounded-2xl object-cover flex-shrink-0">
                                    <div class="flex-1">
                                        <p class="font-semibold text-gray-900">{{ $item['nom'] }}</p>
                                        <p class="text-sm text-gray-400">
                                            {{ number_format($item['prix'], 0, ',', ' ') }} Ar × {{ $item['quantite'] }}
                                        </p>
                                    </div>
                                    <p class="font-bold text-gray-900">
                                        {{ number_format($item['prix'] * $item['quantite'], 0, ',', ' ') }} Ar
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>

                {{-- RÉSUMÉ + BOUTON --}}
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-3xl shadow-sm p-8 sticky top-24">
                        <h2 class="text-xl font-bold mb-6">Total</h2>

                        <div class="space-y-3 mb-8 text-sm text-gray-600">
                            <div class="flex justify-between">
                                <span>Sous-total</span>
                                <span>{{ number_format($total, 0, ',', ' ') }} Ar</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Livraison</span>
                                <span class="text-green-600 font-medium">Gratuite</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Paiement</span>
                                <span class="font-medium">À la livraison</span>
                            </div>
                            <div class="border-t pt-4 flex justify-between text-xl font-bold text-gray-900">
                                <span>Total</span>
                                <span class="text-primary-500">{{ number_format($total, 0, ',', ' ') }} Ar</span>
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full bg-primary-500 hover:bg-primary-600 text-white py-5 rounded-2xl font-bold text-lg transition">
                            <i class="fas fa-check-circle"></i> Confirmer la commande
                        </button>

                        <a href="{{ route('panier.index') }}"
                            class="block text-center text-gray-400 hover:text-gray-600 text-sm mt-4 transition">
                            ← Retour au panier
                        </a>
                    </div>
                </div>

            </div>
        </form>
    </div>
@endsection
