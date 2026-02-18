<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AgentMiddleware
{
    /**
     * Gère une requête entrante.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Vérifier si l'utilisateur est connecté
        // 2. Vérifier si son rôle est bien 'agent'
        if (Auth::check() && Auth::user()->role === 'agent') {
            return $next($request);
        }

        // Si l'utilisateur est admin, on le laisse aussi passer (optionnel)
        // Ou on le redirige s'il n'est pas agent
        if (Auth::check() && Auth::user()->role === 'admin') {
             return $next($request);
        }

        // Redirection si l'accès est refusé
        return redirect()->route('dashboard')->with('error', 'Accès refusé. Espace réservé aux agents.');
    }
}