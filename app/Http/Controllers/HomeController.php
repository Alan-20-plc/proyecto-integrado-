<?php

namespace App\Http\Controllers;

use App\Models\ServicioFunerario;
use App\Models\Urna;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $urnasDestacadas = Urna::where('stock', '>', 0)->take(4)->get();
        $serviciosActivos = ServicioFunerario::with(['difunto', 'sala', 'libroCondolencias'])
            ->whereIn('estado', ['Activo', 'Traslado en curso', 'En velatorio'])
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();

        return view('public.home', compact('urnasDestacadas', 'serviciosActivos'));
    }

    public function catalogo(Request $request)
    {
        $orden = $request->get('orden', 'mas_vendidos');

        $query = Urna::withCount('servicios as ventas_count');

        match ($orden) {
            'precio_asc' => $query->orderBy('precio'),
            'precio_desc' => $query->orderByDesc('precio'),
            default => $query->orderByDesc('ventas_count')->orderBy('nombre_modelo'),
        };

        $urnas = $query->get();
        $maxVentas = $urnas->max('ventas_count');

        return view('public.catalogo', compact('urnas', 'orden', 'maxVentas'));
    }
}
