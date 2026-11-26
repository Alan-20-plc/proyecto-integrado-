<?php

namespace App\Http\Controllers;

use App\Models\DocumentoPapeleo;
use App\Models\ServicioFunerario;
use App\Rules\RutChileno;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PapeleoController extends Controller
{
    /**
     * Historial de Papeleo / Documentos con búsqueda por RUT/nombre/tipo y filtro año/mes.
     */
    public function index(Request $request)
    {
        $buscar = trim((string) $request->input('buscar', ''));
        $buscarRut = RutChileno::normalizar($buscar);
        $tipo = trim((string) $request->input('tipo', ''));
        $anio = trim((string) $request->input('anio', ''));
        $mes = trim((string) $request->input('mes', ''));

        $query = DocumentoPapeleo::query()->orderByDesc('fecha_emision')->orderByDesc('id');

        if ($buscar !== '') {
            $query->where(function ($q) use ($buscar, $buscarRut) {
                $q->where('titulo', 'like', "%{$buscar}%")
                    ->orWhereRaw(
                        "LOWER(REPLACE(REPLACE(rut_asociado, '.', ''), ' ', '')) LIKE ?",
                        ["%{$buscarRut}%"]
                    )
                    ->orWhere('tipo_documento', 'like', "%{$buscar}%")
                    ->orWhere('observaciones', 'like', "%{$buscar}%");
            });
        }

        if ($tipo !== '') {
            $query->where('tipo_documento', $tipo);
        }

        if ($anio !== '' && is_numeric($anio)) {
            $query->whereYear('fecha_emision', (int) $anio);
        }

        if ($mes !== '' && is_numeric($mes)) {
            $query->whereMonth('fecha_emision', (int) $mes);
        }

        $documentos = $query->get();

        // Expedientes existentes para el selector de RUT asociado
        $expedientes = ServicioFunerario::with(['difunto', 'cliente'])
            ->orderByDesc('id')
            ->limit(150)
            ->get();

        // Años disponibles para el filtro (siempre incluye año actual + años con registros)
        $aniosDisponibles = DocumentoPapeleo::whereNotNull('fecha_emision')
            ->get()
            ->pluck('fecha_emision')
            ->map(fn ($d) => $d->format('Y'))
            ->push(date('Y'))
            ->unique()
            ->sortDesc()
            ->values();

        $tipos = DocumentoPapeleo::TIPOS_DOCUMENTO;

        $stats = [
            'total' => DocumentoPapeleo::count(),
            'defunciones' => DocumentoPapeleo::where('tipo_documento', 'Certificado Defunción')->count(),
            'pases' => DocumentoPapeleo::where('tipo_documento', 'Pase Sepultación')->count(),
            'ips_afp' => DocumentoPapeleo::where('tipo_documento', 'Asignación IPS/AFP')->count(),
        ];

        return view('papeleo.index', compact(
            'documentos',
            'expedientes',
            'aniosDisponibles',
            'tipos',
            'stats',
            'buscar',
            'tipo',
            'anio',
            'mes'
        ));
    }

    /**
     * Subir nuevo documento PDF o imagen a storage/app/public/papeleo.
     */
    public function store(Request $request)
    {
        $rutAsociado = $request->input('rut_asociado');
        if (is_string($rutAsociado)) {
            $rutAsociado = RutChileno::normalizar($rutAsociado);
            $request->merge(['rut_asociado' => $rutAsociado !== '' ? $rutAsociado : null]);
        }

        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'tipo_documento' => 'required|string|in:'.implode(',', DocumentoPapeleo::TIPOS_DOCUMENTO),
            'rut_asociado' => ['nullable', 'string', 'max:15', new RutChileno],
            'fecha_emision' => 'nullable|date',
            'archivo' => 'required|file|mimes:pdf,jpg,jpeg,png,webp|max:10240',
            'observaciones' => 'nullable|string|max:1000',
        ]);

        $archivo = $request->file('archivo');
        $ruta = $archivo->store('papeleo', 'public');

        DocumentoPapeleo::create([
            'titulo' => $validated['titulo'],
            'tipo_documento' => $validated['tipo_documento'],
            'rut_asociado' => $validated['rut_asociado'] ?? null,
            'fecha_emision' => $validated['fecha_emision'] ?? now()->toDateString(),
            'archivo_path' => $ruta,
            'nombre_original' => $archivo->getClientOriginalName(),
            'mime_type' => $archivo->getClientMimeType(),
            'observaciones' => $validated['observaciones'] ?? null,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('papeleo.index')->with('success', "Documento '{$validated['titulo']}' guardado en el historial.");
    }

    /**
     * Ver documento en pantalla (inline PDF / imagen).
     */
    public function ver($id)
    {
        $doc = DocumentoPapeleo::findOrFail($id);

        if (! Storage::disk('public')->exists($doc->archivo_path)) {
            abort(404, 'El archivo físico no se encuentra disponible.');
        }

        return Storage::disk('public')->response($doc->archivo_path, $doc->nombre_original ?: basename($doc->archivo_path));
    }

    /**
     * Descargar documento.
     */
    public function descargar($id)
    {
        $doc = DocumentoPapeleo::findOrFail($id);

        if (! Storage::disk('public')->exists($doc->archivo_path)) {
            return redirect()->route('papeleo.index')->with('error', 'El archivo físico no se encuentra disponible para descarga.');
        }

        $nombre = $doc->nombre_original ?: basename($doc->archivo_path);

        return Storage::disk('public')->download($doc->archivo_path, $nombre);
    }

    /**
     * Eliminar documento del historial y del disco.
     */
    public function destroy($id)
    {
        $doc = DocumentoPapeleo::findOrFail($id);

        if ($doc->archivo_path && Storage::disk('public')->exists($doc->archivo_path)) {
            Storage::disk('public')->delete($doc->archivo_path);
        }

        $titulo = $doc->titulo;
        $doc->delete();

        return redirect()->route('papeleo.index')->with('success', "Documento '{$titulo}' eliminado del historial.");
    }
}
