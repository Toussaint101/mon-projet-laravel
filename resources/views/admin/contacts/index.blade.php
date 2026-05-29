@extends('admin.layouts.app')
@section('title', 'Messages de contact')
@section('subtitle', $nonLus . ' message(s) non lu(s)')

@section('content')
    {{-- Bouton vers les conversations de chat --}}
    <div class="mb-6">
        <a href="{{ route('message.list') }}"
            class="inline-flex items-center gap-2 bg-[#D99018] text-white px-4 py-2 rounded-lg font-semibold hover:bg-[#c87f0f] transition">
            💬 Gestion des Conversations de Chat
        </a>
    </div>

    <div class="space-y-3">
        @forelse($contacts as $contact)
            <div class="bg-white rounded-2xl shadow-sm p-6 flex gap-5 {{ $contact->lu ? 'opacity-60' : '' }}">

                <div
                    class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 font-bold flex-shrink-0">
                    {{ substr($contact->nom, 0, 1) }}
                </div>

                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-3 mb-1">
                        <p class="font-semibold text-gray-900">{{ $contact->nom }}</p>
                        <a href="mailto:{{ $contact->email }}" class="text-xs text-orange-600 hover:underline">
                            {{ $contact->email }}
                        </a>
                        @if (!$contact->lu)
                            <span class="bg-red-100 text-red-600 text-xs font-bold px-2 py-0.5 rounded-full">Nouveau</span>
                        @else
                            <span class="bg-gray-100 text-gray-400 text-xs px-2 py-0.5 rounded-full">Lu</span>
                        @endif
                        <span class="text-xs text-gray-400 ml-auto">{{ $contact->created_at->format('d/m/Y à H:i') }}</span>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ $contact->message }}</p>
                </div>

                <div class="flex flex-col gap-2 flex-shrink-0">
                    {{-- Lien vers la conversation --}}
                    <a href="{{ route('message.show', $contact) }}"
                        class="w-full bg-blue-50 hover:bg-blue-100 text-blue-700 px-4 py-2 rounded-xl text-xs font-medium transition text-center">
                        💬 Répondre
                    </a>
                    @if (!$contact->lu)
                        <form action="{{ route('admin.contacts.lu', $contact) }}" method="POST">
                            @csrf @method('PATCH')
                            <button
                                class="w-full bg-green-50 hover:bg-green-100 text-green-700 px-4 py-2 rounded-xl text-xs font-medium transition">
                                <i class="fas fa-check"></i> Marquer lu
                            </button>
                        </form>
                    @endif
                    <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST"
                        onsubmit="return confirm('Supprimer ce message ?')">
                        @csrf @method('DELETE')
                        <button
                            class="w-full bg-red-50 hover:bg-red-100 text-red-600 px-4 py-2 rounded-xl text-xs font-medium transition">
                            🗑 Supprimer
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl shadow-sm text-center py-20">
                <div class="text-6xl mb-4">✉️</div>
                <p class="text-gray-400">Aucun message de contact.</p>
            </div>
        @endforelse

        <div class="mt-4">{{ $contacts->links() }}</div>
    </div>
@endsection
