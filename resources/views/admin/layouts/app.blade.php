<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - FromaGasy Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#FDF8F3] min-h-screen font-sans">

    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside class="w-72 bg-white shadow-xl border-r border-gray-200 flex flex-col">
            {{-- Logo --}}
            <div class="p-6 border-b border-gray-200 flex justify-center">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" alt="FromaGasy" class="h-16 w-auto object-contain">
                </a>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 py-6 overflow-y-auto">
                <div class="px-4 mb-2">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-4 mb-3">Menu principal</p>

                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl mb-1 {{ request()->routeIs('admin.dashboard') ? 'bg-[#FDEBD0] text-[#D99018] font-semibold border-r-4 border-[#D99018]' : 'text-gray-700 hover:bg-gray-50' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                            </path>
                        </svg>
                        <span>Tableau de bord</span>
                    </a>
                </div>

                <div class="px-4 mb-2">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-4 mb-3">Catalogue</p>

                    <a href="{{ route('admin.produits.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl mb-1 {{ request()->routeIs('admin.produits.*') ? 'bg-[#FDEBD0] text-[#D99018] font-semibold border-r-4 border-[#D99018]' : 'text-gray-700 hover:bg-gray-50' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        <span>Produits</span>
                    </a>

                    <a href="{{ route('admin.categories.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl mb-1 {{ request()->routeIs('admin.categories.*') ? 'bg-[#FDEBD0] text-[#D99018] font-semibold border-r-4 border-[#D99018]' : 'text-gray-700 hover:bg-gray-50' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2z"></path>
                        </svg>
                        <span>Catégories</span>
                    </a>
                </div>

                <div class="px-4">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-4 mb-3">Gestion</p>

                    <a href="{{ route('admin.commandes.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl mb-1 {{ request()->routeIs('admin.commandes.*') ? 'bg-[#FDEBD0] text-[#D99018] font-semibold border-r-4 border-[#D99018]' : 'text-gray-700 hover:bg-gray-50' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        <span>Commandes</span>
                    </a>

                    <a href="{{ route('admin.contacts.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl mb-1 {{ request()->routeIs('admin.contacts.*') ? 'bg-[#FDEBD0] text-[#D99018] font-semibold border-r-4 border-[#D99018]' : 'text-gray-700 hover:bg-gray-50' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                            </path>
                        </svg>
                        <span>Contacts</span>
                    </a>
                </div>
            </nav>

            {{-- User section --}}
            <div class="p-6 border-t border-gray-200 bg-[#FAF6F1]">
                <div class="flex items-center gap-3 mb-4">
                    <div
                        class="w-10 h-10 rounded-full bg-[#D99018] flex items-center justify-center text-white font-bold">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-bold text-gray-900">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500">Administrateur</p>
                    </div>
                </div>
                <div class="space-y-2">
                    <a href="{{ route('home') }}"
                        class="flex items-center gap-2 text-xs text-gray-600 hover:text-[#D99018] transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Voir le site
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="flex items-center gap-2 text-xs text-red-600 hover:text-red-700 transition w-full">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                </path>
                            </svg>
                            Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Main content --}}
        <main class="flex-1 p-8">
            {{-- Header --}}
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">@yield('title')</h1>
                    <p class="text-gray-600">@yield('subtitle')</p>
                </div>
                @hasSection('actions')
                    <div class="flex gap-3">
                        @yield('actions')
                    </div>
                @endif
            </div>

            @yield('content')
        </main>
    </div>

</body>

</html>
