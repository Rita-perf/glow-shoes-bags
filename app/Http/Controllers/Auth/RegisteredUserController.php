<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisteredUserController extends Controller
{
    /**
     * Affiche le formulaire d'inscription.
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Traite le formulaire d'inscription.
     */
    public function store(Request $request)
    {
        // Validation simple et compatible avec toutes les versions récentes de Laravel
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Création de l'utilisateur
        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Événement Laravel (optionnel mais propre)
        event(new Registered($user));

        // Connexion automatique
        Auth::login($user);

        // Redirection vers le dashboard (tu as une route 'dashboard')
        return redirect()->route('dashboard');
    }
}
