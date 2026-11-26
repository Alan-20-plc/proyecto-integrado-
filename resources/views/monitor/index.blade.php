@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- BARRA SUPERIOR DE SEGUIMIENTO EN RUTA (SIN JERGA 4K) -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-[#162E4D] text-white p-6 rounded-3xl border border-[#8FA3B8]/40 shadow-xl">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-white/10 border border-[#8FA3B8]/30 flex items-center justify-center text-[#DCE3EA] text-2xl">
                <i class="fa-solid fa-satellite-dish"></i>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="bg-emerald-500/20 text-emerald-300 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full border border-emerald-500/30 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span> SEGUIMIENTO EN TIEMPO REAL
                    </span>
                    <span class="text-xs text-[#8FA3B8]">Central Temuco · La Araucanía</span>
                </div>
                <h1 class="text-2xl lg:text-3xl font-extrabold font-serif-title mt-1 tracking-tight text-white">
                    Seguimiento en Ruta · Supervisión Operativa
                </h1>
            </div>
        </div>

        <!-- RELOJ EN VIVO Y ACCIONES RÁPIDAS -->
        <div class="flex items-center gap-4">
            <div class="bg-white/10 border border-white/15 rounded-2xl px-5 py-2.5 text-right">
                <div class="text-[10px] uppercase font-bold text-[#DCE3EA]">Hora Oficial Chile</div>
                <div class="text-xl font-mono font-bold text-amber-300" id="liveClock">--:--:--</div>
            </div>

            <button onclick="togglePantallaCompleta()" class="px-4 py-3 bg-white/10 hover:bg-white/20 rounded-2xl text-xs font-bold transition flex items-center gap-2 border border-white/15">
                <i class="fa-solid fa-expand text-[#DCE3EA]"></i>
                <span class="hidden sm:inline">Pantalla Completa</span>
            </button>
        </div>
    </div>

    <!-- METRICAS KPI OPERATIVAS -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-[#DCE3EA] shadow-xs">
            <div class="flex items-center justify-between text-slate-500 text-xs font-semibold">
                <span>Servicios de Hoy</span>
                <i class="fa-solid fa-calendar-check text-[#162E4D]"></i>
            </div>
            <div class="text-3xl font-black text-[#162E4D] mt-2">{{ $serviciosHoy->count() }}</div>
            <div class="text-[11px] text-slate-500 mt-1">Cortejos activos o programados</div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-emerald-200 shadow-xs">
            <div class="flex items-center justify-between text-emerald-700 text-xs font-semibold">
                <span>Urnas Disponibles</span>
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
            </div>
            <div class="text-3xl font-black text-emerald-600 mt-2">{{ $urnasStats['disponible'] }}</div>
            <div class="text-[11px] text-emerald-700 mt-1">Stock físico en bodega</div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-amber-200 shadow-xs">
            <div class="flex items-center justify-between text-amber-700 text-xs font-semibold">
                <span>Urnas Asignadas</span>
                <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
            </div>
            <div class="text-3xl font-black text-amber-600 mt-2">{{ $urnasStats['preordenada'] }}</div>
            <div class="text-[11px] text-amber-700 mt-1">En preparación de velatorio</div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-[#DCE3EA] shadow-xs">
            <div class="flex items-center justify-between text-slate-500 text-xs font-semibold">
                <span>Flota y Carrozas</span>
                <i class="fa-solid fa-truck-fast text-[#8FA3B8]"></i>
            </div>
            <div class="text-3xl font-black text-[#162E4D] mt-2">{{ $vehiculos->count() }}</div>
            <div class="text-[11px] text-slate-500 mt-1">Móviles habilitados en base</div>
        </div>
    </div>

    <!-- SECCIÓN: TARJETAS AMPLIAS DE SERVICIOS EN RUTA CON PROGRESO POR ETAPAS -->
    <div class="bg-white rounded-3xl border border-[#DCE3EA] shadow-xs p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h2 class="text-lg font-bold text-[#162E4D] font-serif-title flex items-center gap-2">
                    <i class="fa-solid fa-route text-[#162E4D]"></i> Cortejos y Traslados Activos (Etapa del Chofer en Terreno)
                </h2>
                <p class="text-xs text-slate-500">Visualización en vivo de la etapa reportada desde la terminal móvil del conductor</p>
            </div>
            <a href="{{ route('servicios.calendario') }}" class="text-xs font-bold text-[#162E4D] hover:underline">
                Ver Calendario General &rarr;
            </a>
        </div>

        <div class="space-y-4">
            @forelse($serviciosHoy as $ser)
                @php
                    $etapa = strtolower($ser->etapa_traslado ?? 'salida');
                    $stepNum = 1;
                    if (in_array($etapa, ['velatorio', 'en velatorio'])) $stepNum = 2;
                    elseif (in_array($etapa, ['iglesia', 'responso', 'en responso'])) $stepNum = 3;
                    elseif (in_array($etapa, ['cementerio', 'en cementerio', 'completado'])) $stepNum = 4;
                @endphp
                <div class="bg-[#F4F7FA] rounded-2xl border border-[#DCE3EA] p-5 space-y-3.5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="flex items-center gap-3">
                            <span class="font-mono font-black text-sm text-[#162E4D] bg-white px-3 py-1 rounded-xl border border-[#DCE3EA]">
                                {{ $ser->folio }}
                            </span>
                            <div>
                                <h3 class="font-bold text-slate-900 text-sm">
                                    {{ $ser->difunto ? $ser->difunto->nombre_completo : 'Difunto no asignado' }}
                                </h3>
                                <p class="text-[11px] text-slate-500">
                                    Destino: <strong>{{ $ser->difunto?->cementerio_destino ?? 'Cementerio' }}</strong>
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 text-xs">
                            <span class="text-slate-600">
                                🚐 <strong>{{ $ser->vehiculo ? $ser->vehiculo->nombre : 'Carroza' }}</strong> (Chofer: {{ $ser->chofer ? $ser->chofer->name : 'Sin asignar' }})
                            </span>
                            <a href="{{ route('expedientes.show', $ser->id) }}" class="px-3 py-1.5 bg-white hover:bg-slate-100 text-[#162E4D] font-bold rounded-lg border border-[#DCE3EA] transition">
                                Ver Expediente
                            </a>
                        </div>
                    </div>

                    <!-- BARRA DE PROGRESO DE 4 ETAPAS -->
                    <div class="bg-white p-3.5 rounded-xl border border-[#DCE3EA] space-y-2">
                        <div class="flex items-center justify-between text-[11px] font-bold text-slate-600">
                            <span class="{{ $stepNum >= 1 ? 'text-[#162E4D]' : '' }}">1. Retiro de Difunto</span>
                            <span class="{{ $stepNum >= 2 ? 'text-[#162E4D]' : '' }}">2. En Velatorio</span>
                            <span class="{{ $stepNum >= 3 ? 'text-[#162E4D]' : '' }}">3. Iglesia / Responso</span>
                            <span class="{{ $stepNum >= 4 ? 'text-emerald-700' : '' }}">4. En Cementerio</span>
                        </div>
                        <div class="w-full bg-slate-200 h-2.5 rounded-full overflow-hidden flex">
                            <div class="bg-[#162E4D] h-full transition-all" style="width: {{ min(100, $stepNum * 25) }}%;"></div>
                        </div>
                        <div class="flex justify-between items-center text-[10.5px] text-slate-500">
                            <span>Hora Salida: <strong>{{ $ser->hora_salida ?? '15:00' }} hrs</strong></span>
                            <span class="font-bold {{ $stepNum == 4 ? 'text-emerald-700' : 'text-blue-800' }}">
                                Etapa actual: {{ ucfirst($ser->etapa_traslado ?? 'En salida') }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-slate-400 bg-[#F4F7FA] rounded-2xl border border-dashed border-[#DCE3EA]">
                    <i class="fa-solid fa-car-side text-2xl text-slate-300 mb-2 block"></i>
                    No hay traslados activos en ruta en este momento. Todos los vehículos y choferes se encuentran en base.
                </div>
            @endforelse
        </div>
    </div>

    <!-- SECCIÓN: FLOTA OPERATIVA Y BITÁCORA MECÁNICA -->
    <div class="bg-white rounded-3xl border border-[#DCE3EA] shadow-xs p-6">
        <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-100">
            <div>
                <h2 class="text-lg font-bold text-[#162E4D] font-serif-title flex items-center gap-2">
                    <i class="fa-solid fa-car-side text-[#162E4D]"></i> Flota y Bitácora Mecánica en Base
                </h2>
                <p class="text-xs text-slate-500">Estado operativo reportado por los choferes y fichas técnicas de salida</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($vehiculos as $v)
                @php $semaforoV = $v->semaforo_color; @endphp
                <div class="p-4 rounded-2xl border {{ $semaforoV['border'] }} bg-[#F4F7FA] flex flex-col justify-between space-y-3">
                    <div>
                        <div class="flex items-center justify-between">
                            <h3 class="font-bold text-slate-900 text-sm">{{ $v->nombre }}</h3>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $semaforoV['bg'] }} {{ $semaforoV['text'] }}">
                                {{ $semaforoV['label'] }}
                            </span>
                        </div>
                        <div class="font-mono text-xs text-slate-500 mt-0.5">{{ $v->patente }} · {{ $v->tipo }}</div>

                        <div class="mt-3 p-2.5 bg-white rounded-xl border border-[#DCE3EA] text-xs">
                            <span class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Última Observación / Kilometraje:</span>
                            <p class="text-slate-700 italic">
                                {{ $v->notas_mantenimiento ?: 'Sin observaciones mecánicas pendientes. Unidad en óptimas condiciones.' }}
                            </p>
                            <span class="text-[10px] font-mono text-slate-500 block mt-1">KM: {{ number_format($v->kilometraje, 0, ',', '.') }} km</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-200">
                        <button onclick="abrirModalMantenimiento({{ $v->id }}, '{{ $v->nombre }}')" class="py-2 px-2.5 bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold rounded-xl border border-slate-200 transition text-center">
                            <i class="fa-solid fa-wrench mr-1"></i> Anotar Nota
                        </button>
                        <a href="{{ route('export.carroza.pdf', $v->id) }}" class="py-2 px-2.5 bg-[#162E4D] hover:bg-[#1E3E66] text-white text-xs font-bold rounded-xl transition text-center flex items-center justify-center gap-1 shadow-xs">
                            <i class="fa-solid fa-file-pdf text-[#DCE3EA]"></i> Ficha PDF
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- MODAL NOTAS DE MANTENIMIENTO DEL CHOFER -->
<div id="modalMantenimiento" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
        <h3 class="text-base font-bold text-[#162E4D]" id="mantTitulo">Nota de Mantenimiento</h3>
        <p class="text-xs text-slate-500 mt-1">Registra cualquier observación técnica antes o después del recorrido.</p>

        <form id="formMantenimiento" method="POST" action="" class="mt-4 space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Estado del Vehículo</label>
                <select name="estado" class="w-full text-xs rounded-xl border-slate-300 p-2.5 border">
                    <option value="Disponible en Base">Disponible en Base</option>
                    <option value="En Mantenimiento">En Taller / Mantenimiento</option>
                    <option value="En Traslado">En Traslado</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Observaciones / Kilometraje</label>
                <textarea name="notas_mantenimiento" rows="3" class="w-full text-xs rounded-xl border-slate-300 p-2.5 border" placeholder="Ej: Revisión de frenos realizada, cambio de aceite a los 130.000 km..." required></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalMantenimiento').classList.add('hidden')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                    Cancelar
                </button>
                <button type="submit" class="px-4 py-2 bg-[#162E4D] hover:bg-[#1E3E66] text-white text-xs font-bold rounded-xl transition">
                    Guardar Registro
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function updateClock() {
        const now = new Date();
        const str = now.toLocaleTimeString('es-CL', { hour12: false });
        const el = document.getElementById('liveClock');
        if (el) el.textContent = str;
    }
    setInterval(updateClock, 1000);
    updateClock();

    function togglePantallaCompleta() {
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen().catch(() => {});
        } else {
            if (document.exitFullscreen) document.exitFullscreen();
        }
    }

    function abrirModalMantenimiento(id, nombre) {
        document.getElementById('mantTitulo').textContent = 'Nota Técnica: ' + nombre;
        document.getElementById('formMantenimiento').action = '{{ url("sistema/vehiculos") }}/' + id + '/mantenimiento';
        document.getElementById('modalMantenimiento').classList.remove('hidden');
    }
</script>
@endsection
