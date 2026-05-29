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
            </form>
        </div>
    </div>

    {{-- Mes conversations (si utilisateur loggé) --}}
    @auth
        <div class="bg-gradient-to-b from-gray-50 to-white py-12 border-t border-gray-200">
            <div class="container mx-auto px-4 max-w-4xl">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">📬 Mes Conversations</h2>
                    <p class="text-gray-600">Consultez l'historique de vos échanges avec FromaGasy</p>
                </div>

                @php
                    $myConversations = auth()->user()->contacts()->orderBy('updated_at', 'desc')->get();
                @endphp

                @if ($myConversations->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach ($myConversations as $conv)
                            <a href="{{ route('message.show', $conv) }}"
                                class="group bg-white border-2 border-gray-200 hover:border-[#D99018] rounded-xl p-5 transition transform hover:shadow-lg">
                                <div class="flex justify-between items-start mb-3">
                                    <h3 class="font-bold text-gray-900 group-hover:text-[#D99018] transition">💬 Conversation
                                    </h3>
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                        @if ($conv->status === 'open') bg-green-100 text-green-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ $conv->status === 'open' ? '🟢 Actif' : '⚪ Fermé' }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-700 line-clamp-2 mb-3 leading-relaxed">{{ $conv->message }}</p>
                                <div class="flex justify-between items-center text-xs text-gray-500 border-t pt-3">
                                    <div class="flex items-center gap-1">
                                        <span>💬</span>
                                        <span class="font-semibold">{{ $conv->messages->count() }}
                                            message{{ $conv->messages->count() > 1 ? 's' : '' }}</span>
                                    </div>
                                    <span class="text-gray-400">{{ $conv->updated_at->diffForHumans() }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="bg-white border-2 border-dashed border-gray-300 rounded-xl p-12 text-center">
                        <div class="text-4xl mb-3">📭</div>
                        <p class="text-gray-600 font-medium mb-2">Aucune conversation pour le moment</p>
                        <p class="text-gray-500 text-sm">Envoyez votre premier message ci-dessus pour démarrer une conversation
                            avec FromaGasy!</p>
                    </div>
                @endif
            </div>
        </div>
    @endauth
@endsection
