<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class LoginThrottle
{
    /**
     * Handle an incoming request.
     * Permite máximo 3 intentos fallidos de login. Si se supera, bloquea por 25 segundos.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('post') && $request->routeIs('login.post')) {
            $key = 'login_throttle:'.$request->ip();

            if (RateLimiter::tooManyAttempts($key, 3)) {
                $seconds = RateLimiter::availableIn($key);

                // Si el profe o el sistema requiere una pausa de 15 a 30s:
                return back()->withErrors([
                    'email' => "Has superado el límite de 3 intentos permitidos. Por seguridad de Funeraria Cristo Rey, debes esperar {$seconds} segundos para reintentar.",
                ])->with('throttle_seconds', $seconds);
            }
        }

        return $next($request);
    }
}
