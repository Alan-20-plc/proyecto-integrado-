@extends('layouts.app')

@section('title', 'Expedientes por RUT')

@section('content')
<div class="space-y-6">

    <!-- 1. CABECERA DE MÓDULO (TARJETA BLANCO PURO) -->
    <div class="bg-white rounded-2xl p-6 border border-[#DCE3EA] shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div class="flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-[#162E4D] text-[#DCE3EA] flex items-center justify-center text-xl shadow-sm border border-[#8FA3B8]/40">
                <i class="fa-solid fa-folder-open"></i>
            </div>
            <div>
                <h1 class="font-serif-title text-2xl font-bold text-[#162E4D]">
                    Expedientes Funerarios por RUT
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Total: {{ $servicios->total() }} servicios registrados • Trazabilidad familiar, Registro Civil y resoluciones Seremi
                </p>
            </div>
        </div>
        <a href="{{ route('expedientes.create') }}" class="bg-[#162E4D] hover:bg-[#1E3E66] text-white border border-[#8FA3B8]/40 text-xs font-black px-5 py-2.5 rounded-xl shadow-xs transition flex items-center gap-2">
            <i class="fa-solid fa-user-plus text-[#DCE3EA]"></i>
            <span>Abrir Nuevo Expediente</span>
        </a>
    </div>

    <!-- 2. FILTROS Y BÚSQUEDA RÁPIDA (TARJETA BLANCO PURO) -->
    <form method="GET" action="{{ route('expedientes.index') }}" class="bg-white rounded-2xl p-4 border border-[#DCE3EA] shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex-1 flex flex-col sm:flex-row items-center gap-3 w-full">
            <div class="relative w-full sm:flex-1">
                <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por RUT chileno, Nombre del Difunto o Folio..." class="w-full pl-9 pr-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] focus:outline-none">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-[#8FA3B8] text-xs"></i>
            </div>

            <select name="estado" class="w-full sm:w-48 px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs bg-white focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] focus:outline-none">
                <option value="">Todos los Estados</option>
                <option value="Activo" {{ request('estado') == 'Activo' ? 'selected' : '' }}>Activo</option>
                <option value="Traslado en curso" {{ request('estado') == 'Traslado en curso' ? 'selected' : '' }}>Traslado en curso</option>
                <option value="Finalizado" {{ request('estado') == 'Finalizado' ? 'selected' : '' }}>Finalizado</option>
            </select>
        </div>

        <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
            <button type="submit" class="bg-[#162E4D] hover:bg-[#1E3E66] text-white text-xs font-bold px-4 py-2 rounded-xl transition">
                <i class="fa-solid fa-filter mr-1 text-[#DCE3EA]"></i> Filtrar
            </button>
            @if(request('buscar') || request('estado'))
                <a href="{{ route('expedientes.index') }}" class="bg-[#F4F7FA] text-[#162E4D] hover:bg-[#DCE3EA] text-xs font-semibold px-3 py-2 rounded-xl border border-[#DCE3EA] transition">
                    Limpiar
                </a>
            @endif
        </div>
    </form>

    <!-- 3. TABLA DE EXPEDIENTES (TARJETA BLANCO PURO) -->
    <div class="bg-white rounded-2xl border border-[#DCE3EA] shadow-xs overflow-hidden">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-[#162E4D] text-white border-b-2 border-[#8FA3B8]">
                    <th class="p-3.5 font-bold uppercase text-[11px] tracking-wide">Folio</th>
                    <th class="p-3.5 font-bold uppercase text-[11px] tracking-wide">Fallecido (Registro Civil)</th>
                    <th class="p-3.5 font-bold uppercase text-[11px] tracking-wide">Familiar Contratante</th>
                    <th class="p-3.5 font-bold uppercase text-[11px] tracking-wide">Urna & Modelo</th>
                    <th class="p-3.5 font-bold uppercase text-[11px] tracking-wide">Destino Cementerio</th>
                    <th class="p-3.5 font-bold uppercase text-[11px] tracking-wide text-center">Estado</th>
                    <th class="p-3.5 font-bold uppercase text-[11px] tracking-wide text-right">Saldo</th>
                    <th class="p-3.5 font-bold uppercase text-[11px] tracking-wide text-center">Documentos</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#DCE3EA]">
                @forelse($servicios as $serv)
                    <tr class="hover:bg-[#F4F7FA] transition">
                        <td class="p-3.5 font-mono font-bold text-[#162E4D]">
                            {{ $serv->folio }}
                        </td>
                        <td class="p-3.5">
                            <strong class="text-sm font-bold text-[#162E4D] block">
                                {{ $serv->difunto?->nombre_completo }}
                            </strong>
                            <div class="text-[11px] text-slate-500 font-mono">
                                RUT: {{ $serv->difunto?->rut_difunto }} • {{ $serv->difunto?->escolaridad ?? 'Media Completa' }}
                            </div>
                        </td>
                        <td class="p-3.5">
                            <span class="font-bold text-[#162E4D] block">{{ $serv->cliente?->nombre_completo ?? 'Contratante por registrar' }}</span>
                            <span class="text-[11px] text-slate-500">
                                <i class="fa-solid fa-phone text-[10px] text-[#8FA3B8]"></i>
                                {{ $serv->cliente ? $serv->cliente->telefono . ' (' . ($serv->cliente->parentesco_habitual ?? 'Sin parentesco') . ')' : 'Sin contacto registrado' }}
                            </span>
                        </td>
                        <td class="p-3.5">
                            <span class="bg-[#DCE3EA] text-[#162E4D] border border-[#8FA3B8]/30 font-bold px-2 py-0.5 rounded text-[11px]">
                                {{ $serv->urna?->nombre_modelo ?? 'Pendiente de asignar' }}
                            </span>
                            <span class="text-[10px] text-slate-500 block mt-0.5 font-mono">
                                @if($serv->urna)
                                    {{ $serv->urna->largo_cm ?: 200 }}x{{ $serv->urna->ancho_cm ?: 65 }} cm
                                @else
                                    No asignada
                                @endif
                            </span>
                        </td>
                        <td class="p-3.5">
                            <span class="font-medium text-slate-800 block">{{ $serv->direccion_velatorio }}</span>
                            <span class="text-[11px] text-[#162E4D] font-bold">
                                → {{ $serv->difunto?->cementerio_destino }}
                            </span>
                        </td>
                        <td class="p-3.5 text-center">
                            @if($serv->estado === 'Traslado en curso')
                                <span class="bg-blue-100 text-blue-800 border border-blue-200 px-2 py-0.5 rounded-full text-[10px] font-extrabold whitespace-nowrap">
                                    En Cortejo
                                </span>
                            @elseif($serv->estado === 'Finalizado')
                                <span class="bg-emerald-100 text-emerald-800 border border-emerald-200 px-2 py-0.5 rounded-full text-[10px] font-extrabold whitespace-nowrap">
                                    Concluido
                                </span>
                            @else
                                <span class="bg-[#DCE3EA] text-[#162E4D] border border-[#8FA3B8]/30 px-2 py-0.5 rounded-full text-[10px] font-extrabold whitespace-nowrap">
                                    Activo
                                </span>
                            @endif
                        </td>
                        <td class="p-3.5 text-right font-mono font-bold">
                            @if($serv->saldo_pendiente > 0)
                                <span class="text-rose-700">${{ number_format($serv->saldo_pendiente, 0, ',', '.') }}</span>
                            @else
                                <span class="text-emerald-700">$0 (Saldado)</span>
                            @endif
                        </td>
                        <td class="p-3.5 text-center">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="{{ route('expedientes.show', $serv->id) }}" class="bg-[#162E4D] text-[#DCE3EA] px-2.5 py-1 rounded-lg text-[11px] font-bold hover:bg-[#1E3E66] transition" title="Ver Expediente">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route('expedientes.medidas.pdf', $serv->id) }}" target="_blank" class="bg-[#8FA3B8] text-white px-2.5 py-1 rounded-lg text-[11px] font-bold hover:bg-[#68829C] transition" title="Ficha de Medidas Fosa">
                                    <i class="fa-solid fa-ruler-combined"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="p-8 text-center text-slate-500 italic">
                            No se encontraron expedientes con los criterios seleccionados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        <div class="p-4 border-t border-[#DCE3EA]">
            {{ $servicios->links() }}
        </div>
    </div>
</div>
@endsection
