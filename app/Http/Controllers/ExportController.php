<?php

namespace App\Http\Controllers;

use App\Models\ServicioFunerario;
use App\Models\Urna;
use App\Models\Vehiculo;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    /**
     * Exportar inventario completo de Urnas a Excel / CSV
     */
    public function urnasExcel()
    {
        $urnas = Urna::withTrashed()->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="inventario_urnas_cristo_rey_'.date('Y-m-d').'.csv"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($urnas) {
            $handle = fopen('php://output', 'w');
            // BOM UTF-8 para que Excel abra acentos y símbolos correctamente
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, [
                'ID',
                'Código Único',
                'Modelo',
                'Categoría',
                'Medidas (L x A x F)',
                'Material',
                'Precio (CLP)',
                'Stock Actual',
                'Estado Semáforo',
                '¿En Papelera?',
                'Fecha Registro',
            ]);

            foreach ($urnas as $u) {
                fputcsv($handle, [
                    $u->id,
                    $u->codigo_unico,
                    $u->nombre_modelo,
                    $u->categoria,
                    $u->medidas_completas,
                    $u->material ?? 'Madera Noble',
                    number_format($u->precio, 0, ',', '.'),
                    $u->stock,
                    ucfirst($u->estado),
                    $u->trashed() ? 'SÍ (Papelera)' : 'NO',
                    $u->created_at ? $u->created_at->format('d/m/Y H:i') : '-',
                ]);
            }

            fclose($handle);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    /**
     * Generar comprobante / Ficha técnica de Carroza en PDF post-servicio
     */
    public function carrozaPdf($id)
    {
        $vehiculo = Vehiculo::findOrFail($id);
        $ultimoServicio = ServicioFunerario::with(['difunto', 'chofer', 'cliente', 'urna'])
            ->where('vehiculo_id', $vehiculo->id)
            ->latest('fecha_inicio')
            ->first();

        $data = [
            'vehiculo' => $vehiculo,
            'servicio' => $ultimoServicio,
            'fecha_emision' => now()->format('d/m/Y H:i'),
        ];

        if (class_exists(Pdf::class)) {
            $pdf = Pdf::loadView('export.carroza_pdf', $data);

            return $pdf->download("ficha_carroza_{$vehiculo->patente}.pdf");
        }

        return view('export.carroza_pdf', $data);
    }

    /**
     * Actualizar notas de mantenimiento de un vehículo
     */
    public function guardarMantenimiento(Request $request, $id)
    {
        $vehiculo = Vehiculo::findOrFail($id);

        $validated = $request->validate([
            'notas_mantenimiento' => 'required|string',
            'estado' => 'nullable|string',
        ]);

        $nuevaNota = '['.now()->format('d/m/Y H:i').'] '.$validated['notas_mantenimiento'];
        $historial = $vehiculo->historial_mantenimiento
            ? $nuevaNota."\n---\n".$vehiculo->historial_mantenimiento
            : $nuevaNota;

        $vehiculo->update([
            'notas_mantenimiento' => $validated['notas_mantenimiento'],
            'historial_mantenimiento' => $historial,
            'estado' => $validated['estado'] ?? $vehiculo->estado,
        ]);

        return back()->with('success', "Nota de mantenimiento registrada para {$vehiculo->nombre}.");
    }

    /**
     * Actualizar vigencia de documentos y kilometraje del vehículo
     */
    public function guardarDocumentosVehiculo(Request $request, $id)
    {
        $vehiculo = Vehiculo::findOrFail($id);

        $validated = $request->validate([
            'revision_tecnica_vence' => 'nullable|date',
            'permiso_circulacion_vence' => 'nullable|date',
            'seguro_soap_vence' => 'nullable|date',
            'kilometraje' => 'nullable|integer|min:0',
            'proximo_cambio_aceite_km' => 'nullable|integer|min:0',
        ]);

        $vehiculo->update($validated);

        return back()->with('success', "Documentación y kilometraje de la carroza {$vehiculo->patente} actualizados exitosamente.");
    }
}
