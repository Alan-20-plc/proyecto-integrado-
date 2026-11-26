<?php

namespace App\Http\Controllers;

use App\Models\ClienteContratante;
use App\Models\Difunto;
use App\Models\SalaVelatoria;
use App\Models\ServicioFunerario;
use App\Models\Urna;
use App\Models\User;
use App\Models\Vehiculo;
use App\Rules\RutChileno;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ServicioController extends Controller
{
    /**
     * Vista de Calendario de Servicios Funerarios
     */
    public function calendario()
    {
        $vehiculos = Vehiculo::all();
        $choferes = User::where('rol', 'chofer')->get();
        $urnas = Urna::where('estado', '!=', 'dañada')->get();
        $salas = SalaVelatoria::all();
        $servicios = ServicioFunerario::with(['difunto', 'vehiculo', 'chofer', 'urna'])->orderBy('fecha_inicio')->get();

        return view('servicios.calendario', compact('vehiculos', 'choferes', 'urnas', 'salas', 'servicios'));
    }

    /**
     * Retorna eventos en formato JSON para FullCalendar
     */
    public function calendarioJson()
    {
        $servicios = ServicioFunerario::with(['difunto', 'vehiculo', 'chofer'])->get();

        $eventos = $servicios->map(function ($s) {
            $inicio = Carbon::parse($s->fecha_inicio);
            // Duración base + 60 minutos de margen operativo (preparación y retiro)
            $duracion = ($s->duracion_minutos ?: 120) + 60;
            $fin = (clone $inicio)->addMinutes($duracion);

            $nombreDifunto = $s->difunto ? $s->difunto->nombre_completo : 'Servicio '.$s->folio;
            $nombreCarroza = $s->vehiculo ? $s->vehiculo->nombre : 'Sin carroza';
            $nombreChofer = $s->chofer ? $s->chofer->name : 'Sin chofer';

            return [
                'id' => $s->id,
                'title' => "{$s->folio} - {$nombreDifunto}",
                'start' => $inicio->toIso8601String(),
                'end' => $fin->toIso8601String(),
                'color' => $s->etapa_traslado === 'completado' ? '#10B981' : ($s->etapa_traslado === 'cementerio' ? '#2563EB' : '#D97706'),
                'extendedProps' => [
                    'folio' => $s->folio,
                    'carroza' => $nombreCarroza,
                    'chofer' => $nombreChofer,
                    'direccion' => $s->direccion_velatorio,
                    'etapa' => $s->etapa_traslado,
                    'estado' => $s->estado,
                ],
            ];
        });

        return response()->json($eventos);
    }

    /**
     * Guardar nuevo servicio con bloqueo estricto de solapamiento horario
     */
    public function store(Request $request)
    {
        $rutDifunto = $request->input('difunto_rut');
        if (is_string($rutDifunto)) {
            $rutDifunto = RutChileno::normalizar($rutDifunto);
            $request->merge(['difunto_rut' => $rutDifunto !== '' ? $rutDifunto : null]);
        }

        $validated = $request->validate([
            'fecha' => 'required|date',
            'hora_salida' => 'required',
            'duracion_minutos' => 'nullable|integer|min:30',
            'cliente_id' => 'nullable|exists:clientes_contratantes,id',
            'difunto_nombre' => 'required|string|max:255',
            'difunto_rut' => ['nullable', 'string', 'max:15', new RutChileno],
            'urna_id' => 'required|exists:urnas,id',
            'vehiculo_id' => 'nullable|exists:vehiculos,id',
            'chofer_id' => 'nullable|exists:users,id',
            'sala_id' => 'nullable|exists:salas_velatorias,id',
            'direccion' => 'required|string|max:255',
            'comuna' => 'nullable|string',
            'observaciones' => 'nullable|string',
        ]);

        if (! empty($validated['difunto_rut']) && Difunto::withTrashed()
            ->conRutEquivalente($validated['difunto_rut'])
            ->exists()) {
            return back()->withErrors([
                'difunto_rut' => 'Ya existe un expediente asociado a ese RUT. No se puede crear otro servicio con el mismo fallecido.',
            ])->withInput();
        }

        $fechaHoraStr = $validated['fecha'].' '.$validated['hora_salida'];
        $inicio = Carbon::parse($fechaHoraStr);
        $duracion = $validated['duracion_minutos'] ?? 120;
        // Margen extra de 60 minutos pedido por Don Renato para desarmar, limpiar e ir al local
        $margenOperativo = 60;
        $fin = (clone $inicio)->addMinutes($duracion + $margenOperativo);

        // 1. Validar solapamiento horario de carroza
        if (! empty($validated['vehiculo_id'])) {
            $solapamientoCarroza = ServicioFunerario::where('vehiculo_id', $validated['vehiculo_id'])
                ->where('estado', '!=', 'Cancelado')
                ->where(function ($query) use ($inicio, $fin) {
                    $query->whereBetween('fecha_inicio', [$inicio->copy()->subMinutes(60), $fin]);
                })
                ->first();

            if ($solapamientoCarroza) {
                return back()->withErrors([
                    'hora_salida' => "⚠️ Horario bloqueado: La carroza seleccionada ya está asignada al servicio {$solapamientoCarroza->folio} a las ".Carbon::parse($solapamientoCarroza->fecha_inicio)->format('H:i').'. Por favor elige otra hora u otra carroza disponible.',
                ])->withInput();
            }
        }

        // 2. Validar solapamiento horario de chofer
        if (! empty($validated['chofer_id'])) {
            $solapamientoChofer = ServicioFunerario::where('chofer_id', $validated['chofer_id'])
                ->where('estado', '!=', 'Cancelado')
                ->where(function ($query) use ($inicio, $fin) {
                    $query->whereBetween('fecha_inicio', [$inicio->copy()->subMinutes(60), $fin]);
                })
                ->first();

            if ($solapamientoChofer) {
                return back()->withErrors([
                    'chofer_id' => "⚠️ Chofer no disponible: El chofer ya tiene un cortejo asignado ({$solapamientoChofer->folio}) en este mismo bloque horario.",
                ])->withInput();
            }
        }

        // Crear o asociar difunto
        $difunto = Difunto::create([
            'rut_difunto' => $validated['difunto_rut'] ?? null,
            'nombre_completo' => $validated['difunto_nombre'],
            'fecha_fallecimiento' => $validated['fecha'],
            'cementerio_destino' => 'Cementerio General de Temuco',
        ]);

        $clienteId = $validated['cliente_id'] ?? null;
        if (! $clienteId) {
            $primerCliente = ClienteContratante::first();
            $clienteId = $primerCliente ? $primerCliente->id : 1;
        }

        $nextFolio = 'SER-'.str_pad((string) ((ServicioFunerario::max('id') ?? 0) + 1), 4, '0', STR_PAD_LEFT);

        $servicio = ServicioFunerario::create([
            'folio' => $nextFolio,
            'cliente_id' => $clienteId,
            'difunto_id' => $difunto->id,
            'urna_id' => $validated['urna_id'],
            'vehiculo_id' => $validated['vehiculo_id'] ?? null,
            'chofer_id' => $validated['chofer_id'] ?? null,
            'sala_id' => $validated['sala_id'] ?? null,
            'fecha_inicio' => $inicio,
            'hora_salida' => $validated['hora_salida'],
            'duracion_minutos' => $duracion,
            'direccion_velatorio' => $validated['direccion'],
            'comuna' => $validated['comuna'] ?? 'Temuco',
            'etapa_traslado' => 'salida',
            'estado' => 'Activo',
            'observaciones' => $validated['observaciones'] ?? null,
        ]);

        // Actualizar estado de la urna a comprada/en uso
        $urna = Urna::find($validated['urna_id']);
        if ($urna) {
            $urna->update(['estado' => 'comprada']);
        }

        return redirect()->route('servicios.calendario')->with('success', "Servicio {$servicio->folio} agendado con éxito. Sin solapamientos.");
    }
}
