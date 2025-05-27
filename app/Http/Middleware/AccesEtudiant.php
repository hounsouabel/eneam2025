<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AccesEtudiant
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        // Si l'utilisateur n'est pas connecté ou si la session a expiré
        if (!session('etudiant_id') || session('expires_at') < now()) {
            // Si la requête est une requête GET (page accessible directement via URL)
            // et que ce n'est pas déjà la page de connexion, stocke l'URL de destination
            if ($request->isMethod('GET') && !$request->routeIs('etudiant.access')) {
                session(['url.intended' => $request->fullUrl()]);
            }

            // Redirige vers la page de connexion
            return redirect()
                ->route('etudiant.acces')
                ->withErrors('Votre session a expiré ou vous n\'êtes pas connecté. Veuillez vous identifier à nouveau.');
        }

        // Si la session est valide, continue la requête
        return $next($request);
    }
}