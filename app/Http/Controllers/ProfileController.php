<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class ProfileController extends Controller
{
    /**
     * Afficher la page profil
     */
    public function edituser(Request $request)
    {
        return inertia('Profile/Edit2', [
            'user' => $request->user()
        ]);
    }
    public function edit(Request $request)
    {
        return inertia('Profile/Edit', [
            'user' => $request->user()
        ]);
    }

    /**
     * Mettre à jour le profil utilisateur
     */
    public function update(Request $request)
    {
        $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
        ]);

        $request->user()->update($request->only('name', 'email'));

        return back()->with('success', 'Profil mis à jour.');
    }

    /**
     * Supprimer le compte utilisateur
     */
    public function destroy(Request $request)
    {
        $request->validate([
            'password' => ['required']
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        return Redirect::to('/');
    }
}
