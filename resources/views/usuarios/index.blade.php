@extends('layouts.app')

@section('title', 'Personal, Ausencias y Turnos 24/7')

@section('content')
<div class="space-y-6">

    <!-- ALERTAS DE ÉXITO O ERROR -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-300 text-emerald-900 p-4 rounded-2xl text-xs font-bold flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 text-base">&times;</button>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-rose-50 border border-rose-300 text-rose-900 p-4 rounded-2xl text-xs font-bold flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation text-rose-600 text-base"></i>
                <span>{{ session('error') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-rose-700 hover:text-rose-900 text-base">&times;</button>
        </div>
    @endif

    <!-- CABECERA -->
    <div class="bg-white rounded-2xl p-6 border border-[#DCE3EA] shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div class="flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-[#162E4D] text-[#DCE3EA] flex items-center justify-center text-xl shadow-sm border border-[#8FA3B8]/40">
                <i class="fa-solid fa-users-gear"></i>
            </div>
            <div>
                <h1 class="font-serif-title text-2xl font-bold text-[#162E4D]">
                    Dotación de Personal, Feriados y Subrogancia
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Vacaciones Legales (15 días) • Días Administrativos (6 días) • Control de Relevos 24/7
                </p>
            </div>
        </div>
        <button onclick="document.getElementById('modal-delegar').classList.remove('hidden')" class="bg-[#162E4D] hover:bg-[#1E3E66] text-white text-xs font-black px-4 py-2.5 rounded-xl shadow-xs transition flex items-center gap-2 border border-[#8FA3B8]/40">
            <i class="fa-solid fa-key text-[#DCE3EA]"></i>
            <span>Delegación Directa a Secretaría</span>
        </button>
    </div>

    <!-- REGLA INSTITUCIONAL DE DON RENATO -->
    <div class="bg-white border border-[#DCE3EA] rounded-2xl p-4.5 flex flex-col md:flex-row items-center justify-between gap-4 shadow-xs">
        <div class="flex items-center space-x-3.5">
            <div class="w-10 h-10 rounded-xl bg-[#DCE3EA] text-[#162E4D] flex items-center justify-center text-lg flex-shrink-0 border border-[#8FA3B8]/40">
                <i class="fa-solid fa-user-shield"></i>
            </div>
            <div class="text-xs">
                <span class="text-[#162E4D] font-extrabold uppercase tracking-wide">Política Operativa y Legal de Don Renato Osses:</span>
                <p class="text-slate-600 mt-0.5">
                    Cada permiso genera un <strong>Anexo de Contrato Oficial en PDF</strong> para firma. Si el chofer titular de guardia nocturna sale con permiso, el subrogante asume automáticamente la guardia 24/7 en Temuco y Padre Las Casas.
                </p>
            </div>
        </div>
        <span class="bg-emerald-100 text-emerald-800 border border-emerald-300 px-3 py-1.5 rounded-xl text-xs font-bold whitespace-nowrap">
            <i class="fa-solid fa-lock mr-1"></i> RBAC Laravel Activo
        </span>
    </div>

    <!-- TABLA DE COLABORADORES CON GESTIÓN DE VACACIONES Y ADMINISTRATIVOS -->
    <div class="bg-white rounded-2xl border border-[#DCE3EA] shadow-xs overflow-hidden">
        <div class="p-4 bg-white border-b border-[#DCE3EA] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
            <div>
                <h3 class="font-serif-title text-base font-bold text-[#162E4D] flex items-center gap-2">
                    <i class="fa-solid fa-address-card text-[#8FA3B8]"></i> Dotación y Saldos Disponibles de Ausencias
                </h3>
                <p class="text-xs text-slate-500">Vacaciones Legales (Art. 67 Código del Trabajo) y Permisos Administrativos</p>
            </div>
            <span class="bg-[#F4F7FA] text-[#162E4D] text-xs font-mono font-bold px-3 py-1 rounded-xl border border-[#DCE3EA]">
                {{ $usuariosDB->count() }} Colaboradores en Sistema
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-[#162E4D] text-white border-b-2 border-[#8FA3B8]">
                        <th class="p-3.5 font-bold uppercase text-[10px]">Colaborador</th>
                        <th class="p-3.5 font-bold uppercase text-[10px]">Rol / Cargo</th>
                        <th class="p-3.5 font-bold uppercase text-[10px] text-center">Vacaciones Disp.</th>
                        <th class="p-3.5 font-bold uppercase text-[10px] text-center">Días Admin. Disp.</th>
                        <th class="p-3.5 font-bold uppercase text-[10px] text-center">Estado Actual</th>
                        <th class="p-3.5 font-bold uppercase text-[10px]">Subrogante</th>
                        <th class="p-3.5 font-bold uppercase text-[10px] text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#DCE3EA]">
                    @foreach($usuariosDB as $userItem)
                        <tr class="hover:bg-[#F4F7FA] transition">
                            <td class="p-3.5">
                                <strong class="text-sm font-bold text-[#162E4D] block">{{ $userItem->name }}</strong>
                                <span class="text-[11px] text-slate-500 font-mono">{{ $userItem->email }}</span>
                            </td>
                            <td class="p-3.5">
                                <span class="bg-[#F4F7FA] text-[#162E4D] font-bold px-2.5 py-1 rounded-lg text-[11px] border border-[#DCE3EA] capitalize">
                                    {{ $userItem->cargo ?? $userItem->rol }}
                                </span>
                            </td>
                            <td class="p-3.5 text-center font-mono font-bold">
                                <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-900 border border-blue-200">
                                    {{ $userItem->dias_vacaciones_legales ?? 15 }} días
                                </span>
                            </td>
                            <td class="p-3.5 text-center font-mono font-bold">
                                <span class="px-2.5 py-1 rounded-lg bg-purple-50 text-purple-900 border border-purple-200">
                                    {{ $userItem->dias_administrativos ?? 6 }} días
                                </span>
                            </td>
                            <td class="p-3.5 text-center">
                                @if(method_exists($userItem, 'estaDeVacaciones') && $userItem->estaDeVacaciones())
                                    <span class="inline-flex items-center gap-1 bg-amber-100 text-amber-900 border border-amber-300 px-2.5 py-1 rounded-lg text-[10.5px] font-extrabold animate-pulse">
                                        <i class="fa-solid fa-umbrella-beach"></i> En Permiso
                                    </span>
                                    <span class="block text-[9.5px] text-slate-500 mt-0.5">
                                        Hasta {{ $userItem->fecha_fin_vacaciones?->format('d/m/Y') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 bg-emerald-100 text-emerald-800 border border-emerald-300 px-2.5 py-1 rounded-lg text-[10.5px] font-bold">
                                        <i class="fa-solid fa-check"></i> Activo / En Base
                                    </span>
                                @endif
                            </td>
                            <td class="p-3.5 text-slate-700">
                                @if($userItem->subrogante)
                                    <span class="font-bold text-[#162E4D] block">{{ $userItem->subrogante->name }}</span>
                                    <span class="text-[10px] text-slate-500 capitalize">Subrogante Oficial</span>
                                @else
                                    <span class="text-slate-400 italic text-[11px]">Sin subrogante</span>
                                @endif
                            </td>
                            <td class="p-3.5 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    @if(method_exists($userItem, 'estaDeVacaciones') && $userItem->estaDeVacaciones())
                                        <form action="{{ route('usuarios.vacaciones.finalizar', $userItem->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-2.5 py-1.5 rounded-lg text-[10.5px] transition flex items-center gap-1 shadow-xs">
                                                <i class="fa-solid fa-user-check"></i> Reincorporar
                                            </button>
                                        </form>
                                    @else
                                        <button onclick="abrirModalAusencia({{ $userItem->id }}, '{{ $userItem->name }}', {{ $userItem->dias_vacaciones_legales ?? 15 }}, {{ $userItem->dias_administrativos ?? 6 }})" class="bg-[#162E4D] hover:bg-[#1E3E66] text-white font-bold px-2.5 py-1.5 rounded-lg text-[10.5px] transition flex items-center gap-1 shadow-xs">
                                            <i class="fa-solid fa-calendar-plus text-[#DCE3EA]"></i> Solicitar Permiso
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- SECCIÓN: MATRIZ DE TURNOS SEMANALES Y GUARDIAS 24/7 -->
    <div class="bg-white rounded-2xl border border-[#DCE3EA] shadow-xs overflow-hidden">
        <div class="p-4 bg-white border-b border-[#DCE3EA] flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
            <div>
                <h3 class="font-serif-title text-base font-bold text-[#162E4D] flex items-center gap-2">
                    <i class="fa-solid fa-clock-rotate-left text-[#8FA3B8]"></i> Matriz de Turnos Semanales y Guardias 24/7
                </h3>
                <p class="text-xs text-slate-500">Asignación de rol diurno y activación explícita de permiso para bitácora nocturna móvil</p>
            </div>
            <span class="text-[11px] font-bold px-3 py-1 bg-amber-100 text-amber-900 rounded-full border border-amber-300">
                Horario Nocturno: 19:00 hrs – 08:30 hrs
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#162E4D] text-white border-b-2 border-[#8FA3B8]">
                    <tr>
                        <th class="p-3 font-bold uppercase text-[10px]">Trabajador</th>
                        <th class="p-3 font-bold uppercase text-[10px]">Rol / Cargo</th>
                        <th class="p-3 font-bold uppercase text-[10px] text-center">Estado Operativo</th>
                        <th class="p-3 font-bold uppercase text-[10px] text-center">Turno Semanal Asignado</th>
                        <th class="p-3 font-bold uppercase text-[10px] text-center">Acción y Permiso de Guardia</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#DCE3EA]">
                    @foreach($choferes ?? $usuariosDB->whereIn('rol', ['chofer', 'taller']) as $ch)
                    <tr class="hover:bg-[#F4F7FA] transition">
                        <td class="p-3 font-bold text-slate-900">
                            {{ $ch->name }}
                            <span class="block text-[10px] text-slate-400 font-mono">{{ $ch->email }}</span>
                        </td>
                        <td class="p-3 text-slate-600 font-medium">
                            <span class="capitalize">{{ $ch->cargo ?? $ch->rol }}</span>
                        </td>
                        <td class="p-3 text-center">
                            @if(method_exists($ch, 'estaDeVacaciones') && $ch->estaDeVacaciones())
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-300">
                                    <i class="fa-solid fa-plane-departure mr-1"></i> En Permiso
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                    <i class="fa-solid fa-circle-check mr-1"></i> Disponible
                                </span>
                            @endif
                        </td>
                        <td class="p-3 text-center">
                            @if(($ch->turno_semanal ?? 'diurno') == 'nocturno')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-slate-900 text-amber-300 border border-amber-400">
                                    <i class="fa-solid fa-moon"></i> Guardia Nocturna (24/7)
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-blue-100 text-blue-800 border border-blue-200">
                                    <i class="fa-solid fa-sun"></i> Turno Diurno (Base)
                                </span>
                            @endif
                        </td>
                        <td class="p-3 text-center">
                            <div class="flex items-center justify-center gap-2 flex-wrap">
                                <!-- Selector de Turno Semanal -->
                                <form action="{{ route('logistica.turno', $ch->id) }}" method="POST" class="inline-flex items-center">
                                    @csrf
                                    <select name="turno_semanal" onchange="this.form.submit()" class="px-2 py-1 rounded-lg border border-[#DCE3EA] text-xs font-semibold bg-white text-slate-700">
                                        <option value="diurno" {{ ($ch->turno_semanal ?? 'diurno') == 'diurno' ? 'selected' : '' }}>Diurno</option>
                                        <option value="nocturno" {{ ($ch->turno_semanal ?? 'diurno') == 'nocturno' ? 'selected' : '' }}>Guardia Nocturna</option>
                                    </select>
                                </form>

                                <!-- Botón de Don Renato: Solo disponible si está asignado a Guardia Nocturna -->
                                @if(($ch->turno_semanal ?? 'diurno') == 'nocturno')
                                    <form action="{{ route('usuarios.permiso_nocturno', $ch->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1.5 rounded-xl text-[10px] font-bold border transition shadow-xs flex items-center gap-1.5
                                            {{ ($ch->permiso_bitacora_nocturna ?? false) ? 'bg-emerald-600 hover:bg-emerald-700 text-white border-emerald-700' : 'bg-amber-100 hover:bg-amber-200 text-amber-900 border-amber-300' }}">
                                            <i class="fa-solid fa-moon"></i>
                                            <span>{{ ($ch->permiso_bitacora_nocturna ?? false) ? '✓ Permiso Activo' : 'Otorgar Permiso' }}</span>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-[10px] text-slate-400 italic px-2 py-1 bg-slate-50 rounded-lg border border-slate-200">
                                        Sin guardia nocturna
                                    </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL PROGRAMAR AUSENCIA (VACACIONES O DÍAS ADMINISTRATIVOS CON CÁLCULO AUTOMÁTICO) -->
<div id="modal-ausencia" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 border border-[#DCE3EA] shadow-2xl space-y-4 animate-fadeIn">
        <div class="flex justify-between items-center pb-3 border-b border-[#DCE3EA]">
            <div>
                <h3 class="font-serif-title text-base font-bold text-[#162E4D] flex items-center gap-2">
                    <i class="fa-solid fa-calendar-check text-[#8FA3B8]"></i>
                    Solicitud de Ausencia: <span id="aus_usuario_nombre" class="text-amber-700"></span>
                </h3>
                <p class="text-[11px] text-slate-500">Cálculo automático de fechas y generación de Anexo PDF para firma</p>
            </div>
            <button onclick="document.getElementById('modal-ausencia').classList.add('hidden')" class="text-slate-400 hover:text-[#162E4D] text-lg transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="form-ausencia" method="POST" action="" class="space-y-3.5 text-xs">
            @csrf
            
            <!-- Tipo de Permiso -->
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-[#162E4D] mb-1">Tipo de Ausencia *</label>
                    <select name="tipo" id="aus_tipo" onchange="actualizarSaldoMaximo()" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs font-bold bg-white text-[#162E4D]">
                        <option value="Vacaciones">Feriado Legal (Vacaciones)</option>
                        <option value="Día Administrativo">Día Administrativo</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-[#162E4D] mb-1">Días Disponibles</label>
                    <input type="text" id="aus_saldo_disponible" readonly class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs font-mono font-bold bg-[#F4F7FA] text-blue-900">
                </div>
            </div>

            <!-- Cantidad de días solicitados y Fecha de Inicio -->
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-[#162E4D] mb-1">Fecha Inicio *</label>
                    <input type="date" name="fecha_inicio" id="aus_fecha_inicio" required value="{{ now()->addDay()->format('Y-m-d') }}" onchange="calcularFechaTermino()" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs">
                </div>
                <div>
                    <label class="block font-bold text-[#162E4D] mb-1">Días Solicitados *</label>
                    <input type="number" name="dias" id="aus_dias" value="5" min="1" max="15" required oninput="calcularFechaTermino()" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs font-mono font-bold text-center">
                </div>
            </div>

            <!-- Fechas Calculadas Automáticamente por el Sistema -->
            <div class="p-3 bg-amber-50 rounded-2xl border border-amber-200 space-y-1.5">
                <div class="flex justify-between items-center text-[11px]">
                    <span class="text-amber-900 font-bold">Último día de permiso:</span>
                    <strong id="aus_fecha_fin_texto" class="text-amber-950 font-mono">-</strong>
                </div>
                <div class="flex justify-between items-center text-[11px]">
                    <span class="text-emerald-900 font-bold">Fecha de Reincorporación a Base:</span>
                    <strong id="aus_fecha_retorno_texto" class="text-emerald-900 font-mono text-xs">-</strong>
                </div>
                <div class="flex justify-between items-center text-[11px] pt-1 border-t border-amber-200">
                    <span class="text-slate-600">Saldo que le quedará al trabajador:</span>
                    <strong id="aus_saldo_restante_texto" class="text-blue-900 font-mono">-</strong>
                </div>
            </div>

            <!-- Subrogante Obligatorio -->
            <div>
                <label class="block font-bold text-[#162E4D] mb-1">Trabajador Subrogante (Obligatorio) *</label>
                <select name="subrogante_id" required class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs bg-white">
                    <option value="">Seleccione al sustituto responsable...</option>
                    @foreach($usuariosDB as $sub)
                        <option value="{{ $sub->id }}">{{ $sub->name }} ({{ ucfirst($sub->rol ?? 'Operativo') }})</option>
                    @endforeach
                </select>
                <span class="text-[10px] text-slate-500 mt-0.5 block">Asume relevo operativo y turnos nocturnos durante la ausencia.</span>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-[#DCE3EA]">
                <button type="button" onclick="document.getElementById('modal-ausencia').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-[#DCE3EA] text-xs font-bold text-slate-600 hover:bg-[#F4F7FA]">
                    Cancelar
                </button>
                <button type="submit" class="bg-[#162E4D] hover:bg-[#1E3E66] text-white font-bold px-4 py-2 rounded-xl text-xs transition shadow-xs flex items-center gap-1.5">
                    <i class="fa-solid fa-file-contract text-amber-300"></i>
                    <span>Confirmar y Descontar Días</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL DELEGACIÓN RÁPIDA -->
<div id="modal-delegar" class="hidden fixed inset-0 bg-[#0F2036]/60 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 border border-[#DCE3EA] shadow-2xl space-y-4">
        <div class="flex justify-between items-center pb-3 border-b border-[#DCE3EA]">
            <h3 class="font-serif-title text-base font-bold text-[#162E4D]">
                <i class="fa-solid fa-shield-halved text-[#8FA3B8] mr-2"></i> Delegación Temporal de Permisos de Gerencia
            </h3>
            <button onclick="document.getElementById('modal-delegar').classList.add('hidden')" class="text-slate-400 hover:text-[#162E4D] text-lg transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="{{ route('usuarios.delegar') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-[#162E4D] mb-1">Funcionario Receptor</label>
                <input type="text" readonly value="Carolina Morales (Asistente Administrativa)" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs bg-[#F4F7FA] font-bold text-[#162E4D]">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-[#162E4D] mb-1">Duración</label>
                    <select name="dias" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs bg-white">
                        <option value="7">7 Días</option>
                        <option value="15" selected>15 Días Hábiles (Feriado Legal)</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-[#162E4D] mb-1">Nivel Autorizado</label>
                    <input type="text" readonly value="Sub-Administrador Temporal" class="w-full px-3 py-2 rounded-xl border border-emerald-200 text-xs bg-emerald-50 font-bold text-emerald-800">
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-[#DCE3EA]">
                <button type="button" onclick="document.getElementById('modal-delegar').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-[#DCE3EA] text-xs font-bold text-slate-600 hover:bg-[#F4F7FA]">
                    Cancelar
                </button>
                <button type="submit" class="bg-[#162E4D] hover:bg-[#1E3E66] text-white font-bold px-4 py-2 rounded-xl text-xs transition shadow-xs">
                    Activar Delegación
                </button>
            </div>
        </form>
    </div>
</div>

<!-- JAVASCRIPT: CÁLCULO AUTOMÁTICO DE FECHAS Y DÍAS -->
<script>
    let diasVacacionesMax = 15;
    let diasAdminMax = 6;

    function abrirModalAusencia(userId, userName, vacDisp, adminDisp) {
        document.getElementById('form-ausencia').action = '{{ url("usuarios") }}/' + userId + '/ausencia';
        document.getElementById('aus_usuario_nombre').textContent = userName;
        diasVacacionesMax = vacDisp;
        diasAdminMax = adminDisp;

        actualizarSaldoMaximo();
        document.getElementById('modal-ausencia').classList.remove('hidden');
    }

    function actualizarSaldoMaximo() {
        const tipo = document.getElementById('aus_tipo').value;
        const max = tipo === 'Vacaciones' ? diasVacacionesMax : diasAdminMax;
        
        document.getElementById('aus_saldo_disponible').value = max + ' días disponibles';
        const diasInput = document.getElementById('aus_dias');
        diasInput.max = max;
        diasInput.value = Math.min(diasInput.value || 5, max);
        
        calcularFechaTermino();
    }

    function calcularFechaTermino() {
        const fechaInicioVal = document.getElementById('aus_fecha_inicio').value;
        const dias = parseInt(document.getElementById('aus_dias').value) || 1;
        const tipo = document.getElementById('aus_tipo').value;
        const max = tipo === 'Vacaciones' ? diasVacacionesMax : diasAdminMax;

        if (!fechaInicioVal) return;

        // Fecha Inicio
        const partes = fechaInicioVal.split('-');
        let fecha = new Date(partes[0], partes[1] - 1, partes[2]);

        // Fecha Término (sumando los días)
        let fechaFin = new Date(fecha);
        fechaFin.setDate(fechaFin.getDate() + (dias - 1));

        // Fecha Reincorporación (día siguiente hábil)
        let fechaRetorno = new Date(fechaFin);
        fechaRetorno.setDate(fechaRetorno.getDate() + 1);
        if (fechaRetorno.getDay() === 0) { // Si es domingo, vuelve el lunes
            fechaRetorno.setDate(fechaRetorno.getDate() + 1);
        }

        const opcionesFecha = { day: '2-digit', month: '2-digit', year: 'numeric' };
        document.getElementById('aus_fecha_fin_texto').textContent = fechaFin.toLocaleDateString('es-CL', opcionesFecha);
        document.getElementById('aus_fecha_retorno_texto').textContent = fechaRetorno.toLocaleDateString('es-CL', opcionesFecha);
        
        const restante = Math.max(0, max - dias);
        document.getElementById('aus_saldo_restante_texto').textContent = restante + ' días';
    }
</script>
@endsection