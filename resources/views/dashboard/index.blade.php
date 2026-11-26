@extends('layouts.app')

@section('title', 'Dashboard Gerencial')

@section('content')
@php
    $u = Auth::user();
    $esGerencia = $u && method_exists($u, 'esGerencia') && $u->esGerencia();
    $rolActual = $u->rol ?? 'gerencia';

    // Saludo según la hora
    $hora = now()->hour;
    $saludo = $hora < 12 ? 'Buenos días' : ($hora < 20 ? 'Buenas tardes' : 'Buenas noches');
    $clp = fn($n) => '$' . number_format($n, 0, ',', '.');
@endphp

<div class="space-y-6 text-[#162E4D] text-[15px] leading-relaxed">

    <!-- ========================================================================= -->
    <!-- ALERTA DE GUARDIA NOCTURNA 24/7 (RETIROS POR FORMALIZAR)                  -->
    <!-- ========================================================================= -->
    @if(isset($retirosNocturnosPendientes) && $retirosNocturnosPendientes->count() > 0)
        <div class="bg-gradient-to-r from-slate-900 via-[#162E4D] to-[#0A1626] text-white rounded-2xl p-5 border-2 border-amber-400 shadow-lg space-y-3">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-3 pb-3 border-b border-white/10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-400 text-slate-950 flex items-center justify-center text-lg font-bold shrink-0 shadow-sm">
                        <i class="fa-solid fa-moon"></i>
                    </div>
                    <div>
                        <span class="text-amber-400 font-extrabold uppercase text-[11px] tracking-wider block">
                            Bitácora de Guardia Nocturna 24/7 · {{ $retirosNocturnosPendientes->count() }} Retiro(s) por Formalizar
                        </span>
                        <h3 class="text-sm font-bold text-white mt-0.5">
                            Servicios de madrugada registrados por choferes de turno (Revisión Matutina 08:30 hrs)
                        </h3>
                    </div>
                </div>
                <a href="{{ route('expedientes.index') }}" class="px-4 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 text-xs font-black transition flex items-center gap-1.5 shadow shrink-0">
                    <i class="fa-solid fa-file-signature text-xs"></i>
                    <span>Ver Expedientes</span>
                </a>
            </div>

            <div class="space-y-2">
                @foreach($retirosNocturnosPendientes as $rn)
                    <div class="bg-white/10 rounded-xl p-3 border border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                        <div class="space-y-0.5">
                            <div class="flex items-center gap-2">
                                <span class="font-mono text-amber-300 font-extrabold">{{ $rn->folio }}</span>
                                <span class="text-white font-extrabold">{{ $rn->difunto->nombre_completo ?? 'Fallecido' }}</span>
                            </div>
                            <div class="text-[11px] text-slate-300 flex flex-wrap gap-x-3">
                                <span><i class="fa-solid fa-location-dot text-amber-300 mr-1"></i>{{ $rn->direccion_velatorio }}</span>
                                <span><i class="fa-solid fa-phone text-emerald-300 mr-1"></i>{{ $rn->cliente->telefono ?? 'S/T' }} ({{ $rn->cliente->nombre_completo ?? 'Contacto' }})</span>
                                <span><i class="fa-solid fa-user text-sky-300 mr-1"></i>Chofer: {{ $rn->chofer->name ?? 'Turno Noche' }}</span>
                            </div>
                        </div>
                        <a href="{{ route('expedientes.show', $rn->id) }}" class="px-3 py-1.5 rounded-lg bg-white/20 hover:bg-white text-white hover:text-[#162E4D] font-bold text-[11px] transition shrink-0 flex items-center gap-1 self-start sm:self-center">
                            <i class="fa-solid fa-pen-to-square"></i>
                            <span>Formalizar Contrato</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- ========================================================================= -->
    <!-- 1. ENCABEZADO DE BIENVENIDA INSTITUCIONAL (FONDO BLANCO PURO)            -->
    <!-- ========================================================================= -->
    <section class="relative overflow-hidden rounded-2xl border border-[#DCE3EA] bg-white p-6 lg:p-7 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 shadow-xs">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#162E4D]">
                <i class="fa-regular fa-calendar-check text-[#8FA3B8]"></i>
                <span>{{ now()->translatedFormat('l, d \d\e F \d\e Y') }}</span>
                <span class="text-slate-300">·</span>
                <span class="text-slate-600 font-semibold">Casa Central: Calle Blanco Encalada #840, Temuco</span>
            </div>
            <h1 class="font-serif-title text-2xl lg:text-3xl font-bold text-[#162E4D] mt-1">
                {{ $saludo }}, {{ $u->name ?? 'Don Renato Osses' }}
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Panel de Control Gerencial · <span class="font-bold text-[#162E4D] uppercase">{{ $rolActual }}</span>
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('dashboard.exportar') }}" 
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition shadow-xs">
                <i class="fa-solid fa-file-excel text-sm text-emerald-200"></i>
                <span>Exportar a Excel (.CSV)</span>
            </a>
            @if($esGerencia || in_array($rolActual, ['secretaria', 'administrativo']))
                <a href="{{ route('expedientes.create') }}" 
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#162E4D] hover:bg-[#1E3E66] text-white text-xs font-bold transition shadow-xs">
                    <i class="fa-solid fa-plus text-[#DCE3EA]"></i>
                    <span>Nuevo Expediente</span>
                </a>
            @endif
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 2. TARJETAS KPI (FINANZAS EXCLUSIVO GERENCIA)                              -->
    <!-- ========================================================================= -->
    <div class="grid grid-cols-1 sm:grid-cols-2 {{ $esGerencia ? 'lg:grid-cols-4' : 'lg:grid-cols-2' }} gap-4">
        
        @if($esGerencia)
        <!-- KPI 1: INGRESOS DEL MES (SOLO GERENCIA) -->
        <div class="bg-white rounded-2xl border border-[#DCE3EA] p-5 shadow-xs flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Ingresos del Mes</span>
                <div class="text-2xl font-black text-[#162E4D] mt-1">
                    {{ $clp($ingresosMes) }}
                </div>
                <p class="text-xs font-bold text-emerald-700 mt-0.5 flex items-center gap-1">
                    <i class="fa-solid fa-arrow-trend-up text-[10px]"></i> ▲ 12% más que octubre
                </p>
            </div>
            <div class="mt-3 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                <span>Cobros convenios y copagos</span>
                <span class="font-bold text-emerald-700">Al día</span>
            </div>
        </div>
        @endif

        <!-- KPI 2: SERVICIOS MES -->
        <div class="bg-white rounded-2xl border border-[#DCE3EA] p-5 shadow-xs flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Servicios Realizados</span>
                <div class="text-2xl font-black text-[#162E4D] mt-1 flex items-baseline gap-2">
                    <span>{{ $serviciosMes }}</span>
                    <span class="text-xs font-normal text-slate-500">en curso y cerrados</span>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-2">
                <span class="bg-[#DCE3EA] text-[#162E4D] border border-[#8FA3B8]/30 text-[11px] font-bold px-2 py-0.5 rounded-md">
                    6 activos
                </span>
                <span class="bg-slate-100 text-slate-700 border border-slate-200 text-[11px] font-bold px-2 py-0.5 rounded-md">
                    15 concluidos
                </span>
            </div>
        </div>

        @if($esGerencia)
        <!-- KPI 3: POR COBRAR (SOLO GERENCIA) -->
        <div class="bg-white rounded-2xl border border-[#DCE3EA] p-5 shadow-xs flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Por Cobrar (Saldos)</span>
                <div class="text-2xl font-black text-[#162E4D] mt-1">
                    {{ $clp($saldosPorCobrar) }}
                </div>
                <p class="text-xs text-slate-500 mt-0.5">7 familias con cuotas en trámite</p>
            </div>
            <div class="mt-3">
                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden border border-slate-200">
                    <div class="bg-[#162E4D] h-2 rounded-full" style="width: 62%;"></div>
                </div>
                <p class="text-[10px] text-slate-500 mt-1 flex justify-between">
                    <span>62% del monto ya recuperado</span>
                    <span class="font-bold text-slate-700">Meta: 85%</span>
                </p>
            </div>
        </div>
        @endif

        <!-- KPI 4: ARCHIVO PERPETUO -->
        <div class="bg-white rounded-2xl border border-[#DCE3EA] p-5 shadow-xs flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Archivo Perpetuo</span>
                <div class="text-2xl font-black text-[#162E4D] mt-1">
                    {{ number_format($totalServiciosHistoricos, 0, ',', '.') }}
                </div>
                <p class="text-xs font-semibold text-[#162E4D] mt-0.5">
                    <i class="fa-solid fa-shield-halved text-[10px] text-[#8FA3B8]"></i> 28 años respaldados (desde 1998)
                </p>
            </div>
            <div class="mt-3 pt-1">
                <a href="{{ route('dashboard.exportar') }}" 
                   class="w-full bg-white hover:bg-[#F4F7FA] text-[#162E4D] border border-[#DCE3EA] font-bold py-1 px-3 rounded-lg text-xs flex items-center justify-center gap-1.5 transition">
                    <i class="fa-solid fa-file-excel text-emerald-600"></i>
                    <span>Descargar Backup Excel</span>
                </a>
            </div>
        </div>

    </div>

    <!-- ========================================================================= -->
    <!-- 3. ESTADÍSTICAS COMERCIALES (FONDO BLANCO PURO)                           -->
    <!-- ========================================================================= -->
    <div class="bg-white rounded-2xl border border-[#DCE3EA] p-6 shadow-xs space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
            <div>
                <h3 class="font-serif-title text-lg font-bold text-[#162E4D] flex items-center gap-2">
                    <i class="fa-solid fa-chart-column text-[#162E4D]"></i> Estadísticas Comerciales y Tendencia Mensual
                </h3>
                <p class="text-xs text-slate-500">Historial de volumen de traslados y distribución de convenios sociales</p>
            </div>
            <span class="bg-[#DCE3EA] border border-[#8FA3B8]/30 text-[#162E4D] text-xs font-bold px-3 py-1 rounded-full w-fit">
                Pico Histórico: Septiembre (28 servicios)
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            
            <!-- GRÁFICO 1: SERVICIOS POR MES CON VARIACIÓN DINÁMICA -->
            <div class="lg:col-span-7 bg-white rounded-xl p-5 border border-[#DCE3EA]">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wide">
                        <i class="fa-solid fa-chart-column text-[#162E4D] mr-1"></i> Evolución Últimos 6 Meses
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold {{ ($diffPct ?? -12) >= 0 ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-rose-100 text-rose-800 border border-rose-300' }}">
                        <i class="fa-solid {{ ($diffPct ?? -12) >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }}"></i>
                        {{ $textoVariacion ?? '-12% vs mes anterior' }}
                    </span>
                </div>

                <!-- Barras Visuales con Altura Fija y Números Explícitos -->
                <div class="h-36 flex items-end justify-between px-4 pt-4 border-b border-slate-200 text-xs">
                    @php
                        $mesesData = $mesesDataSeries ?? [
                            ['mes' => 'Jun', 'cant' => 18],
                            ['mes' => 'Jul', 'cant' => 22],
                            ['mes' => 'Ago', 'cant' => 19],
                            ['mes' => 'Sep', 'cant' => 28, 'max' => true],
                            ['mes' => 'Oct', 'cant' => 24],
                            ['mes' => 'Nov', 'cant' => 21, 'actual' => true],
                        ];
                        $maximoMes = $maxMes ?? 28;
                    @endphp
                    @foreach($mesesData as $m)
                        <div class="flex flex-col items-center gap-1.5 w-12">
                            <span class="text-[11px] font-black {{ isset($m['max']) ? 'text-rose-700 font-extrabold' : (isset($m['actual']) ? 'text-[#162E4D]' : 'text-slate-700') }}">
                                {{ $m['cant'] }}
                            </span>
                            <div class="w-8 rounded-t-md transition-all {{ isset($m['max']) ? 'bg-rose-700 shadow-xs' : (isset($m['actual']) ? 'bg-[#162E4D]' : 'bg-[#8FA3B8]') }}" 
                                 style="height: {{ max(20, round(($m['cant'] / max(1, $maximoMes)) * 130)) }}px;" 
                                 title="{{ $m['mes'] }}: {{ $m['cant'] }} servicios"></div>
                            <span class="text-[10px] font-bold text-slate-600 mt-1">{{ $m['mes'] }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="flex items-center justify-center gap-5 text-[11px] text-slate-500 mt-3">
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#8FA3B8]"></span>Meses Regulares</span>
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-rose-700"></span>Pico Mayor (Sep: 28)</span>
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#162E4D]"></span>Mes en Curso (Nov: 21)</span>
                </div>
            </div>

            <!-- GRÁFICO 2: PLANES MÁS VENDIDOS -->
            <div class="lg:col-span-5 bg-white rounded-xl p-5 border border-[#DCE3EA] flex flex-col justify-between">
                <span class="text-xs font-bold text-slate-700 uppercase tracking-wide mb-3">
                    <i class="fa-solid fa-chart-pie text-[#162E4D] mr-1"></i> Planes Más Vendidos
                </span>

                <div class="flex items-center justify-around my-2">
                    <div class="relative w-32 h-32 rounded-full flex items-center justify-center shadow-inner"
                         style="background: conic-gradient(#162E4D 0% 38%, #8FA3B8 38% 72%, #A8463D 72% 90%, #DCE3EA 90% 100%);">
                        <div class="w-20 h-20 rounded-full bg-white flex flex-col items-center justify-center shadow-xs">
                            <span class="text-base font-black text-[#162E4D]">38%</span>
                            <span class="text-[9px] text-[#162E4D] font-extrabold uppercase">Base IPS</span>
                        </div>
                    </div>

                    <div class="text-xs space-y-2">
                        <div class="flex items-center justify-between w-36">
                            <span class="flex items-center text-slate-700"><span class="w-2.5 h-2.5 rounded-full bg-[#162E4D] mr-1.5"></span>Base IPS</span>
                            <span class="font-bold text-slate-900">38%</span>
                        </div>
                        <div class="flex items-center justify-between w-36">
                            <span class="flex items-center text-slate-700"><span class="w-2.5 h-2.5 rounded-full bg-[#8FA3B8] mr-1.5"></span>Completo AFP</span>
                            <span class="font-bold text-slate-900">34%</span>
                        </div>
                        <div class="flex items-center justify-between w-36">
                            <span class="flex items-center text-slate-700"><span class="w-2.5 h-2.5 rounded-full bg-[#A8463D] mr-1.5"></span>Capredena</span>
                            <span class="font-bold text-slate-900">18%</span>
                        </div>
                        <div class="flex items-center justify-between w-36">
                            <span class="flex items-center text-slate-700"><span class="w-2.5 h-2.5 rounded-full bg-[#DCE3EA] mr-1.5 border border-slate-300"></span>Particular</span>
                            <span class="font-bold text-slate-900">10%</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-[#DCE3EA] rounded-lg p-2 text-center text-[11px] text-slate-600 mt-2">
                    Asignación IPS ($1.070.000) y AFP (15 UF) cubren el 72% de la demanda.
                </div>
            </div>

        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 4. SERVICIO EN CURSO (FONDO BLANCO PURO)                                  -->
    <!-- ========================================================================= -->
    <div class="bg-white rounded-2xl border border-[#DCE3EA] p-6 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3">
            <div>
                <span class="text-[11px] bg-[#DCE3EA] text-[#162E4D] font-extrabold px-2.5 py-0.5 rounded-full uppercase">
                    Servicio Activo en Seguimiento
                </span>
                <h3 class="font-serif-title text-xl font-bold text-[#162E4D] mt-1">
                    Servicio #1025 — Don Roberto González M.
                </h3>
                <p class="text-xs text-slate-500">Convenio Base IPS ($1.070.000) · Contratante: María González (Hija)</p>
            </div>
            @if(isset($ultimoServicio) && $ultimoServicio)
                <a href="{{ route('expedientes.pdf', $ultimoServicio->id) }}" target="_blank" 
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#162E4D] hover:bg-[#1E3E66] text-white text-xs font-bold transition shadow-xs">
                    <i class="fa-solid fa-file-pdf text-rose-400"></i>
                    <span>Descargar Orden Oficial (PDF)</span>
                </a>
            @endif
        </div>

        <!-- LISTADO DE PASOS OPERATIVOS -->
        <div class="divide-y divide-slate-100 text-xs">
            <div class="py-3 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs">✓</div>
                    <div>
                        <p class="font-bold text-slate-900">Datos del fallecido y de la familia</p>
                        <p class="text-slate-500">Nombre, RUT, contratante y convenio IPS ingresados sin deudas.</p>
                    </div>
                </div>
                <span class="bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-bold px-2 py-0.5 rounded-full">Listo</span>
            </div>

            <div class="py-3 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-800 flex items-center justify-center font-bold text-xs">!</div>
                    <div>
                        <p class="font-bold text-slate-900">Datos para el Registro Civil (Reverso)</p>
                        <p class="text-slate-500">Escolaridad (Media Completa) y Oficio (Pensionado Carpintero) registrados.</p>
                    </div>
                </div>
                <span class="bg-[#DCE3EA] text-[#162E4D] border border-[#8FA3B8]/30 text-[10px] font-bold px-2 py-0.5 rounded-full">Completado</span>
            </div>

            <div class="py-3 flex items-center justify-between gap-3 bg-rose-50/70 p-3 rounded-xl border border-rose-200">
                <div class="flex items-center gap-3">
                    <div class="w-7 h-7 rounded-full bg-rose-600 text-white flex items-center justify-center font-bold text-xs">!</div>
                    <div>
                        <p class="font-bold text-rose-950">Documentos del servicio (5 de 7) — Semáforo Crítico (< 3 hrs)</p>
                        <p class="text-rose-700">Falta adjuntar Resolución de Traslado Seremi (Folio 08/10) y Oficio Fiscalía SML.</p>
                    </div>
                </div>
                <a href="{{ route('expedientes.create') }}" class="bg-rose-600 hover:bg-rose-700 text-white text-[11px] font-bold px-3 py-1.5 rounded-lg whitespace-nowrap shadow-xs">
                    Subir Documento
                </a>
            </div>

            <div class="py-3 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs">✓</div>
                    <div>
                        <p class="font-bold text-slate-900">Medidas de la urna para el cementerio</p>
                        <p class="text-slate-500">Largo 2,00 m · Ancho 0,65 m · Alto 0,55 m (Fosa preparada en Cementerio Municipal).</p>
                    </div>
                </div>
                <span class="bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-bold px-2 py-0.5 rounded-full">Enviado a Panteonero</span>
            </div>

            <div class="py-3 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs">✓</div>
                    <div>
                        <p class="font-bold text-slate-900">Carroza y Chofer Asignados</p>
                        <p class="text-slate-500">Carroza 01 Mercedes-Benz (CR-01-24) con Chofer Carlos Muñoz. Prevención de solapamiento activa.</p>
                    </div>
                </div>
                <span class="bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-bold px-2 py-0.5 rounded-full">Asignada</span>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 5. AGENDA DE HOY + FLOTA LOGÍSTICA (FONDO BLANCO PURO)                    -->
    <!-- ========================================================================= -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        
        <!-- SALIDAS Y SERVICIOS PROGRAMADOS HOY -->
        <div class="lg:col-span-6 bg-white rounded-2xl border border-[#DCE3EA] p-5 shadow-xs flex flex-col justify-between space-y-4">
            <div>
                <div class="flex items-center justify-between mb-3 border-b border-slate-100 pb-2">
                    <h3 class="font-serif-title text-base font-bold text-[#162E4D] flex items-center gap-2">
                        <i class="fa-regular fa-clock text-[#8FA3B8]"></i> Salidas Programadas para Hoy
                    </h3>
                    <span class="bg-[#DCE3EA] text-[#162E4D] text-[10px] font-bold px-2 py-0.5 rounded-full">3 salidas activas</span>
                </div>

                <div class="space-y-2.5 text-xs">
                    <div class="p-3 bg-white rounded-xl border border-[#DCE3EA] flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="bg-[#162E4D] text-[#DCE3EA] font-black px-2 py-1 rounded text-xs">11:00</span>
                            <div>
                                <p class="font-bold text-slate-900">Funeral · Roberto González M.</p>
                                <p class="text-[11px] text-slate-500">Cementerio Municipal · Carroza Mercedes (Carlos M.)</p>
                            </div>
                        </div>
                        <span class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2 py-0.5 rounded">Confirmado</span>
                    </div>

                    <div class="p-3 bg-white rounded-xl border border-[#DCE3EA] flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="bg-[#162E4D] text-[#DCE3EA] font-black px-2 py-1 rounded text-xs">14:30</span>
                            <div>
                                <p class="font-bold text-slate-900">Cortejo · Elena Morales G.</p>
                                <p class="text-[11px] text-slate-500">Parque del Sendero · Carroza Lincoln (Pedro S.)</p>
                            </div>
                        </div>
                        <span class="bg-blue-100 text-blue-800 text-[10px] font-bold px-2 py-0.5 rounded">En velatorio</span>
                    </div>

                    <div class="p-3 bg-white rounded-xl border border-[#DCE3EA] flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="bg-[#162E4D] text-[#DCE3EA] font-black px-2 py-1 rounded text-xs">16:30</span>
                            <div>
                                <p class="font-bold text-slate-900">Velatorio · Hernán Sepúlveda C.</p>
                                <p class="text-[11px] text-slate-500">Capilla Sagrada Familia · Toyota Hiace (Juan R.)</p>
                            </div>
                        </div>
                        <span class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2 py-0.5 rounded">Confirmado</span>
                    </div>
                </div>
            </div>

            <!-- ALERTA STOCK REPOSICIÓN -->
            <div class="bg-white border border-[#DCE3EA] rounded-xl p-3 flex items-center justify-between gap-3 shadow-xs">
                <div class="flex items-center gap-2.5 text-xs">
                    <span class="w-6 h-6 rounded-full bg-[#162E4D] text-white font-bold flex items-center justify-center text-xs">!</span>
                    <div>
                        <p class="font-bold text-[#162E4D]">Stock crítico: Urna Roble Clásico</p>
                        <p class="text-[11px] text-slate-500">Queda 1 de 3 mínimas obligatorias en Calle Blanco.</p>
                    </div>
                </div>
                <a href="{{ route('inventario.index') }}" class="bg-[#162E4D] hover:bg-[#1E3E66] text-white text-xs font-bold px-3 py-1.5 rounded-lg whitespace-nowrap shadow-xs">
                    Reponer
                </a>
            </div>
        </div>

        <!-- FLOTA Y CARROZAS -->
        <div class="lg:col-span-6 bg-white rounded-2xl border border-[#DCE3EA] p-5 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3 border-b border-slate-100 pb-2">
                <h3 class="font-serif-title text-base font-bold text-[#162E4D] flex items-center gap-2">
                    <i class="fa-solid fa-car text-[#162E4D]"></i> Estado de la Flota Vehicular
                </h3>
                <a href="{{ route('logistica.index') }}" class="text-xs text-[#162E4D] hover:underline font-bold">Ver Todo →</a>
            </div>

            <div class="divide-y divide-slate-100 text-xs">
                <div class="py-2.5 flex items-center justify-between">
                    <div>
                        <p class="font-bold text-slate-900">Carroza 01 (Mercedes-Benz)</p>
                        <p class="text-slate-500">Patente: CR-01-24 · Conductor: Carlos Muñoz</p>
                    </div>
                    <span class="bg-blue-100 text-blue-800 font-bold px-2 py-0.5 rounded text-[10px]">En servicio</span>
                </div>

                <div class="py-2.5 flex items-center justify-between">
                    <div>
                        <p class="font-bold text-slate-900">Carroza 02 (Lincoln Imperial)</p>
                        <p class="text-slate-500">Patente: CR-02-25 · En Base Calle Blanco</p>
                    </div>
                    <span class="bg-emerald-100 text-emerald-800 font-bold px-2 py-0.5 rounded text-[10px]">Disponible</span>
                </div>

                <div class="py-2.5 flex items-center justify-between">
                    <div>
                        <p class="font-bold text-slate-900">Van Traslados y Flores (Toyota Hiace)</p>
                        <p class="text-slate-500">Patente: JF-KR-32 · Apta para caminos rurales y barro</p>
                    </div>
                    <span class="bg-emerald-100 text-emerald-800 font-bold px-2 py-0.5 rounded text-[10px]">Disponible</span>
                </div>

                <div class="py-2.5 flex items-center justify-between">
                    <div>
                        <p class="font-bold text-slate-900">Carroza Apoyo Perquenco (Convenio Externo)</p>
                        <p class="text-slate-500">Patente: EXT-PERQ · Con chofer externo incluido</p>
                    </div>
                    <span class="bg-[#DCE3EA] text-[#162E4D] font-bold px-2 py-0.5 rounded text-[10px]">Convenio</span>
                </div>
            </div>

            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-2.5 text-xs text-emerald-800 flex items-center gap-2 mt-2">
                <i class="fa-solid fa-circle-check text-emerald-600"></i>
                <span class="font-medium">Sin solapamientos de carrozas ni capillas hoy.</span>
            </div>
        </div>

    </div>

</div>
@endsection
