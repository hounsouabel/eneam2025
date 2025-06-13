<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckSessionExpiration
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Ne pas vérifier pour les routes de login/logout
        if ($request->routeIs('login') || $request->routeIs('auth.login') || $request->routeIs('logout')) {
            return $next($request);
        }

        // Vérifier si l'utilisateur est connecté mais que la session a expiré
        if (Auth::check()) {
            // Vérifier si le token CSRF existe
            if (!$request->session()->has('_token')) {
                $this->logoutUser($request);
                
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Session expirée',
                        'redirect' => route('login')->with('warning', 'Votre session a expiré. Veuillez vous reconnecter.')
                    ], 419);
                }
                
                return redirect()->route('login')
                    ->with('warning', 'Votre session a expiré. Veuillez vous reconnecter.');
            }

            // Optionnel : vérifier la dernière activité
            $lastActivity = $request->session()->get('last_activity', time());
            $sessionLifetime = config('session.lifetime') * 60; // en secondes
            
            if (time() - $lastActivity > $sessionLifetime) {
                $this->logoutUser($request);
                
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Session expirée par inactivité',
                        'redirect' => route('login')
                    ], 419);
                }
                
                return redirect()->route('login')
                    ->with('warning', 'Session expirée par inactivité. Veuillez vous reconnecter.');
            }

            // Mettre à jour la dernière activité
            $request->session()->put('last_activity', time());
        }
        return $next($request);
    }

    private function logoutUser(Request $request): void
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
