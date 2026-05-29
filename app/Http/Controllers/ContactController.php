<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Models\Contact;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('pages.contact');
    }

    public function store(StoreContactRequest $request): RedirectResponse
    {
        // Créer un nouveau contact (conversation)
        $contact = Contact::create([
            ...$request->validated(),
            'user_id' => auth()->id(), // Associer l'utilisateur s'il est loggé
            'status' => 'open',
        ]);

        // Créer le premier message de la conversation
        Message::create([
            'contact_id' => $contact->id,
            'user_id' => auth()->id(),
            'contenu' => $request->validated()['message'],
            'sender_type' => 'client',
        ]);

        return redirect()
            ->route('contact.create')
            ->with('success', 'Votre message a été envoyé ! Vous pouvez suivre la conversation sur cette page.');
    }
}
