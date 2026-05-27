@props(['produit'])

<div
    class="group bg-white rounded-2xl overflow-hidden shadow-sm
            hover:shadow-xl transition-all duration-300 hover:-translate-y-1
            flex flex-col border border-beige-200">

    {{-- Image --}}
    <div class="relative overflow-hidden h-56">
        <img src="{{ $produit->image_url }}" alt="{{ $produit->nom }}"
            class="w-full h-full object-cover group-hover:scale-105
                        transition-transform duration-500">

        {{-- Badge catégorie --}}
        @if ($produit->category)
            <span
                class="absolute top-4 left-4 bg-primary-100 text-primary-700
                         text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider">
                {{ $produit->category->nom }}
            </span>
        @endif

        {{-- Badge stock faible --}}
        @if (isset($produit->stock) && $produit->stock <= 3 && $produit->stock > 0)
            <span
                class="absolute top-4 right-4 bg-red-100 text-red-600
                         text-xs font-bold px-2 py-1 rounded-full">
                Plus que {{ $produit->stock }} !
            </span>
        @endif
    </div>

    {{-- Contenu --}}
    <div class="p-5 flex flex-col flex-1">

        {{-- Affinage --}}
        @if ($produit->affinage)
            <p class="text-xs text-primary-600 mb-1 font-medium flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Affiné {{ $produit->affinage }}
            </p>
        @endif

        {{-- Nom --}}
        <h3
            class="font-serif text-xl font-semibold text-brun-900 mb-2
                   group-hover:text-primary-600 transition-colors">
            {{ $produit->nom }}
        </h3>

        {{-- Description --}}
        <p class="text-brun-600 text-sm line-clamp-2 flex-1 mb-4">
            {{ $produit->description }}
        </p>

        {{-- Prix + Boutons --}}
        <div class="flex items-center justify-between mt-auto">
            <span class="text-2xl font-bold text-primary-600 font-serif">
                {{ number_format($produit->prix, 0, ',', ' ') }} Ar
            </span>

            <div class="flex gap-2">
                {{-- Ajouter au panier --}}
                <form action="{{ route('panier.add', $produit) }}" method="POST">
                    @csrf
                    <input type="hidden" name="quantite" value="1">
                    <button type="submit"
                        class="w-10 h-10 bg-primary-500 hover:bg-primary-600
                                   text-white rounded-full flex items-center
                                   justify-center transition-all active:scale-90"
                        title="Ajouter au panier">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-1.684 2.155-3.422 3.032-5.23L7.5 14.25zM7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                        </svg>
                    </button>
                </form>

                {{-- Voir détail --}}
                <a href="{{ route('produits.show', $produit) }}"
                    class="w-10 h-10 bg-beige-200 hover:bg-primary-100
                          text-brun-700 hover:text-primary-600 rounded-full
                          flex items-center justify-center transition-all"
                    title="Voir le détail">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</div>
