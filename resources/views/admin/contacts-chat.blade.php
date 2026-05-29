@extends('admin.layouts.app')
@section('title', 'Gestion des Conversations')

@section('content')
    {{-- En-tête --}}
    <div class="mb-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">💬 Conversations Clients</h1>
                <p class="text-gray-600 mt-2">Gérez tous les messages avec les clients</p>
            </div>
            <div class="flex items-center gap-2 px-4 py-2 bg-white rounded-lg border border-gray-200">
                <span class="text-sm text-gray-600">Total:</span>
                <span class="text-lg font-bold text-[#D99018]">{{ $conversations->total() }}</span>
            </div>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="bg-white rounded-lg shadow-sm p-6 mb-6 border border-gray-200">
        <div class="flex flex-wrap gap-3">
            <button onclick="filterConversations('all')"
                class="filter-btn px-4 py-2 rounded-lg border-2 border-gray-300 hover:border-[#D99018] transition font-medium active"
                data-filter="all">
                ✓ Tous
            </button>
            <button onclick="filterConversations('open')"
                class="filter-btn px-4 py-2 rounded-lg border-2 border-gray-300 hover:border-green-500 transition font-medium"
                data-filter="open">
                🟢 Ouverts
            </button>
            <button onclick="filterConversations('closed')"
                class="filter-btn px-4 py-2 rounded-lg border-2 border-gray-300 hover:border-gray-500 transition font-medium"
                data-filter="closed">
                ⚪ Fermés
            </button>
        </div>
    </div>

    {{-- Liste des conversations --}}
    <div class="space-y-4">
        @forelse ($conversations as $conversation)
            <div class="conversation-item bg-white rounded-lg shadow-sm hover:shadow-lg border-l-4 overflow-hidden transition
                @if ($conversation->status === 'open') border-green-500
                @else border-gray-300 @endif"
                data-status="{{ $conversation->status }}">

                <a href="{{ route('message.show', $conversation) }}" class="block p-6 hover:bg-gray-50 transition">

                    {{-- En-tête avec infos principales --}}
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-4">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-3 mb-2">
                                <h3 class="text-lg font-bold text-gray-900 truncate">{{ $conversation->nom }}</h3>
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold
                                    @if ($conversation->status === 'open') bg-green-100 text-green-800
                                    @else bg-gray-100 text-gray-700 @endif whitespace-nowrap">
                                    {{ $conversation->status === 'open' ? '🟢 Actif' : '⚪ Fermé' }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 truncate">📧 {{ $conversation->email }}</p>
                            @if ($conversation->user)
                                <p class="text-xs text-gray-500 mt-1">👤 Client: {{ $conversation->user->name }}</p>
                            @endif
                        </div>
                    </div>

                    {{-- Message initial --}}
                    <div class="mb-4 p-3 bg-blue-50 rounded-lg border-l-3 border-blue-500">
                        <p class="text-sm text-gray-700 line-clamp-2">
                            "{{ $conversation->message }}"
                        </p>
                    </div>

                    {{-- Statistiques et actions --}}
                    <div
                        class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 text-sm text-gray-600 border-t pt-4">
                        <div class="flex flex-wrap gap-4">
                            <div class="flex items-center gap-1">
                                <span class="text-lg">💬</span>
                                <span><strong
                                        class="text-gray-900">{{ $conversation->messages_count ?? $conversation->messages->count() }}</strong>
                                    message{{ ($conversation->messages_count ?? $conversation->messages->count()) !== 1 ? 's' : '' }}</span>
                            </div>
                            @php
                                $unreadCount = $conversation->messages
                                    ->where('lu', false)
                                    ->where('sender_type', 'client')
                                    ->count();
                            @endphp
                            @if ($unreadCount > 0)
                                <div class="flex items-center gap-1">
                                    <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                                    <span class="font-bold text-red-600">{{ $unreadCount }} non
                                        lu{{ $unreadCount > 1 ? 's' : '' }}</span>
                                </div>
                            @else
                                <div class="flex items-center gap-1 text-green-600">
                                    <span>✓ Tous lus</span>
                                </div>
                            @endif
                        </div>
                        <div class="text-xs text-gray-500 whitespace-nowrap">
                            📅 {{ $conversation->updated_at->format('d/m/Y H:i') }}
                        </div>
                    </div>

                </a>
            </div>
        @empty
            <div class="bg-white rounded-lg shadow-sm p-12 text-center border border-gray-200">
                <div class="text-4xl mb-3">📭</div>
                <p class="text-gray-600 text-lg font-medium">Aucune conversation trouvée</p>
                <p class="text-gray-500 text-sm mt-2">Les conversations apparaîtront ici dès qu'un client vous contactera
                </p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if ($conversations->hasPages())
        <div class="mt-8">
            {{ $conversations->links() }}
        </div>
    @endif

    <script>
        function filterConversations(status) {
            // Marquer le bouton actif
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active', 'border-[#D99018]', 'border-green-500', 'border-gray-500',
                    'text-[#D99018]', 'text-green-600');
                btn.classList.add('border-gray-300');
            });

            const activeBtn = event.target;
            activeBtn.classList.add('active', 'border-[#D99018]', 'text-[#D99018]');

            // Filtrer les conversations
            document.querySelectorAll('.conversation-item').forEach(item => {
                if (status === 'all' || item.dataset.status === status) {
                    item.style.display = 'block';
                    item.classList.add('animate-fade-in');
                } else {
                    item.style.display = 'none';
                }
            });
        }
    </script>

    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fade-in 0.3s ease-out;
        }
    </style>
@endsection
