@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8 max-w-4xl">

        {{-- En-tête de conversation --}}
        <div class="bg-white rounded-lg shadow-lg p-6 mb-6 border-l-4 border-[#D99018]">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-4">
                <div class="flex-1">
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">💬 Conversation</h1>
                    <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                        <p class="text-gray-700">
                            <strong>📧 Avec :</strong>
                            <span class="font-semibold text-[#D99018]">
                                @if (auth()->user()->isAdmin())
                                    {{ $contact->nom }}
                                @else
                                    L'équipe FromaGasy
                                @endif
                            </span>
                        </p>
                        @if (auth()->user()->isAdmin())
                            <span class="text-gray-600 text-sm">{{ $contact->email }}</span>
                        @endif
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span
                        class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold
                        @if ($contact->status === 'open') bg-green-100 text-green-800 gap-2
                        @else
                            bg-gray-100 text-gray-800 gap-2 @endif">
                        <span
                            class="w-2 h-2 rounded-full {{ $contact->status === 'open' ? 'bg-green-500' : 'bg-gray-500' }}"></span>
                        {{ $contact->status === 'open' ? '🟢 Actif' : '⚪ Fermé' }}
                    </span>
                </div>
            </div>

            {{-- Premier message --}}
            <div class="bg-gradient-to-r from-blue-50 to-blue-100 border-l-4 border-blue-500 p-4 rounded-lg">
                <p class="text-sm text-gray-700 mb-2 font-semibold">
                    📝 Sujet initial :
                </p>
                <p class="text-gray-900 leading-relaxed">{{ $contact->message }}</p>
                <p class="text-xs text-gray-600 mt-3 flex items-center gap-1">
                    📅 {{ $contact->created_at->format('d/m/Y') }} à {{ $contact->created_at->format('H:i') }}
                    <span class="ml-2 px-2 py-1 bg-gray-200 rounded text-xs">
                        @if ($contact->user)
                            {{ $contact->user->name }}
                        @endif
                    </span>
                </p>
            </div>
        </div>

        {{-- Zone de conversation --}}
        <div class="bg-white rounded-lg shadow-xl overflow-hidden flex flex-col border border-gray-200"
            style="height: 650px;">

            {{-- Messages avec scroll --}}
            <div id="messages-container"
                class="flex-1 overflow-y-auto p-6 bg-gradient-to-br from-gray-50 via-white to-gray-50 space-y-3">
                <div id="messages-list" class="space-y-4">
                    {{-- Les messages seront chargés ici via AJAX --}}
                    <div class="flex justify-center items-center h-full">
                        <div class="text-center text-gray-400">
                            <p class="text-lg">⏳</p>
                            <p class="text-sm mt-2">Chargement des messages...</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Séparateur visuel --}}
            <div class="border-t border-gray-200"></div>

            {{-- Formulaire d'envoi --}}
            <div class="p-6 bg-gradient-to-r from-white to-gray-50">
                <form id="message-form" class="flex gap-3 flex-col md:flex-row">
                    @csrf
                    <textarea id="message-input" name="contenu" placeholder="Écrivez votre message ici..."
                        class="flex-1 border-2 border-gray-200 rounded-lg px-4 py-3 resize-none focus:outline-none focus:border-[#D99018] focus:ring-2 focus:ring-[#D99018]/20 transition text-gray-900"
                        rows="2" required></textarea>
                    <button type="submit"
                        class="bg-[#D99018] text-white px-6 py-3 rounded-lg font-bold hover:bg-[#c87f0f] transition whitespace-nowrap h-fit hover:shadow-lg active:shadow-inner">
                        ✓ Envoyer
                    </button>
                </form>
                <p class="text-xs text-gray-500 mt-3 flex items-center gap-1">
                    <span>💡</span>
                    <span>Messages actualisés automatiquement toutes les 2 secondes</span>
                </p>
            </div>
        </div>

        {{-- Bouton retour --}}
        <div class="mt-8 flex gap-3 justify-between">
            <a href="{{ route('contact.create') }}"
                class="flex items-center gap-2 text-[#D99018] hover:text-[#c87f0f] font-bold transition hover:underline">
                ← Retour à la page de contact
            </a>
            @if (auth()->user()->isAdmin())
                <div class="text-xs text-gray-500">
                    <span class="font-semibold">Client :</span> {{ $contact->user->name ?? 'N/A' }}
                </div>
            @endif
        </div>

    </div>

    <script>
        const contactId = {{ $contact->id }};
        const currentUserId = {{ auth()->id() }};
        const isAdmin = {{ auth()->user()->isAdmin() ? 'true' : 'false' }};
        const currentUserType = isAdmin ? 'admin' : 'client';
        let autoRefresh;
        let lastMessageCount = 0;
        let isInitialLoad = true;

        // Charger les messages au chargement de la page
        document.addEventListener('DOMContentLoaded', function() {
            console.log('🚀 Initialisation conversation');
            console.log('Contact ID:', contactId);
            console.log('User Type:', currentUserType);
            console.log('Is Admin:', isAdmin);
            loadMessages();
            startAutoRefresh();
        });

        // Charger TOUS les messages
        function loadMessages() {
            fetch(`/messages/${contactId}/load`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(messages => {
                    console.log(`📨 ${messages.length} message(s) reçu(s)`, messages);
                    renderMessages(messages);

                    // Notification si nouveaux messages
                    if (!isInitialLoad && messages.length > lastMessageCount) {
                        const newCount = messages.length - lastMessageCount;
                        console.log(`🔔 ${newCount} nouveau(x) message(s)`);
                    }

                    isInitialLoad = false;
                    lastMessageCount = messages.length;
                })
                .catch(error => {
                    console.error('❌ Erreur lors du chargement:', error);
                    const container = document.getElementById('messages-list');
                    container.innerHTML =
                        '<div class="text-center text-red-500 text-sm py-8">❌ Erreur: ' + escapeHtml(error.message) +
                        '</div>';
                });
        }

        // Afficher les messages avec design amélioré
        function renderMessages(messages) {
            const container = document.getElementById('messages-list');
            container.innerHTML = '';

            if (messages.length === 0) {
                container.innerHTML = `
                    <div class="flex flex-col items-center justify-center py-12 text-gray-500">
                        <div class="text-4xl mb-3">💬</div>
                        <p class="text-sm font-medium">Pas encore de messages</p>
                        <p class="text-xs text-gray-400 mt-1">Démarrez la conversation !</p>
                    </div>
                `;
                return;
            }

            messages.forEach((msg, index) => {
                // Déterminer si le message vient de l'utilisateur actuel
                const isSentByMe = msg.sender_type === currentUserType;

                // Vérifier si le prochain message est du même utilisateur
                const nextMsg = messages[index + 1];
                const isLastFromSender = !nextMsg || nextMsg.sender_type !== msg.sender_type;

                const messageDiv = document.createElement('div');
                messageDiv.className = `flex ${isSentByMe ? 'justify-end' : 'justify-start'} animate-fade-in`;
                messageDiv.setAttribute('data-message-id', msg.id);

                const senderName = isSentByMe ? 'Vous' : (msg.user_name || 'Admin');
                const isRead = msg.lu ? '✓✓ Lu' : '✓ Envoyé';
                const readStyle = isSentByMe ? '' : 'hidden'; // Seulement pour les messages envoyés

                messageDiv.innerHTML = `
                    <div class="max-w-sm lg:max-w-md xl:max-w-lg">
                        ${index === 0 || messages[index - 1].sender_type !== msg.sender_type ? `
                                <p class="text-xs font-bold text-gray-600 mb-1 ${isSentByMe ? 'text-right' : 'text-left'}">
                                    ${isSentByMe ? '👤' : '👨‍💼'} ${escapeHtml(senderName)}
                                </p>
                            ` : ''}
                        <div class="relative group">
                            <div class="${isSentByMe ? 'bg-[#D99018] text-white' : 'bg-gray-200 text-gray-900'} px-4 py-3 rounded-2xl ${isSentByMe ? 'rounded-tr-none' : 'rounded-tl-none'} break-words shadow-md hover:shadow-lg transition">
                                <p class="text-sm leading-relaxed">${escapeHtml(msg.contenu)}</p>
                                <div class="flex items-center justify-end gap-1 mt-2">
                                    <p class="text-xs ${isSentByMe ? 'text-orange-100' : 'text-gray-600'}">
                                        🕐 ${msg.created_at}
                                    </p>
                                    ${isSentByMe ? `<span class="text-xs ${msg.lu ? 'text-green-300' : 'text-orange-100'}">${isRead}</span>` : ''}
                                </div>
                            </div>
                        </div>
                        ${isLastFromSender ? '<div class="h-2"></div>' : ''}
                    </div>
                `;
                container.appendChild(messageDiv);
            });

            // Scroll vers le bas pour voir le dernier message
            setTimeout(() => {
                const scrollContainer = document.getElementById('messages-container');
                scrollContainer.scrollTop = scrollContainer.scrollHeight;
            }, 50);
        }

        // Envoyer un message
        document.getElementById('message-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const contenu = document.getElementById('message-input').value.trim();
            if (!contenu) return;

            const button = this.querySelector('button[type="submit"]');
            const input = document.getElementById('message-input');
            button.disabled = true;
            input.disabled = true;
            button.innerHTML = '⏳ Envoi...';

            fetch(`/messages/${contactId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        contenu
                    })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        console.log('✅ Message envoyé avec succès');
                        input.value = '';
                        input.disabled = false;
                        button.disabled = false;
                        button.innerHTML = '✓ Envoyer';
                        loadMessages(); // Recharger immédiatement après envoi
                    } else {
                        throw new Error(data.error || 'Erreur inconnue');
                    }
                })
                .catch(error => {
                    console.error('❌ Erreur:', error);
                    button.disabled = false;
                    input.disabled = false;
                    button.innerHTML = '❌ Erreur';
                    setTimeout(() => {
                        button.innerHTML = '✓ Envoyer';
                    }, 2000);
                    alert('Erreur lors de l\'envoi: ' + error.message);
                });
        });

        // Auto-refresh des messages toutes les 2 secondes
        function startAutoRefresh() {
            autoRefresh = setInterval(() => {
                loadMessages();
            }, 2000);
            console.log('🔄 Auto-refresh activé (toutes les 2s)');
        }

        // Arrêter l'auto-refresh quand on quitte la page
        window.addEventListener('beforeunload', function() {
            if (autoRefresh) {
                clearInterval(autoRefresh);
                console.log('🛑 Auto-refresh arrêté');
            }
        });

        // Échapper les caractères HTML pour éviter les injections XSS
        function escapeHtml(text) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.replace(/[&<>"']/g, m => map[m]);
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
