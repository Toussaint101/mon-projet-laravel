@extends('layouts.app')

@section('title', 'FromaGasy — Le goût authentique du fromage artisanal')

@section('content')

    {{-- ===== HERO ===== --}}
    <section class="relative min-h-screen flex items-center overflow-hidden">
        {{-- Background --}}
        <div class="absolute inset-0">
            <img src="{{ asset('images/hero-fromage.jpg') }}" alt="Fromages artisanaux FromaGasy"
                class="w-full h-full object-cover"> alt="Fromages artisanaux"
            class="w-full h-full object-cover">
            <div class="absolute inset-0"
                style="background: linear-gradient(135deg, rgba(26,20,16,0.85) 0%, rgba(45,35,24,0.6) 50%, rgba(196,115,30,0.2) 100%);">
            </div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 py-24">
            <div class="max-w-2xl animate-fade-in">
                <span
                    class="inline-block bg-terracotta-500/20 border border-terracotta-400/40 text-terracotta-300 text-xs font-semibold px-4 py-2 rounded-full mb-6 uppercase tracking-widest text-gray-300">
                    <i class="fas fa-flag"></i> Artisanat Malgache
                </span>

                <h1 class="font-serif text-5xl md:text-7xl font-bold text-white leading-tight mb-6">
                    Le goût<br>
                    <span class="text-fromage-400 italic">authentique</span><br>
                    du fromage
                </h1>

                <p class="text-gray-300 text-lg md:text-xl leading-relaxed mb-10 max-w-lg">
                    Fabriqués à la main sur les Hauts Plateaux de Madagascar,
                    nos fromages artisanaux allient tradition française et terroir local.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('produits.index') }}" class="btn-primary text-base px-8 py-4">
                        Découvrir nos fromages
                    </a>
                    <a href="{{ route('a-propos') }}"
                        class="border-2 border-white/40 hover:border-white text-white px-8 py-4 rounded-full font-semibold transition-all">
                        Notre histoire →
                    </a>
                </div>

                {{-- Stats --}}
                <div class="flex gap-8 mt-14 pt-8 border-t border-white/20">
                    <div>
                        <p class="font-serif text-3xl font-bold text-primary-400">15+</p>
                        <p class="text-creme-300 text-sm">Variétés de fromages</p>
                    </div>
                    <div>
                        <p class="font-serif text-3xl font-bold text-primary-400">100%</p>
                        <p class="text-creme-300 text-sm">Naturel & artisanal</p>
                    </div>
                    <div>
                        <p class="font-serif text-3xl font-bold text-primary-400">3+</p>
                        <p class="text-creme-300 text-sm">Années d'expertise</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Scroll indicator --}}
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 text-white/50 animate-bounce">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </div>
    </section>

    {{-- ===== PRODUITS VEDETTES ===== --}}
    {{-- Remplacements clés --}}

    {{-- terracotta-500 → primary-500 --}}
    {{-- cave-900 → brun-900 --}}
    {{-- fromage-* → primary-* ou creme-* --}}
    {{-- bg-creme-100 → bg-creme-100 (inchangé) --}}

    {{-- ===== PRODUITS VEDETTES ===== --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center mb-14">
                <span
                    class="inline-block bg-primary-100 text-primary-700 text-xs
                         font-semibold px-3 py-1 rounded-full uppercase
                         tracking-wider mb-4">
                    Sélection du moment
                </span>
                <h2 class="font-serif text-3xl md:text-4xl font-bold text-brun-900 mb-4">
                    Nos fromages phares
                </h2>
                <p class="text-brun-500 max-w-xl mx-auto">
                    Une sélection soigneuse de nos meilleures créations,
                    fabriquées avec passion et savoir-faire.
                </p>
            </div>

            {{-- ✅ Les 3 cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($produitsMisEnAvant as $produit)
                    <x-produit-card :produit="$produit" />
                @empty
                    {{-- Affichage si aucun produit en BDD --}}
                    <div class="col-span-3 text-center py-16">
                        <p class="text-brun-400 text-lg">Aucun produit disponible.</p>
                        <a href="{{ route('admin.produits.create') }}" class="btn-primary mt-4 inline-block">
                            Ajouter des produits
                        </a>
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('produits.index') }}"
                    class="border-2 border-primary-500 text-primary-600
                      hover:bg-primary-500 hover:text-white font-semibold
                      px-8 py-3 rounded-full transition-all duration-200
                      inline-block">
                    Voir tous nos fromages
                </a>
            </div>
        </div>
    </section>

    {{-- Section "Pourquoi nous" --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <div
                    class="text-center p-8 bg-white rounded-2xl shadow-sm border border-beige-200 hover:shadow-md transition">
                    <div class="text-5xl mb-4">🌿</div>
                    <h3 class="font-serif text-xl font-semibold text-brun-900 mb-3">100% Naturel</h3>
                    <p class="text-brun-600 text-sm leading-relaxed">
                        Aucun conservateur, aucun additif. Uniquement du lait frais local,
                        des cultures naturelles et du sel.
                    </p>
                </div>

                <div class="text-center p-8 bg-primary-500 rounded-2xl shadow-sm text-white">
                    <div class="text-5xl mb-4">🤝</div>
                    <h3 class="font-serif text-xl font-semibold mb-3">Soutien local</h3>
                    <p class="text-primary-100 text-sm leading-relaxed">
                        Nous travaillons directement avec les éleveurs malgaches
                        pour garantir qualité et équité.
                    </p>
                </div>

                <div
                    class="text-center p-8 bg-white rounded-2xl shadow-sm border border-beige-200 hover:shadow-md transition">
                    <div class="text-5xl mb-4"><i class="fas fa-truck text-primary-500"></i></div>
                    <h3 class="font-serif text-xl font-semibold text-brun-900 mb-3">Livraison rapide</h3>
                    <p class="text-brun-600 text-sm leading-relaxed">
                        Livraison gratuite à Antananarivo et environs.
                        Vos fromages arrivent frais, dans les 24h.
                    </p>
                </div>

            </div>
        </div>
    </section>


    {{-- ===== À PROPOS ===== --}}
    <section class="py-24 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

                {{-- Images --}}
                <div class="relative">
                    <img src="https://i.pinimg.com/webp/1200x/18/d7/6c/18d76c2ab60bb3469934539564037dcb.webp"
                        alt="Fabrication fromage" class="rounded-3xl shadow-xl w-full h-96 object-cover">
                    <div
                        class="absolute -bottom-6 -right-6 w-48 h-48 rounded-2xl overflow-hidden shadow-xl border-4 border-white hidden md:block">
                        <img src="https://i.pinimg.com/webp/736x/a2/9f/1f/a29f1f1b76abd19d0d17d31a5649e0ce.webp"
                            alt="Fromages" class="w-full h-full object-cover">
                    </div>
                    <div
                        class="absolute top-6 -left-0 bg-terracotta-500 text-white p-5 rounded-2xl shadow-lg hidden md:block">
                        <p class="font-serif text-3xl font-bold">3+</p>
                        <p class="text-xs text-terracotta-100">ans de passion</p>
                    </div>
                </div>

                {{-- Texte --}}
                <div>
                    <span class="badge-categorie mb-4 inline-block">Notre histoire</span>
                    <h2 class="section-title mb-6">
                        Passion et tradition<br>au cœur de Madagascar
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-6">
                        Depuis 2023, FromaGasy produit des fromages artisanaux sur les Hauts Plateaux
                        d'Antananarivo. Inspirés des méthodes fromagères françaises, nous avons adapté
                        nos recettes au terroir malgache unique.
                    </p>
                    <p class="text-gray-600 leading-relaxed mb-8">
                        Chaque fromage est fabriqué à la main, avec le lait frais des fermes locales.
                        Notre engagement : qualité, naturalité, et soutien aux agriculteurs malgaches.
                    </p>

                    <div class="grid grid-cols-2 gap-4 mb-8">
                        <div class="flex items-center gap-3">
                            <span class="text-terracotta-500 text-xl"><i class="fas fa-check-circle"></i></span>
                            <span class="text-sm text-gray-700">Lait frais local</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-terracotta-500 text-xl"><i class="fas fa-check-circle"></i></span>
                            <span class="text-sm text-gray-700">Sans conservateurs</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-terracotta-500 text-xl"><i class="fas fa-check-circle"></i></span>
                            <span class="text-sm text-gray-700">Recettes artisanales</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-terracotta-500 text-xl"><i class="fas fa-check-circle"></i></span>
                            <span class="text-sm text-gray-700">Circuit court</span>
                        </div>
                    </div>

                    <a href="{{ route('a-propos') }}" class="btn-primary inline-block">
                        En savoir plus
                    </a>
                </div>

            </div>
        </div>
    </section>

    {{-- ===== CARTE GOOGLE MAPS ===== --}}
    <section class="py-20 bg-creme-100">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <span class="badge-categorie mb-4 inline-block">Où nous trouver</span>
                <h2 class="section-title mb-4">Venez nous rendre visite</h2>
                <p class="text-gray-500">Antananarivo, Madagascar — Livraison gratuite dans la ville</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- Infos --}}
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <div class="flex items-start gap-4">
                            <div
                                class="w-10 h-10 bg-terracotta-100 rounded-xl flex items-center justify-center text-terracotta-600 flex-shrink-0">
                                📍
                            </div>
                            <div>
                                <h4 class="font-semibold text-cave-900 mb-1">Adresse</h4>
                                <p class="text-sm text-gray-500">Antananarivo<br>Madagascar</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <div class="flex items-start gap-4">
                            <div
                                class="w-10 h-10 bg-fromage-100 rounded-xl flex items-center justify-center text-fromage-600 flex-shrink-0">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-cave-900 mb-1">Horaires</h4>
                                <p class="text-sm text-gray-500">Lundi – Samedi<br>8h00 – 18h00</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                📞
                            </div>
                            <div>
                                <h4 class="font-semibold text-cave-900 mb-1">Téléphone</h4>
                                <p class="text-sm text-gray-500">+261 34 00 000 00</p>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('contact.create') }}" class="btn-primary w-full text-center block">
                        Nous contacter
                    </a>
                </div>

                {{-- Carte Google Maps --}}
                <div class="lg:col-span-2 rounded-3xl overflow-hidden shadow-xl h-80 lg:h-auto min-h-80">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d241928.72559975!2d47.3867!3d-18.9137!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x21f07ed1b0d8c153%3A0x8c2f72dbd22c7b87!2sAntananarivo%2C%20Madagascar!5e0!3m2!1sfr!2sfr!4v1620000000000!5m2!1sfr!2sfr"
                        width="100%" height="100%" style="border:0; min-height: 320px;" allowfullscreen=""
                        loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                        class="grayscale hover:grayscale-0 transition-all duration-500">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== NEWSLETTER ===== --}}
    {{-- ===== NEWSLETTER ===== --}}
    <section class="py-20 bg-brun-900 relative overflow-hidden">
        <div class="absolute inset-0 opacity-30"
            style="background-image: url('{{ asset('images/hero-fromage.jpg') }}');
                background-size: cover;">
        </div>
        <div class="relative z-10 max-w-2xl mx-auto px-6 text-center">

            <div class="text-5xl mb-6"><i class="fas fa-cheese text-primary-300"></i></div>

            {{-- ✅ Titre visible en blanc --}}
            <h2 class="font-serif text-3xl md:text-4xl font-bold text-white mb-4">
                Restez informé
            </h2>

            {{-- ✅ Texte visible en gris clair --}}
            <p class="text-brun-300 mb-8 leading-relaxed">
                Recevez nos nouveautés, offres exclusives et conseils fromagers
                directement dans votre boîte mail.
            </p>

            <form class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
                <input type="email" placeholder="votre@email.com"
                    class="flex-1 bg-white/15 border border-white/30 text-white
                          placeholder-brun-300 rounded-full px-5 py-3 text-sm
                          focus:outline-none focus:border-primary-400
                          focus:bg-white/25 transition">
                <button type="submit" class="btn-primary whitespace-nowrap">
                    S'abonner
                </button>
            </form>

            <p class="text-xs text-brun-400 mt-4">
                Pas de spam. Désinscription possible à tout moment.
            </p>
        </div>
    </section>
@endsection
