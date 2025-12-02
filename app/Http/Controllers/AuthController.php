<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\UserFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'telephone' => 'required|string',
            'role' => 'required|in:admin,agent',
            'matricule' => 'required_if:role,agent|string|unique:users,matricule',
            'date_embauche' => 'required_if:role,agent|date',
        ]);

        // Création de l'utilisateur avec la factory
        $user = UserFactory::createUser([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'mot_de_passe' => Hash::make($request->password),
            'telephone' => $request->telephone,
            'matricule' => $request->matricule,
            'date_embauche' => $request->date_embauche,
            'permissions' => $request->permissions,
        ], $request->role);

        // Connexion automatique
        Auth::login($user);

        return redirect()->route('dashboard');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt([
            'email' => $credentials['email'],
            'mot_de_passe' => $credentials['password']
        ], $request->boolean('remember'))) {
            
            $request->session()->regenerate();
            
            // Redirection basée sur le rôle
            $user = Auth::user();
            
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }
            
            return redirect()->route('agent.dashboard');
        }

        return back()->withErrors([
            'email' => 'Identifiants incorrects.',
        ])->onlyInput('email');
    }
}