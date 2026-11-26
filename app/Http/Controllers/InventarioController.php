<?php

namespace App\Http\Controllers;

use App\Models\Urna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InventarioController extends Controller
{
    public function index(Request $request)
    {
        // Control de acceso RBAC: Bloqueo a Choferes
        $user = auth()->user();
        if ($user && $user->esChofer()) {
            return redirect()->route('chofer.movil')->with('error', 'Acceso denegado: Su rol de Chofer tiene asignada exclusivamente la vista móvil.');
        }

        $orden = $request->get('orden', 'categoria');

        $query = Urna::withCount('servicios as ventas_count');

        if ($orden === 'mas_vendidos') {
            $query->orderByDesc('ventas_count');
        } else {
            $query->orderBy('categoria')->orderBy('stock');
        }

        $urnas = $query->get();
        $urnasCriticas = Urna::whereColumn('stock', '<', 'stock_minimo')
            ->withCount('servicios as ventas_count')->get();
        $urnasPersonalizadas = Urna::where('es_personalizada', true)->get();

        // ID de la urna más vendida (para mostrar insignia)
        $topVendidaId = $urnas->sortByDesc('ventas_count')->first()?->id;

        return view('inventario.index', compact('urnas', 'urnasCriticas', 'urnasPersonalizadas', 'orden', 'topVendidaId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_modelo' => 'required|string|max:255',
            'categoria' => 'required|string|max:50',
            'medida' => 'nullable|string|max:50',
            'stock' => 'required|integer|min:0',
            'precio' => 'required|numeric|min:0',
            'material' => 'nullable|string',
            'largo_cm' => 'nullable|integer',
            'ancho_cm' => 'nullable|integer',
            'fondo_cm' => 'nullable|integer',
            'es_personalizada' => 'nullable|boolean',
            'descripcion_personalizada' => 'nullable|string',
            'estado_fabricacion' => 'nullable|string',
            // Galería libre (múltiples fotos)
            'fotos' => 'nullable|array',
            'fotos.*' => 'file|mimes:jpg,jpeg,png,webp,avif|max:10240',
            // Retrocompatibilidad: campos individuales
            'foto' => 'nullable|file|mimes:jpg,jpeg,png,webp,avif|max:10240',
            'foto_exterior' => 'nullable|file|mimes:jpg,jpeg,png,webp,avif|max:10240',
            'foto_interior' => 'nullable|file|mimes:jpg,jpeg,png,webp,avif|max:10240',
        ]);

        $codigo = 'URN-'.strtoupper(substr($request->categoria, 0, 3)).'-'.rand(10, 99);

        $urna = Urna::create([
            'codigo' => $codigo,
            'nombre_modelo' => $request->nombre_modelo,
            'categoria' => $request->categoria,
            'medida' => $request->medida ?? '2.00 m',
            'material' => $request->material ?? 'Madera Noble',
            'largo_cm' => $request->largo_cm ?? 200,
            'ancho_cm' => $request->ancho_cm ?? 65,
            'fondo_cm' => $request->fondo_cm ?? 55,
            'stock' => $request->stock,
            'stock_minimo' => 5,
            'precio' => $request->precio,
            'es_personalizada' => $request->has('es_personalizada'),
            'descripcion_personalizada' => $request->descripcion_personalizada,
            'estado_fabricacion' => $request->estado_fabricacion ?? 'En bodega',
        ]);

        $galeria = [];

        // ── Galería libre (fotos[]) vía Storage::disk('public') -> storage/app/public/urnas ──
        if ($request->hasFile('fotos')) {
            $esPrimera = true;
            foreach ($request->file('fotos') as $archivo) {
                if (! $archivo->isValid()) {
                    continue;
                }
                $ruta = $archivo->store('urnas', 'public');

                if ($esPrimera) {
                    $urna->foto_exterior = $ruta;
                    $urna->foto_path = $ruta;
                    $esPrimera = false;
                }
                $galeria[] = $ruta;
            }
        }

        // ── Retrocompatibilidad: foto exterior individual ────────────────────
        if ($request->hasFile('foto_exterior') && $request->file('foto_exterior')->isValid()) {
            $ext = $request->file('foto_exterior')->extension();
            $nombreExt = 'urn_ext_'.strtolower(str_replace(['-', ' '], '_', $urna->codigo)).'_'.time().'.'.$ext;
            $request->file('foto_exterior')->move(public_path('images/urnas'), $nombreExt);
            $urna->foto_exterior = "images/urnas/{$nombreExt}";
            $urna->foto_path = "images/urnas/{$nombreExt}";
            $galeria[] = "images/urnas/{$nombreExt}";
        } elseif ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            $ext = $request->file('foto')->extension();
            $nombre = 'urn_'.strtolower(str_replace(['-', ' '], '_', $urna->codigo)).'.'.$ext;
            $request->file('foto')->move(public_path('images/urnas'), $nombre);
            $urna->foto_path = "images/urnas/{$nombre}";
            $urna->foto_exterior = "images/urnas/{$nombre}";
            $galeria[] = "images/urnas/{$nombre}";
        }

        // ── Retrocompatibilidad: foto interior individual ────────────────────
        if ($request->hasFile('foto_interior') && $request->file('foto_interior')->isValid()) {
            $ext = $request->file('foto_interior')->extension();
            $nombreInt = 'urn_int_'.strtolower(str_replace(['-', ' '], '_', $urna->codigo)).'_'.time().'.'.$ext;
            $request->file('foto_interior')->move(public_path('images/urnas'), $nombreInt);
            $urna->foto_interior = "images/urnas/{$nombreInt}";
            $galeria[] = "images/urnas/{$nombreInt}";
        }

        if (! empty($galeria)) {
            $urna->galeria_fotos = $galeria;
        }

        $urna->save();

        return redirect()->route('inventario.index')->with('success', "¡Urna '{$request->nombre_modelo}' agregada al catálogo!");
    }

    /**
     * Actualizar galería libre de una urna existente.
     * Acepta name="fotos[]" (múltiples imágenes sin separación Ext/Int).
     * La primera foto subida pasa a ser la foto principal (foto_exterior / foto_path).
     * Las demás se agregan a galeria_fotos preservando las anteriores.
     */
    public function actualizarFoto(Request $request, $id)
    {
        $request->validate([
            'fotos' => 'nullable|array',
            'fotos.*' => 'file|mimes:jpg,jpeg,png,webp,avif|max:10240',
            // Compatibilidad retroactiva con formularios viejos (Ext / Int individuales)
            'foto' => 'nullable|file|mimes:jpg,jpeg,png,webp,avif|max:10240',
            'foto_exterior' => 'nullable|file|mimes:jpg,jpeg,png,webp,avif|max:10240',
            'foto_interior' => 'nullable|file|mimes:jpg,jpeg,png,webp,avif|max:10240',
        ]);

        $urna = Urna::findOrFail($id);
        $huboCambios = false;

        // ── NUEVO: Galería libre (fotos[]) vía Storage::disk('public') -> storage/app/public/urnas ──
        if ($request->hasFile('fotos')) {
            $galeria = is_array($urna->galeria_fotos) ? $urna->galeria_fotos : [];

            // Si ya tenía foto_exterior / foto_path y no está aún en galeria_fotos, preservarla
            $principalActual = $urna->foto_exterior ?: $urna->foto_path;
            if ($principalActual && ! in_array($principalActual, $galeria, true)) {
                array_unshift($galeria, $principalActual);
            }

            foreach ($request->file('fotos') as $archivo) {
                if (! $archivo->isValid()) {
                    continue;
                }
                $ruta = $archivo->store('urnas', 'public');

                if (! $urna->foto_exterior) {
                    $urna->foto_exterior = $ruta;
                    $urna->foto_path = $ruta;
                }

                $galeria[] = $ruta;
            }

            $urna->galeria_fotos = array_values(array_unique($galeria));
            $huboCambios = true;
        }

        // ── RETROCOMPATIBILIDAD: foto_exterior individual ───────────────────
        if ($request->hasFile('foto_exterior') && $request->file('foto_exterior')->isValid()) {
            $ext = $request->file('foto_exterior')->extension();
            $nombreExt = 'urn_ext_'.strtolower(str_replace(['-', ' '], '_', $urna->codigo)).'_'.time().'.'.$ext;
            $request->file('foto_exterior')->move(public_path('images/urnas'), $nombreExt);
            $urna->foto_exterior = "images/urnas/{$nombreExt}";
            $urna->foto_path = "images/urnas/{$nombreExt}";
            $huboCambios = true;
        }

        // ── RETROCOMPATIBILIDAD: foto_interior individual ───────────────────
        if ($request->hasFile('foto_interior') && $request->file('foto_interior')->isValid()) {
            $ext = $request->file('foto_interior')->extension();
            $nombreInt = 'urn_int_'.strtolower(str_replace(['-', ' '], '_', $urna->codigo)).'_'.time().'.'.$ext;
            $request->file('foto_interior')->move(public_path('images/urnas'), $nombreInt);
            $urna->foto_interior = "images/urnas/{$nombreInt}";
            $huboCambios = true;
        }

        // ── RETROCOMPATIBILIDAD: foto genérica con tipo_foto ────────────────
        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            $tipo = $request->input('tipo_foto', 'exterior');
            $ext = $request->file('foto')->extension();
            $pref = $tipo === 'interior' ? 'urn_int_' : 'urn_ext_';
            $nombre = $pref.strtolower(str_replace(['-', ' '], '_', $urna->codigo)).'_'.time().'.'.$ext;
            $request->file('foto')->move(public_path('images/urnas'), $nombre);

            if ($tipo === 'interior') {
                $urna->foto_interior = "images/urnas/{$nombre}";
            } else {
                $urna->foto_exterior = "images/urnas/{$nombre}";
                $urna->foto_path = "images/urnas/{$nombre}";
            }
            $huboCambios = true;
        }

        if ($huboCambios) {
            $urna->save();

            return redirect()->route('inventario.index')->with('success', "Galería de '{$urna->nombre_modelo}' actualizada correctamente.");
        }

        return redirect()->route('inventario.index')->with('error', 'No se seleccionó ningún archivo de imagen válido.');
    }

    /**
     * Eliminar una foto específica de la galería de una urna.
     */
    public function eliminarFoto(Request $request, $id)
    {
        $request->validate([
            'ruta' => 'required|string',
        ]);

        $urna = Urna::findOrFail($id);
        $ruta = $request->input('ruta');

        $galeria = is_array($urna->galeria_fotos) ? $urna->galeria_fotos : [];
        $galeria = array_values(array_filter($galeria, function ($item) use ($ruta) {
            $val = is_array($item) ? ($item['url'] ?? '') : $item;

            return $val !== $ruta;
        }));
        $urna->galeria_fotos = $galeria;

        // Si se eliminó la foto principal o interior, limpiar o promover la siguiente disponible
        if ($urna->foto_exterior === $ruta) {
            $urna->foto_exterior = $galeria[0] ?? null;
        }
        if ($urna->foto_path === $ruta) {
            $urna->foto_path = $galeria[0] ?? null;
        }
        if ($urna->foto_interior === $ruta) {
            $urna->foto_interior = null;
        }
        if ($urna->foto_front === $ruta) {
            $urna->foto_front = null;
        }
        if ($urna->foto_open === $ruta) {
            $urna->foto_open = null;
        }

        // Eliminar archivo físico si está en Storage::disk('public')
        $clean = ltrim($ruta, '/');
        if (str_starts_with($clean, 'urnas/') && Storage::disk('public')->exists($clean)) {
            Storage::disk('public')->delete($clean);
        } elseif (str_starts_with($clean, 'storage/urnas/')) {
            $rel = substr($clean, strlen('storage/'));
            if (Storage::disk('public')->exists($rel)) {
                Storage::disk('public')->delete($rel);
            }
        }

        $urna->save();

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'galeria' => $urna->galeria_items,
                'total' => count($urna->galeria_items),
            ]);
        }

        return redirect()->route('inventario.index')->with('success', 'Foto eliminada de la galería correctamente.');
    }

    public function reponerStock(Request $request, $id)
    {
        $urna = Urna::findOrFail($id);
        $cantidad = $request->input('cantidad', 5);

        $urna->increment('stock', $cantidad);

        return redirect()->route('inventario.index')->with('success', "Se agregaron {$cantidad} unidades al stock de '{$urna->nombre_modelo}'. Stock actual: {$urna->stock}.");
    }

    /**
     * Ajuste manual rápido solicitado por el profesor Roberto Alveal: Botones [+] y [-]
     */
    public function ajustarStock(Request $request, $id)
    {
        $urna = Urna::findOrFail($id);
        $delta = (int) $request->input('delta', 1);

        if ($delta < 0 && $urna->stock <= 0) {
            return back()->with('error', "No se puede reducir el stock de {$urna->nombre_modelo} por debajo de 0.");
        }

        $urna->stock = max(0, $urna->stock + $delta);
        $urna->save();

        $operacion = $delta > 0 ? "+{$delta}" : "{$delta}";

        return back()->with('success', "Ajuste físico de bodega ({$operacion}) guardado en {$urna->nombre_modelo}. Stock resultante: {$urna->stock} unidades.");
    }

    public function actualizarEstadoFabricacion(Request $request, $id)
    {
        $urna = Urna::findOrFail($id);
        $urna->estado_fabricacion = $request->input('estado_fabricacion');
        $urna->save();

        return redirect()->route('inventario.index')->with('success', "Estado de fabricación actualizado a: {$urna->estado_fabricacion}.");
    }
}
