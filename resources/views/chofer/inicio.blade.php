<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Hoja de Ruta Chofer – Funeraria Cristo Rey</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #F4F7FA; margin: 0; }
        .phone-frame { max-width: 430px; margin: 0 auto; min-height: 100vh; background: #F4F7FA; box-shadow: 0 10px 40px rgba(22,46,77,0.12); }
        @keyframes pulse-dot { 0%,100%{opacity:1} 50%{opacity:.4} }
        .dot-pulse { animation: pulse-dot 1.5s infinite; }
    </style>
</head>
<body class="sm:py-6 flex flex-col items-center justify-start min-h-screen">

    <div class="phone-frame w-full rounded-none sm:rounded-[36px] overflow-hidden flex flex-col pb-10">

        <!-- TOASTS -->
        @if(session('success'))
            <div class="bg-emerald-600 text-white text-xs font-bold px-4 py-3 flex items-center gap-2 shadow-md">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="bg-rose-600 text-white text-xs font-bold px-4 py-3 flex items-center gap-2 shadow-md">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- HEADER INSTITUCIONAL -->
        <div style="background: #162E4D; border-bottom: 3px solid #8FA3B8;" class="text-white px-6 pt-7 pb-6">
            <div class="flex items-center justify-between mb-1">
                <div>
                    <p class="text-[11px] font-bold tracking-widest uppercase text-[#DCE3EA]">
                        🚐 Terminal Móvil · Funeraria Cristo Rey
                    </p>
                    <h1 class="text-xl font-extrabold leading-tight mt-0.5 text-white">
                        {{ $currentUser->name ?? 'Conductor' }}
                    </h1>
                    <p class="text-xs text-[#8FA3B8] mt-0.5 font-medium">
                        {{ now()->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY') }}
                    </p>
                    <div class="flex items-center gap-1.5 mt-1">
                        <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold {{ ($currentUser->turno_semanal ?? 'diurno') == 'nocturno' ? 'bg-amber-400 text-slate-900' : 'bg-slate-700 text-[#DCE3EA]' }}">
                            Turno: {{ ucfirst($currentUser->turno_semanal ?? 'Diurno') }}
                        </span>
                        @if($currentUser->permiso_bitacora_nocturna ?? false)
                            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-black bg-emerald-400 text-slate-950">
                                <i class="fa-solid fa-moon mr-0.5"></i> Guardia Habilitada
                            </span>
                        @endif
                    </div>
                </div>
                <div class="flex flex-col items-end gap-2">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" title="Cerrar sesión" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-rose-600/80 text-white text-xs font-bold border border-white/20 transition flex items-center gap-1.5 shadow-sm">
                            <i class="fa-solid fa-right-from-bracket text-rose-300"></i>
                            <span>Cerrar Sesión</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- VEHÍCULO ASIGNADO / DECLARADO -->
            @php $primerServicio = $serviciosHoy->first() ?? null; @endphp
            <div class="mt-4 rounded-xl p-3 bg-white/10 border border-[#8FA3B8]/30 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center">
                        <i class="fa-solid fa-car-side text-[#DCE3EA] text-lg"></i>
                    </div>
                    <div>
                        <p class="text-[11px] text-slate-300 font-medium">Vehículo declarado para tu jornada</p>
                        <p class="text-sm font-extrabold text-white">{{ $primerServicio?->vehiculo?->nombre ?? 'Carroza Principal' }}</p>
                        <p class="text-[11px] font-mono text-[#DCE3EA]">Patente: {{ $primerServicio?->vehiculo?->patente ?? 'CR-01-24' }}</p>
                    </div>
                </div>
                <a href="{{ route('chofer.seleccionar_vehiculo') }}" class="px-2.5 py-1.5 rounded-lg bg-[#DCE3EA] text-[#162E4D] text-[11px] font-bold hover:bg-white transition flex items-center gap-1 shadow-xs">
                    <i class="fa-solid fa-arrows-rotate text-[10px]"></i>
                    <span>Cambiar</span>
                </a>
            </div>
        </div>

        <!-- CUERPO DE LA APP -->
        <div class="p-4 space-y-4 flex-1">

            <!-- BOTÓN DESTACADO: FICHA EXPRESS DE GUARDIA NOCTURNA (SOLO SI DON RENATO OTORGÓ EL PERMISO) -->
            @if(Auth::user()->permiso_bitacora_nocturna ?? false)
                <div class="bg-gradient-to-r from-slate-900 to-[#162E4D] border-2 border-amber-400 rounded-2xl p-4 text-white shadow-lg space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-400 text-slate-950 uppercase tracking-wide">
                            <i class="fa-solid fa-moon"></i> Guardia Nocturna 24/7 Autorizada
                        </span>
                        <span class="text-[11px] text-amber-200 font-mono">{{ now()->format('H:i') }} hrs</span>
                    </div>
                    <p class="text-xs text-slate-200">
                        ¿Llegó un llamado de urgencia nocturno? Ingresa los datos rápidos para iniciar el retiro inmediato del cuerpo.
                    </p>
                    <button onclick="document.getElementById('modalRetiroNocturno').classList.remove('hidden')" class="w-full py-3 bg-amber-400 hover:bg-amber-300 text-slate-950 rounded-xl text-xs font-black flex items-center justify-center gap-2 shadow transition">
                        <i class="fa-solid fa-truck-medical text-base"></i>
                        <span>Ficha Express Retiro Nocturno (3 Datos)</span>
                    </button>
                </div>
            @endif

            <!-- CHECKLIST DE SALIDA (REGLA OPERATIVA DON RENATO) -->
            <div class="bg-white rounded-2xl border border-[#DCE3EA] p-4 shadow-xs space-y-2.5">
                <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                    <span class="text-xs font-extrabold text-[#162E4D] uppercase tracking-wide flex items-center gap-1.5">
                        <i class="fa-solid fa-clipboard-check text-[#8FA3B8]"></i> Checklist de Salida Obligatorio
                    </span>
                    <span class="text-[10px] bg-emerald-100 text-emerald-800 font-bold px-2 py-0.5 rounded-full">Revisión en Base</span>
                </div>
                <div class="grid grid-cols-2 gap-2 text-[11px] text-slate-700">
                    <label class="flex items-center gap-1.5 cursor-pointer">
                        <input type="checkbox" checked class="rounded accent-[#162E4D]">
                        <span>Cruz y Cirios Procesionales</span>
                    </label>
                    <label class="flex items-center gap-1.5 cursor-pointer">
                        <input type="checkbox" checked class="rounded accent-[#162E4D]">
                        <span>Toldo y Atril de Velatorio</span>
                    </label>
                    <label class="flex items-center gap-1.5 cursor-pointer">
                        <input type="checkbox" checked class="rounded accent-[#162E4D]">
                        <span class="font-bold text-[#162E4D]">Nylon Rural (Lluvia/Barro)</span>
                    </label>
                    <label class="flex items-center gap-1.5 cursor-pointer">
                        <input type="checkbox" checked class="rounded accent-[#162E4D]">
                        <span>Hoja Medidas Fosa Cementerio</span>
                    </label>
                </div>
            </div>

            <!-- TÍTULO DE HOJA DE RUTA -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-route text-sm text-[#162E4D]"></i>
                    <h2 class="text-sm font-extrabold text-[#162E4D] tracking-wide uppercase">Mi Hoja de Ruta de Hoy</h2>
                </div>
                <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-[#DCE3EA] text-[#162E4D]">
                    {{ $serviciosHoy->count() }} {{ $serviciosHoy->count() == 1 ? 'asignado' : 'asignados' }}
                </span>
            </div>

            <!-- LISTA DE SERVICIOS PENDIENTES / EN CURSO -->
            @forelse($serviciosHoy as $s)
            <div class="bg-white rounded-2xl border border-[#DCE3EA] shadow-xs overflow-hidden">
                <div class="px-4 py-3 flex items-center justify-between bg-[#F4F7FA] border-b border-[#DCE3EA]">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-mono font-extrabold text-[#162E4D]">{{ $s->folio ?? '#' . $s->id }}</span>
                        <span class="text-slate-400 text-xs">•</span>
                        <span class="text-xs font-bold text-slate-600">
                            <i class="fa-regular fa-clock mr-1 text-[#8FA3B8]"></i>{{ str_replace(' hrs', '', $s->hora_salida ?? '15:00') }} hrs
                        </span>
                    </div>
                    @if($s->estado == 'En Traslado')
                        <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 border border-blue-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500 dot-pulse"></span>
                            En Ruta
                        </span>
                    @elseif($s->estado == 'Activo')
                        <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Asignado
                        </span>
                    @else
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">
                            {{ $s->estado }}
                        </span>
                    @endif
                </div>

                <div class="px-4 py-3 space-y-2">
                    <div>
                        <p class="text-[11px] text-slate-400 font-medium">Difunto</p>
                        <p class="font-extrabold text-slate-900 text-sm">{{ $s->difunto->nombre_completo ?? 'Sin asignar' }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <div>
                            <p class="text-slate-400 font-medium">Velatorio</p>
                            <p class="font-bold text-slate-800">{{ $s->direccion_velatorio ?? 'Por confirmar' }}</p>
                        </div>
                        <div>
                            <p class="text-slate-400 font-medium">Cementerio Destino</p>
                            <p class="font-bold text-slate-800">{{ $s->difunto->cementerio_destino ?? 'Por confirmar' }}</p>
                        </div>
                    </div>
                    @if($s->cliente && $s->cliente->telefono)
                    <div class="pt-1 text-xs">
                        <span class="text-slate-400">Contacto: </span>
                        <a href="tel:{{ $s->cliente->telefono }}" class="font-bold text-emerald-700 hover:underline">
                            <i class="fa-solid fa-phone text-[10px] mr-1"></i>{{ $s->cliente->telefono }} ({{ $s->cliente->nombre_completo }})
                        </a>
                    </div>
                    @endif
                </div>

                <div class="px-4 pb-4">
                    <a href="{{ route('chofer.movil', ['id' => $s->id]) }}" 
                       class="w-full flex items-center justify-center gap-2 py-3.5 rounded-xl text-sm font-extrabold text-white shadow-xs transition-all bg-[#162E4D] hover:bg-[#1E3E66] border border-[#8FA3B8]/30">
                        <i class="fa-solid fa-route text-[#DCE3EA]"></i>
                        Iniciar Recorrido y Abrir Ruta
                        <i class="fa-solid fa-arrow-right text-xs opacity-60"></i>
                    </a>
                </div>
            </div>
            @empty
            <div class="bg-white rounded-2xl border border-[#DCE3EA] p-8 text-center shadow-xs">
                <div class="w-14 h-14 rounded-full mx-auto flex items-center justify-center mb-3 bg-[#F4F7FA]">
                    <i class="fa-solid fa-calendar-check text-xl text-[#8FA3B8]"></i>
                </div>
                <p class="font-bold text-[#162E4D] text-sm">Sin traslados pendientes en tu agenda</p>
                <p class="text-xs text-slate-400 mt-1">Si estás de turno, mantente atento a llamados de la secretaría.</p>
            </div>
            @endforelse

            <!-- SERVICIOS FINALIZADOS HOY -->
            @if(isset($serviciosFinalizadosHoy) && $serviciosFinalizadosHoy->count() > 0)
            <div class="pt-2">
                <div class="flex items-center gap-2 mb-2">
                    <i class="fa-solid fa-circle-check text-xs text-emerald-600"></i>
                    <h3 class="text-xs font-extrabold text-slate-600 uppercase tracking-wide">Servicios Completados Hoy</h3>
                </div>
                <div class="space-y-2">
                    @foreach($serviciosFinalizadosHoy as $sf)
                    <div class="bg-white rounded-xl border border-slate-200 p-3 flex items-center justify-between text-xs">
                        <div>
                            <span class="font-mono font-bold text-slate-500">{{ $sf->folio ?? '#' . $sf->id }}</span>
                            <p class="font-bold text-slate-800">{{ $sf->difunto->nombre_completo ?? 'Difunto' }}</p>
                            <p class="text-[11px] text-slate-400">{{ $sf->difunto->cementerio_destino ?? 'Cementerio' }}</p>
                        </div>
                        <span class="px-2 py-1 bg-emerald-100 text-emerald-800 font-bold rounded-lg text-[10px]">
                            Cerrado
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- BOTÓN DE SOLICITUD DE APOYO -->
            <div class="pt-2">
                <button onclick="alert('Alerta enviada a Don Renato y Secretaría. Buscando carroza de apoyo en Perquenco / Padre Las Casas...')" class="w-full bg-rose-50 border border-rose-200 text-rose-700 py-3 rounded-xl text-xs font-bold flex items-center justify-center gap-2 hover:bg-rose-100 transition shadow-xs">
                    <i class="fa-solid fa-triangle-exclamation text-base"></i>
                    Solicitar Carroza de Apoyo por Emergencia Mecánica
                </button>
            </div>

        </div>

        <!-- FOOTER CORPORATIVO -->
        <div class="px-4 pb-2 text-center">
            <p class="text-[10px] text-slate-400">Terminal Operativo Choferes · Funeraria Cristo Rey Temuco</p>
        </div>
    </div>

    <!-- MODAL: FICHA EXPRESS RETIRO NOCTURNO (3 DATOS) -->
    <div id="modalRetiroNocturno" class="hidden fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4">
            <div class="flex items-center justify-between border-b pb-3 border-slate-100">
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-moon"></i>
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Ficha Express Retiro Nocturno</h3>
                        <p class="text-[11px] text-slate-400">Solo 3 datos para despacho inmediato 24/7</p>
                    </div>
                </div>
                <button onclick="document.getElementById('modalRetiroNocturno').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form action="{{ route('chofer.retiro_nocturno') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">1. Nombre del Difunto / Fallecido *</label>
                    <input type="text" name="difunto_nombre" required placeholder="Ej: Juan Carlos Pérez Soto" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] text-xs font-semibold">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">2. Lugar o Dirección del Retiro *</label>
                    <input type="text" name="lugar_retiro" required placeholder="Ej: Hospital Regional de Temuco / Domicilio" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] text-xs font-semibold">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">3. Nombre del Familiar Responsable</label>
                    <input type="text" name="familiar_nombre" placeholder="Ej: María Soto (Hija)" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] text-xs font-semibold">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">4. Teléfono de Contacto del Familiar *</label>
                    <input type="tel" name="telefono_contacto" required placeholder="Ej: +56 9 8765 4321" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] text-xs font-semibold">
                </div>

                <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-[11px] text-amber-900 leading-relaxed">
                    <i class="fa-solid fa-circle-info mr-1"></i>
                    Al registrar, el servicio quedará asentado en la <strong>Bitácora Nocturna de Don Renato</strong> para formalizar contrato a las 08:30 hrs.
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" onclick="document.getElementById('modalRetiroNocturno').classList.add('hidden')" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-600 font-bold hover:bg-slate-50">
                        Cancelar
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#162E4D] hover:bg-[#1E3E66] text-white font-extrabold shadow flex items-center gap-1.5">
                        <i class="fa-solid fa-paper-plane"></i>
                        <span>Confirmar Salida Inmediata</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>