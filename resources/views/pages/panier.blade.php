@extends('layouts.app')

@section('title', 'Mon Panier - FromaGasy')

@section('content')
    <div class="max-w-5xl mx-auto px-6 py-12">

        {{-- Titre --}}
        <div class="flex items-center gap-3 mb-2">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                class="w-8 h-8 text-primary-500">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-1.684 2.155-3.422 3.032-5.23L7.5 14.25zM7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
            </svg>
            <h1 class="font-serif text-4xl font-bold text-brun-900">Mon Panier</h1>
        </div>
        <p class="text-brun-400 mb-10">{{ $count }} article(s) dans votre panier</p>

        {{-- Message flash --}}
        @if (session('success'))
            <div
                class="bg-green-50 border border-green-200 text-green-700
                        px-6 py-4 rounded-2xl mb-8 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if (empty($items))
            {{-- Panier vide --}}
            <div class="text-center py-24 bg-white rounded-3xl shadow-sm border border-beige-200">
                <div
                    class="w-20 h-20 bg-beige-100 rounded-full flex items-center
                            justify-center mx-auto mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-10 h-10 text-brun-400">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-1.684 2.155-3.422 3.032-5.23L7.5 14.25zM7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                    </svg>
                </div>
                <h2 class="font-serif text-2xl font-bold text-brun-800 mb-3">
                    Votre panier est vide
                </h2>
                <p class="text-brun-400 mb-8">
                    Découvrez nos fromages artisanaux et ajoutez-en au panier !
                </p>
                <a href="{{ route('produits.index') }}"
                    class="bg-primary-500 hover:bg-primary-600 active:scale-95
                          text-white px-8 py-4 rounded-2xl font-semibold transition inline-block">
                    Voir la boutique
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- Liste des produits --}}
                <div class="lg:col-span-2 space-y-4">
                    @foreach ($items as $item)
                        <div
                            class="bg-white rounded-2xl shadow-sm border border-beige-200
                                    p-5 flex gap-5 items-center">

                            {{-- Image --}}
                            @php
                                $imageUrl = $item['image'] ?? null;
                                if ($imageUrl && !str_starts_with($imageUrl, 'http')) {
                                    $imageUrl = asset('storage/' . $imageUrl);
                                } elseif (!$imageUrl) {
                                    $imageUrl =
                                        'https://picsum.photos/400/300?random=' . ($item['produit_id'] ?? rand());
                                }
                            @endphp
                            <img src="{{ $imageUrl }}"
                                onerror="this.src='https://picsum.photos/400/300?random={{ $item['produit_id'] ?? rand() }}'"
                                alt="{{ $item['nom'] }}"
                                class="w-20 h-20 rounded-xl object-cover flex-shrink-0
                                            border border-beige-200">

                            {{-- Infos --}}
                            <div class="flex-1 min-w-0">
                                <h3
                                    class="font-serif font-semibold text-lg
                                           text-brun-900 truncate">
                                    {{ $item['nom'] }}
                                </h3>
                                <p class="text-primary-600 font-bold">
                                    {{ number_format($item['prix'], 0, ',', ' ') }} Ar
                                </p>
                            </div>

                            {{-- Quantité --}}
                            <form action="{{ route('panier.update') }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="rowId" value="{{ $item['rowId'] }}">
                                <button type="button" onclick="decremente(this)"
                                    class="w-8 h-8 rounded-full bg-beige-100
                                               hover:bg-primary-100 hover:text-primary-600
                                               font-bold text-lg flex items-center
                                               justify-center transition">
                                    −
                                </button>
                                <input type="number" name="quantite" value="{{ $item['quantite'] }}" min="0"
                                    class="w-14 text-center border border-beige-300
                                              rounded-xl py-1 font-semibold text-brun-800
                                              focus:outline-none focus:ring-2
                                              focus:ring-primary-400"
                                    onchange="this.form.submit()">
                                <button type="button" onclick="incremente(this)"
                                    class="w-8 h-8 rounded-full bg-beige-100
                                               hover:bg-primary-100 hover:text-primary-600
                                               font-bold text-lg flex items-center
                                               justify-center transition">
                                    +
                                </button>
                            </form>

                            {{-- Sous-total --}}
                            <div class="text-right min-w-[90px]">
                                <p class="text-xs text-brun-400">Sous-total</p>
                                <p class="font-bold text-brun-900">
                                    {{ number_format($item['prix'] * $item['quantite'], 0, ',', ' ') }} Ar
                                </p>
                            </div>

                            {{-- Supprimer --}}
                            <form action="{{ route('panier.remove', $item['rowId']) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="text-brun-300 hover:text-red-500
                                               transition p-1 rounded-full
                                               hover:bg-red-50"
                                    title="Supprimer">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @endforeach

                    {{-- Vider le panier --}}
                    <form action="{{ route('panier.vider') }}" method="POST" class="flex justify-end">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="flex items-center gap-2 text-sm text-brun-400
                                       hover:text-red-500 transition"
                            onclick="return confirm('Vider tout le panier ?')">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                            </svg>
                            Vider le panier
                        </button>
                    </form>
                </div>

                {{-- Résumé commande --}}
                <div class="lg:col-span-1">
                    <div
                        class="bg-white rounded-2xl shadow-sm border border-beige-200
                                p-7 sticky top-24">
                        <h2 class="font-serif text-xl font-bold text-brun-900 mb-6">
                            Résumé
                        </h2>

                        <div class="space-y-3 mb-6 text-sm text-brun-600">
                            <div class="flex justify-between">
                                <span>Articles ({{ $count }})</span>
                                <span class="text-brun-800 font-medium">
                                    {{ number_format($total, 0, ',', ' ') }} Ar
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span>Livraison</span>
                                <span class="text-green-600 font-semibold">Gratuite</span>
                            </div>
                            <div
                                class="border-t border-beige-200 pt-3 flex justify-between
                                        text-lg font-bold text-brun-900">
                                <span>Total</span>
                                <span class="text-primary-600">
                                    {{ number_format($total, 0, ',', ' ') }} Ar
                                </span>
                            </div>
                        </div>

                        @auth
                            <a href="{{ route('checkout.create') }}"
                                class="block text-center bg-primary-500 hover:bg-primary-600 text-white py-4 rounded-2xl font-semibold transition">
                                Passer commande →
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                                class="block text-center bg-primary-500 hover:bg-primary-600
                                      active:scale-95 text-white py-4 rounded-2xl
                                      font-semibold text-lg transition mb-3">
                                Se connecter pour commander
                            </a>
                            <p class="text-xs text-center text-brun-400">
                                Votre panier sera conservé
                            </p>
                        @endauth

                        <a href="{{ route('produits.index') }}"
                            class="flex items-center justify-center gap-1 mt-4
                                  text-brun-400 hover:text-primary-600 transition
                                  text-sm group">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor"
                                class="w-4 h-4 group-hover:-translate-x-1 transition-transform">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                            </svg>
                            Continuer mes achats
                        </a>
                    </div>
                </div>

            </div>
        @endif
    </div>

    <script>
        function decremente(btn) {
            const input = btn.parentElement.querySelector('input[name="quantite"]');
            const val = parseInt(input.value);
            if (val > 0) {
                input.value = val - 1;
                input.form.submit();
            }
        }

        function incremente(btn) {
            const input = btn.parentElement.querySelector('input[name="quantite"]');
            input.value = parseInt(input.value) + 1;
            input.form.submit();
        }
    </script>
@endsection
