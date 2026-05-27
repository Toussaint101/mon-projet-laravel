@extends('layouts.app')

@section('title', $produit->nom)

@section('content')
    <div class="max-w-7xl mx-auto px-6 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

            {{-- Image principale --}}
            <div class="sticky top-8">
                <div class="relative rounded-2xl overflow-hidden bg-beige-100" style="height: 480px;">
                    src="{{ $produit->image_url }}"

                    alt="{{ $produit->nom }}"
                    class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                    onerror="this.src='https://placehold.co/600x600/f9edcc/d4891a?text={{ urlencode($produit->nom) }}'">

                    {{-- Badge catégorie --}}
                    @if ($produit->category)
                        <span
                            class="absolute top-4 left-4 bg-primary-100 text-primary-700
                                     text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider">
                            {{ $produit->category->nom }}
                        </span>
                    @endif

                    {{-- Badge stock faible --}}
                    @if ($produit->stock <= 3 && $produit->stock > 0)
                        <span
                            class="absolute top-4 right-4 bg-red-500 text-white
                                     text-xs font-bold px-3 py-1 rounded-full">
                            Plus que {{ $produit->stock }} !
                        </span>
                    @endif
                </div>
            </div>

            {{-- Détails du produit --}}
            <div>

                {{-- Badge catégorie --}}
                <span
                    class="inline-block px-4 py-2 bg-primary-100 text-primary-700
                             rounded-full text-sm font-medium mb-4">
                    {{ $produit->category->nom ?? 'Fromage artisanal' }}
                </span>

                {{-- Nom & Prix --}}
                <h1 class="font-serif text-4xl md:text-5xl font-bold text-brun-900 mb-2">
                    {{ $produit->nom }}
                </h1>
                <div class="text-4xl font-bold text-primary-600 font-serif mb-6">
                    {{ number_format($produit->prix, 0, ',', ' ') }} Ar
                </div>

                <p class="text-brun-600 text-lg leading-relaxed mb-8">
                    {{ $produit->description }}
                </p>

                {{-- Informations techniques --}}
                <div class="grid grid-cols-2 gap-4 mb-8">
                    @if ($produit->affinage)
                        <div class="bg-white border border-beige-200 p-5 rounded-2xl shadow-sm">
                            <p class="text-xs uppercase tracking-widest text-brun-400 mb-1">Affinage</p>
                            <p class="font-semibold text-brun-800">{{ $produit->affinage }}</p>
                        </div>
                    @endif

                    @if ($produit->origine_lait)
                        <div class="bg-white border border-beige-200 p-5 rounded-2xl shadow-sm">
                            <p class="text-xs uppercase tracking-widest text-brun-400 mb-1">Origine du lait</p>
                            <p class="font-semibold text-brun-800">{{ $produit->origine_lait }}</p>
                        </div>
                    @endif

                    <div class="bg-white border border-beige-200 p-5 rounded-2xl shadow-sm">
                        <p class="text-xs uppercase tracking-widest text-brun-400 mb-1">Stock disponible</p>
                        <p class="font-bold text-2xl {{ $produit->stock > 10 ? 'text-green-600' : 'text-red-500' }}">
                            {{ $produit->stock }} unités
                        </p>
                    </div>
                </div>

                {{-- Ingrédients --}}
                <div class="mb-8">
                    <h3 class="font-serif font-semibold text-xl text-brun-900 mb-4 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-5 h-5 text-primary-500">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5" />
                        </svg>
                        Ingrédients
                    </h3>
                    <div class="bg-white border border-beige-200 rounded-2xl p-6 text-brun-700">
                        <ul class="list-disc list-inside space-y-2 text-sm">
                            <li>Lait frais de vache (100% Madagascar)</li>
                            <li>Ferments naturels</li>
                            <li>Sel marin</li>
                            @if ($produit->affinage)
                                <li>Affinage naturel {{ $produit->affinage }}</li>
                            @endif
                        </ul>
                    </div>
                </div>

                {{-- Recettes suggérées --}}
                <div class="mb-8">
                    <h3 class="font-serif font-semibold text-xl text-brun-900 mb-4 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-5 h-5 text-primary-500">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18" />
                        </svg>
                        Recettes suggérées avec ce fromage
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div
                            class="bg-white border border-beige-200 rounded-2xl p-5
                                    hover:border-primary-300 hover:shadow-sm transition">
                            <p class="font-semibold text-brun-800">
                                Salade méditerranéenne au {{ $produit->nom }}
                            </p>
                            <p class="text-sm text-brun-500 mt-1">
                                Tomates, olives, basilic, huile d'olive
                            </p>
                        </div>
                        <div
                            class="bg-white border border-beige-200 rounded-2xl p-5
                                    hover:border-primary-300 hover:shadow-sm transition">
                            <p class="font-semibold text-brun-800">
                                Burger gourmand au {{ $produit->nom }}
                            </p>
                            <p class="text-sm text-brun-500 mt-1">
                                Pain artisanal, viande, oignons caramélisés
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Formulaire panier --}}
                <form action="{{ route('panier.add', $produit) }}" method="POST">
                    @csrf

                    {{-- Sélecteur quantité --}}
                    <div class="flex items-center gap-4 mb-6">
                        <label class="text-sm font-medium text-brun-700">Quantité :</label>
                        <div
                            class="flex items-center border border-beige-300
                                    rounded-xl overflow-hidden bg-white">
                            <button type="button" onclick="decremente()"
                                class="w-10 h-10 flex items-center justify-center
                                           text-brun-600 hover:bg-beige-100
                                           transition font-bold text-lg">
                                −
                            </button>
                            <input type="number" name="quantite" id="quantite" value="1" min="1"
                                max="{{ $produit->stock }}"
                                class="w-16 text-center border-0 focus:ring-0
                                          font-semibold text-sm text-brun-800">
                            <button type="button" onclick="incremente()"
                                class="w-10 h-10 flex items-center justify-center
                                           text-brun-600 hover:bg-beige-100
                                           transition font-bold text-lg">
                                +
                            </button>
                        </div>
                        <span class="text-xs text-brun-400">
                            {{ $produit->stock }} en stock
                        </span>
                    </div>

                    {{-- ✅ Bouton corrigé : terracotta → primary --}}
                    @if ($produit->stock > 0)
                        <button type="submit"
                            class="w-full bg-primary-500 hover:bg-primary-600 active:scale-95
                                       text-white font-semibold py-4 rounded-2xl transition-all
                                       flex items-center justify-center gap-3 text-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-1.684 2.155-3.422 3.032-5.23L7.5 14.25zM7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                            </svg>
                            Ajouter au panier
                        </button>
                    @else
                        <button disabled
                            class="w-full bg-beige-300 text-brun-400 font-semibold
                                       py-4 rounded-2xl cursor-not-allowed text-lg">
                            Rupture de stock
                        </button>
                    @endif
                </form>

                {{-- ✅ Bouton retour corrigé --}}
                <a href="{{ route('produits.index') }}"
                    class="flex items-center justify-center gap-2 mt-6
                          text-brun-400 hover:text-primary-600 transition-colors
                          text-sm font-medium group">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-4 h-4 group-hover:-translate-x-1 transition-transform">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    Retour à la boutique
                </a>
            </div>
        </div>
    </div>

    <script>
        function decremente() {
            const input = document.getElementById('quantite');
            if (parseInt(input.value) > 1) input.value = parseInt(input.value) - 1;
        }

        function incremente() {
            const input = document.getElementById('quantite');
            if (parseInt(input.value) < parseInt(input.max)) input.value = parseInt(input.value) + 1;
        }
    </script>

@endsection
