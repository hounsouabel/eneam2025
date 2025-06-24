<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AccesEtudiant
{
    public function sessionValide()
    {
        $etudiantId = session('etudiant_id');
        $expiresAt = session('expires_at');

        // Vérifier si les informations de session existent
        if (! $etudiantId || ! $expiresAt) {
            return false;
        }

        // Vérifier si la session n'est pas expiré
        if (now()->greaterThan($expiresAt)) {

            // Si oui, effacer les informations stockées
            session()->forget(['etudiant_id', 'expires_at']);

            return false;
        }

        session(['expires_at' => now()->addMinutes(30)]);

        return true;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        // Session invalide
        if (! $this->sessionValide()) {
            if ($request->isMethod('GET') && ! $request->routeIs('etudiant.access')) {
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
