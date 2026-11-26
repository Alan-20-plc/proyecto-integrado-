@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap justify-between items-center gap-4 bg-white p-5 rounded-2xl border border-[#E2DCD2] shadow-xs">
        <div>
            <span class="text-[10px] font-black uppercase tracking-wider text-amber-700 bg-amber-100 px-2.5 py-0.5 rounded-md">
                Acceso Exclusivo Gerencia & Secretaría
            </span>
            <h1 class="text-xl font-black text-[#090E1A] mt-1">Auspicios Deportivos, Sindicatos y Convenios Comunitarios</h1>
            <p class="text-xs text-slate-500">Control de patrocinios al fútbol amateur (Temuco / Padre Las Casas), sindicatos y descuentos vigentes a socios.</p>
        </div>
        <button onclick="document.getElementById('modal-nuevo-convenio').style.display='flex'"
                class="bg-[#090E1A] hover:bg-slate-800 text-amber-300 px-4 py-2.5 rounded-xl text-xs font-bold shadow-xs transition">
            <i class="fa-solid fa-plus mr-1.5"></i> Nuevo Auspicio / Convenio
        </button>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-300 text-emerald-900 p-3.5 rounded-xl text-xs font-bold">
            <i class="fa-solid fa-circle-check text-emerald-600 mr-1.5"></i> {{ session('success') }}
        </div>
    @endif

    <!-- Tarjetas Resumen -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
        <div class="bg-white p-4 rounded-2xl border border-[#E2DCD2]">
            <span class="text-slate-500 font-bold uppercase text-[10px]">Clubes y Ligas Auspiciadas</span>
            <p class="text-2xl font-black text-[#090E1A] mt-1">{{ $convenios->where('tipo', 'Auspicio Deportivo')->count() }}</p>
            <span class="text-[11px] text-emerald-700 font-semibold">Fútbol amateur Temuco y Padre Las Casas</span>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-[#E2DCD2]">
            <span class="text-slate-500 font-bold uppercase text-[10px]">Convenios Sindicales y Vecinales</span>
            <p class="text-2xl font-black text-[#090E1A] mt-1">{{ $convenios->whereIn('tipo', ['Convenio Sindical', 'Alianza Vecinal'])->count() }}</p>
            <span class="text-[11px] text-blue-700 font-semibold">Sindicatos y juntas de vecinos activas</span>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-[#E2DCD2]">
            <span class="text-slate-500 font-bold uppercase text-[10px]">Beneficio Estándar Socios</span>
            <p class="text-2xl font-black text-amber-700 mt-1">10% Dcto.</p>
            <span class="text-[11px] text-slate-600 font-semibold">Aplicable directo en apertura de expediente</span>
        </div>
    </div>

    <!-- Tabla de Auspicios y Convenios -->
    <div class="bg-white rounded-2xl border border-[#E2DCD2] overflow-hidden shadow-xs">
        <table class="w-full text-left text-xs">
            <thead class="bg-[#090E1A] text-white text-[10px] uppercase tracking-wider">
                <tr>
                    <th class="p-3.5">Entidad / Club / Sindicato</th>
                    <th class="p-3.5">Tipo de Alianza</th>
                    <th class="p-3.5">Beneficio / Aporte</th>
                    <th class="p-3.5 text-center">Dcto. Socios</th>
                    <th class="p-3.5 text-center">Estado</th>
                    <th class="p-3.5 text-center">Acción</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($convenios as $c)
                    <tr class="hover:bg-[#FAF8F5]">
                        <td class="p-3.5">
                            <p class="font-bold text-[#090E1A]">{{ $c->nombre_entidad }}</p>
                            <p class="text-[11px] text-slate-500">{{ $c->categoria_detalle }} · Contacto: {{ $c->dirigente_contacto ?? 'Directiva' }}</p>
                        </td>
                        <td class="p-3.5">
                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold
                                {{ $c->tipo === 'Auspicio Deportivo' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : ($c->tipo === 'Convenio Sindical' ? 'bg-blue-50 text-blue-800 border border-blue-200' : 'bg-amber-50 text-amber-800 border border-amber-200') }}">
                                {{ $c->tipo }}
                            </span>
                        </td>
                        <td class="p-3.5 text-slate-700">{{ $c->beneficio_entregado }}</td>
                        <td class="p-3.5 text-center font-black text-blue-700">{{ $c->porcentaje_descuento }}%</td>
                        <td class="p-3.5 text-center">
                            @if($c->activo)
                                <span class="bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-full text-[10px] font-bold">✓ Vigente</span>
                            @else
                                <span class="bg-slate-200 text-slate-600 px-2.5 py-1 rounded-full text-[10px] font-bold">Inactivo</span>
                            @endif
                        </td>
                        <td class="p-3.5 text-center">
                            <form action="{{ route('convenios.toggle', $c->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="border border-slate-300 hover:bg-slate-100 px-3 py-1 rounded-lg text-[11px] font-bold">
                                    {{ $c->activo ? 'Pausar' : 'Activar' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Nuevo Convenio -->
<div id="modal-nuevo-convenio" style="display: none;" class="fixed inset-0 bg-slate-900/70 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 border border-[#E2DCD2] shadow-xl space-y-4 text-xs">
        <div class="flex justify-between items-center border-b pb-3">
            <h3 class="font-bold text-base text-[#090E1A]">Registrar Nuevo Auspicio o Convenio</h3>
            <button onclick="document.getElementById('modal-nuevo-convenio').style.display='none'" class="text-slate-400 hover:text-black text-base">✕</button>
        </div>
        <form action="{{ route('convenios.store') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="font-bold block mb-1">Nombre del Club, Sindicato o Junta de Vecinos</label>
                <input type="text" name="nombre_entidad" placeholder="Ej: Club Deportivo Barrio Norte" class="w-full border rounded-xl px-3 py-2" required>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="font-bold block mb-1">Tipo de Alianza</label>
                    <select name="tipo" class="w-full border rounded-xl px-3 py-2 font-semibold">
                        <option value="Auspicio Deportivo">Auspicio Deportivo (Fútbol)</option>
                        <option value="Convenio Sindical">Convenio Sindical</option>
                        <option value="Alianza Vecinal">Alianza Vecinal / Comunitaria</option>
                    </select>
                </div>
                <div>
                    <label class="font-bold block mb-1">Descuento a Socios (%)</label>
                    <input type="number" name="porcentaje_descuento" value="10" min="0" max="50" class="w-full border rounded-xl px-3 py-2 font-bold" required>
                </div>
            </div>
            <div>
                <label class="font-bold block mb-1">Categoría o Rama</label>
                <input type="text" name="categoria_detalle" placeholder="Ej: Serie Senior / Fútbol Femenino / Sindicato Educación" class="w-full border rounded-xl px-3 py-2">
            </div>
            <div>
                <label class="font-bold block mb-1">Detalle del Auspicio o Beneficio Pactado</label>
                <input type="text" name="beneficio_entregado" placeholder="Ej: Entrega de camisetas, balones y 10% descuento en planes" class="w-full border rounded-xl px-3 py-2">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="font-bold block mb-1">Dirigente / Contacto</label>
                    <input type="text" name="dirigente_contacto" class="w-full border rounded-xl px-3 py-2">
                </div>
                <div>
                    <label class="font-bold block mb-1">Vigencia Hasta</label>
                    <input type="date" name="fecha_vigencia" value="{{ now()->addYear()->toDateString() }}" class="w-full border rounded-xl px-3 py-2">
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-3 border-t">
                <button type="button" onclick="document.getElementById('modal-nuevo-convenio').style.display='none'" class="px-4 py-2 rounded-xl border font-bold text-slate-600">Cancelar</button>
                <button type="submit" class="bg-[#090E1A] text-amber-300 px-4 py-2 rounded-xl font-bold">Guardar Alianza</button>
            </div>
        </form>
    </div>
</div>
@endsection