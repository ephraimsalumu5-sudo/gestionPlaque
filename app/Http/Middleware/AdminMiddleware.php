<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Gère une requête entrante.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. On vérifie si l'utilisateur est connecté
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // 2. On vérifie si son rôle est bien 'admin'
        if (Auth::user()->role === 'admin') {
            return $next($request);
        }

        // 3. Si l'utilisateur est connecté mais n'est PAS admin
        // On le redirige vers sa propre interface selon son rôle pour éviter les erreurs 403
        $role = Auth::user()->role;

        if ($role === 'agent') {
            return redirect()->route('agent.dashboard')->with('error', 'Accès réservé aux administrateurs.');
        }

        // Par défaut pour les autres rôles (chauffeur, etc.)
        return redirect()->route('dashboard')->with('error', 'Accès refusé. Vous n\'êtes pas administrateur.');
    }
}