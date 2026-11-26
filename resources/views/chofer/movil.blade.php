<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Hoja de Ruta en Vivo - Funeraria Cristo Rey</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F4F7FA;
            margin: 0;
            padding: 0;
            -webkit-tap-highlight-color: transparent;
        }
        .phone-frame {
            max-width: 430px;
            margin: 0 auto;
            min-height: 100vh;
            background-color: #F4F7FA;
            box-shadow: 0 10px 40px rgba(22,46,77,0.12);
        }
    </style>
</head>
<body class="p-0 sm:py-6 flex flex-col items-center justify-start min-h-screen">

    <!-- BARRA SUPERIOR MÓVIL EXCLUSIVA -->
    <div class="w-full max-w-[430px] mb-2 px-3 flex items-center justify-between text-xs text-slate-600">
        <a href="{{ route('chofer.inicio') }}" class="font-bold hover:text-[#162E4D] flex items-center gap-1.5 bg-white/90 backdrop-blur px-3 py-1.5 rounded-lg border border-[#DCE3EA] shadow-xs">
            <i class="fa-solid fa-arrow-left text-[#8FA3B8]"></i>
            Volver a Mi Hoja de Ruta
        </a>
        <div class="font-bold text-[#162E4D] text-[11px]">
            Vehículo: <span class="text-[#162E4D] font-extrabold">{{ $servicio?->vehiculo?->nombre ?? 'Carroza Activa' }}</span>
        </div>
    </div>

    <!-- CONTENEDOR MÓVIL BLINDADO -->
    <div class="phone-frame w-full rounded-none sm:rounded-[36px] overflow-hidden flex flex-col border sm:border-[#DCE3EA] relative pb-10">

        <!-- TOASTS -->
        @if(session('success'))
            <div class="bg-emerald-600 text-white text-xs font-bold px-4 py-3 flex items-center gap-2 shadow-md">
                <i class="fa-solid fa-circle-check text-sm"></i>
                <span class="flex-1">{{ session('success') }}</span>
            </div>
        @endif

        <!-- HEADER INSTITUCIONAL CON STEPPER DE 4 ETAPAS -->
        <div class="bg-[#162E4D] text-white pt-6 pb-5 px-6">
            <div class="flex items-center justify-between mb-1">
                <p class="text-[11px] font-bold text-[#DCE3EA] tracking-wider uppercase">
                    Servicio en Curso · Folio {{ $servicio?->folio ?? '#' . $servicio?->id }}
                </p>
                <span class="text-[10px] font-mono text-emerald-300 bg-emerald-950/60 px-2 py-0.5 rounded border border-emerald-800">
                    {{ now()->format('H:i') }} hrs
                </span>
            </div>
            <h1 class="text-lg font-bold font-serif leading-tight text-white">
                {{ $servicio?->difunto?->nombre_completo ?? 'Don José María González Soto' }}
            </h1>

            <!-- STEPPER DE PROGRESO DE 4 ETAPAS -->
            @php
                $etapaActual = strtolower($servicio?->etapa_traslado ?? 'salida');
                // Etapas mapeadas: 1: Retiro/Salida, 2: Velatorio, 3: Iglesia, 4: Cementerio
                $stepNumber = 1;
                if (in_array($etapaActual, ['velatorio', 'en velatorio'])) $stepNumber = 2;
                elseif (in_array($etapaActual, ['iglesia', 'responso', 'en responso'])) $stepNumber = 3;
                elseif (in_array($etapaActual, ['cementerio', 'en cementerio', 'completado'])) $stepNumber = 4;
            @endphp

            <div class="mt-5 relative">
                <div class="h-1 bg-white/20 w-full rounded-full absolute top-2.5 left-0"></div>
                <div class="h-1 bg-emerald-400 rounded-full absolute top-2.5 left-0 transition-all duration-300" 
                     style="width: {{ ($stepNumber - 1) * 33.33 }}%;"></div>

                <div class="flex justify-between items-center relative z-10 text-[10px] font-bold text-center">
                    <!-- Etapa 1 -->
                    <div class="flex flex-col items-center w-16">
                        <div class="w-6 h-6 rounded-full {{ $stepNumber >= 1 ? 'bg-emerald-400 text-slate-950' : 'bg-slate-700 text-white' }} flex items-center justify-center shadow text-[10px]">
                            @if($stepNumber > 1) <i class="fa-solid fa-check"></i> @else 1 @endif
                        </div>
                        <span class="mt-1 {{ $stepNumber == 1 ? 'text-white font-extrabold' : 'text-slate-300' }}">Retiro</span>
                    </div>

                    <!-- Etapa 2 -->
                    <div class="flex flex-col items-center w-16">
                        <div class="w-6 h-6 rounded-full {{ $stepNumber >= 2 ? 'bg-emerald-400 text-slate-950 ring-2 ring-emerald-300/40' : 'bg-slate-700 text-white' }} flex items-center justify-center shadow text-[10px]">
                            @if($stepNumber > 2) <i class="fa-solid fa-check"></i> @else 2 @endif
                        </div>
                        <span class="mt-1 {{ $stepNumber == 2 ? 'text-white font-extrabold' : 'text-slate-300' }}">Velatorio</span>
                    </div>

                    <!-- Etapa 3 -->
                    <div class="flex flex-col items-center w-16">
                        <div class="w-6 h-6 rounded-full {{ $stepNumber >= 3 ? 'bg-emerald-400 text-slate-950 ring-2 ring-emerald-300/40' : 'bg-slate-700 text-white' }} flex items-center justify-center shadow text-[10px]">
                            @if($stepNumber > 3) <i class="fa-solid fa-check"></i> @else 3 @endif
                        </div>
                        <span class="mt-1 {{ $stepNumber == 3 ? 'text-white font-extrabold' : 'text-slate-300' }}">Iglesia</span>
                    </div>

                    <!-- Etapa 4 -->
                    <div class="flex flex-col items-center w-16">
                        <div class="w-6 h-6 rounded-full {{ $stepNumber >= 4 ? 'bg-emerald-400 text-slate-950' : 'bg-slate-700 text-white' }} flex items-center justify-center shadow text-[10px]">
                            4
                        </div>
                        <span class="mt-1 {{ $stepNumber == 4 ? 'text-white font-extrabold' : 'text-slate-300' }}">Cementerio</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- CUERPO DE TARJETAS -->
        <div class="p-4 space-y-3.5 flex-1">

            <!-- ALERTA SANITARIA POLICÍA MORTUORIA -->
            @if($servicio?->tiene_bloqueo_sanitario)
                <div class="bg-amber-50 border border-amber-300 rounded-2xl p-3.5 text-xs text-amber-900 space-y-1 shadow-xs">
                    <div class="flex items-center gap-2 font-bold text-amber-950 text-xs uppercase tracking-wide">
                        <i class="fa-solid fa-triangle-exclamation text-amber-600 text-sm"></i>
                        <span>Recordatorio Sanitario Obligatorio (D.S. 357)</span>
                    </div>
                    <p class="text-[11px] leading-relaxed text-amber-800">
                        Debe portar el <strong>Pase de Sepultación físico</strong> otorgado por el Registro Civil antes de iniciar el cortejo.
                    </p>
                </div>
            @endif

            <!-- TARJETA 1: DATOS DEL FALLECIDO Y URNA -->
            <div class="bg-white rounded-2xl p-4 border border-[#DCE3EA] shadow-xs">
                <div class="flex items-center gap-2 mb-2 text-[#162E4D] font-bold text-xs tracking-wider uppercase">
                    <i class="fa-regular fa-user text-sm text-[#8FA3B8]"></i>
                    <span>DATOS DEL FALLECIDO</span>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-medium">Nombre Completo</p>
                    <p class="text-base font-extrabold text-[#162E4D]">
                        {{ $servicio?->difunto?->nombre_completo ?? 'Difunto en servicio' }}
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-2 mt-2.5 pt-2 border-t border-slate-100 text-xs">
                    <div>
                        <p class="text-slate-400 font-medium">RUT</p>
                        <p class="font-bold text-slate-800">{{ $servicio?->difunto?->rut_difunto ?? '6.432.198-6' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 font-medium">Urna Asignada</p>
                        <p class="font-bold text-slate-800 truncate" title="{{ $servicio?->urna?->nombre_modelo }}">{{ $servicio?->urna?->nombre_modelo ?? 'Madera Tradicional' }}</p>
                    </div>
                </div>
            </div>

            <!-- TARJETA 2: CONTACTO DE EMERGENCIA DEL FAMILIAR -->
            <div class="bg-white rounded-2xl p-4 border border-[#DCE3EA] shadow-xs flex items-center justify-between gap-3">
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-2 mb-1 text-[#162E4D] font-bold text-xs tracking-wider uppercase">
                        <i class="fa-solid fa-phone text-xs text-[#8FA3B8]"></i>
                        <span>CONTACTO FAMILIAR EN TERRENO</span>
                    </div>
                    <p class="text-xs text-slate-500 font-medium">
                        Titular: <strong class="text-slate-900">{{ $servicio?->cliente?->nombre_completo ?? 'Familiar directo' }}</strong>
                    </p>
                    <p class="text-xs font-bold text-slate-800 mt-0.5">
                        Tel: <span class="font-mono text-slate-900">{{ $servicio?->cliente?->telefono ?? '+56 9 8765 4321' }}</span>
                    </p>

                    @if($servicio?->segundo_contacto_nombre)
                    <div class="mt-2 pt-2 border-t border-slate-100 text-[11px] text-slate-600">
                        <span class="text-slate-400 font-semibold">2° Contacto (Emergencia): </span>
                        <strong>{{ $servicio->segundo_contacto_nombre }}</strong> ({{ $servicio->segundo_contacto_parentesco ?? 'Familiar' }})
                        <a href="tel:{{ $servicio->segundo_contacto_telefono }}" class="text-emerald-700 font-bold ml-1 hover:underline">
                            {{ $servicio->segundo_contacto_telefono }}
                        </a>
                    </div>
                    @endif
                </div>

                @if($servicio?->cliente?->telefono)
                <a href="tel:{{ $servicio->cliente->telefono }}" class="px-4 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-extrabold flex items-center gap-1.5 shadow-sm shrink-0">
                    <i class="fa-solid fa-phone"></i>
                    <span>Llamar</span>
                </a>
                @endif
            </div>

            <!-- TARJETA 3: DIRECCIONES Y MAPA -->
            <div class="bg-white rounded-2xl p-4 border border-[#DCE3EA] shadow-xs space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-[#162E4D] uppercase tracking-wide flex items-center gap-1.5">
                        <i class="fa-solid fa-location-dot text-[#8FA3B8]"></i> Destinos del Recorrido
                    </span>
                    <span class="text-[11px] font-bold text-slate-500">
                        Salida: {{ $servicio?->hora_salida ?? '15:00' }} hrs
                    </span>
                </div>

                <div class="bg-[#F4F7FA] p-2.5 rounded-xl border border-[#DCE3EA] text-xs">
                    <p class="text-slate-400 font-medium">Lugar de Velatorio:</p>
                    <p class="font-bold text-slate-800">{{ $servicio?->direccion_velatorio ?? 'Parroquia / Domicilio' }}</p>
                </div>

                <div class="bg-[#F4F7FA] p-2.5 rounded-xl border border-[#DCE3EA] text-xs">
                    <p class="text-slate-400 font-medium">Cementerio de Destino:</p>
                    <p class="font-bold text-slate-800">{{ $servicio?->difunto?->cementerio_destino ?? 'Cementerio General / Parque' }}</p>
                </div>

                <!-- BOTÓN GOOGLE MAPS -->
                @php
                    $destinoMaps = $servicio?->difunto?->cementerio_destino ?? $servicio?->direccion_velatorio ?? 'Temuco, Chile';
                @endphp
                <a href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($destinoMaps . ', La Araucanía, Chile') }}" target="_blank" class="w-full py-3 px-4 bg-[#DCE3EA] hover:bg-[#c8d4df] text-[#162E4D] rounded-xl text-xs font-extrabold shadow-xs flex items-center justify-center gap-2 border border-[#8FA3B8]/30 transition">
                    <i class="fa-solid fa-map-location-dot text-base text-blue-700"></i>
                    <span>Abrir Ruta en Google Maps (Navegación GPS)</span>
                </a>
            </div>

            <!-- BOTONES DE ACCIÓN: AVANCE SECUENCIAL POR ETAPAS -->
            <div class="pt-2 space-y-2.5">
                @if($servicio)
                    @if($stepNumber == 1)
                        <!-- ETAPA 1: INICIAR RETIRO -->
                        <form action="{{ route('chofer.iniciar', $servicio->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full py-3.5 px-4 bg-[#162E4D] hover:bg-[#1E3E66] text-white rounded-2xl text-sm font-extrabold shadow-md flex items-center justify-center gap-2 border border-[#8FA3B8]/40 transition">
                                <i class="fa-solid fa-truck-fast text-[#DCE3EA]"></i>
                                <span>1. Iniciar Retiro (Avisar Salida de Carroza)</span>
                            </button>
                        </form>
                    @elseif($stepNumber == 2)
                        <!-- ETAPA 2: LLEGADA A VELATORIO -->
                        <form action="{{ route('chofer.etapa', $servicio->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="etapa" value="iglesia">
                            <button type="submit" class="w-full py-3.5 px-4 bg-[#162E4D] hover:bg-[#1E3E66] text-white rounded-2xl text-sm font-extrabold shadow-md flex items-center justify-center gap-2 transition">
                                <i class="fa-solid fa-church text-amber-300"></i>
                                <span>2. Llegada a Velatorio ➔ Salir a Iglesia/Responso</span>
                            </button>
                        </form>
                    @elseif($stepNumber == 3)
                        <!-- ETAPA 3: LLEGADA A IGLESIA/RESPONSO -->
                        <form action="{{ route('chofer.etapa', $servicio->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="etapa" value="cementerio">
                            <button type="submit" class="w-full py-3.5 px-4 bg-blue-700 hover:bg-blue-800 text-white rounded-2xl text-sm font-extrabold shadow-md flex items-center justify-center gap-2 transition">
                                <i class="fa-solid fa-monument text-white"></i>
                                <span>3. Fin de Responso ➔ Iniciar Cortejo al Cementerio</span>
                            </button>
                        </form>
                    @elseif($stepNumber == 4)
                        <!-- ETAPA 4: LLEGADA AL CEMENTERIO Y CIERRE -->
                        <form action="{{ route('chofer.etapa', $servicio->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="etapa" value="completado">
                            <input type="hidden" name="redirigir_finalizado" value="1">
                            <button type="submit" class="w-full py-3.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl text-sm font-extrabold shadow-md flex items-center justify-center gap-2 transition">
                                <i class="fa-solid fa-flag-checkered text-white"></i>
                                <span>4. Confirmar Llegada al Cementerio y Cerrar Traslado</span>
                            </button>
                        </form>
                    @endif
                @endif
            </div>

            <!-- BOTÓN VOLVER A HOJA DE RUTA (SIN ACCESO A NINGÚN DASHBOARD) -->
            <a href="{{ route('chofer.inicio') }}" class="inline-flex items-center justify-center w-full gap-2 bg-[#162E4D] hover:bg-[#1E3E66] text-[#DCE3EA] px-4 py-3 rounded-xl text-xs font-bold transition border border-[#8FA3B8]/40 shadow-xs mt-3">
                <i class="fa-solid fa-house"></i>
                <span>Volver a Mi Hoja de Ruta</span>
            </a>
        </div>

    </div>

</body>
</html>
