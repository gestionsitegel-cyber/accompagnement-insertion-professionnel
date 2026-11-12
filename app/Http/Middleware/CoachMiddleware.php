<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CoachMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifie si l'utilisateur est connecté et possède le rôle 'coach' via la relation
        if (Auth::check() && Auth::user()->roles()->where('code', 'coach')->exists()) {
            return $next($request);
        }

        return redirect()->route('login')->withErrors(['email' => 'Accès non autorisé. Espace réservé aux coachs.']);
    }
}