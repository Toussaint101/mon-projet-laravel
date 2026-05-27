@extends('layouts.app')

@section('title', 'Boutique - Tous nos fromages')

@section('content')
    <div class="max-w-7xl mx-auto px-6 py-12">
        <h1 class="text-4xl font-bold mb-2">Notre boutique</h1>
        <p class="text-gray-600 mb-12">Tous nos fromages artisanaux • Livraison rapide à Antananarivo et environs</p>

        <!-- CARTES CENTRÉES -->
        <div class="flex flex-wrap justify-center gap-8">
            @foreach ($produits as $produit)
                <div class="w-full max-w-[340px] bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl transition">

                    <!-- Image -->
                    <img src="{{ $produit->image ?? 'https://picsum.photos/id/1015/600/400' }}" alt="{{ $produit->nom }}"
                        class="w-full h-64 object-cover">

                    <div class="p-6">

                        <!-- Badge catégorie + Prix -->
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-xs font-medium px-5 py-1.5 bg-orange-100 text-orange-700 rounded-3xl">
                                {{ $produit->category?->nom ?? 'Fromage' }}
                            </span>
                            <span class="font-bold text-3xl text-orange-600">{{ $produit->prix_formate }}</span>
                        </div>

                        <!-- Nom -->
                        <h3 class="font-semibold text-2xl mb-3">{{ $produit->nom }}</h3>

                        <!-- Description -->
                        <p class="text-gray-600 line-clamp-3 mb-8">
                            {{ $produit->description }}
                        </p>

                        {{-- Bouton Voir le détail --}}
                        <a href="{{ route('produits.show', $produit) }}"
                            class="w-full block text-center bg-primary-500 hover:bg-primary-600
          text-white font-semibold py-3 rounded-2xl transition-all
          active:scale-95">
                            Voir le détail
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-12 flex justify-center">
            {{ $produits->links() }}
        </div>
    </div>
@endsection
