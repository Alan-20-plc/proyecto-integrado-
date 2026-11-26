<?php

namespace App\Http\Controllers;

use App\Models\NotaHistorial;
use App\Models\SalaVelatoria;
use App\Models\ServicioFunerario;
use App\Models\User;
use App\Models\Vehiculo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogisticaController extends Controller
{
    public function index()
    {
        // Control de acceso RBAC: Bloqueo a Choferes
        $user = Auth::user();
        if ($user && $user->esChofer()) {
            return redirect()->route('chofer.movil')->with('info', 'Bienvenido. Acceso directo a tu vista móvil de chofer asignado.');
        }

        $serviciosActivos = ServicioFunerario::with(['difunto', 'cliente', 'vehiculo', 'sala', 'chofer', 'urna'])
            ->whereIn('estado', ['Activo', 'Traslado en curso', 'En velatorio'])
            ->orderBy('fecha_inicio')
            ->get();

        $vehiculos = Vehiculo::withCount(['servicios as servicios_activos' => function ($q) {
            $q->whereIn('estado', ['Activo', 'Traslado en curso', 'En velatorio']);
        }])->get();

        // Asegurar que el vehículo de Perquenco exista para el Tablero
        $perquencoExiste = $vehiculos->contains(function ($v) {
            return str_contains(strtoupper($v->patente), 'PERQ') || str_contains(strtoupper($v->nombre), 'PERQUENCO');
        });

        if (! $perquencoExiste) {
            $vehiculoPerquenco = Vehiculo::create([
                'patente' => 'EXT-PERQ-01',
                'nombre' => 'Carroza de Apoyo Perquenco',
                'tipo' => 'Convenio Externo',
                'estado' => 'Convenio Externo',
            ]);
            $vehiculos->push($vehiculoPerquenco);
        }

        $salas = SalaVelatoria::withCount(['servicios as servicios_activos' => function ($q) {
            $q->whereIn('estado', ['Activo', 'Traslado en curso', 'En velatorio']);
        }])->get();

        $choferes = User::where('rol', 'chofer')->get();
        $vehiculosDadosDeBaja = Vehiculo::onlyTrashed()->get();

        return view('logistica.index', compact('serviciosActivos', 'vehiculos', 'salas', 'choferes', 'vehiculosDadosDeBaja'));
    }

    public function storeVehiculo(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'tipo_vehiculo' => 'required|string|max:100',
            'marca' => 'required|string|max:100',
            'modelo' => 'required|string|max:100',
            'anio' => 'required|integer|min:1990|max:'.(date('Y') + 1),
            'patente' => 'required|string|max:15|unique:vehiculos,patente',
            'kilometraje' => 'required|integer|min:0',
            'revision_tecnica_vence' => 'required|date',
            'seguro_soap_vence' => 'required|date',
            'permiso_circulacion_vence' => 'required|date',
        ]);

        Vehiculo::create([
            'nombre' => $request->nombre,
            'tipo_vehiculo' => $request->tipo_vehiculo,
            'tipo' => $request->tipo_vehiculo,
            'marca' => $request->marca,
            'modelo' => $request->modelo,
            'anio' => $request->anio,
            'patente' => strtoupper(trim($request->patente)),
            'kilometraje' => $request->kilometraje,
            'proximo_cambio_aceite_km' => $request->kilometraje + 5000,
            'revision_tecnica_vence' => $request->revision_tecnica_vence,
            'seguro_soap_vence' => $request->seguro_soap_vence,
            'permiso_circulacion_vence' => $request->permiso_circulacion_vence,
            'estado' => 'Disponible en Base',
            'notas_mantenimiento' => 'Vehículo incorporado a la flota oficial de Funeraria Cristo Rey.',
        ]);

        return back()->with('success', "Nuevo vehículo {$request->nombre} ({$request->patente}) incorporado a la flota con éxito.");
    }

    public function destroyVehiculo($id)
    {
        $vehiculo = Vehiculo::findOrFail($id);
        $vehiculo->estado = 'Dado de baja';
        $vehiculo->save();
        $vehiculo->delete(); // SoftDeletes preserva el historial

        return back()->with('success', "Vehículo {$vehiculo->nombre} dado de baja lógica. El historial de funerales antiguos se conserva intacto.");
    }

    public function restaurarVehiculo($id)
    {
        $vehiculo = Vehiculo::onlyTrashed()->findOrFail($id);
        $vehiculo->restore();
        $vehiculo->estado = 'Disponible en Base';
        $vehiculo->save();

        return back()->with('success', "Vehículo {$vehiculo->nombre} reactivado en la flota activa.");
    }

    public function asignarTurnoSemanal(Request $request, $id)
    {
        $chofer = User::where('rol', 'chofer')->findOrFail($id);
        $request->validate(['turno_semanal' => 'required|in:diurno,nocturno']);

        $chofer->turno_semanal = $request->turno_semanal;
        $chofer->save();

        return back()->with('success', "Turno semanal de {$chofer->name} actualizado a: ".ucfirst($request->turno_semanal));
    }

    public function asignarRecursos(Request $request, $id)
    {
        $servicio = ServicioFunerario::findOrFail($id);

        $request->validate([
            'vehiculo_id' => 'nullable|exists:vehiculos,id',
            'sala_id' => 'nullable|exists:salas_velatorias,id',
            'chofer_id' => 'nullable|exists:users,id',
        ]);

        if ($request->chofer_id) {
            $choferSeleccionado = User::find($request->chofer_id);
            if ($choferSeleccionado && ! $choferSeleccionado->estaDisponible()) {
                return back()->with('error', "El chofer {$choferSeleccionado->name} no puede ser asignado porque se encuentra con: {$choferSeleccionado->estado_disponibilidad}.");
            }
        }

        $conflicto = ServicioFunerario::validarSolapamiento(
            $request->vehiculo_id,
            $request->sala_id,
            $servicio->fecha_inicio,
            $servicio->id
        );

        if ($conflicto) {
            return back()->with('error', $conflicto);
        }

        $servicio->update([
            'vehiculo_id' => $request->vehiculo_id,
            'sala_id' => $request->sala_id,
            'chofer_id' => $request->chofer_id,
        ]);

        return back()->with('success', "Logística actualizada para el folio {$servicio->folio}.");
    }

    public function activarPerquenco(Request $request)
    {
        $costoApoyo = (float) ($request->input('costo_apoyo', 85000));
        $servicioId = $request->input('servicio_id');

        $perquenco = Vehiculo::where('patente', 'like', '%PERQ%')->first();
        if ($perquenco) {
            $perquenco->estado = 'Convenio Externo';
            $perquenco->save();
        }

        if ($servicioId) {
            $servicio = ServicioFunerario::find($servicioId);
            if ($servicio) {
                $servicio->costo_apoyo_externo_perquenco = $costoApoyo;
                $servicio->save();

                NotaHistorial::create([
                    'servicio_id' => $servicio->id,
                    'user_id' => Auth::id() ?? 1,
                    'descripcion' => 'Convenio Perquenco activado por alta demanda. Costo de apoyo externo registrado: $'.number_format($costoApoyo, 0, ',', '.').' CLP.',
                ]);
            }
        }

        return back()->with('success', '¡Convenio Perquenco Activado! Carroza externa solicitada y costo de apoyo registrado ($'.number_format($costoApoyo, 0, ',', '.').').');
    }
}
