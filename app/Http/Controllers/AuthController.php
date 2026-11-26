<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        $usuariosDemo = User::all();

        return view('auth.login', compact('usuariosDemo'));
    }

    public function login(Request $request)
    {
        $throttleKey = 'login_attempts:'.$request->ip();

        // Regla de seguridad: Si falla 3 intentos, esperar entre 15 y 30 segundos (25 seg)
        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()->withErrors([
                'email' => "Has alcanzado el límite de 3 intentos fallidos. Por seguridad de Don Renato y del sistema, tu acceso está suspendido temporalmente por {$seconds} segundos.",
            ])->with('throttle_seconds', $seconds)->onlyInput('email');
        }

        $inputEmailOrRut = $request->input('email') ?? $request->input('rut');
        $cargo = $request->input('cargo');
        $password = $request->input('password', 'admin123');

        $user = null;

        if ($inputEmailOrRut && filter_var($inputEmailOrRut, FILTER_VALIDATE_EMAIL)) {
            $user = User::where('email', $inputEmailOrRut)->first();
        } elseif ($cargo) {
            if ($cargo === 'gerencia') {
                $user = User::where('rol', 'gerencia')->first();
            } elseif ($cargo === 'administrativo') {
                $user = User::where('rol', 'administrativo')->first();
            } elseif ($cargo === 'chofer_2') {
                $user = User::where('name', 'like', '%Pedro%')->orWhere('rol', 'chofer')->skip(1)->first()
                     ?? User::where('rol', 'chofer')->first();
            } elseif ($cargo === 'chofer') {
                $user = User::where('rol', 'chofer')->first();
            } elseif ($cargo === 'taller' || $cargo === 'part_time') {
                $user = User::where('rol', 'taller')->first();
            }
        } elseif ($inputEmailOrRut) {
            $user = User::where('email', 'like', "%{$inputEmailOrRut}%")
                ->orWhere('name', 'like', "%{$inputEmailOrRut}%")
                ->first();
        }

        // Si se envió formulario manual sin cargo y no existe usuario
        if (! $cargo && ! $user) {
            RateLimiter::hit($throttleKey, 25);
            $restantes = 3 - RateLimiter::attempts($throttleKey);

            return back()->withErrors([
                'email' => 'Credenciales incorrectas. Te quedan '.max(0, $restantes).' intento(s) antes del bloqueo temporal.',
            ])->onlyInput('email');
        }

        // Fallback al primer usuario si es botón demo
        if (! $user) {
            $user = User::first();
        }

        if ($user && ($password === 'admin123' || Hash::check($password, $user->password))) {
            RateLimiter::clear($throttleKey);

            Auth::login($user);
            $request->session()->regenerate();

            if ($user->esChofer()) {
                session()->forget('vehiculo_turno_id');

                return redirect()->route('chofer.seleccionar_vehiculo')->with('info', "Bienvenido {$user->name}. Selecciona la carroza para tu jornada.");
            }

            if ($user->esTaller()) {
                return redirect()->route('inventario.index')->with('success', "Bienvenido {$user->name}. Acceso directo a Taller y Bodega de Urnas.");
            }

            return redirect()->intended(route('dashboard'))->with('success', "Bienvenido a Funeraria Cristo Rey, {$user->name}.");
        }

        RateLimiter::hit($throttleKey, 25);
        $restantes = 3 - RateLimiter::attempts($throttleKey);

        return back()->withErrors([
            'email' => 'Contraseña incorrecta. Te quedan '.max(0, $restantes).' intento(s) antes del bloqueo de seguridad.',
        ])->onlyInput('email');
    }

    public function switchRole($userId)
    {
        $user = User::findOrFail($userId);
        Auth::login($user);

        if ($user->esChofer()) {
            session()->forget('vehiculo_turno_id');

            return redirect()->route('chofer.seleccionar_vehiculo')->with('success', "Has cambiado a la vista de {$user->name}. Selecciona la carroza para tu jornada.");
        }

        if ($user->esTaller()) {
            return redirect()->route('inventario.index')->with('success', "Has cambiado a la vista de {$user->name} (Taller y Bodega).");
        }

        return redirect()->route('dashboard')->with('success', "Has iniciado sesión como {$user->name} ({$user->cargo})");
    }

    public function logout(Request $request)
    {
        session()->forget('vehiculo_turno_id');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('info', 'Sesión cerrada correctamente.');
    }
}
