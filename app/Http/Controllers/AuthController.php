<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\UserFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

// class AuthController extends Controller
// {
//     public function register(Request $request)
//     {
//         $request->validate([
//             'nom' => 'required|string|max:255',
//             'prenom' => 'required|string|max:255',
//             'email' => 'required|string|email|unique:users,email',
//             'password' => 'required|string|min:6|confirmed',
//             'telephone' => 'required|string',
//             'role' => 'required|in:admin,agent',
//             'matricule' => 'required_if:role,agent|string|unique:users,matricule',
//             'date_embauche' => 'required_if:role,agent|date',
//         ]);

//         // Création de l'utilisateur avec la factory
//         $user = UserFactory::createUser([
//             'nom' => $request->nom,
//             'prenom' => $request->prenom,
//             'email' => $request->email,
//             'mot_de_passe' => Hash::make($request->password),
//             'telephone' => $request->telephone,
//             'matricule' => $request->matricule,
//             'date_embauche' => $request->date_embauche,
//             'permissions' => $request->permissions,
//         ], $request->role);

//         // Connexion automatique
//         Auth::login($user);

//         return redirect()->route('dashboard');
//     }

//     public function login(Request $request)
//     {
//         $credentials = $request->validate([
//             'email' => 'required|email',
//             'password' => 'required',
//         ]);

//         if (Auth::attempt([
//             'email' => $credentials['email'],
//             'mot_de_passe' => $credentials['password']
//         ], $request->boolean('remember'))) {
            
//             $request->session()->regenerate();
            
//             // Redirection basée sur le rôle
//             $user = Auth::user();
            
//             if ($user->isAdmin()) {
//                 return redirect()->route('admin.dashboard');
//             }
            
//             return redirect()->route('agent.dashboard');
//         }

//         return back()->withErrors([
//             'email' => 'Identifiants incorrects.',
//         ])->onlyInput('email');
//     }
// }

class AuthController extends Controller
{
    /**
     * Afficher le formulaire de connexion
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials, $request->filled('remember'))) {
        $request->session()->regenerate();

        return $this->redirectToDashboard();
    }

    return back()->withErrors([
        'email' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
    ])->onlyInput('email');
}

    /**
     * Afficher le formulaire d'inscription
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Gérer la déconnexion
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    /**
     * Afficher le formulaire de réinitialisation de mot de passe
     */
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Afficher le formulaire de confirmation de mot de passe
     */
    public function showConfirmPasswordForm()
    {
        return view('auth.confirm-password');
    }

    /**
     * Afficher le formulaire de vérification d'email
     */
    public function showEmailVerificationForm()
    {
        return view('auth.verify-email');
    }

    /**
     * Afficher le formulaire de réinitialisation de mot de passe avec token
     */
    public function showResetPasswordForm(Request $request)
    {
        return view('auth.reset-password', [
            'token' => $request->route('token'),
            'email' => $request->email,
        ]);
    }

    /**
     * Rediriger vers le bon dashboard selon le rôle
     */
    public function redirectToDashboard()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->route('enquetes.index');
        }

        return redirect()->route('enquetes.index');
    }

    /**
     * Vérifier le mot de passe pour les actions sensibles
     */
    public function confirmPassword(Request $request)
    {
        if (! Auth::guard('web')->validate([
            'email' => $request->user()->email,
            'password' => $request->password,
        ])) {
            throw ValidationException::withMessages([
                'password' => __('auth.password'),
            ]);
        }

        $request->session()->put('auth.password_confirmed_at', time());

        return redirect()->intended();
    }
}