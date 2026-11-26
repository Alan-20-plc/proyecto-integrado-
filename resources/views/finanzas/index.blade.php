@extends('layouts.app')

@section('title', 'Módulo Financiero y Convenios')

@section('content')
<div class="space-y-6">

    {{-- MENSAJES DE ESTADO --}}
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 text-xs font-bold px-4 py-3 rounded-xl flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 font-bold">&times;</button>
        </div>
    @endif

    <!-- CABECERA (TARJETA BLANCO PURO) -->
    <div class="bg-white rounded-2xl p-6 border border-[#DCE3EA] shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div class="flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-[#162E4D] text-[#DCE3EA] flex items-center justify-center text-xl shadow-sm border border-[#8FA3B8]/40">
                <i class="fa-solid fa-hand-holding-dollar"></i>
            </div>
            <div>
                <h1 class="font-serif-title text-2xl font-bold text-[#162E4D]">Control Financiero y Convenios</h1>
                <p class="text-xs text-slate-500 mt-0.5">Gestión de Cuota Mortuoria (IPS / AFP) • Copago Familiar • Comprobantes Oficiales PDF</p>
            </div>
        </div>
        
        <div class="flex items-center gap-2 flex-wrap w-full md:w-auto">
            <button onclick="document.getElementById('modal-abono').style.display='flex'" class="bg-[#162E4D] hover:bg-[#1E3E66] text-white px-4 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-2 shadow-xs">
                <i class="fa-solid fa-receipt text-[#DCE3EA]"></i>
                <span>Registrar Abono</span>
            </button>
            <form action="{{ route('finanzas.index') }}" method="GET" class="flex gap-2">
                <select name="estado" class="px-3.5 py-2.5 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:outline-none bg-white">
                    <option value="">Todos los Estados</option>
                    <option value="Con Saldo" {{ request('estado') == 'Con Saldo' ? 'selected' : '' }}>Con Saldo Pendiente</option>
                    <option value="Pagado" {{ request('estado') == 'Pagado' ? 'selected' : '' }}>Totalmente Pagado</option>
                    <option value="Todos" {{ request('estado') == 'Todos' ? 'selected' : '' }}>Histórico Completo</option>
                </select>
                <select name="semaforo" class="px-3.5 py-2.5 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:outline-none bg-white">
                    <option value="todos">Semáforo (Todos)</option>
                    <option value="atrasado" {{ request('semaforo') == 'atrasado' ? 'selected' : '' }}>🔴 Atrasados</option>
                    <option value="por_vencer" {{ request('semaforo') == 'por_vencer' ? 'selected' : '' }}>🟡 Por Vencer</option>
                    <option value="al_dia" {{ request('semaforo') == 'al_dia' ? 'selected' : '' }}>🟢 Al Día</option>
                </select>
                <button type="submit" class="bg-white hover:bg-[#F4F7FA] text-[#162E4D] border border-[#DCE3EA] px-3.5 py-2.5 rounded-xl text-xs font-bold transition">
                    <i class="fa-solid fa-filter text-[#8FA3B8] mr-1"></i> Filtrar
                </button>
                @if(request('estado') || request('semaforo'))
                    <a href="{{ route('finanzas.index') }}" class="px-3 py-2.5 rounded-xl border border-[#DCE3EA] text-xs font-bold text-slate-600 hover:bg-[#F4F7FA] transition flex items-center">
                        Limpiar
                    </a>
                @endif
            </form>
        </div>
    </div>

    <!-- CIERRE DE CAJA DIARIO Y CONFIGURACIÓN UF DINÁMICA -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- CIERRE DE CAJA DEL DÍA (ARQUEO EN TIEMPO REAL) -->
        <div class="lg:col-span-2 bg-white rounded-2xl p-5 border border-[#DCE3EA] shadow-xs">
            <div class="flex items-center justify-between pb-3 border-b border-[#DCE3EA] mb-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-[#162E4D] text-[#DCE3EA] flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-cash-register"></i>
                    </div>
                    <div>
                        <h3 class="font-serif-title text-base font-bold text-[#162E4D]">Cierre de Caja Diario (Arqueo de Hoy)</h3>
                        <p class="text-[11px] text-slate-500">{{ now()->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY') }}</p>
                    </div>
                </div>
                <span class="text-xs font-mono font-black text-emerald-800 bg-emerald-100 px-3 py-1 rounded-xl border border-emerald-300">
                    Caja Abierta
                </span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div class="bg-[#F4F7FA] p-3 rounded-xl border border-[#DCE3EA]">
                    <span class="text-[10px] font-extrabold uppercase text-slate-500 block">Efectivo en Caja</span>
                    <span class="text-base font-mono font-black text-emerald-700 block mt-1">${{ number_format($totalEfectivoHoy ?? 0, 0, ',', '.') }}</span>
                    <span class="text-[9.5px] text-slate-400">Billetes / Monedas</span>
                </div>
                <div class="bg-[#F4F7FA] p-3 rounded-xl border border-[#DCE3EA]">
                    <span class="text-[10px] font-extrabold uppercase text-slate-500 block">Digital / Tarjeta</span>
                    <span class="text-base font-mono font-black text-blue-900 block mt-1">${{ number_format($totalDigitalHoy ?? 0, 0, ',', '.') }}</span>
                    <span class="text-[9.5px] text-slate-400">Transbank / Transferencia</span>
                </div>
                <div class="bg-[#F4F7FA] p-3 rounded-xl border border-[#DCE3EA]">
                    <span class="text-[10px] font-extrabold uppercase text-slate-500 block">Previsión (AFP/IPS)</span>
                    <span class="text-base font-mono font-black text-purple-900 block mt-1">${{ number_format($totalPrevisionHoy ?? 0, 0, ',', '.') }}</span>
                    <span class="text-[9.5px] text-slate-400">Por liquidar estatal</span>
                </div>
                <div class="bg-gradient-to-br from-[#162E4D] to-[#0F2036] p-3 rounded-xl text-white shadow-xs">
                    <span class="text-[10px] font-extrabold uppercase text-[#DCE3EA] block">Total Ingresos Hoy</span>
                    <span class="text-base font-mono font-black text-white block mt-1">${{ number_format($totalCajaHoy ?? 0, 0, ',', '.') }}</span>
                    <span class="text-[9.5px] text-emerald-300">Cuadratura diaria</span>
                </div>
            </div>
        </div>

        <!-- CONFIGURADOR Y CONVERSOR DE UF DINÁMICA -->
        <div class="bg-white rounded-2xl p-5 border border-[#DCE3EA] shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-2 border-b border-[#DCE3EA] mb-3">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-calculator text-[#162E4D]"></i>
                        <h4 class="font-serif-title text-sm font-bold text-[#162E4D]">Valor UF Oficial (Chile)</h4>
                    </div>
                    <span class="text-[10px] font-bold text-slate-400">Banco Central</span>
                </div>

                <form action="{{ route('finanzas.config_uf') }}" method="POST" class="space-y-3 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-600 mb-1 text-[11px]">Valor de 1 UF en Pesos ($ CLP)</label>
                        <div class="flex gap-2">
                            <input type="number" name="valor_uf" value="{{ $valorUF ?? 38150 }}" min="20000" max="60000" step="any" required
                                   class="w-full px-3 py-1.5 rounded-xl border border-[#DCE3EA] font-mono font-bold text-xs text-[#162E4D]">
                            <button type="submit" class="bg-[#162E4D] hover:bg-[#1E3E66] text-white px-3 py-1.5 rounded-xl text-[11px] font-bold transition">
                                Actualizar
                            </button>
                        </div>
                    </div>
                </form>

                <div class="mt-3 p-3 bg-blue-50 border border-blue-200 rounded-xl text-xs space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600 font-semibold text-[11px]">Cuota Legal AFP (15 UF):</span>
                        <strong class="font-mono text-[#162E4D] text-sm">${{ number_format(($valorUF ?? 38150) * 15, 0, ',', '.') }}</strong>
                    </div>
                    <p class="text-[10px] text-slate-500">Tope máximo financiado por ley para cuota mortuoria.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- TARJETAS DE RESUMEN FINANCIERO -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-[#DCE3EA] shadow-xs border-l-4 border-l-emerald-600">
            <span class="text-[10px] font-extrabold uppercase text-slate-500 tracking-wider block">Recaudado en Caja</span>
            <span class="text-2xl font-black text-[#162E4D] mt-1 block">${{ number_format($totalRecaudado, 0, ',', '.') }}</span>
            <p class="text-[11px] text-slate-500 mt-1">Abonos verificados y recibos emitidos</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-[#DCE3EA] shadow-xs border-l-4 border-l-blue-600">
            <span class="text-[10px] font-extrabold uppercase text-slate-500 tracking-wider block">Cuotas Mortuorias (AFP/IPS)</span>
            <span class="text-2xl font-black text-blue-900 mt-1 block">${{ number_format($totalAfpIps, 0, ',', '.') }}</span>
            <p class="text-[11px] text-slate-500 mt-1">Aportes liquidados por previsión</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-[#DCE3EA] shadow-xs border-l-4 border-l-amber-500">
            <span class="text-[10px] font-extrabold uppercase text-slate-500 tracking-wider block">Trámites en Curso</span>
            <span class="text-2xl font-black text-amber-700 mt-1 block">${{ number_format($cuotasPorLiquidar, 0, ',', '.') }}</span>
            <p class="text-[11px] text-slate-500 mt-1">{{ $tramitesCuotaActivos->count() }} expedientes pendientes de cobro</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-[#DCE3EA] shadow-xs border-l-4 border-l-rose-600">
            <span class="text-[10px] font-extrabold uppercase text-slate-500 tracking-wider block">Saldos por Cobrar</span>
            <span class="text-2xl font-black text-rose-700 mt-1 block">${{ number_format($totalPendiente, 0, ',', '.') }}</span>
            <p class="text-[11px] text-slate-500 mt-1">Copagos familiares y créditos pendientes</p>
        </div>
    </div>

    <!-- MÓDULO EXCLUSIVO: SEGUIMIENTO DE CUOTA MORTUORIA Y PREVISIÓN SOCIAL (CHILE) -->
    <div class="bg-white rounded-2xl p-6 border border-[#DCE3EA] shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 pb-3 border-b border-[#DCE3EA]">
            <div>
                <h3 class="font-serif-title text-base font-bold text-[#162E4D] flex items-center gap-2">
                    <i class="fa-solid fa-building-columns text-[#162E4D]"></i> Seguimiento de Cuota Mortuoria y Seguros de Desgravamen
                </h3>
                <p class="text-xs text-slate-500">Trámites previsionales IPS (Asignación por muerte ~$1.070.000) y AFP (Cuota Mortuoria 15 UF ~$615.000) con cálculo automático de copago familiar</p>
            </div>
            @if($tramitesObservadosCount > 0)
                <span class="bg-rose-100 text-rose-800 border border-rose-300 text-[11px] font-bold px-3 py-1 rounded-xl flex items-center gap-1.5 animate-pulse">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    {{ $tramitesObservadosCount }} Trámite(s) con Alerta (>20 días u Observado)
                </span>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-[#162E4D] text-white">
                        <th class="p-3 font-bold uppercase text-[10px]">Folio</th>
                        <th class="p-3 font-bold uppercase text-[10px]">Fallecido</th>
                        <th class="p-3 font-bold uppercase text-[10px]">Previsión</th>
                        <th class="p-3 font-bold uppercase text-[10px] text-right">Cobertura Est.</th>
                        <th class="p-3 font-bold uppercase text-[10px] text-right">Copago Familiar</th>
                        <th class="p-3 font-bold uppercase text-[10px] text-center">Estado del Trámite</th>
                        <th class="p-3 font-bold uppercase text-[10px] text-center">Antigüedad</th>
                        <th class="p-3 font-bold uppercase text-[10px] text-center">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#DCE3EA]">
                    @forelse($tramitesCuotaActivos as $t)
                        @php
                            $badgeClase = match($t->estado_tramite_cuota) {
                                'Liquidada / Pagada' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                                'Ingresada en Previsión' => 'bg-blue-100 text-blue-800 border-blue-300',
                                'Observada' => 'bg-rose-100 text-rose-800 border-rose-300 font-bold',
                                default => 'bg-amber-100 text-amber-800 border-amber-300'
                            };
                        @endphp
                        <tr class="hover:bg-[#F4F7FA] transition {{ $t->alerta_cuota_retrasada ? 'bg-rose-50/40' : '' }}">
                            <td class="p-3 font-mono font-bold text-[#162E4D]">
                                <a href="{{ route('expedientes.show', $t->id) }}" class="hover:underline">
                                    {{ $t->folio }}
                                </a>
                            </td>
                            <td class="p-3 font-bold text-[#162E4D]">
                                {{ $t->difunto?->nombre_completo ?? '—' }}
                                <span class="block text-[10px] text-slate-400 font-normal">RUT: {{ $t->difunto?->rut_difunto ?? '—' }}</span>
                            </td>
                            <td class="p-3 font-semibold text-slate-700">
                                <span class="px-2 py-0.5 rounded-md bg-[#F4F7FA] border border-[#DCE3EA] text-[11px]">
                                    <i class="fa-solid fa-landmark mr-1 text-[#8FA3B8]"></i>{{ $t->institucion_prevision ?? 'IPS' }}
                                </span>
                            </td>
                            <td class="p-3 text-right font-mono font-bold text-[#162E4D]">
                                ${{ number_format($t->monto_cuota_mortuoria, 0, ',', '.') }}
                            </td>
                            <td class="p-3 text-right font-mono font-black text-rose-700">
                                ${{ number_format($t->copago_familiar, 0, ',', '.') }}
                            </td>
                            <td class="p-3 text-center">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10.5px] border {{ $badgeClase }}">
                                    @if($t->estado_tramite_cuota === 'Liquidada / Pagada')
                                        <i class="fa-solid fa-circle-check"></i>
                                    @elseif($t->estado_tramite_cuota === 'Observada')
                                        <i class="fa-solid fa-circle-exclamation"></i>
                                    @else
                                        <i class="fa-solid fa-hourglass-half"></i>
                                    @endif
                                    {{ $t->estado_tramite_cuota }}
                                </span>
                            </td>
                            <td class="p-3 text-center">
                                @if($t->fecha_ingreso_tramite)
                                    <span class="text-[11px] font-mono {{ $t->alerta_cuota_retrasada ? 'text-rose-600 font-bold' : 'text-slate-600' }}">
                                        {{ $t->dias_tramite_cuota <= 0 ? 'Hoy' : $t->dias_tramite_cuota . ' días' }}
                                    </span>
                                @else
                                    <span class="text-[10px] text-slate-500 font-medium">Hoy</span>
                                @endif
                            </td>
                            <td class="p-3 text-center">
                                <button onclick="abrirModalCuota({{ $t->id }}, '{{ $t->folio }}', '{{ $t->institucion_prevision }}', {{ $t->monto_cuota_mortuoria }}, '{{ $t->estado_tramite_cuota }}', '{{ $t->fecha_ingreso_tramite ? $t->fecha_ingreso_tramite->format('Y-m-d') : '' }}')"
                                        class="bg-[#162E4D] hover:bg-[#1E3E66] text-white px-2.5 py-1.5 rounded-lg text-[11px] font-bold transition flex items-center gap-1 mx-auto shadow-2xs">
                                    <i class="fa-solid fa-pen-to-square text-[#DCE3EA]"></i>
                                    <span>Actualizar</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-6 text-center text-slate-400 italic">No hay trámites de cuota mortuoria registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- SEMÁFORO DE COBRANZAS Y CUOTAS (TARJETAS RESUMEN INTERACTIVAS) -->
    <div class="bg-white rounded-2xl p-5 border border-[#DCE3EA] shadow-xs">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-4 pb-3 border-b border-[#DCE3EA]">
            <div>
                <h3 class="font-serif-title text-base font-bold text-[#162E4D] flex items-center gap-2">
                    <i class="fa-solid fa-traffic-light text-[#162E4D]"></i> Monitor de Cobranzas y Semáforo de Cuotas
                </h3>
                <p class="text-xs text-slate-500">Estado preventivo según fecha de vencimiento pactada con la familia</p>
            </div>
            <span class="text-[11px] text-slate-500 bg-[#F4F7FA] px-3 py-1 rounded-xl border border-[#DCE3EA]">
                Auditoría en tiempo real
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <!-- ROJO: ATRASADOS -->
            <a href="{{ route('finanzas.index', ['estado' => 'Con Saldo', 'semaforo' => 'atrasado']) }}" class="p-4 rounded-xl border border-rose-200 bg-rose-50/50 hover:bg-rose-50 transition flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center text-lg">
                        <i class="fa-solid fa-circle-exclamation"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-rose-900 block">Cuotas Atrasadas</span>
                        <span class="text-[11px] text-rose-700 font-medium">Vencimiento superado</span>
                    </div>
                </div>
                <span class="text-xl font-black text-rose-700 px-3 py-1 bg-white rounded-lg border border-rose-200">
                    {{ $conteoAtrasados }}
                </span>
            </a>

            <!-- AMARILLO: POR VENCER -->
            <a href="{{ route('finanzas.index', ['estado' => 'Con Saldo', 'semaforo' => 'por_vencer']) }}" class="p-4 rounded-xl border border-amber-200 bg-amber-50/50 hover:bg-amber-50 transition flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center text-lg">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-amber-900 block">Por Vencer (≤ 5 días)</span>
                        <span class="text-[11px] text-amber-700 font-medium">Acción preventiva</span>
                    </div>
                </div>
                <span class="text-xl font-black text-amber-800 px-3 py-1 bg-white rounded-lg border border-amber-200">
                    {{ $conteoPorVencer }}
                </span>
            </a>

            <!-- VERDE: AL DÍA -->
            <a href="{{ route('finanzas.index', ['semaforo' => 'al_dia']) }}" class="p-4 rounded-xl border border-emerald-200 bg-emerald-50/50 hover:bg-emerald-50 transition flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center text-lg">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-emerald-900 block">Cuotas al Día / Pagadas</span>
                        <span class="text-[11px] text-emerald-700 font-medium">Sin morosidad</span>
                    </div>
                </div>
                <span class="text-xl font-black text-emerald-700 px-3 py-1 bg-white rounded-lg border border-emerald-200">
                    {{ $conteoAlDia }}
                </span>
            </a>
        </div>
    </div>

    <!-- TABLA DE CUOTAS Y CALENDARIO CON RECORDATORIO DE WHATSAPP -->
    <div class="bg-white rounded-2xl border border-[#DCE3EA] shadow-xs overflow-hidden">
        <div class="p-4 bg-white border-b border-[#DCE3EA] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div>
                <h3 class="font-serif-title text-base font-bold text-[#162E4D] flex items-center gap-2">
                    <i class="fa-solid fa-calendar-days text-[#8FA3B8]"></i> Listado y Calendario de Cuotas de Servicios
                </h3>
                <p class="text-xs text-slate-500">Gestión directa de cobranza con apertura rápida de WhatsApp institucional</p>
            </div>
            <div class="text-xs text-slate-500 font-medium">
                Mostrando: <strong class="text-[#162E4D]">{{ $serviciosConSaldo->count() }}</strong> expediente(s)
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-[#162E4D] text-white border-b-2 border-[#8FA3B8]">
                        <th class="p-3.5 font-bold uppercase text-[10px]">Folio</th>
                        <th class="p-3.5 font-bold uppercase text-[10px]">Fallecido</th>
                        <th class="p-3.5 font-bold uppercase text-[10px]">Familiar Contratante</th>
                        <th class="p-3.5 font-bold uppercase text-[10px]">Vencimiento</th>
                        <th class="p-3.5 font-bold uppercase text-[10px] text-center">Semáforo</th>
                        <th class="p-3.5 font-bold uppercase text-[10px] text-right">Total Contrato</th>
                        <th class="p-3.5 font-bold uppercase text-[10px] text-right">Saldo Pendiente</th>
                        <th class="p-3.5 font-bold uppercase text-[10px] text-center">Recordatorio</th>
                        <th class="p-3.5 font-bold uppercase text-[10px] text-center">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#DCE3EA]">
                    @forelse($serviciosConSaldo as $sc)
                        @php
                            $sem = $sc->semaforo;
                        @endphp
                        <tr class="hover:bg-[#F4F7FA] transition">
                            <td class="p-3.5 font-mono font-bold text-[#162E4D]">
                                <a href="{{ route('expedientes.show', $sc->id) }}" class="hover:underline">
                                    {{ $sc->folio }}
                                </a>
                            </td>
                            <td class="p-3.5 font-bold text-[#162E4D]">
                                {{ $sc->difunto?->nombre_completo ?? '—' }}
                                <span class="block text-[10px] text-slate-400 font-normal">
                                    {{ $sc->fecha_inicio ? $sc->fecha_inicio->format('d/m/Y') : 'Fecha no def.' }}
                                </span>
                            </td>
                            <td class="p-3.5">
                                <span class="font-bold text-[#162E4D] block">{{ $sc->cliente?->nombre_completo ?? 'No asignado' }}</span>
                                <span class="text-[10px] text-slate-500 font-mono">{{ $sc->cliente?->telefono ?? 'Sin teléfono' }}</span>
                            </td>
                            <td class="p-3.5">
                                <span class="font-medium text-slate-700 block">
                                    {{ $sc->fecha_vencimiento_efectiva->format('d/m/Y') }}
                                </span>
                                <span class="text-[10px] text-slate-400">
                                    {{ $sc->fecha_vencimiento_efectiva->diffForHumans() }}
                                </span>
                            </td>
                            <td class="p-3.5 text-center">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-extrabold border {{ $sem['badge'] }}">
                                    <i class="fa-solid {{ $sem['icono'] }}"></i>
                                    {{ $sem['label'] }}
                                </span>
                            </td>
                            <td class="p-3.5 text-right font-mono font-bold text-slate-700">
                                ${{ number_format($sc->monto_total, 0, ',', '.') }}
                                @if($sc->monto_derechos_cementerio > 0)
                                    <span class="block text-[9.5px] text-blue-800 font-bold" title="Gasto por cuenta de la familia (Suplido de Cementerio)">
                                        +${{ number_format($sc->monto_derechos_cementerio, 0, ',', '.') }} {{ $sc->es_municipal ? 'Mun.' : 'Parque' }}
                                    </span>
                                @endif
                            </td>
                            <td class="p-3.5 text-right font-mono font-black {{ $sc->saldo_pendiente > 0 ? 'text-rose-700' : 'text-emerald-700' }}">
                                ${{ number_format($sc->saldo_pendiente, 0, ',', '.') }}
                            </td>
                            <td class="p-3.5 text-center">
                                @if($sc->saldo_pendiente > 0)
                                    <a href="{{ $sc->whatsapp_url }}" target="_blank"
                                       class="inline-flex items-center gap-1.5 bg-[#25D366] hover:bg-[#1EBE5D] text-white px-3 py-1.5 rounded-lg text-xs font-bold transition shadow-2xs"
                                       title="Enviar recordatorio cordial por WhatsApp con fecha de vencimiento y saldo">
                                        <i class="fa-brands fa-whatsapp text-sm"></i>
                                        <span>Recordar</span>
                                    </a>
                                @else
                                    <span class="text-xs text-emerald-700 font-bold">✓ Al día</span>
                                @endif
                            </td>
                            <td class="p-3.5 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    @if($sc->saldo_pendiente > 0)
                                        <button onclick="abrirModalAbono({{ $sc->id }}, '{{ $sc->folio }}', '{{ addslashes($sc->cliente?->nombre_completo) }}', {{ $sc->saldo_pendiente }})"
                                                class="bg-[#162E4D] hover:bg-[#1E3E66] text-white px-2.5 py-1.5 rounded-lg text-[11px] font-bold transition shadow-2xs"
                                                title="Registrar abono directo">
                                            <i class="fa-solid fa-plus text-[#DCE3EA] mr-1"></i> Abonar
                                        </button>
                                    @endif
                                    <a href="{{ route('expedientes.show', $sc->id) }}" class="bg-white hover:bg-[#F4F7FA] text-[#162E4D] border border-[#DCE3EA] px-2.5 py-1.5 rounded-lg text-[11px] font-bold transition">
                                        Ver Ficha
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="p-8 text-center text-slate-500 italic">
                                No se encontraron cuotas o expedientes que coincidan con el filtro aplicado.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- COMPROBANTES EMITIDOS RECIENTEMENTE (CON BOTÓN DE DESCARGA PDF) -->
    <div class="bg-white rounded-2xl border border-[#DCE3EA] shadow-xs overflow-hidden">
        <div class="p-4 bg-white border-b border-[#DCE3EA] flex items-center justify-between">
            <h3 class="font-serif-title text-base font-bold text-[#162E4D] flex items-center gap-2">
                <i class="fa-solid fa-file-invoice-dollar text-[#8FA3B8]"></i> Últimos Comprobantes de Ingreso Foliados
            </h3>
            <span class="text-xs text-slate-500 font-medium">Folios correlativos inmutables</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-[#F4F7FA] text-[#162E4D] border-b border-[#DCE3EA]">
                        <th class="p-3 font-bold uppercase text-[10px]">Folio Comprobante</th>
                        <th class="p-3 font-bold uppercase text-[10px]">Expediente</th>
                        <th class="p-3 font-bold uppercase text-[10px]">Fallecido</th>
                        <th class="p-3 font-bold uppercase text-[10px]">Contratante</th>
                        <th class="p-3 font-bold uppercase text-[10px]">Fecha Emisión</th>
                        <th class="p-3 font-bold uppercase text-[10px] text-right">Monto</th>
                        <th class="p-3 font-bold uppercase text-[10px] text-center">Documento</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#DCE3EA]">
                    @forelse($comprobantesRecientes as $comp)
                        <tr class="hover:bg-[#F4F7FA] transition">
                            <td class="p-3 font-mono font-bold text-rose-700">
                                {{ $comp->numero_comprobante }}
                            </td>
                            <td class="p-3 font-mono text-[#162E4D] font-bold">
                                {{ $comp->servicio?->folio }}
                            </td>
                            <td class="p-3 font-medium text-slate-800">
                                {{ $comp->servicio?->difunto?->nombre_completo ?? '—' }}
                            </td>
                            <td class="p-3 text-slate-600">
                                {{ $comp->servicio?->cliente?->nombre_completo ?? '—' }}
                            </td>
                            <td class="p-3 text-slate-500 font-mono">
                                {{ $comp->fecha_emision ? $comp->fecha_emision->format('d/m/Y H:i') : '—' }}
                            </td>
                            <td class="p-3 text-right font-mono font-bold text-[#162E4D]">
                                ${{ number_format($comp->monto, 0, ',', '.') }}
                            </td>
                            <td class="p-3 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('finanzas.comprobante', $comp->id) }}" class="bg-white hover:bg-[#F4F7FA] text-[#162E4D] border border-[#DCE3EA] px-2.5 py-1 rounded-lg text-[11px] font-bold transition">
                                        <i class="fa-solid fa-eye text-[#8FA3B8] mr-1"></i> Ver
                                    </a>
                                    <a href="{{ route('finanzas.comprobante.pdf', $comp->id) }}" target="_blank" class="bg-[#162E4D] hover:bg-[#1E3E66] text-white px-2.5 py-1 rounded-lg text-[11px] font-bold transition flex items-center gap-1">
                                        <i class="fa-solid fa-file-pdf text-[#DCE3EA]"></i> PDF
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6 text-center text-slate-500 italic">No hay comprobantes emitidos recientemente.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- MODAL PARA REGISTRAR ABONO CON FOLIO CORRELATIVO AUTOMÁTICO -->
<div id="modal-abono" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl border border-[#DCE3EA] shadow-2xl w-full max-w-lg overflow-hidden animate-fadeIn">
        <div class="bg-gradient-to-r from-[#162E4D] to-[#0F2036] text-white p-5 flex items-center justify-between border-b-2 border-[#8FA3B8]">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-lg text-[#DCE3EA]">
                    <i class="fa-solid fa-receipt"></i>
                </div>
                <div>
                    <h3 class="font-serif-title text-base font-bold text-white">Registrar Abono</h3>
                    <p class="text-[11px] text-[#DCE3EA]">Genera comprobante oficial con correlativo automático</p>
                </div>
            </div>
            <button onclick="document.getElementById('modal-abono').style.display='none'" class="text-[#DCE3EA] hover:text-white text-xl font-bold">&times;</button>
        </div>

        <form action="{{ route('finanzas.abono') }}" method="POST" class="p-6 space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-[#162E4D] mb-1.5 uppercase text-[10px] tracking-wider">Expediente de Servicio *</label>
                <select name="servicio_id" id="modal_servicio_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EA] bg-white text-xs focus:border-[#162E4D] focus:outline-none">
                    <option value="">Seleccione el expediente...</option>
                    @foreach($serviciosConSaldo as $srv)
                        <option value="{{ $srv->id }}" data-saldo="{{ $srv->saldo_pendiente }}" data-folio="{{ $srv->folio }}" data-cliente="{{ $srv->cliente?->nombre_completo }}">
                            {{ $srv->folio }} — {{ $srv->difunto?->nombre_completo }} (Saldo: ${{ number_format($srv->saldo_pendiente, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-[#162E4D] mb-1.5 uppercase text-[10px] tracking-wider">Monto a Abonar ($ CLP) *</label>
                    <input type="number" name="monto" id="modal_monto" required min="1" step="any" placeholder="Ej: 500153"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EA] text-xs font-mono font-bold focus:border-[#162E4D] focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-[#162E4D] mb-1.5 uppercase text-[10px] tracking-wider">Medio de Pago *</label>
                    <select name="medio_pago" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EA] bg-white text-xs focus:border-[#162E4D] focus:outline-none">
                        <option value="Transferencia Bancaria">Transferencia Bancaria</option>
                        <option value="Efectivo en Caja">Efectivo en Caja</option>
                        <option value="Cuota Mortuoria AFP">Cuota Mortuoria AFP</option>
                        <option value="Asignación IPS">Asignación por Muerte IPS</option>
                        <option value="Tarjeta de Débito">Tarjeta Débito (Transbank)</option>
                        <option value="Tarjeta de Crédito">Tarjeta Crédito (Transbank)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-[#162E4D] mb-1.5 uppercase text-[10px] tracking-wider">Institución de Convenio (Opcional)</label>
                    <input type="text" name="institucion" placeholder="Ej: AFP Habitat, Banco Estado, IPS Araucanía"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-[#162E4D] mb-1.5 uppercase text-[10px] tracking-wider">N° Boleta / Factura SII (Tributario)</label>
                    <input type="text" name="numero_boleta_factura_sii" placeholder="Ej: Bol. Electrónica #48291"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EA] text-xs font-mono focus:border-[#162E4D] focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block font-bold text-[#162E4D] mb-1.5 uppercase text-[10px] tracking-wider">Notas de Auditoría</label>
                <textarea name="notas" rows="2" placeholder="Observaciones de caja o comprobante de transferencia..."
                          class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:outline-none"></textarea>
            </div>

            <div class="pt-3 border-t border-[#DCE3EA] flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-abono').style.display='none'" class="px-4 py-2.5 rounded-xl border border-[#DCE3EA] text-xs font-bold text-slate-600 hover:bg-[#F4F7FA] transition">
                    Cancelar
                </button>
                <button type="submit" class="bg-[#162E4D] hover:bg-[#1E3E66] text-white px-5 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-2">
                    <i class="fa-solid fa-check text-[#DCE3EA]"></i>
                    <span>Emitir Comprobante</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL ACTUALIZAR TRÁMITE DE CUOTA MORTUORIA Y PREVISIÓN -->
<div id="modal-cuota" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl border border-[#DCE3EA] shadow-2xl w-full max-w-md overflow-hidden animate-fadeIn">
        <div class="bg-gradient-to-r from-[#162E4D] to-[#0F2036] text-white p-5 flex items-center justify-between border-b-2 border-[#8FA3B8]">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-lg text-[#DCE3EA]">
                    <i class="fa-solid fa-landmark"></i>
                </div>
                <div>
                    <h3 class="font-serif-title text-base font-bold text-white">Trámite Cuota Mortuoria</h3>
                    <p class="text-[11px] text-[#DCE3EA]">Expediente <span id="cuota_modal_folio" class="font-bold"></span></p>
                </div>
            </div>
            <button onclick="document.getElementById('modal-cuota').style.display='none'" class="text-[#DCE3EA] hover:text-white text-xl font-bold">&times;</button>
        </div>

        <form id="form_cuota" method="POST" action="" class="p-6 space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-[#162E4D] mb-1.5 uppercase text-[10px] tracking-wider">Institución Previsional *</label>
                <select name="institucion_prevision" id="cuota_institucion" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EA] bg-white text-xs focus:border-[#162E4D] focus:outline-none" onchange="autoCompletarMontoCuota(this.value)">
                    <option value="IPS">IPS (Asignación por muerte ~$1.070.000)</option>
                    <option value="AFP Habitat">AFP Habitat (15 UF ~$615.000)</option>
                    <option value="AFP Provida">AFP Provida (15 UF ~$615.000)</option>
                    <option value="AFP Cuprum">AFP Cuprum (15 UF ~$615.000)</option>
                    <option value="AFP Planvital">AFP Planvital (15 UF ~$615.000)</option>
                    <option value="AFP Capital">AFP Capital (15 UF ~$615.000)</option>
                    <option value="AFP Modelo">AFP Modelo (15 UF ~$615.000)</option>
                    <option value="AFP Uno">AFP Uno (15 UF ~$615.000)</option>
                    <option value="Capredena">Capredena (Fuerzas Armadas)</option>
                    <option value="Dipreca">Dipreca (Carabineros / PDI)</option>
                    <option value="Seguro Particular">Compañía de Seguros / Desgravamen</option>
                </select>
            </div>

            <div>
                <label class="block font-bold text-[#162E4D] mb-1.5 uppercase text-[10px] tracking-wider">Monto Cubierto por la Previsión ($ CLP) *</label>
                <input type="number" name="monto_cuota_mortuoria" id="cuota_monto" required min="0" step="any"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EA] text-xs font-mono font-bold focus:border-[#162E4D] focus:outline-none">
                <p class="text-[10px] text-slate-500 mt-1">El monto restante será calculado automáticamente como copago de la familia.</p>
            </div>

            <div>
                <label class="block font-bold text-[#162E4D] mb-1.5 uppercase text-[10px] tracking-wider">Estado del Trámite *</label>
                <select name="estado_tramite_cuota" id="cuota_estado" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EA] bg-white text-xs focus:border-[#162E4D] focus:outline-none">
                    <option value="Pendiente Documentos">Pendiente Documentos de la Familia</option>
                    <option value="Ingresada en Previsión">Ingresada en Previsión (En proceso)</option>
                    <option value="Observada">Observada (Requiere subsanación)</option>
                    <option value="Liquidada / Pagada">Liquidada / Pagada</option>
                </select>
            </div>

            <div>
                <label class="block font-bold text-[#162E4D] mb-1.5 uppercase text-[10px] tracking-wider">Fecha de Ingreso del Trámite en Previsión</label>
                <input type="date" name="fecha_ingreso_tramite" id="cuota_fecha"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:outline-none">
            </div>

            <div class="pt-3 border-t border-[#DCE3EA] flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-cuota').style.display='none'" class="px-4 py-2.5 rounded-xl border border-[#DCE3EA] text-xs font-bold text-slate-600 hover:bg-[#F4F7FA] transition">
                    Cancelar
                </button>
                <button type="submit" class="bg-[#162E4D] hover:bg-[#1E3E66] text-white px-5 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-2">
                    <i class="fa-solid fa-check text-[#DCE3EA]"></i>
                    <span>Guardar Trámite</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function abrirModalAbono(servicioId, folio, cliente, saldo) {
        const select = document.getElementById('modal_servicio_id');
        select.value = servicioId;
        const montoInput = document.getElementById('modal_monto');
        montoInput.value = saldo;
        montoInput.max = saldo;
        document.getElementById('modal-abono').style.display = 'flex';
    }

    function abrirModalCuota(servicioId, folio, institucion, monto, estado, fecha) {
        document.getElementById('form_cuota').action = '{{ url("sistema/finanzas/cuota") }}/' + servicioId;
        document.getElementById('cuota_modal_folio').textContent = folio;
        if (institucion) document.getElementById('cuota_institucion').value = institucion;
        document.getElementById('cuota_monto').value = monto || 1070000;
        if (estado) document.getElementById('cuota_estado').value = estado;
        if (fecha) document.getElementById('cuota_fecha').value = fecha;
        document.getElementById('modal-cuota').style.display = 'flex';
    }

    function autoCompletarMontoCuota(institucion) {
        const inputMonto = document.getElementById('cuota_monto');
        if (institucion === 'IPS') {
            inputMonto.value = 1070000;
        } else if (institucion.startsWith('AFP')) {
            inputMonto.value = 615000; // ~15 UF
        }
    }
</script>
@endsection
