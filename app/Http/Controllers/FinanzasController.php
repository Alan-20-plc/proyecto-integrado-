<?php

// app/Http/Controllers/FinanzasController.php

namespace App\Http\Controllers;

use App\Models\Abono;
use App\Models\Comprobante;
use App\Models\NotaHistorial;
use App\Models\ServicioFunerario;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FinanzasController extends Controller
{
    public function index(Request $request)
    {
        // Control de acceso RBAC estricto
        $user = Auth::user();
        if ($user && ($user->esChofer() || $user->esTaller())) {
            $destino = $user->esChofer() ? 'chofer.movil' : 'inventario.index';

            return redirect()->route($destino)->with('error', 'Acceso denegado al módulo financiero (Norma ISO 27034).');
        }

        // Consulta base con relaciones
        $query = ServicioFunerario::with(['cliente', 'difunto', 'urna', 'abonos', 'comprobantes']);

        // Filtro por Estado de Pago
        if ($request->estado == 'Con Saldo') {
            $query->where('saldo_pendiente', '>', 0);
        } elseif ($request->estado == 'Pagado') {
            $query->where('saldo_pendiente', '<=', 0);
        } elseif ($request->estado == 'Todos') {
            // Mostrar todos
        } else {
            $query->where('saldo_pendiente', '>', 0); // Por defecto muestra morosidad/pendientes
        }

        $servicios = $query->orderBy('fecha_inicio', 'desc')->get();

        // Filtro por Semáforo si se solicita
        if ($request->filled('semaforo') && $request->semaforo !== 'todos') {
            $servicios = $servicios->filter(function ($s) use ($request) {
                return $s->semaforo['clave'] === $request->semaforo;
            });
        }

        $serviciosConSaldo = $servicios;

        // Métricas Financieras
        $totalRecaudado = Abono::sum('monto');
        $totalPendiente = ServicioFunerario::where('estado', '!=', 'Cancelado')->sum('saldo_pendiente');
        $totalAfpIps = Abono::whereIn('medio_pago', ['Cuota Mortuoria AFP', 'Asignación IPS'])->sum('monto');

        // Métricas de Cuotas Mortuorias (IPS / AFP / Capredena / Dipreca)
        $cuotasPorLiquidar = ServicioFunerario::where('estado_tramite_cuota', '!=', 'Liquidada / Pagada')
            ->whereNotNull('monto_cuota_mortuoria')
            ->where('monto_cuota_mortuoria', '>', 0)
            ->sum('monto_cuota_mortuoria');

        $tramitesCuotaActivos = ServicioFunerario::with(['cliente', 'difunto'])
            ->where('estado_tramite_cuota', '!=', 'Liquidada / Pagada')
            ->whereNotNull('institucion_prevision')
            ->orderBy('created_at', 'desc')
            ->get();

        $tramitesObservadosCount = $tramitesCuotaActivos->filter(fn ($s) => $s->estado_tramite_cuota === 'Observada' || $s->alerta_cuota_retrasada)->count();

        // Contadores del Semáforo sobre la totalidad de servicios
        $universoServicios = ServicioFunerario::with(['cliente', 'difunto'])->get();
        $conteoAtrasados = $universoServicios->filter(fn ($s) => $s->semaforo['clave'] === 'atrasado')->count();
        $conteoPorVencer = $universoServicios->filter(fn ($s) => $s->semaforo['clave'] === 'por_vencer')->count();
        $conteoAlDia = $universoServicios->filter(fn ($s) => $s->semaforo['clave'] === 'al_dia')->count();

        // Lista de comprobantes recientes
        $comprobantesRecientes = Comprobante::with(['servicio.cliente', 'servicio.difunto'])
            ->latest()
            ->take(8)
            ->get();

        // Valor dinámico de la UF (configurable)
        $valorUF = session('valor_uf', config('funeraria.valor_uf', 39500));
        $cuota15UFCalculada = $valorUF * 15;

        // Arqueo y Cierre de Caja Diario por Cajero
        $abonosHoy = Abono::with('usuario')->whereDate('created_at', today())->get();
        $totalEfectivoHoy = $abonosHoy->where('medio_pago', 'Efectivo')->sum('monto');
        $totalDigitalHoy = $abonosHoy->filter(fn ($a) => str_contains($a->medio_pago, 'Transferencia') || str_contains($a->medio_pago, 'Tarjeta'))->sum('monto');
        $totalPrevisionHoy = $abonosHoy->filter(fn ($a) => str_contains($a->medio_pago, 'AFP') || str_contains($a->medio_pago, 'IPS'))->sum('monto');
        $totalCajaHoy = $abonosHoy->sum('monto');

        return view('finanzas.index', compact(
            'serviciosConSaldo',
            'totalRecaudado',
            'totalPendiente',
            'totalAfpIps',
            'cuotasPorLiquidar',
            'tramitesCuotaActivos',
            'tramitesObservadosCount',
            'conteoAtrasados',
            'conteoPorVencer',
            'conteoAlDia',
            'comprobantesRecientes',
            'valorUF',
            'cuota15UFCalculada',
            'abonosHoy',
            'totalEfectivoHoy',
            'totalDigitalHoy',
            'totalPrevisionHoy',
            'totalCajaHoy'
        ));
    }

    public function actualizarUF(Request $request)
    {
        $request->validate([
            'valor_uf' => 'required|numeric|min:30000|max:50000',
        ]);

        session(['valor_uf' => (float) $request->valor_uf]);

        return back()->with('success', 'Valor de la UF actualizado dinámicamente a $'.number_format($request->valor_uf, 2, ',', '.').' CLP. Cuota de 15 UF recalculada.');
    }

    public function registrarAbono(Request $request)
    {
        $request->validate([
            'servicio_id' => 'required|exists:servicios_funerarios,id',
            'monto' => 'required|numeric|min:1',
            'medio_pago' => 'required|string',
            'institucion' => 'nullable|string',
            'numero_boleta_factura_sii' => 'nullable|string|max:100',
            'notas' => 'nullable|string',
        ]);

        $servicio = ServicioFunerario::findOrFail($request->servicio_id);
        $monto = min($request->monto, $servicio->saldo_pendiente);
        $nuevoSaldo = max(0, $servicio->saldo_pendiente - $monto);

        if ($request->filled('numero_boleta_factura_sii')) {
            $servicio->numero_boleta_factura_sii = $request->numero_boleta_factura_sii;
        }

        $abono = Abono::create([
            'servicio_id' => $servicio->id,
            'monto' => $monto,
            'medio_pago' => $request->medio_pago,
            'institucion' => $request->institucion,
            'saldo_restante' => $nuevoSaldo,
            'fecha_abono' => now(),
            'registrado_por' => Auth::id() ?? 1,
            'notas' => $request->notas,
        ]);

        $servicioUpdates = ['saldo_pendiente' => $nuevoSaldo];
        if ($nuevoSaldo <= 0) {
            $servicioUpdates['estado_pago'] = 'Pagado';
        }
        $servicio->update($servicioUpdates);

        // Si el medio de pago es Cuota Mortuoria o Asignación IPS, actualizar estado del trámite
        if (str_contains($request->medio_pago, 'AFP') || str_contains($request->medio_pago, 'IPS')) {
            $servicio->update(['estado_tramite_cuota' => 'Liquidada / Pagada']);
        }

        // Generación de Folio Estrictamente Correlativo: REC-YYYY-XXXX
        $year = date('Y');
        $ultimoComprobante = Comprobante::where('numero_comprobante', 'like', "REC-{$year}-%")
            ->orderByDesc('id')
            ->first();

        $correlativo = 1;
        if ($ultimoComprobante && preg_match('/REC-'.$year.'-(\d+)/', $ultimoComprobante->numero_comprobante, $matches)) {
            $correlativo = (int) $matches[1] + 1;
        } else {
            $correlativo = Comprobante::count() + 1;
        }

        $numeroComprobante = sprintf('REC-%s-%04d', $year, $correlativo);

        $comprobante = Comprobante::create([
            'servicio_id' => $servicio->id,
            'abono_id' => $abono->id,
            'numero_comprobante' => $numeroComprobante,
            'fecha_emision' => now(),
            'monto' => $monto,
            'detalle' => "Abono mediante {$request->medio_pago}".($request->institucion ? " ({$request->institucion})" : ''),
        ]);

        // Registrar en auditoría / historial del expediente
        NotaHistorial::create([
            'servicio_id' => $servicio->id,
            'user_id' => Auth::id() ?? 1,
            'descripcion' => 'Abono registrado por $'.number_format($monto, 0, ',', '.').
                             " mediante {$request->medio_pago}. Comprobante N° {$numeroComprobante} emitido. Saldo restante: $".
                             number_format($nuevoSaldo, 0, ',', '.'),
        ]);

        return redirect()->route('finanzas.comprobante', $comprobante->id)
            ->with('success', "Abono registrado exitosamente. Se emitió el Comprobante oficial {$numeroComprobante}.");
    }

    /**
     * Actualiza el estado y valores del trámite de Cuota Mortuoria / Previsión
     */
    public function actualizarCuota(Request $request, $id)
    {
        $servicio = ServicioFunerario::findOrFail($id);

        $validated = $request->validate([
            'institucion_prevision' => 'required|string',
            'monto_cuota_mortuoria' => 'required|numeric|min:0',
            'estado_tramite_cuota' => 'required|in:Pendiente Documentos,Ingresada en Previsión,Observada,Liquidada / Pagada',
            'fecha_ingreso_tramite' => 'nullable|date',
        ]);

        $servicio->update($validated);

        NotaHistorial::create([
            'servicio_id' => $servicio->id,
            'user_id' => Auth::id() ?? 1,
            'descripcion' => "Actualización de Cuota Mortuoria: Previsión '{$validated['institucion_prevision']}', Estado '{$validated['estado_tramite_cuota']}', Monto $".number_format($validated['monto_cuota_mortuoria'], 0, ',', '.').'. Copago familiar resultante: $'.number_format($servicio->copago_familiar, 0, ',', '.'),
        ]);

        return back()->with('success', "Seguimiento de Cuota Mortuoria para el folio {$servicio->folio} actualizado con éxito.");
    }

    public function comprobante($id)
    {
        $comprobante = Comprobante::with([
            'servicio.cliente',
            'servicio.difunto',
            'servicio.urna',
            'abono.usuario',
        ])->findOrFail($id);

        return view('finanzas.comprobante', compact('comprobante'));
    }

    public function descargarPdf($id)
    {
        $comprobante = Comprobante::with([
            'servicio.cliente',
            'servicio.difunto',
            'servicio.urna',
            'abono.usuario',
        ])->findOrFail($id);

        $pdf = Pdf::loadView('finanzas.comprobante_pdf', compact('comprobante'));
        $pdf->setPaper('letter', 'portrait');

        return $pdf->stream("Comprobante_{$comprobante->numero_comprobante}.pdf");
    }

    public function registrarEgresoCaja(Request $request)
    {
        $request->validate([
            'monto' => 'required|numeric|min:500',
            'motivo' => 'required|string',
            'destino' => 'required|string',
            'detalle' => 'nullable|string',
        ]);

        $year = date('Y');
        $correlativo = \DB::table('egresos_caja')->count() + 1;
        $numeroEgreso = sprintf('EGR-%s-%04d', $year, $correlativo);

        \DB::table('egresos_caja')->insert([
            'numero_egreso' => $numeroEgreso,
            'monto' => $request->monto,
            'motivo' => $request->motivo,
            'destino' => $request->destino,
            'autorizado_por' => Auth::id() ?? 1,
            'detalle' => $request->detalle,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', "Retiro de Caja Chica registrado ({$numeroEgreso}) por $".number_format($request->monto, 0, ',', '.')." para viaje a {$request->destino}.");
    }
}
