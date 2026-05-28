@extends('layouts.app')

@section('title', 'Mon profil')

@section('content')
    <div class="max-w-2xl mx-auto px-6 py-10">

        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Mon profil</h1>
                <p class="text-gray-400 mt-1">Gérez vos informations personnelles</p>
            </div>
            <a href="{{ route('compte.dashboard') }}" class="text-sm text-gray-500 hover:text-orange-600 transition">
                ← Tableau de bord
            </a>
        </div>

        {{-- Succès --}}
        @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 rounded-2xl px-6 py-4 mb-6 text-sm">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        @if (session('success_password'))
            <div class="bg-green-50 border border-green-200 text-green-700 rounded-2xl px-6 py-4 mb-6 text-sm">
                <i class="fas fa-check-circle"></i> {{ session('success_password') }}
            </div>
        @endif

        {{-- Infos personnelles --}}
        <div class="bg-white rounded-3xl shadow-sm p-8 mb-6">
            <h2 class="text-lg font-bold text-gray-900 mb-6">Informations personnelles</h2>

            @if ($errors->has('name') || $errors->has('email'))
                <div class="bg-red-50 border border-red-200 text-red-600 rounded-2xl px-4 py-3 mb-5 text-sm">
                    @foreach ($errors->only(['name', 'email']) as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('compte.profil.update') }}" class="space-y-5">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wide mb-2">
                        Nom complet
                    </label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:bg-white transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wide mb-2">
                        Adresse email
                    </label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:bg-white transition">
                </div>

                <div class="flex items-center justify-between pt-2">
                    <span class="text-xs text-gray-400">
                        Compte créé le {{ $user->created_at->format('d/m/Y') }}
                    </span>
                    <button type="submit"
                        class="bg-orange-600 hover:bg-orange-700 text-white px-6 py-3 rounded-xl font-semibold text-sm transition">
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>

        {{-- Mot de passe --}}
        <div class="bg-white rounded-3xl shadow-sm p-8">
            <h2 class="text-lg font-bold text-gray-900 mb-6">Changer le mot de passe</h2>

            @if ($errors->has('current_password') || $errors->has('password'))
                <div class="bg-red-50 border border-red-200 text-red-600 rounded-2xl px-4 py-3 mb-5 text-sm">
                    @foreach ($errors->only(['current_password', 'password']) as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('compte.profil.password') }}" class="space-y-5">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wide mb-2">
                        Mot de passe actuel
                    </label>
                    <input type="password" name="current_password" required
                        class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:bg-white transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wide mb-2">
                        Nouveau mot de passe
                    </label>
                    <input type="password" name="password" required
                        class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:bg-white transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wide mb-2">
                        Confirmer le nouveau mot de passe
                    </label>
                    <input type="password" name="password_confirmation" required
                        class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:bg-white transition">
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit"
                        class="bg-gray-900 hover:bg-gray-700 text-white px-6 py-3 rounded-xl font-semibold text-sm transition">
                        Changer le mot de passe
                    </button>
                </div>
            </form>
        </div>

    </div>
@endsection
