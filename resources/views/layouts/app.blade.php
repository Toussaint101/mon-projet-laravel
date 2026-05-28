<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FromaGasy — Fromages Artisanaux de Madagascar')</title>
    <meta name="description" content="@yield('description', 'Fromages artisanaux fabriqués à Madagascar avec passion. Livraison à Antananarivo.')">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-creme-100 min-h-screen flex flex-col">

    <nav x-data="{ open: false }" class="bg-white border-b border-beige-200 sticky top-0 z-50 shadow-sm">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 md:h-20">

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center group">
                    <img src="{{ asset('images/logo.png') }}" alt="FromaGasy"
                        class="h-25 w-auto object-contain group-hover:scale-105 transition" style="max-width: 120px;">
                </a>

                {{-- Menu Desktop --}}
                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('home') }}"
                        class="nav-link pb-1 {{ request()->routeIs('home') ? 'text-primary-600 after:w-full' : '' }}">
                        Accueil
                    </a>
                    <a href="{{ route('produits.index') }}"
                        class="nav-link pb-1 {{ request()->routeIs('produits*') ? 'text-primary-600 after:w-full' : '' }}">
                        Produits
                    </a>
                    <a href="{{ route('a-propos') }}"
                        class="nav-link pb-1 {{ request()->routeIs('a-propos') ? 'text-primary-600 after:w-full' : '' }}">
                        À propos
                    </a>
                    <a href="{{ route('boutique') }}"
                        class="nav-link pb-1 {{ request()->routeIs('boutique') ? 'text-primary-600 after:w-full' : '' }}">
                        Boutique
                    </a>
                    <a href="{{ route('contact.create') }}"
                        class="nav-link pb-1 {{ request()->routeIs('contact*') ? 'text-primary-600 after:w-full' : '' }}">
                        Contact
                    </a>
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-2">

                    {{-- Icône Panier SVG professionnel --}}
                    <a href="{{ route('panier.index') }}"
                        class="relative flex items-center justify-center w-10 h-10 bg-gray-100 hover:bg-primary-50 rounded-full transition text-brun-700 hover:text-primary-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9m-9-4h4" />
                        </svg>
                        @php
                            try {
                                $cartCount = app(\App\Services\CartService::class)->count();
                            } catch (\Exception $e) {
                                $cartCount = 0;
                            }
                        @endphp
                        @if ($cartCount > 0)
                            <span
                                class="absolute -top-0.5 -right-0.5 bg-primary-500 text-white
                         text-[10px] font-bold w-4 h-4 rounded-full flex items-center
                         justify-center leading-none">
                                {{ $cartCount > 9 ? '9+' : $cartCount }}
                            </span>
                        @endif
                    </a>

                    {{-- Auth Desktop --}}
                    @auth
                        <div class="hidden md:flex items-center gap-2">

                            {{-- Avatar + Infos --}}
                            <div
                                class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-full
                        bg-gray-50 border border-gray-200 hover:border-primary-200
                        hover:bg-primary-50 transition cursor-default">

                                {{-- Avatar initiale --}}
                                <div
                                    class="w-7 h-7 rounded-full flex items-center justify-center
                            text-white text-xs font-bold flex-shrink-0
                            {{ Auth::user()->isAdmin() ? 'bg-brun-700' : 'bg-primary-500' }}">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>

                                {{-- Nom + Rôle sur 2 lignes --}}
                                <div class="hidden lg:flex flex-col leading-tight">
                                    <span class="text-xs font-semibold text-gray-800 whitespace-nowrap">
                                        {{ Auth::user()->name }}
                                    </span>
                                    <span
                                        class="text-[10px] font-medium
                                 {{ Auth::user()->isAdmin() ? 'text-brun-600' : 'text-primary-500' }}">
                                        {{ Auth::user()->isAdmin() ? 'Administrateur' : 'Client' }}
                                    </span>
                                </div>
                            </div>

                            {{-- Lien Dashboard selon rôle --}}
                            @if (Auth::user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}"
                                    class="flex items-center gap-1.5 text-xs font-semibold
                           bg-brun-700 hover:bg-brun-800 text-white
                           px-3 py-2 rounded-full transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0
                                                                                                                     002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0
                                                                                                                     001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0
                                                                                                                     00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724
                                                                                                                     0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724
                                                                                                                     1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724
                                                                                                                     1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724
                                                                                                                     1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608
                                                                                                                     2.296.07 2.572-1.065z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    Admin
                                </a>
                            @else
                                <a href="{{ route('compte.dashboard') }}"
                                    class="flex items-center gap-1.5 text-xs font-medium
                           text-gray-600 hover:text-primary-600
                           px-3 py-2 rounded-full hover:bg-primary-50 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0
                                                                                                                     00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    Mon compte
                                </a>
                            @endif

                            {{-- Bouton Déconnexion --}}
                            <form method="POST" action="{{ route('logout') }}" id="logout-form">@csrf</form>
                            <button onclick="confirmerDeconnexion()"
                                class="flex items-center gap-1.5 text-xs font-medium text-gray-400
                       hover:text-red-500 px-2 py-2 rounded-full hover:bg-red-50 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0
                                                                                                                 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                <span class="hidden lg:inline">Déconnexion</span>
                            </button>

                        </div>
                    @else
                        {{-- Non connecté --}}
                        <a href="{{ route('login') }}"
                            class="hidden md:flex items-center gap-1.5 text-sm font-medium
                   text-gray-600 hover:text-primary-600 transition px-2 py-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0
                                                                                                             01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                            </svg>
                            Se connecter
                        </a>
                        <a href="{{ route('register') }}" class="hidden md:block btn-primary text-sm py-2 px-5">
                            S'inscrire
                        </a>
                    @endauth

                    {{-- Burger mobile --}}
                    <button @click="open = !open"
                        class="md:hidden w-10 h-10 flex items-center justify-center
               rounded-full bg-gray-100 text-gray-700 hover:bg-gray-200 transition">
                        <svg x-show="!open" class="w-5 h-5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg x-show="open" class="w-5 h-5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                </div>
                {{-- Burger --}}
                <button @click="open = !open"
                    class="md:hidden w-10 h-10 flex items-center justify-center rounded-full bg-beige-100 text-brun-700">
                    <svg x-show="!open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
        </div>

        {{-- Menu Mobile --}}
        <div x-show="open" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
            class="md:hidden bg-white border-t border-beige-200 px-4 py-4 space-y-2">
            <a href="{{ route('home') }}"
                class="block py-2 text-sm font-medium text-brun-700 hover:text-primary-600">Accueil</a>
            <a href="{{ route('produits.index') }}"
                class="block py-2 text-sm font-medium text-brun-700 hover:text-primary-600">Produits</a>
            <a href="{{ route('boutique') }}"
                class="block py-2 text-sm font-medium text-brun-700 hover:text-primary-600">Boutique</a>
            <a href="{{ route('a-propos') }}"
                class="block py-2 text-sm font-medium text-brun-700 hover:text-primary-600">À propos</a>
            <a href="{{ route('contact.create') }}"
                class="block py-2 text-sm font-medium text-brun-700 hover:text-primary-600">Contact</a>
            @auth
                <a href="{{ route('compte.dashboard') }}" class="block py-2 text-sm font-medium text-primary-600">👤 Mon
                    compte</a>
            @else
                <a href="{{ route('login') }}" class="block py-2 text-sm font-medium text-brun-700">Se connecter</a>
                <a href="{{ route('register') }}" class="block btn-primary text-center text-sm mt-2">S'inscrire</a>
            @endauth
        </div>
    </nav>
    {{-- ========== FLASH MESSAGES ========== --}}
    @if (session('success') || session('error'))
        <div class="max-w-7xl mx-auto px-4 pt-4 w-full">
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                    class="flex items-center justify-between bg-green-50 border border-green-200 text-green-700 rounded-2xl px-5 py-3 text-sm animate-fade-in">
                    <span><i class="fas fa-check-circle"></i> {{ session('success') }}</span>
                    <button @click="show = false" class="text-green-400 hover:text-green-600 ml-4"><i
                            class="fas fa-times"></i></button>
                </div>
            @endif
            @if (session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                    class="flex items-center justify-between bg-red-50 border border-red-200 text-red-600 rounded-2xl px-5 py-3 text-sm animate-fade-in">
                    <span><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</span>
                    <button @click="show = false" class="text-red-400 hover:text-red-600 ml-4"><i
                            class="fas fa-times"></i></button>
                </div>
            @endif
        </div>
    @endif

    {{-- ========== CONTENU ========== --}}
    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-brun-900 text-white mt-20">
        <div class="max-w-7xl mx-auto px-6 py-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">

                {{-- Brand --}}
                <div class="md:col-span-2">
                    <img src="{{ asset('images/logo.png') }}" alt="FromaGasy"
                        class="h-25 w-auto object-contain brightness-0 invert opacity-90 mb-4"
                        style="max-width: 200px;">
                    <p class="text-brun-300 text-sm leading-relaxed mb-6 max-w-sm">
                        Fromages artisanaux fabriqués avec passion à Madagascar,
                        en valorisant le savoir-faire local et les ressources des Hauts Plateaux.
                    </p>
                    <div class="flex gap-3">
                        <a href="#"
                            class="w-9 h-9 bg-brun-800 hover:bg-primary-500 rounded-full flex items-center justify-center text-sm transition">f</a>
                        <a href="#"
                            class="w-9 h-9 bg-brun-800 hover:bg-primary-500 rounded-full flex items-center justify-center text-sm transition">in</a>
                        <a href="#"
                            class="w-9 h-9 bg-brun-800 hover:bg-primary-500 rounded-full flex items-center justify-center text-sm transition">ig</a>
                    </div>
                </div>

                {{-- Navigation --}}
                <div>
                    <h4 class="font-semibold text-white mb-4 text-sm uppercase tracking-wider">Navigation</h4>
                    <ul class="space-y-2 text-sm text-brun-300">
                        <li><a href="{{ route('home') }}" class="hover:text-primary-400 transition">Accueil</a></li>
                        <li><a href="{{ route('produits.index') }}" class="hover:text-primary-400 transition">Nos
                                produits</a></li>
                        <li><a href="{{ route('a-propos') }}" class="hover:text-primary-400 transition">À propos</a>
                        </li>
                        <li><a href="{{ route('contact.create') }}"
                                class="hover:text-primary-400 transition">Contact</a></li>
                    </ul>
                </div>

                {{-- Contact --}}
                <div>
                    <h4 class="font-semibold text-white mb-4 text-sm uppercase tracking-wider">Contact</h4>
                    <ul class="space-y-3 text-sm text-brun-300">
                        <li class="flex items-start gap-2">
                            <span class="text-primary-400">📍</span>
                            <span>Antananarivo, Madagascar</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-primary-400">📞</span>
                            <span>+261 33 00 173 45</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-primary-400">✉️</span>
                            <span>contact@fromalagasy.com</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-primary-400"><i class="fas fa-clock"></i></span>
                            <span>Lun–Sam : 8h–18h</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div
                class="border-t border-brun-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-brun-500">
                <p>&copy; {{ date('Y') }} FromaGasy. Tous droits réservés.</p>
                <p>Fait avec <i class="fas fa-heart text-red-500"></i> à Madagascar <i class="fas fa-flag"></i></p>
            </div>
        </div>
    </footer>
    {{-- Modal déconnexion --}}
    <div id="modal-logout"
        class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center backdrop-blur-sm">
        <div class="bg-white rounded-3xl shadow-2xl p-8 max-w-sm w-full mx-4 text-center">

            <img src="{{ asset('images/logo.png') }}" alt="FromaGasy"
                class="h-12 w-auto object-contain mx-auto mb-4" style="max-width: 140px;">

            <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-primary-500" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0
                         01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
            </div>

            <h2 class="text-lg font-bold text-gray-900 mb-1">Déconnexion</h2>
            <p class="text-gray-400 text-sm mb-6">Êtes-vous sûr de vouloir vous déconnecter ?</p>

            <div class="flex gap-3">
                <button onclick="fermerModal()"
                    class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700
                       py-3 rounded-2xl font-semibold text-sm transition">
                    Annuler
                </button>
                <button onclick="document.getElementById('logout-form').submit()"
                    class="flex-1 bg-primary-500 hover:bg-primary-600 text-white
                       py-3 rounded-2xl font-semibold text-sm transition">
                    Se déconnecter
                </button>
            </div>
        </div>
    </div>
    <script>
        function confirmerDeconnexion() {
            document.getElementById('modal-logout').classList.remove('hidden');
        }

        function fermerModal() {
            document.getElementById('modal-logout').classList.add('hidden');
        }
        document.getElementById('modal-logout')?.addEventListener('click', function(e) {
            if (e.target === this) fermerModal();
        });
    </script>

    {{-- Alpine.js pour le menu mobile --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

</body>

</html>
