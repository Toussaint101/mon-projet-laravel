<?php
/** @var \App\Models\User $user */
$user = Auth::user();
$user->update($request->validated());

namespace App\Http\Controllers\Compte;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdateProfilRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;


class ProfilController extends Controller
{
    public function edit(): View
    {
        return view('compte.profil', ['user' => Auth::user()]);
    }

    public function update(UpdateProfilRequest $request): RedirectResponse
    {
        Auth::user()->update($request->validated());

        return redirect()->route('compte.profil')
            ->with('success', 'Profil mis à jour avec succès !');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Le mot de passe actuel est incorrect.',
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('compte.profil')
            ->with('success_password', 'Mot de passe modifié avec succès !');
    }
}
