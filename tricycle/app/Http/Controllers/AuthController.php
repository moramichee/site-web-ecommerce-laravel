<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; // Assurez-vous d'importer le modèle User

class AuthController extends Controller
{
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

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Redirection après succès du login
            // Vérifie si l'utilisateur connecté est un administrateur
            if (Auth::user()->isAdmin()) { // Utilisez la méthode isAdmin() de votre modèle User
                return redirect()->intended(route('admin.dashboard')); // Redirige vers le tableau de bord admin
            }

            return redirect()->intended(route('dashboard')); // Redirection par défaut pour les utilisateurs non-admin
        }

        return back()->withErrors([
            'email' => 'Les informations d\'identification fournies ne correspondent pas à nos enregistrements.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
