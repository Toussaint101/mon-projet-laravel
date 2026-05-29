<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class MessageController extends Controller
{
    /**
     * Afficher la conversation (pour les clients et admin)
     */
    public function show(Contact $contact): View
    {
        // Vérifier que l'utilisateur a accès à cette conversation
        $this->authorizeAccess($contact);

        // Marquer les messages reçus comme lus
        $this->markMessagesAsRead($contact);

        return view('contact.conversation', compact('contact'));
    }

    /**
     * Envoyer un message (AJAX POST)
     */
    public function store(Request $request, Contact $contact): JsonResponse
    {
        // Vérifier l'accès
        $this->authorizeAccess($contact);

        try {
            // Validation
            $validated = $request->validate([
                'contenu' => ['required', 'string', 'min:1', 'max:5000'],
            ], [
                'contenu.required' => 'Le message ne peut pas être vide',
                'contenu.max' => 'Le message ne peut pas dépasser 5000 caractères',
            ]);

            // Créer le message
            $message = Message::create([
                'contact_id' => $contact->id,
                'user_id' => auth()->id(),
                'contenu' => $validated['contenu'],
                'sender_type' => auth()->user()->isAdmin() ? 'admin' : 'client',
                'lu' => false, // L'autre personne ne l'a pas lu
            ]);

            // Marquer la conversation comme ouverte
            $contact->update([
                'status' => 'open',
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => [
                    'id' => $message->id,
                    'contenu' => $message->contenu,
                    'sender_type' => $message->sender_type,
                    'user_name' => auth()->user()->name,
                    'created_at' => $message->created_at->format('H:i'),
                    'lu' => false,
                ],
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            \Log::error('MessageController@store error', [
                'error' => $e->getMessage(),
                'contact_id' => $contact->id,
                'user_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de l\'envoi du message',
            ], 500);
        }
    }

    /**
     * Charger les messages (AJAX GET - polling)
     */
    public function getMessages(Contact $contact): JsonResponse
    {
        try {
            // Vérifier l'accès
            $this->authorizeAccess($contact);

            // Récupérer TOUS les messages de la conversation
            $messages = $contact->messages()
                ->with('user:id,name,email')
                ->orderBy('created_at', 'asc')
                ->get()
                ->map(function ($msg) {
                    return [
                        'id' => $msg->id,
                        'contenu' => $msg->contenu,
                        'sender_type' => $msg->sender_type,
                        'user_name' => $msg->user?->name ?? ($msg->sender_type === 'admin' ? 'Admin' : 'Client'),
                        'created_at' => $msg->created_at->format('H:i'),
                        'lu' => (bool) $msg->lu,
                    ];
                });

            return response()->json($messages);
        } catch (\Exception $e) {
            \Log::error('MessageController@getMessages error', [
                'error' => $e->getMessage(),
                'contact_id' => $contact->id,
            ]);

            return response()->json([
                'error' => 'Erreur lors du chargement des messages',
            ], 500);
        }
    }

    /**
     * Lister les conversations (pour l'admin uniquement)
     */
    public function listConversations(): View
    {
        // Vérifier que c'est un admin
        if (!auth()->user()?->isAdmin()) {
            abort(403, 'Accès réservé aux administrateurs');
        }

        $conversations = Contact::with([
            'user:id,name,email',
            'messages:id,contact_id,sender_type,created_at'
        ])
            ->withCount('messages')
            ->orderBy('updated_at', 'desc')
            ->paginate(15);

        return view('admin.contacts-chat', compact('conversations'));
    }

    /**
     * Vérifier l'accès à une conversation
     */
    private function authorizeAccess(Contact $contact): void
    {
        // Vérifier que l'utilisateur est soit le client qui a créé la conversation, soit un admin
        if (auth()->user()->id !== $contact->user_id && !auth()->user()->isAdmin()) {
            abort(403, 'Vous n\'avez pas accès à cette conversation');
        }
    }

    /**
     * Marquer les messages reçus comme lus
     */
    private function markMessagesAsRead(Contact $contact): void
    {
        // Déterminer qui a envoyé les messages à marquer comme lus
        // Si c'est un admin, marquer les messages des clients
        // Si c'est un client, marquer les messages des admins
        $senderTypeToMark = auth()->user()->isAdmin() ? 'client' : 'admin';

        // Marquer tous les messages non lus de cet expéditeur comme lus
        $contact->messages()
            ->where('sender_type', $senderTypeToMark)
            ->where('lu', false)
            ->update(['lu' => true]);
    }
}
