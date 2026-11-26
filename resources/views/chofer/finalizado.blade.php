<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Cierre de Traslado – Funeraria Cristo Rey</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #F4F7FA; margin: 0; }
        .phone-frame { max-width: 430px; margin: 0 auto; min-height: 100vh; background: #F4F7FA; box-shadow: 0 10px 40px rgba(22,46,77,0.12); }
        @keyframes check-pop { 0%{transform:scale(0) rotate(-10deg);opacity:0} 70%{transform:scale(1.1) rotate(3deg)} 100%{transform:scale(1) rotate(0deg);opacity:1} }
        .check-anim { animation: check-pop 0.5s cubic-bezier(0.34,1.56,0.64,1) forwards; }
    </style>
</head>
<body class="sm:py-6 flex flex-col items-center justify-start min-h-screen">

<div class="phone-frame w-full rounded-none sm:rounded-[36px] overflow-hidden flex flex-col pb-10">

    <!-- HEADER SOLEMNE DE CIERRE -->
    <div style="background: #162E4D; border-bottom: 3px solid #8FA3B8;" class="text-white px-6 pt-8 pb-7 text-center">
        <div class="w-16 h-16 rounded-full mx-auto flex items-center justify-center mb-3 check-anim bg-white/10 border border-[#8FA3B8]/40">
            <i class="fa-solid fa-flag-checkered text-3xl text-[#DCE3EA]"></i>
        </div>
        <p class="text-[11px] font-bold tracking-widest uppercase mb-1 text-[#DCE3EA]">Cierre Operativo de Ruta</p>
        <h1 class="text-2xl font-extrabold leading-tight text-white">¡Llegada a Cementerio Confirmada!</h1>
        <p class="text-xs text-[#DCE3EA] mt-1 font-medium">
            Registrado a las <strong>{{ now()->format('H:i') }} hrs</strong> · {{ now()->format('d/m/Y') }}
        </p>
    </div>

    <!-- CUERPO DE LA PANTALLA -->
    <div class="p-4 space-y-3.5 flex-1">

        <!-- RESUMEN DEL TRASLADO -->
        <div class="bg-white rounded-2xl border border-[#DCE3EA] shadow-xs overflow-hidden">
            <div class="px-4 py-2.5 flex items-center justify-between bg-[#F4F7FA] border-b border-[#DCE3EA]">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-clipboard-check text-xs text-[#162E4D]"></i>
                    <span class="text-xs font-extrabold uppercase tracking-wider text-[#162E4D]">Resumen del Servicio</span>
                </div>
                <span class="inline-flex items-center gap-1 text-[10px] font-extrabold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-300">
                    <i class="fa-solid fa-check text-[9px]"></i> En Cementerio
                </span>
            </div>
            
            <div class="px-4 py-3 space-y-2 text-xs">
                <div class="grid grid-cols-2 gap-2">
                    <div class="bg-[#F4F7FA] p-2.5 rounded-xl border border-[#DCE3EA]">
                        <p class="text-slate-400 font-medium">Folio / Expediente</p>
                        <p class="font-extrabold text-[#162E4D] text-sm">{{ $servicio->folio ?? '#' . $servicio->id }}</p>
                    </div>
                    <div class="bg-[#F4F7FA] p-2.5 rounded-xl border border-[#DCE3EA]">
                        <p class="text-slate-400 font-medium">Vehículo Utilizado</p>
                        <p class="font-extrabold text-[#162E4D] text-sm">{{ $servicio->vehiculo->nombre ?? 'Carroza Principal' }}</p>
                    </div>
                </div>

                <div class="p-2.5 rounded-xl bg-white border border-[#DCE3EA]">
                    <p class="font-medium text-slate-500">Difunto</p>
                    <p class="font-extrabold text-[#162E4D] text-sm">{{ $servicio->difunto->nombre_completo ?? 'No registrado' }}</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Destino: <strong>{{ $servicio->difunto->cementerio_destino ?? 'Cementerio' }}</strong></p>
                </div>
            </div>
        </div>

        <!-- PRÓXIMO SERVICIO ASIGNADO (SI EXISTE) -->
        @if(isset($proximoServicio) && $proximoServicio)
        <div class="bg-gradient-to-r from-amber-50 to-orange-50 border-2 border-amber-400 p-4 rounded-2xl shadow-sm space-y-2.5">
            <div class="flex items-center justify-between">
                <span class="inline-flex items-center gap-1.5 text-[11px] font-extrabold px-2.5 py-0.5 rounded-full bg-amber-200 text-amber-900 uppercase">
                    <i class="fa-solid fa-bell"></i> Siguiente Servicio en Cola
                </span>
                <span class="text-xs font-mono font-bold text-amber-900">{{ $proximoServicio->folio ?? '#' . $proximoServicio->id }}</span>
            </div>
            <div>
                <p class="text-[11px] text-slate-500 font-medium">Difunto Asignado:</p>
                <p class="text-sm font-extrabold text-[#162E4D]">{{ $proximoServicio->difunto->nombre_completo ?? 'Por confirmar' }}</p>
                <p class="text-xs text-slate-600 mt-0.5">
                    <i class="fa-solid fa-location-dot text-amber-600 mr-1"></i> Destino: <strong>{{ $proximoServicio->difunto->cementerio_destino ?? 'Cementerio' }}</strong>
                </p>
            </div>
            <a href="{{ route('chofer.movil', ['id' => $proximoServicio->id]) }}" 
               class="w-full flex items-center justify-center gap-2 py-3 bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-xs font-extrabold shadow transition">
                <i class="fa-solid fa-play"></i>
                <span>Iniciar Siguiente Servicio</span>
            </a>
        </div>
        @endif

        <!-- FORMULARIO DE CIERRE: KILOMETRAJE FINAL Y REPORTE MECÁNICO -->
        <div class="bg-white rounded-2xl border-2 border-[#162E4D] p-4 shadow-sm space-y-3">
            <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
                <i class="fa-solid fa-gauge-high text-[#162E4D]"></i>
                <h3 class="text-xs font-extrabold text-[#162E4D] uppercase tracking-wide">
                    Cierre de Carroza & Bitácora Mecánica
                </h3>
            </div>

            <form action="{{ route('chofer.cerrar', $servicio->id) }}" method="POST" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">
                        Kilometraje Final de Retorno (km) *
                    </label>
                    <div class="relative">
                        <input type="number" name="kilometraje_final" required min="1" step="1" 
                               value="{{ ($servicio->vehiculo->kilometraje_actual ?? 120000) + 25 }}"
                               placeholder="Ej: 145230"
                               class="w-full pl-3.5 pr-12 py-2.5 rounded-xl border border-slate-300 focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] font-mono font-bold text-slate-800 text-sm">
                        <span class="absolute right-3 top-3 text-[11px] font-bold text-slate-400">KM</span>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">
                        Novedades u Observaciones Mecánicas (Opcional)
                    </label>
                    <textarea name="novedades_mecanicas" rows="2" 
                              placeholder="Ej: Neumático delantero derecho bajo de presión, nivel de combustible en reserva, etc." 
                              class="w-full p-2.5 rounded-xl border border-slate-300 focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] text-xs text-slate-700"></textarea>
                </div>

                <div class="p-2.5 bg-blue-50 border border-blue-200 rounded-xl text-[11px] text-blue-900 leading-relaxed">
                    <i class="fa-solid fa-circle-info mr-1 text-blue-600"></i>
                    Al registrar el cierre, la carroza quedará automáticamente liberada con estado <strong>"Disponible"</strong> en el Control Logístico.
                </div>

                <button type="submit" class="w-full py-3.5 bg-[#162E4D] hover:bg-[#1E3E66] text-white rounded-xl text-xs font-extrabold shadow-md flex items-center justify-center gap-2 transition">
                    <i class="fa-solid fa-check-double text-emerald-400"></i>
                    <span>Cerrar Servicio y Volver a Mi Hoja de Ruta</span>
                </button>
            </form>
        </div>

        <!-- ALERTA DE CAMBIO DE ÚLTIMO MOMENTO -->
        <div class="pt-1">
            <form action="{{ route('chofer.alerta', $servicio->id) }}" method="POST">
                @csrf
                <button type="submit"
                    onclick="return confirm('¿Confirmas reportar un cambio de último momento o incidente a la secretaría?')"
                    class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-300 transition">
                    <i class="fa-solid fa-triangle-exclamation text-amber-600"></i>
                    <span>Reportar Cambio / Incidente a Secretaría</span>
                </button>
            </form>
        </div>

        <!-- BOTÓN RETORNO DIRECTO A LA AGENDA -->
        <div class="pt-1">
            <a href="{{ route('chofer.inicio') }}"
               class="w-full flex items-center justify-center gap-2 py-3 rounded-xl text-xs font-extrabold text-[#162E4D] bg-[#DCE3EA] hover:bg-white border border-[#8FA3B8]/30 transition shadow-xs">
                <i class="fa-solid fa-house"></i>
                <span>Volver a Mi Hoja de Ruta</span>
            </a>
        </div>

    </div>

    <!-- PIE INSTITUCIONAL -->
    <div class="px-4 pb-2 text-center">
        <p class="text-[10px] text-slate-400">Terminal Operativo Choferes · Funeraria Cristo Rey</p>
    </div>
</div>
</body>
</html>
