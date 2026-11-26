@extends('layouts.app')

@section('title', 'Control Logístico y Flota')

@section('content')
<div class="space-y-6">

    <!-- CABECERA PRINCIPAL Y ACCIONES -->
    <div class="bg-white rounded-2xl p-6 border border-[#DCE3EA] shadow-xs flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div class="flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-[#162E4D] text-[#DCE3EA] flex items-center justify-center text-xl shadow-sm border border-[#8FA3B8]/40">
                <i class="fa-solid fa-truck-fast"></i>
            </div>
            <div>
                <h1 class="font-serif-title text-2xl font-bold text-[#162E4D]">Control Logístico y Flota Operativa</h1>
                <p class="text-xs text-slate-500">Gestión de Carrozas • Turnos Semanales 24/7 • Alertas Legales y Sanidad D.S. 357</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button onclick="document.getElementById('modal-nuevo-vehiculo').classList.remove('hidden')" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black px-4 py-2.5 rounded-xl flex items-center gap-2 shadow-xs transition">
                <i class="fa-solid fa-plus"></i> <span>Registrar Nuevo Vehículo</span>
            </button>
            <button onclick="document.getElementById('modal-perquenco').classList.remove('hidden')" class="bg-[#162E4D] hover:bg-[#1E3E66] text-white text-xs font-black px-4 py-2.5 rounded-xl flex items-center gap-2 border border-[#8FA3B8]/40 shadow-xs transition">
                <i class="fa-solid fa-handshake text-[#DCE3EA]"></i> <span>Activar Apoyo Perquenco</span>
            </button>
        </div>
    </div>

    <!-- TABLA DE ITINERARIOS CON SEMÁFORO DE BLOQUEO OPERATIVO SANITARIO -->
    <div class="bg-white rounded-2xl border border-[#DCE3EA] shadow-xs overflow-hidden">
        <div class="p-4 bg-white border-b border-[#DCE3EA] flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <div>
                <h3 class="font-serif-title text-base font-bold text-[#162E4D] flex items-center gap-2">
                    <i class="fa-solid fa-calendar-check text-[#8FA3B8]"></i> Itinerario Activo y Control Sanitario de Despacho
                </h3>
                <p class="text-xs text-slate-500">Validación obligatoria del Pase de Sepultación antes del despacho a cortejo o cementerio</p>
            </div>
            <span class="text-xs text-slate-500 bg-[#F4F7FA] px-3 py-1 rounded-xl border border-[#DCE3EA]">
                {{ $serviciosActivos->count() }} servicio(s) en curso
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#162E4D] text-white border-b-2 border-[#8FA3B8]">
                    <tr>
                        <th class="p-3.5 font-bold uppercase text-[10px]">Folio</th>
                        <th class="p-3.5 font-bold uppercase text-[10px]">Fallecido</th>
                        <th class="p-3.5 font-bold uppercase text-[10px]">Carroza / Chofer</th>
                        <th class="p-3.5 font-bold uppercase text-[10px]">Hora Salida</th>
                        <th class="p-3.5 font-bold uppercase text-[10px] text-center">Estado Sanitario</th>
                        <th class="p-3.5 font-bold uppercase text-[10px] text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#DCE3EA]">
                    @forelse($serviciosActivos as $srv)
                        <tr class="hover:bg-[#F4F7FA] transition {{ $srv->tiene_bloqueo_sanitario ? 'bg-rose-50/30' : '' }}">
                            <td class="p-3.5 font-mono font-bold text-[#162E4D]">
                                <a href="{{ route('expedientes.show', $srv->id) }}" class="hover:underline">
                                    {{ $srv->folio }}
                                </a>
                                @if($srv->es_guardia_nocturna)
                                    <span class="block text-[9px] font-bold text-amber-700">🌙 Nocturno Express</span>
                                @endif
                            </td>
                            <td class="p-3.5 font-bold text-slate-900">
                                {{ $srv->difunto?->nombre_completo }}
                                <span class="block text-[10px] text-slate-400 font-normal">Destino: {{ $srv->difunto?->cementerio_destino ?? 'Por definir' }}</span>
                            </td>
                            <td class="p-3.5 text-slate-700">
                                <span class="font-bold block">{{ $srv->vehiculo->nombre ?? 'Carroza no asignada' }}</span>
                                <span class="text-[10px] text-slate-500">Chofer: {{ $srv->chofer->name ?? 'Sin chofer asignado' }}</span>
                            </td>
                            <td class="p-3.5 font-black text-slate-900">
                                {{ $srv->hora_salida ?? '15:00 hrs' }}
                            </td>
                            <td class="p-3.5 text-center">
                                @if($srv->tiene_bloqueo_sanitario)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10.5px] font-bold bg-rose-100 text-rose-800 border border-rose-300 animate-pulse">
                                        <i class="fa-solid fa-ban text-rose-600"></i> Bloqueo Sanitario
                                    </span>
                                    <span class="block text-[9.5px] text-rose-600 mt-0.5">Falta Pase Sepultación</span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10.5px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                        <i class="fa-solid fa-circle-check text-emerald-600"></i> Despacho Autorizado
                                    </span>
                                @endif
                            </td>
                            <td class="p-3.5 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button onclick="abrirModalAsignar({{ $srv->id }}, '{{ $srv->folio }}', '{{ $srv->vehiculo_id }}', '{{ $srv->chofer_id }}', '{{ $srv->sala_id }}')"
                                            class="bg-white hover:bg-[#F4F7FA] text-[#162E4D] border border-[#DCE3EA] px-2.5 py-1.5 rounded-lg text-[11px] font-bold transition">
                                        <i class="fa-solid fa-gear text-[#8FA3B8] mr-1"></i> Asignar
                                    </button>
                                    <a href="{{ route('chofer.movil', ['servicio_id' => $srv->id]) }}" class="bg-[#162E4D] hover:bg-[#1E3E66] text-white px-2.5 py-1.5 rounded-lg text-[11px] font-bold transition flex items-center gap-1">
                                        <i class="fa-solid fa-route text-[#DCE3EA]"></i> Ruta
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-8 text-center text-slate-500 italic">No hay servicios en curso en este momento.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- DOCUMENTACIÓN LEGAL, ESTADO MECÁNICO Y CRUD DE LA FLOTA -->
    <div class="bg-white rounded-2xl border border-[#DCE3EA] shadow-xs overflow-hidden">
        <div class="p-4 bg-white border-b border-[#DCE3EA] flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
            <div>
                <h3 class="font-serif-title text-base font-bold text-[#162E4D] flex items-center gap-2">
                    <i class="fa-solid fa-id-card-clip text-[#8FA3B8]"></i> Flota Activa, Documentación Legal y Kilometraje
                </h3>
                <p class="text-xs text-slate-500">Alertas tempranas de vencimiento: Revisión Técnica, Seguro SOAP y Permiso de Circulación</p>
            </div>
            <button onclick="document.getElementById('modal-nuevo-vehiculo').classList.remove('hidden')" class="px-3 py-1.5 bg-[#162E4D] hover:bg-[#1E3E66] text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5">
                <i class="fa-solid fa-plus text-[#DCE3EA]"></i>
                <span>Nuevo Vehículo</span>
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#162E4D] text-white border-b-2 border-[#8FA3B8]">
                    <tr>
                        <th class="p-3 font-bold uppercase text-[10px]">Vehículo / Patente</th>
                        <th class="p-3 font-bold uppercase text-[10px]">Rev. Técnica</th>
                        <th class="p-3 font-bold uppercase text-[10px]">Seguro SOAP</th>
                        <th class="p-3 font-bold uppercase text-[10px]">Permiso Circ.</th>
                        <th class="p-3 font-bold uppercase text-[10px]">Kilometraje</th>
                        <th class="p-3 font-bold uppercase text-[10px] text-center">Estado Mecánico</th>
                        <th class="p-3 font-bold uppercase text-[10px] text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#DCE3EA]">
                    @foreach($vehiculos as $v)
                        @php
                            $sem = $v->semaforo_color;
                            $doc = $v->estado_documental;
                        @endphp
                        <tr class="hover:bg-[#F4F7FA] transition">
                            <td class="p-3.5 font-bold text-[#162E4D]">
                                {{ $v->nombre }}
                                <span class="block font-mono text-[10px] text-slate-500 font-normal">Patente: {{ $v->patente }} • {{ $v->marca ?? 'Mercedes-Benz' }} {{ $v->modelo ?? '' }} ({{ $v->anio ?? '2022' }})</span>
                            </td>
                            <td class="p-3.5">
                                @if($v->revision_tecnica_vence)
                                    <span class="font-medium text-slate-700 block">{{ $v->revision_tecnica_vence->format('d/m/Y') }}</span>
                                    <span class="text-[10px] {{ $v->revision_tecnica_vence->isPast() ? 'text-rose-600 font-bold' : ($v->revision_tecnica_vence->diffInDays(now()) <= 15 ? 'text-amber-600 font-bold' : 'text-slate-400') }}">
                                        {{ $v->revision_tecnica_vence->diffForHumans() }}
                                    </span>
                                @else
                                    <span class="text-slate-400 italic">No registrada</span>
                                @endif
                            </td>
                            <td class="p-3.5">
                                @if($v->seguro_soap_vence)
                                    <span class="font-medium text-slate-700 block">{{ $v->seguro_soap_vence->format('d/m/Y') }}</span>
                                    <span class="text-[10px] {{ $v->seguro_soap_vence->isPast() ? 'text-rose-600 font-bold' : ($v->seguro_soap_vence->diffInDays(now()) <= 15 ? 'text-amber-600 font-bold' : 'text-slate-400') }}">
                                        {{ $v->seguro_soap_vence->diffForHumans() }}
                                    </span>
                                @else
                                    <span class="text-slate-400 italic">No registrado</span>
                                @endif
                            </td>
                            <td class="p-3.5">
                                @if($v->permiso_circulacion_vence)
                                    <span class="font-medium text-slate-700 block">{{ $v->permiso_circulacion_vence->format('d/m/Y') }}</span>
                                    <span class="text-[10px] {{ $v->permiso_circulacion_vence->isPast() ? 'text-rose-600 font-bold' : ($v->permiso_circulacion_vence->diffInDays(now()) <= 15 ? 'text-amber-600 font-bold' : 'text-slate-400') }}">
                                        {{ $v->permiso_circulacion_vence->diffForHumans() }}
                                    </span>
                                @else
                                    <span class="text-slate-400 italic">No registrado</span>
                                @endif
                            </td>
                            <td class="p-3.5 font-mono">
                                <span class="font-bold text-[#162E4D] block">{{ number_format($v->kilometraje, 0, ',', '.') }} km</span>
                                @if($doc['requiere_aceite'])
                                    <span class="text-[10px] text-amber-700 font-bold flex items-center gap-1">
                                        <i class="fa-solid fa-oil-can"></i> Cambio Aceite Requerido
                                    </span>
                                @else
                                    <span class="text-[10px] text-slate-400">Próx: {{ number_format($v->proximo_cambio_aceite_km, 0, ',', '.') }} km</span>
                                @endif
                            </td>
                            <td class="p-3.5 text-center">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10.5px] font-bold border {{ $sem['bg'] }} {{ $sem['text'] }} {{ $sem['border'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $sem['dot'] }}"></span>
                                    {{ $v->estado }}
                                </span>
                            </td>
                            <td class="p-3.5 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    <button onclick="abrirModalDocVehiculo({{ $v->id }}, '{{ $v->patente }}', '{{ $v->revision_tecnica_vence?->format('Y-m-d') }}', '{{ $v->seguro_soap_vence?->format('Y-m-d') }}', '{{ $v->permiso_circulacion_vence?->format('Y-m-d') }}', {{ $v->kilometraje }}, {{ $v->proximo_cambio_aceite_km }})"
                                            class="bg-white hover:bg-[#F4F7FA] text-[#162E4D] border border-[#DCE3EA] px-2 py-1 rounded-lg text-[10.5px] font-bold transition" title="Documentación">
                                        <i class="fa-solid fa-file-shield text-[#8FA3B8]"></i>
                                    </button>
                                    <button onclick="abrirModalMantenimiento({{ $v->id }}, '{{ $v->nombre }}', '{{ $v->patente }}')"
                                            class="bg-[#162E4D] hover:bg-[#1E3E66] text-white px-2 py-1 rounded-lg text-[10.5px] font-bold transition" title="Taller">
                                        <i class="fa-solid fa-wrench text-[#DCE3EA]"></i>
                                    </button>
                                    <a href="{{ route('export.carroza.pdf', $v->id) }}" target="_blank"
                                       class="bg-[#F4F7FA] hover:bg-[#DCE3EA] text-[#162E4D] border border-[#DCE3EA] px-2 py-1 rounded-lg text-[10.5px] font-bold transition" title="Ficha Técnica PDF">
                                        <i class="fa-solid fa-file-pdf text-rose-600"></i>
                                    </a>
                                    <form action="{{ route('vehiculos.destroy', $v->id) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas dar de baja este vehículo de la flota activa?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 px-2 py-1 rounded-lg text-[10.5px] font-bold transition" title="Dar de baja">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- SECCIÓN: VEHÍCULOS HISTÓRICOS DADOS DE BAJA (SOFT DELETES) -->
    @if(isset($vehiculosDadosDeBaja) && $vehiculosDadosDeBaja->count() > 0)
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center">
            <div>
                <h3 class="font-serif-title text-sm font-bold text-slate-700 flex items-center gap-2">
                    <i class="fa-solid fa-box-archive text-slate-400"></i> Registro de Vehículos Históricos / Dados de Baja
                </h3>
                <p class="text-[11px] text-slate-500">Historial preservado para auditoría legal. Puedes restaurar cualquier unidad si vuelve al servicio.</p>
            </div>
            <span class="text-xs bg-slate-200 text-slate-700 font-bold px-2.5 py-0.5 rounded-full">
                {{ $vehiculosDadosDeBaja->count() }} unidad(es)
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-200 text-slate-700">
                    <tr>
                        <th class="p-2.5 font-bold">Vehículo / Patente</th>
                        <th class="p-2.5 font-bold">Fecha de Baja</th>
                        <th class="p-2.5 font-bold">Kilometraje Final</th>
                        <th class="p-2.5 font-bold text-center">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($vehiculosDadosDeBaja as $vb)
                    <tr class="hover:bg-slate-50">
                        <td class="p-2.5 text-slate-700 font-semibold">
                            {{ $vb->nombre }} ({{ $vb->patente }})
                        </td>
                        <td class="p-2.5 text-slate-500">
                            {{ $vb->deleted_at ? $vb->deleted_at->format('d/m/Y H:i') : 'Archivado' }}
                        </td>
                        <td class="p-2.5 font-mono text-slate-600">
                            {{ number_format($vb->kilometraje, 0, ',', '.') }} km
                        </td>
                        <td class="p-2.5 text-center">
                            <form action="{{ route('vehiculos.restaurar', $vb->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-2.5 py-1 bg-emerald-100 hover:bg-emerald-200 text-emerald-800 font-bold rounded-lg text-[10px] transition">
                                    <i class="fa-solid fa-trash-arrow-up mr-1"></i> Restaurar a Flota Activa
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

</div>

<!-- MODAL: REGISTRAR NUEVO VEHÍCULO -->
<div id="modal-nuevo-vehiculo" class="fixed inset-0 bg-black/60 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl border border-[#DCE3EA] shadow-2xl w-full max-w-lg overflow-hidden animate-fadeIn">
        <div class="bg-gradient-to-r from-[#162E4D] to-[#0F2036] text-white p-5 flex items-center justify-between border-b-2 border-[#8FA3B8]">
            <h3 class="font-serif-title text-base font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-van-shuttle text-[#DCE3EA]"></i>
                Registrar Nuevo Vehículo en Flota
            </h3>
            <button onclick="document.getElementById('modal-nuevo-vehiculo').classList.add('hidden')" class="text-[#DCE3EA] hover:text-white text-xl font-bold">&times;</button>
        </div>
        <form action="{{ route('vehiculos.store') }}" method="POST" class="p-6 space-y-3.5 text-xs">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-[#162E4D] mb-1">Nombre / Identificador *</label>
                    <input type="text" name="nombre" required placeholder="Ej: Carroza Presidencial Mercedes" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs">
                </div>
                <div>
                    <label class="block font-bold text-[#162E4D] mb-1">Patente Chilena *</label>
                    <input type="text" name="patente" required placeholder="Ej: CR-03-24 o ABCD-12" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] uppercase font-mono font-bold text-xs">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block font-bold text-[#162E4D] mb-1">Marca</label>
                    <input type="text" name="marca" placeholder="Ej: Mercedes-Benz" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs">
                </div>
                <div>
                    <label class="block font-bold text-[#162E4D] mb-1">Modelo</label>
                    <input type="text" name="modelo" placeholder="Ej: E-Class Vito" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs">
                </div>
                <div>
                    <label class="block font-bold text-[#162E4D] mb-1">Año</label>
                    <input type="number" name="anio" value="{{ date('Y') }}" min="1990" max="{{ date('Y') + 1 }}" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-[#162E4D] mb-1">Tipo de Vehículo</label>
                    <select name="tipo_vehiculo" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] bg-white text-xs">
                        <option value="Carroza de Lujo">Carroza de Lujo</option>
                        <option value="Carroza Tradicional">Carroza Tradicional</option>
                        <option value="Furgón de Retiro">Furgón de Retiro / Traslado</option>
                        <option value="Vehículo de Apoyo y Flores">Vehículo de Apoyo / Flores</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-[#162E4D] mb-1">Kilometraje Inicial *</label>
                    <input type="number" name="kilometraje" required min="0" value="0" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs font-mono font-bold">
                </div>
            </div>

            <div class="pt-2 border-t border-slate-100">
                <p class="font-bold text-[#162E4D] mb-2 uppercase text-[10px] tracking-wide">Vigencia de Documentación Legal</p>
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="block text-[11px] text-slate-500 mb-1">Rev. Técnica</label>
                        <input type="date" name="revision_tecnica_vence" class="w-full px-2 py-1.5 rounded-lg border border-[#DCE3EA] text-[11px]">
                    </div>
                    <div>
                        <label class="block text-[11px] text-slate-500 mb-1">Seguro SOAP</label>
                        <input type="date" name="seguro_soap_vence" class="w-full px-2 py-1.5 rounded-lg border border-[#DCE3EA] text-[11px]">
                    </div>
                    <div>
                        <label class="block text-[11px] text-slate-500 mb-1">Permiso Circ.</label>
                        <input type="date" name="permiso_circulacion_vence" class="w-full px-2 py-1.5 rounded-lg border border-[#DCE3EA] text-[11px]">
                    </div>
                </div>
            </div>

            <div class="pt-3 border-t border-[#DCE3EA] flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-nuevo-vehiculo').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-[#DCE3EA] text-xs font-bold text-slate-600">Cancelar</button>
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-xl text-xs font-bold shadow">Guardar Vehículo</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: ACTIVAR CONVENIO APOYO PERQUENCO -->
<div id="modal-perquenco" class="fixed inset-0 bg-black/60 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl border border-[#DCE3EA] shadow-2xl w-full max-w-md overflow-hidden animate-fadeIn">
        <div class="bg-[#162E4D] text-white p-5 flex items-center justify-between border-b-2 border-[#8FA3B8]">
            <h3 class="font-serif-title text-base font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-handshake text-[#DCE3EA]"></i>
                Activar Carroza de Apoyo Perquenco
            </h3>
            <button onclick="document.getElementById('modal-perquenco').classList.add('hidden')" class="text-[#DCE3EA] hover:text-white text-xl font-bold">&times;</button>
        </div>
        <form action="{{ route('logistica.perquenco') }}" method="POST" class="p-6 space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-[#162E4D] mb-1">Servicio Funerario a Cubrir (Opcional)</label>
                <select name="servicio_id" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs bg-white">
                    <option value="">Servicio general / Sin asociar a folio específico</option>
                    @foreach($serviciosActivos as $srv)
                        <option value="{{ $srv->id }}">{{ $srv->folio }} – {{ $srv->difunto?->nombre_completo }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-bold text-[#162E4D] mb-1">Costo Acordado Convenio Perquenco ($ CLP) *</label>
                <input type="number" name="costo_apoyo" value="80000" min="0" step="any" required class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] font-mono font-bold text-xs text-slate-800">
                <span class="text-[11px] text-slate-400 mt-0.5 block">Tarifa estándar de apoyo en convenio: $80.000 CLP</span>
            </div>

            <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-[11px] text-amber-900 leading-relaxed">
                <i class="fa-solid fa-triangle-exclamation mr-1"></i>
                Se registrará en la bitácora histórica y se sumará al costo operativo del expediente funerario para cuadratura de márgenes.
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-perquenco').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-[#DCE3EA] text-xs font-bold text-slate-600">Cancelar</button>
                <button type="submit" class="bg-[#162E4D] text-white px-5 py-2 rounded-xl text-xs font-bold">Confirmar Despacho de Apoyo</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL ASIGNAR RECURSOS A SERVICIO -->
<div id="modal-asignar" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl border border-[#DCE3EA] shadow-2xl w-full max-w-md overflow-hidden animate-fadeIn">
        <div class="bg-gradient-to-r from-[#162E4D] to-[#0F2036] text-white p-5 flex items-center justify-between border-b-2 border-[#8FA3B8]">
            <h3 class="font-serif-title text-base font-bold text-white">Asignar Recursos a <span id="asignar_folio"></span></h3>
            <button onclick="document.getElementById('modal-asignar').classList.add('hidden')" class="text-[#DCE3EA] hover:text-white text-xl font-bold">&times;</button>
        </div>
        <form id="form_asignar" method="POST" action="" class="p-6 space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-[#162E4D] mb-1.5 uppercase text-[10px]">Carroza / Vehículo</label>
                <select name="vehiculo_id" id="asignar_vehiculo" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] bg-white text-xs">
                    <option value="">Sin carroza</option>
                    @foreach($vehiculos as $v)
                        <option value="{{ $v->id }}">{{ $v->nombre }} ({{ $v->patente }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-bold text-[#162E4D] mb-1.5 uppercase text-[10px]">Chofer Responsable</label>
                <select name="chofer_id" id="asignar_chofer" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] bg-white text-xs">
                    <option value="">Sin chofer asignado</option>
                    @foreach($choferes as $ch)
                        <option value="{{ $ch->id }}">{{ $ch->name }} ({{ $ch->estado_disponibilidad }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-bold text-[#162E4D] mb-1.5 uppercase text-[10px]">Sala Velatoria</label>
                <select name="sala_id" id="asignar_sala" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] bg-white text-xs">
                    <option value="">Sin sala velatoria</option>
                    @foreach($salas as $sl)
                        <option value="{{ $sl->id }}">{{ $sl->nombre_sala }}</option>
                    @endforeach
                </select>
            </div>
            <div class="pt-3 border-t border-[#DCE3EA] flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-asignar').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-[#DCE3EA] text-xs font-bold text-slate-600">Cancelar</button>
                <button type="submit" class="bg-[#162E4D] text-white px-5 py-2 rounded-xl text-xs font-bold">Guardar Asignación</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL ACTUALIZAR DOCUMENTOS VEHÍCULO -->
<div id="modal-doc-vehiculo" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl border border-[#DCE3EA] shadow-2xl w-full max-w-md overflow-hidden animate-fadeIn">
        <div class="bg-gradient-to-r from-[#162E4D] to-[#0F2036] text-white p-5 flex items-center justify-between border-b-2 border-[#8FA3B8]">
            <h3 class="font-serif-title text-base font-bold text-white">Documentación Carroza <span id="doc_patente"></span></h3>
            <button onclick="document.getElementById('modal-doc-vehiculo').classList.add('hidden')" class="text-[#DCE3EA] hover:text-white text-xl font-bold">&times;</button>
        </div>
        <form id="form_doc_vehiculo" method="POST" action="" class="p-6 space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-[#162E4D] mb-1 uppercase text-[10px]">Vencimiento Revisión Técnica</label>
                <input type="date" name="revision_tecnica_vence" id="doc_rt" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs">
            </div>
            <div>
                <label class="block font-bold text-[#162E4D] mb-1 uppercase text-[10px]">Vencimiento Seguro SOAP</label>
                <input type="date" name="seguro_soap_vence" id="doc_soap" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs">
            </div>
            <div>
                <label class="block font-bold text-[#162E4D] mb-1 uppercase text-[10px]">Vencimiento Permiso de Circulación</label>
                <input type="date" name="permiso_circulacion_vence" id="doc_permiso" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-[#162E4D] mb-1 uppercase text-[10px]">Kilometraje Actual</label>
                    <input type="number" name="kilometraje" id="doc_km" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs font-mono font-bold">
                </div>
                <div>
                    <label class="block font-bold text-[#162E4D] mb-1 uppercase text-[10px]">Próx. Cambio Aceite (Km)</label>
                    <input type="number" name="proximo_cambio_aceite_km" id="doc_aceite" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs font-mono font-bold">
                </div>
            </div>
            <div class="pt-3 border-t border-[#DCE3EA] flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-doc-vehiculo').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-[#DCE3EA] text-xs font-bold text-slate-600">Cancelar</button>
                <button type="submit" class="bg-[#162E4D] text-white px-5 py-2 rounded-xl text-xs font-bold">Guardar Vigencias</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL REGISTRAR MANTENIMIENTO TALLER -->
<div id="modal-mantenimiento" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl border border-[#DCE3EA] shadow-2xl w-full max-w-md overflow-hidden animate-fadeIn">
        <div class="bg-gradient-to-r from-[#162E4D] to-[#0F2036] text-white p-5 flex items-center justify-between border-b-2 border-[#8FA3B8]">
            <h3 class="font-serif-title text-base font-bold text-white">Registrar Taller: <span id="taller_nombre"></span></h3>
            <button onclick="document.getElementById('modal-mantenimiento').classList.add('hidden')" class="text-[#DCE3EA] hover:text-white text-xl font-bold">&times;</button>
        </div>
        <form id="form_mantenimiento" method="POST" action="" class="p-6 space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-[#162E4D] mb-1 uppercase text-[10px]">Estado Operativo del Vehículo</label>
                <select name="estado" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] bg-white text-xs">
                    <option value="Disponible en Base">Disponible en Base</option>
                    <option value="En Mantenimiento">En Taller / Mantenimiento</option>
                    <option value="En Traslado">En Traslado</option>
                </select>
            </div>
            <div>
                <label class="block font-bold text-[#162E4D] mb-1 uppercase text-[10px]">Detalle del Trabajo Realizado / Observaciones *</label>
                <textarea name="notas_mantenimiento" rows="3" required placeholder="Ej: Cambio de pastillas de frenos y afinamiento en taller Bosch..." class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs"></textarea>
            </div>
            <div class="pt-3 border-t border-[#DCE3EA] flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-mantenimiento').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-[#DCE3EA] text-xs font-bold text-slate-600">Cancelar</button>
                <button type="submit" class="bg-[#162E4D] text-white px-5 py-2 rounded-xl text-xs font-bold">Registrar Entrada</button>
            </div>
        </form>
    </div>
</div>

<script>
    function abrirModalAsignar(id, folio, vehiculoId, choferId, salaId) {
        document.getElementById('form_asignar').action = '{{ url("sistema/logistica") }}/' + id + '/asignar';
        document.getElementById('asignar_folio').textContent = folio;
        document.getElementById('asignar_vehiculo').value = vehiculoId || '';
        document.getElementById('asignar_chofer').value = choferId || '';
        document.getElementById('asignar_sala').value = salaId || '';
        document.getElementById('modal-asignar').classList.remove('hidden');
    }

    function abrirModalDocVehiculo(id, patente, rt, soap, permiso, km, aceite) {
        document.getElementById('form_doc_vehiculo').action = '{{ url("sistema/vehiculos") }}/' + id + '/documentos';
        document.getElementById('doc_patente').textContent = patente;
        document.getElementById('doc_rt').value = rt || '';
        document.getElementById('doc_soap').value = soap || '';
        document.getElementById('doc_permiso').value = permiso || '';
        document.getElementById('doc_km').value = km || 120000;
        document.getElementById('doc_aceite').value = aceite || 125000;
        document.getElementById('modal-doc-vehiculo').classList.remove('hidden');
    }

    function abrirModalMantenimiento(id, nombre, patente) {
        document.getElementById('form_mantenimiento').action = '{{ url("sistema/vehiculos") }}/' + id + '/mantenimiento';
        document.getElementById('taller_nombre').textContent = nombre + ' (' + patente + ')';
        document.getElementById('modal-mantenimiento').classList.remove('hidden');
    }
</script>
@endsection
