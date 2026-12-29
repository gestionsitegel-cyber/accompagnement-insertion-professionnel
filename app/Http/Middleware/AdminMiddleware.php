<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        logger()->info('Diagnostic AdminMiddleware', [
            'ob_level' => ob_get_level(),
            'ob_length' => ob_get_length(),
            'ob_content_hex' => bin2hex(ob_get_contents() ?: ''),
        ]);
        // Vérifie si l'utilisateur est connecté et possède le rôle 'admin' via la relation
        if (Auth::check() && Auth::user()->roles()->where('code', 'admin')->exists()) {
            return $next($request);
        }

        // Sinon, on le redirige avec une erreur
        return redirect()->route('login')->withErrors(['email' => 'Accès non autorisé. Espace réservé aux administrateurs.']);
    }
}