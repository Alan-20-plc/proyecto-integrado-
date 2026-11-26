<?php

namespace App\Http\Controllers;

use App\Models\SalaVelatoria;
use App\Models\ServicioFunerario;
use App\Models\Urna;
use App\Models\User;
use App\Models\Vehiculo;
use Carbon\Carbon;

class MonitorController extends Controller
{
    /**
     * Pantalla de Supervisión Ejecutiva / Monitor 4K para Don Renato Osses
     */
    public function index()
    {
        $hoy = Carbon::today();

        // 1. Servicios del día y activos
        $serviciosHoy = ServicioFunerario::with(['difunto', 'vehiculo', 'chofer', 'urna', 'sala'])
            ->whereDate('fecha_inicio', $hoy)
            ->orWhere('estado', 'Activo')
            ->orderBy('fecha_inicio')
            ->get();

        // 2. Estado de Urnas (Scrum Semáforo)
        $urnas = Urna::all();
        $urnasStats = [
            'total' => $urnas->count(),
            'disponible' => $urnas->where('estado', 'disponible')->count(),
            'preordenada' => $urnas->where('estado', 'preordenada')->count(),
            'comprada' => $urnas->where('estado', 'comprada')->count(),
            'dañada' => $urnas->where('estado', 'dañada')->count(),
        ];

        // 3. Estado de la Flota (Carrozas)
        $vehiculos = Vehiculo::with(['servicios' => function ($q) {
            $q->where('estado', 'Activo')->latest();
        }])->get();

        // 4. Choferes y personal de turno
        $choferes = User::where('rol', 'chofer')->get();

        // 5. Capillas / Salas Velatorias
        $salas = SalaVelatoria::all();

        return view('monitor.index', compact('serviciosHoy', 'urnas', 'urnasStats', 'vehiculos', 'choferes', 'salas'));
    }
}
