@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- ENCABEZADO -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold tracking-wider text-[#162E4D] uppercase">
                <i class="fa-regular fa-calendar-days text-amber-600"></i> Agenda Operativa Funeraria Cristo Rey
            </div>
            <h1 class="text-2xl font-bold text-[#162E4D] font-serif-title mt-1">
                Calendario de Servicios y Prevención de Solapamientos
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Programación de cortejos por fecha y hora conectadas. Bloqueo estricto de carrozas y choferes para evitar dobles reservas.
            </p>
        </div>

        <button onclick="document.getElementById('modalNuevoServicio').classList.remove('hidden')" class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#162E4D] hover:bg-[#0D1C30] text-white text-xs font-bold rounded-xl shadow-sm transition">
            <i class="fa-solid fa-plus"></i>
            <span>Agendar Nuevo Servicio</span>
        </button>
    </div>

    <!-- ALERTA DE REGLA OPERATIVA DE DON RENATO -->
    <div class="p-4 bg-amber-50 border border-amber-200 rounded-2xl flex items-start gap-3">
        <div class="p-2 bg-amber-500 text-white rounded-xl text-sm">
            <i class="fa-solid fa-clock"></i>
        </div>
        <div class="text-xs text-amber-900">
            <span class="font-bold">Regla de Don Renato Osses (+1 Hora Operativa):</span> 
            Cada servicio agendado bloquea la carroza durante el tiempo de ceremonia más <strong>60 minutos adicionales de margen</strong> para retiro de implementos, lavado y retorno a Calle Blanco. Si una carroza ya tiene salida a las 11:00 hrs, el sistema rechazará automáticamente cualquier otro servicio solapado.
        </div>
    </div>

    <!-- CALENDARIO FULLCALENDAR INTERACTIVO (VISTA COMPACTA) -->
    <style>
        .fc .fc-toolbar { margin-bottom: 0.4rem; }
        .fc .fc-toolbar-title { font-size: 1.05rem; font-weight: 700; color: #162E4D; }
        .fc .fc-button { padding: 0.2rem 0.55rem; font-size: 0.75rem; border-radius: 0.5rem; }
        .fc .fc-col-header-cell { padding: 4px 0; font-size: 0.75rem; background-color: #F8FAFC; }
        .fc .fc-daygrid-day-frame { min-height: 52px !important; }
        .fc .fc-daygrid-day-number { padding: 2px 4px; font-size: 0.72rem; }
        .fc .fc-event { font-size: 0.68rem; padding: 1px 3px; margin: 1px 0; }
    </style>
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
        <div id="calendar" class="h-[470px]"></div>
    </div>

    <!-- LISTADO RÁPIDO DE PRÓXIMOS SERVICIOS -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <h3 class="text-base font-bold text-[#162E4D] mb-4 flex items-center gap-2">
            <i class="fa-solid fa-list-check text-slate-400"></i> Próximos Servicios Programados
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase text-[10px]">
                        <th class="p-3">Folio</th>
                        <th class="p-3">Fecha y Hora</th>
                        <th class="p-3">Difunto</th>
                        <th class="p-3">Carroza Asignada</th>
                        <th class="p-3">Chofer</th>
                        <th class="p-3">Urna</th>
                        <th class="p-3">Etapa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($servicios as $s)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-3 font-mono font-bold text-[#162E4D]">{{ $s->folio }}</td>
                            <td class="p-3 font-bold text-slate-700">
                                <i class="fa-regular fa-clock text-amber-600 mr-1"></i>
                                {{ \Carbon\Carbon::parse($s->fecha_inicio)->format('d/m/Y') }} a las {{ $s->hora_salida ?: \Carbon\Carbon::parse($s->fecha_inicio)->format('H:i') }} hrs
                            </td>
                            <td class="p-3 font-semibold text-slate-800">{{ $s->difunto ? $s->difunto->nombre_completo : '-' }}</td>
                            <td class="p-3">
                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[11px] font-bold bg-slate-100 text-slate-700">
                                    <i class="fa-solid fa-car-side text-slate-400"></i>
                                    {{ $s->vehiculo ? $s->vehiculo->nombre : 'Sin asignar' }}
                                </span>
                            </td>
                            <td class="p-3 text-slate-600">{{ $s->chofer ? $s->chofer->name : 'Sin chofer' }}</td>
                            <td class="p-3 font-mono text-slate-500">{{ $s->urna ? $s->urna->codigo_unico : '-' }}</td>
                            <td class="p-3">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $s->etapa_traslado === 'completado' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ ucfirst($s->etapa_traslado) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6 text-center text-slate-400">No hay servicios registrados en la agenda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL AGENDAR SERVICIO CON VALIDACIÓN DE SOLAPAMIENTO HORARIO -->
<div id="modalNuevoServicio" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-2xl border border-slate-200 max-h-[92vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-amber-600">Agenda Ceremonial</span>
                <h3 class="text-lg font-bold text-[#162E4D]">Nuevo Servicio Funerario (Sin Solapamientos)</h3>
            </div>
            <button onclick="document.getElementById('modalNuevoServicio').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>

        <form method="POST" action="{{ route('servicios.store') }}" class="space-y-4 mt-4">
            @csrf

            <!-- DOS COLUMNAS CONECTADAS: FECHA Y HORA -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 p-3.5 bg-slate-50 rounded-xl border border-slate-200">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        <i class="fa-regular fa-calendar"></i> Columna 1: Fecha:
                    </label>
                    <input type="date" name="fecha" value="{{ date('Y-m-d') }}" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300 font-bold bg-white">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        <i class="fa-regular fa-clock"></i> Columna 2: Hora de Salida:
                    </label>
                    <input type="time" name="hora_salida" value="11:00" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300 font-bold bg-white">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        <i class="fa-solid fa-hourglass-half"></i> Duración (Minutos):
                    </label>
                    <input type="number" name="duracion_minutos" value="120" min="30" step="30" class="w-full text-xs p-2.5 rounded-xl border border-slate-300 bg-white">
                    <span class="text-[10px] text-slate-400">+60 min margen retorno</span>
                </div>
            </div>

            <!-- DIFUNTO -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nombre Completo del Difunto:</label>
                    <input type="text" name="difunto_nombre" placeholder="Ej: Don Manuel Osses Valenzuela" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">RUT Difunto (Opcional):</label>
                    <input type="text" name="difunto_rut" placeholder="Ej: 8.456.789-K" class="w-full text-xs p-2.5 rounded-xl border border-slate-300">
                </div>
            </div>

            <!-- CARROZA Y CHOFER ASIGNADOS -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        <i class="fa-solid fa-car-side text-slate-500"></i> Carroza Asignada:
                    </label>
                    <select name="vehiculo_id" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300 bg-white">
                        <option value="">-- Seleccionar Carroza --</option>
                        @foreach($vehiculos as $v)
                            <option value="{{ $v->id }}">
                                {{ $v->nombre }} ({{ $v->patente }}) - {{ $v->estado }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        <i class="fa-solid fa-user-tie text-slate-500"></i> Chofer Responsable:
                    </label>
                    <select name="chofer_id" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300 bg-white">
                        <option value="">-- Seleccionar Chofer --</option>
                        @foreach($choferes as $ch)
                            <option value="{{ $ch->id }}">{{ $ch->name }} ({{ $ch->cargo ?? 'Chofer' }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- URNA Y SALA -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ataúd / Urna Seleccionada:</label>
                    <select name="urna_id" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300 bg-white">
                        <option value="">-- Seleccionar Urna --</option>
                        @foreach($urnas as $u)
                            <option value="{{ $u->id }}">
                                {{ $u->codigo_unico }} - {{ $u->nombre_modelo }} (${{ number_format($u->precio, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Capilla / Sala Velatoria:</label>
                    <select name="sala_id" class="w-full text-xs p-2.5 rounded-xl border border-slate-300 bg-white">
                        <option value="">-- Domicilio Particular / Otra --</option>
                        @foreach($salas as $sala)
                            <option value="{{ $sala->id }}">{{ $sala->nombre_sala }} (Capacidad: {{ $sala->capacidad }} personas)</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- DIRECCIÓN Y OBSERVACIONES -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Dirección del Velatorio / Salida:</label>
                    <input type="text" name="direccion" placeholder="Ej: Calle Blanco 1450 / Parroquia Sagrado Corazón" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Comuna:</label>
                    <input type="text" name="comuna" value="Temuco" class="w-full text-xs p-2.5 rounded-xl border border-slate-300">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Notas / Observaciones del Servicio:</label>
                <textarea name="observaciones" rows="2" placeholder="Requerimientos de la familia, protocolo de cortejo..." class="w-full text-xs p-2.5 rounded-xl border border-slate-300"></textarea>
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modalNuevoServicio').classList.add('hidden')" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Cancelar</button>
                <button type="submit" class="px-5 py-2.5 text-xs font-bold bg-[#162E4D] hover:bg-[#0D1C30] text-white rounded-xl shadow-sm transition">
                    Verificar y Agendar
                </button>
            </div>
        </form>
    </div>
</div>

<!-- FULLCALENDAR V6 CDN -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const calendarEl = document.getElementById('calendar');
        if (!calendarEl) return;

        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'es',
            height: 460,
            aspectRatio: 2,
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            buttonText: {
                today: 'Hoy',
                month: 'Mes',
                week: 'Semana',
                day: 'Día'
            },
            events: '{{ route("servicios.calendario.json") }}',
            eventClick: function(info) {
                const props = info.event.extendedProps;
                alert(
                    "Servicio: " + props.folio + "\n" +
                    "Carroza: " + props.carroza + "\n" +
                    "Chofer: " + props.chofer + "\n" +
                    "Dirección: " + props.direccion + "\n" +
                    "Estado: " + props.etapa
                );
            }
        });

        calendar.render();
    });
</script>
@endsection
