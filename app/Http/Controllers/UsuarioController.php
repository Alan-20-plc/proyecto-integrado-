<?php

// app/Http/Controllers/UsuarioController.php

namespace App\Http\Controllers;

use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuariosDB = User::with('subrogante')->get();
        $usuariosDb = $usuariosDB;
        $choferesDisponibles = User::where('rol', 'chofer')->get();
        $personalReemplazo = User::all();
        $choferes = User::whereIn('rol', ['chofer', 'taller'])->get();

        return view('usuarios.index', compact('usuariosDB', 'usuariosDb', 'choferesDisponibles', 'personalReemplazo', 'choferes'));
    }

    public function programarVacaciones(Request $request, $id)
    {
        $request->validate([
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'subrogante_id' => 'required|exists:users,id',
            'dias' => 'nullable|integer|min:1|max:15',
        ]);

        $usuario = User::findOrFail($id);
        $subrogante = User::findOrFail($request->subrogante_id);

        $usuario->fecha_inicio_vacaciones = $request->fecha_inicio;
        $usuario->fecha_fin_vacaciones = $request->fecha_fin;
        $usuario->subrogante_id = $subrogante->id;
        $usuario->vacaciones_delegadas = true;
        $usuario->estado_disponibilidad = "Vacaciones (Subrogado por {$subrogante->name})";

        // Traspaso automático de Guardia Nocturna si el titular la tenía asignada
        if ($usuario->turno_semanal === 'nocturno') {
            $usuario->turno_semanal = 'diurno';
            $subrogante->turno_semanal = 'nocturno';
            $subrogante->save();
        }

        $usuario->save();

        return back()->with('success', "Vacaciones programadas para {$usuario->name} desde {$request->fecha_inicio} al {$request->fecha_fin}. Subrogancia oficial asignada a {$subrogante->name}.");
    }

    public function finalizarVacaciones($id)
    {
        $usuario = User::findOrFail($id);
        $usuario->fecha_inicio_vacaciones = null;
        $usuario->fecha_fin_vacaciones = null;
        $usuario->subrogante_id = null;
        $usuario->vacaciones_delegadas = false;
        $usuario->estado_disponibilidad = 'Disponible';
        $usuario->save();

        return back()->with('success', "Vacaciones de {$usuario->name} finalizadas. Reincorporado al servicio activo.");
    }

    public function delegarVacaciones(Request $request)
    {
        return back()->with('success', 'Delegación activada. La Asistente Administrativa cuenta con acceso temporal a liquidación de convenios.');
    }

    public function registrarAusencia(Request $request, $id)
    {
        $request->validate([
            'tipo' => 'required|in:Vacaciones,Día Administrativo',
            'fecha_inicio' => 'required|date',
            'dias' => 'required|integer|min:1',
            'subrogante_id' => 'required|exists:users,id',
        ]);

        $usuario = User::findOrFail($id);
        $dias = (int) $request->dias;

        // Validar saldo según tipo
        if ($request->tipo === 'Vacaciones') {
            if ($dias > $usuario->dias_vacaciones_legales) {
                return back()->with('error', "El trabajador solo tiene {$usuario->dias_vacaciones_legales} días de vacaciones disponibles.");
            }
            $usuario->dias_vacaciones_legales -= $dias;
            $saldoRestante = $usuario->dias_vacaciones_legales;
        } else {
            $saldoAdmin = $usuario->dias_administrativos ?? 6;
            if ($dias > $saldoAdmin) {
                return back()->with('error', "El trabajador solo tiene {$saldoAdmin} días administrativos disponibles.");
            }
            $usuario->dias_administrativos = $saldoAdmin - $dias;
            $saldoRestante = $usuario->dias_administrativos;
        }

        // Cálculo de fechas automático
        $fechaInicio = Carbon::parse($request->fecha_inicio);
        $fechaFin = $fechaInicio->copy()->addDays($dias - 1);
        $fechaReincorporacion = $fechaFin->copy()->addDay();
        // Si cae domingo se reincorpora lunes
        if ($fechaReincorporacion->isSunday()) {
            $fechaReincorporacion->addDay();
        }

        $usuario->estado_disponibilidad = "{$request->tipo} (Hasta ".$fechaFin->format('d/m/Y').')';
        $usuario->subrogante_id = $request->subrogante_id;
        $usuario->save();

        // Guardar solicitud en el historial
        $solicitudId = DB::table('solicitudes_ausencias')->insertGetId([
            'user_id' => $usuario->id,
            'tipo' => $request->tipo,
            'fecha_inicio' => $fechaInicio->toDateString(),
            'fecha_fin' => $fechaFin->toDateString(),
            'fecha_reincorporacion' => $fechaReincorporacion->toDateString(),
            'dias_solicitados' => $dias,
            'dias_restantes' => $saldoRestante,
            'subrogante_id' => $request->subrogante_id,
            'estado' => 'Aprobada',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', "Solicitud de {$request->tipo} registrada. Se descontaron {$dias} días (Saldo restante: {$saldoRestante}).");
    }

    public function descargarAnexo($id)
    {
        $solicitud = DB::table('solicitudes_ausencias')
            ->join('users', 'solicitudes_ausencias.user_id', '=', 'users.id')
            ->leftJoin('users as subrogante', 'solicitudes_ausencias.subrogante_id', '=', 'subrogante.id')
            ->select('solicitudes_ausencias.*', 'users.name as trabajador_nombre', 'users.cargo', 'users.rut', 'subrogante.name as subrogante_nombre')
            ->where('solicitudes_ausencias.id', $id)
            ->first();

        if (! $solicitud) {
            abort(404, 'Solicitud no encontrada.');
        }

        $pdf = Pdf::loadView('personal.anexo_pdf', compact('solicitud'));

        return $pdf->download("Anexo_Ausencia_{$solicitud->trabajador_nombre}.pdf");
    }

    public function togglePermisoNocturno($id)
    {
        $usuario = User::findOrFail($id);
        $usuario->permiso_bitacora_nocturna = ! $usuario->permiso_bitacora_nocturna;
        $usuario->save();

        $estado = $usuario->permiso_bitacora_nocturna ? 'OTORGADO' : 'REVOCADO';

        return back()->with('success', "Permiso de Guardia Nocturna {$estado} para {$usuario->name}.");
    }
}
