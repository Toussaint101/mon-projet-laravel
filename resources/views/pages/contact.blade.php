@extends('layouts.app')

@section('content')
    <div class="bg-orange-50 min-h-[calc(100vh-68px)] flex items-center justify-center py-8">
        <div class="w-full max-w-md bg-white rounded-3xl shadow-xl p-8">

            <!-- Titre -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Contactez-nous</h1>
                <p class="text-gray-500 mt-2">Nous vous répondons sous 24h</p>
            </div>

            <!-- Message de succès -->
            @if (session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-700 rounded-2xl p-4 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Erreurs -->
            @if ($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 rounded-2xl p-4">
                    @foreach ($errors->all() as $error)
                        <p class="text-sm">• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('contact.store') }}" class="space-y-6">
                @csrf

                <!-- Nom -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Votre nom</label>
                    <input type="text" name="nom" value="{{ old('nom') }}" required
                        class="w-full border border-gray-200 rounded-2xl px-4 py-3 focus:outline-none focus:border-orange-600 transition">
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Votre email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full border border-gray-200 rounded-2xl px-4 py-3 focus:outline-none focus:border-orange-600 transition">
                </div>

                <!-- Message -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Votre message</label>
                    <textarea name="message" rows="5" required
                        class="w-full border border-gray-200 rounded-2xl px-4 py-3 focus:outline-none focus:border-orange-600 resize-none transition"></textarea>
                </div>

                {{-- Bouton Envoyer --}}
                <button type="submit"
                    class="w-full bg-primary-500 hover:bg-primary-600 active:scale-95
               text-white font-semibold py-4 rounded-2xl transition-all text-lg">
                    Envoyer le message
                </button>

        </div>
    </div>
@endsection
