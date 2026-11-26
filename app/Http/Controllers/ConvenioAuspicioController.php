<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ConvenioAuspicioController extends Controller
{
    private function verificarAcceso()
    {
        $rol = Auth::user()->rol ?? '';
        if (! in_array($rol, ['admin', 'gerencia', 'secretaria'])) {
            abort(403, 'Acceso restringido únicamente a Don Renato Osses (Gerencia) y Secretaría.');
        }
    }

    public function index()
    {
        $this->verificarAcceso();

        $convenios = DB::table('convenios_auspicios')
            ->orderByDesc('activo')
            ->orderBy('tipo')
            ->orderBy('nombre_entidad')
            ->get();

        return view('convenios.index', compact('convenios'));
    }

    public function store(Request $request)
    {
        $this->verificarAcceso();

        $request->validate([
            'nombre_entidad' => 'required|string|max:255',
            'tipo' => 'required|in:Auspicio Deportivo,Convenio Sindical,Alianza Vecinal',
            'categoria_detalle' => 'nullable|string|max:255',
            'porcentaje_descuento' => 'required|integer|min:0|max:50',
            'beneficio_entregado' => 'nullable|string|max:255',
            'dirigente_contacto' => 'nullable|string|max:255',
            'telefono_contacto' => 'nullable|string|max:50',
            'fecha_vigencia' => 'nullable|date',
        ]);

        DB::table('convenios_auspicios')->insert([
            'nombre_entidad' => $request->nombre_entidad,
            'tipo' => $request->tipo,
            'categoria_detalle' => $request->categoria_detalle,
            'porcentaje_descuento' => $request->porcentaje_descuento,
            'beneficio_entregado' => $request->beneficio_entregado,
            'dirigente_contacto' => $request->dirigente_contacto,
            'telefono_contacto' => $request->telefono_contacto,
            'fecha_vigencia' => $request->fecha_vigencia,
            'activo' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', "Auspicio / Convenio con '{$request->nombre_entidad}' registrado correctamente.");
    }

    public function toggle($id)
    {
        $this->verificarAcceso();

        $item = DB::table('convenios_auspicios')->where('id', $id)->firstOrFail();
        DB::table('convenios_auspicios')->where('id', $id)->update([
            'activo' => ! $item->activo,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Estado del convenio/auspicio actualizado.');
    }
}
