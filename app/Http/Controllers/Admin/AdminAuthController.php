<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    /**
     * Affiche la page de connexion. 
     * Le token est passé directement dans l'URL (ex: /login/mon_token_secret).
     */
    public function showLoginForm(Request $request, ?string $token = null)
    {
        $storedToken = Setting::getVal('global_access_token');

        // Si un token est fourni dans l'URL
        if ($token) {
            if (!$storedToken || !hash_equals($storedToken, $token)) {
                return redirect()->route('login')->withErrors(['email' => 'Token d’accès global invalide.']);
            }
            
            // On mémorise en session que le token global a été validé
            session(['global_token_verified' => true]);
        }

        return view('auth.login');
    }

    /**
     * Traite la soumission du formulaire (Email + Mot de passe).
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            // REDIRECTION SELON LE RÔLE EXACT EN BASE DE DONNÉES
           $user = Auth::user();

            // Vérification via la relation
            if ($user->hasRole('admin')) {
                return redirect()->route('admin.dashboard');
            } 
            elseif ($user->hasRole('coach')) {
                return redirect()->route('coach.dashboard');
            }
            else {
                return redirect()->route('home');
            }
        }

        return back()->withErrors([
            'email' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
        ])->onlyInput('email');
    }
}