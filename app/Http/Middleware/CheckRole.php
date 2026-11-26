<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('info', 'Debes iniciar sesión con tus credenciales de Funeraria Cristo Rey.');
        }

        $user = Auth::user();

        // Gerencia / Admin siempre tiene acceso a todos los módulos
        if ($user->esGerencia()) {
            return $next($request);
        }

        // Aplanar y dividir roles por coma para compatibilidad total con sintaxis 'role:a,b'
        $flatRoles = [];
        foreach ($roles as $r) {
            foreach (explode(',', $r) as $sub) {
                $trimmed = trim(strtolower($sub));
                if ($trimmed !== '') {
                    $flatRoles[] = $trimmed;
                }
            }
        }

        // Mapeo flexible de roles autorizados
        foreach ($flatRoles as $rol) {
            if ($user->rol === $rol) {
                return $next($request);
            }
            if ($rol === 'administrativo' && $user->esAdministrativo()) {
                return $next($request);
            }
            if ($rol === 'taller' && $user->esTaller()) {
                return $next($request);
            }
            if ($rol === 'chofer' && $user->esChofer()) {
                return $next($request);
            }
        }

        // Redirección inteligente y segura para perfiles operativos
        if ($user->esChofer()) {
            return redirect()->route('chofer.inicio')->with('info', 'Acceso directo: El personal de conducción opera desde su Hoja de Ruta móvil.');
        }

        if ($user->esTaller() && in_array('taller', ['taller'])) {
            return redirect()->route('inventario.index')->with('info', 'Acceso directo: El personal de taller opera desde Bodega y Fabricación.');
        }

        abort(403, 'Acceso denegado: Tu perfil ('.($user->cargo ?? $user->rol).') no tiene autorización para acceder a este módulo.');
    }
}
