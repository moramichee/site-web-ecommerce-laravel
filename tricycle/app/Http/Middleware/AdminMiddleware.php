<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifier si l'utilisateur est connecté et est un administrateur
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            // Rediriger vers la page d'accueil avec un message d'erreur
            return redirect()->route('home')->with('error', 'Accès non autorisé. Vous devez être administrateur.');
        }

        return $next($request);
    }
}