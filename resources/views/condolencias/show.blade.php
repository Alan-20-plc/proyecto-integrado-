<!DOCTYPE html>
<html lang="es" style="font-size: 18px;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memorial y Libro de Condolencias - En Memoria de {{ $difunto->nombre_completo }}</title>

    <!-- Restauración de Accesibilidad Tipográfica -->
    <script>
        (function() {
            try {
                var savedSize = localStorage.getItem('fcr_font_size');
                if (savedSize) {
                    document.documentElement.style.fontSize = savedSize;
                } else {
                    document.documentElement.style.fontSize = '18px';
                }
            } catch(e) {}
        })();
    </script>

    <!-- Tailwind CSS v3 via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Great+Vibes&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F4F7FA;
            color: #162E4D;
        }
        .font-serif-title {
            font-family: 'Playfair Display', serif;
        }
        .font-caligrafia {
            font-family: 'Great Vibes', cursive;
        }
        .font-ceremonial {
            font-family: 'Cormorant Garamond', Georgia, serif;
        }
        .bg-marmol-suave {
            background-color: #F7F5F0;
            background-image:
                radial-gradient(at 18% 22%, rgba(255,255,255,0.95) 0px, transparent 55%),
                radial-gradient(at 82% 28%, rgba(226,232,240,0.65) 0px, transparent 50%),
                radial-gradient(at 45% 75%, rgba(255,255,255,0.9) 0px, transparent 60%),
                radial-gradient(at 85% 85%, rgba(220,227,234,0.55) 0px, transparent 55%);
        }
        .bg-marino-solemne {
            background: linear-gradient(165deg, #091424 0%, #162E4D 50%, #091424 100%);
        }
        .bg-cruz-tradicional {
            background: linear-gradient(145deg, #f8fafc 0%, #e8edf2 52%, #dce3ea 100%);
        }
        .bg-sobrio-laico {
            background: linear-gradient(145deg, #fdfbf7 0%, #f4efea 52%, #ebe4dc 100%);
        }
        .bg-floral-oficial {
            background: linear-gradient(145deg, #f8fafc 0%, #ffffff 48%, #edf2eb 100%);
        }
        .bg-cielo-celestial {
            background: linear-gradient(165deg, #e0f2fe 0%, #ffffff 52%, #fef3c7 100%);
        }
        .bg-rosas-lirios {
            background: linear-gradient(145deg, #fff1f2 0%, #ffffff 52%, #fce7f3 100%);
        }
        .bg-crema-perlado {
            background: linear-gradient(145deg, #fffdf6 0%, #faf6ea 52%, #fffaf0 100%);
        }
        .btn-touch {
            min-height: 48px;
            font-size: 14px;
            font-weight: 700;
        }
        /* Animación suave de llama para la vela virtual */
        @keyframes flameWiggle {
            0%, 100% { transform: scale(1) rotate(-1deg); opacity: 0.95; }
            50% { transform: scale(1.12) rotate(2deg); opacity: 1; filter: drop-shadow(0 0 10px rgba(245, 158, 11, 0.8)); }
        }
        .candle-flame {
            animation: flameWiggle 1.8s infinite ease-in-out;
            transform-origin: center bottom;
        }

        /* Estilos de Impresión Oficial para la Esquela */
        @media print {
            body * { visibility: hidden !important; }
            #esquela-conmemorativa-oficial, #esquela-conmemorativa-oficial * { visibility: visible !important; }
            #esquela-conmemorativa-oficial {
                position: fixed !important;
                left: 0 !important;
                top: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 30px !important;
                background: white !important;
                box-shadow: none !important;
                border: 2px solid #ccc !important;
            }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="py-6 px-4 flex flex-col items-center justify-start min-h-screen">

    <!-- CONTENEDOR MEMORIAL / PORTAL FAMILIAR -->
    <div class="w-full max-w-xl bg-white rounded-[32px] border border-[#DCE3EA] shadow-2xl overflow-hidden p-6 sm:p-8 relative space-y-6">

        <!-- CABECERA DE NAVEGACIÓN Y ACCESIBILIDAD -->
        <div class="flex flex-wrap items-center justify-between text-xs text-slate-500 pb-3 border-b border-[#DCE3EA] gap-2 no-print">
            <span class="text-[#162E4D] font-extrabold uppercase tracking-wider text-xs flex items-center gap-1.5">
                <i class="fa-solid fa-cross text-[#8FA3B8]"></i> Funeraria Cristo Rey · Portal Familiar
            </span>

            <div class="flex items-center gap-3">
                <!-- Selector Discreto de Letra -->
                <div class="inline-flex items-center gap-1 bg-slate-100 px-2 py-0.5 rounded-lg border border-slate-200 text-xs text-slate-700">
                    <span class="text-[10px] font-bold text-slate-500 mr-0.5">Texto:</span>
                    <button onclick="setGlobalFontSize('16px')" class="px-1 font-bold hover:text-[#162E4D]">A-</button>
                    <span class="text-slate-300">|</span>
                    <button onclick="setGlobalFontSize('18px')" class="px-1 font-bold hover:text-[#162E4D]">Normal</button>
                    <span class="text-slate-300">|</span>
                    <button onclick="setGlobalFontSize('20px')" class="px-1 font-bold hover:text-[#162E4D]">A+</button>
                </div>

                <a href="{{ route('home') }}" class="hover:text-[#162E4D] font-bold flex items-center gap-1 transition text-xs">
                    <i class="fa-solid fa-house text-[#8FA3B8]"></i> Inicio
                </a>
            </div>
        </div>

        @include('condolencias.partials.esquela-afiche', ['modoPublico' => true])

        <!-- BOTONES DE ACCIÓN: DESCARGAR ESQUELA, CÓMO LLEGAR Y COMPARTIR WHATSAPP -->
        <div class="space-y-2 no-print">
            <div class="flex flex-col sm:flex-row gap-2">
                <!-- Botón Imprimir / Descargar Esquela -->
                <button type="button" onclick="window.print()"
                        class="flex-1 bg-[#162E4D] hover:bg-[#0F2036] text-white py-2.5 px-3 rounded-xl font-bold flex items-center justify-center gap-2 transition text-xs shadow-2xs">
                    <i class="fa-solid fa-print"></i>
                    <span>Descargar / Imprimir Esquela</span>
                </button>

                @php
                    $mapsQuery = urlencode($esquelaLugarVelacion . ', Temuco, Chile');
                    $shareText = urlencode("🕊️ En Memoria de " . $difunto->nombre_completo . ".\nTe invitamos a acompañar a la familia, revisar la esquela oficial y dejar tu mensaje de condolencias en el libro digital de Funeraria Cristo Rey:\n" . url()->current());
                @endphp

                <!-- Botón Compartir Esquela por WhatsApp -->
                <a href="https://wa.me/?text={{ $shareText }}" target="_blank"
                   class="flex-1 bg-[#25D366] hover:bg-[#1EBE5D] text-white py-2.5 px-3 rounded-xl font-bold flex items-center justify-center gap-2 transition text-xs shadow-2xs">
                    <i class="fa-brands fa-whatsapp text-sm"></i>
                    <span>Compartir Esquela</span>
                </a>
            </div>

            <a href="https://www.google.com/maps/search/?api=1&query={{ $mapsQuery }}" target="_blank"
               class="w-full bg-white hover:bg-slate-100 text-[#162E4D] border border-[#DCE3EA] py-2 px-3 rounded-xl font-bold flex items-center justify-center gap-2 transition text-xs shadow-2xs">
                <i class="fa-solid fa-map-location-dot text-[#162E4D]"></i>
                <span>Ver Ubicación del Velatorio en Google Maps</span>
            </a>
        </div>

        <section id="libro-condolencias" class="space-y-6 scroll-mt-6">
        <!-- SECCIÓN INTERACTIVA: VELA VIRTUAL -->
        <div class="bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200 rounded-2xl p-5 flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left no-print">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-100 border border-amber-300 flex items-center justify-center text-2xl text-amber-500 candle-flame shadow-inner">
                    <i class="fa-solid fa-fire"></i>
                </div>
                <div>
                    <h4 class="font-bold text-amber-950 text-sm sm:text-base">Vela Virtual Conmemorativa</h4>
                    <p class="text-xs text-amber-800">
                        <strong class="text-amber-950 font-extrabold text-sm">{{ $libro->velas_virtuales ?? 0 }}</strong> personas han encendido una luz en su memoria.
                    </p>
                </div>
            </div>
            <form action="{{ route('condolencias.vela', $libro->codigo_qr_token) }}" method="POST">
                @csrf
                <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition flex items-center gap-1.5 shadow-sm">
                    <i class="fa-solid fa-fire-flame-curved"></i>
                    <span>Encender Vela</span>
                </button>
            </form>
        </div>

        <!-- ALERTA FLASH DE CONFIRMACIÓN -->
        @if(session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold flex items-center gap-2 shadow-xs no-print">
                <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- FORMULARIO DE ENVÍO DE CONDOLENCIAS -->
        <div id="form-palabras-consuelo" class="space-y-4 pt-2 no-print">
            <div class="flex items-center justify-between pb-2 border-b border-[#DCE3EA]">
                <h3 class="font-serif-title text-base sm:text-lg font-bold text-[#162E4D] flex items-center gap-2">
                    <i class="fa-solid fa-pen-nib text-[#8FA3B8]"></i> Dejar Palabras de Consuelo a la Familia
                </h3>
                <span class="text-xs text-slate-500 font-medium">{{ $totalMensajes }} mensajes</span>
            </div>

            <form action="{{ route('condolencias.store', $libro->codigo_qr_token) }}" method="POST" enctype="multipart/form-data" class="space-y-3.5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#162E4D] uppercase tracking-wider mb-1">
                            Tu Nombre o Familia *
                        </label>
                        <input type="text" name="nombre_visitante" required placeholder="Ej: Familia Osses Troncoso"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EA] focus:outline-none focus:ring-1 focus:ring-[#162E4D] focus:border-[#162E4D] text-xs font-medium">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#162E4D] uppercase tracking-wider mb-1">
                            Vínculo o Parentesco (Opcional)
                        </label>
                        <input type="text" name="parentesco" placeholder="Ej: Amigo de la infancia, Vecinos, Colega"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EA] focus:outline-none focus:ring-1 focus:ring-[#162E4D] focus:border-[#162E4D] text-xs font-medium">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#162E4D] uppercase tracking-wider mb-1">
                        Mensaje para la familia *
                    </label>
                    <textarea name="mensaje" rows="3" required placeholder="Escribe aquí tus recuerdos, oraciones y sinceras condolencias..."
                              class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EA] focus:outline-none focus:ring-1 focus:ring-[#162E4D] focus:border-[#162E4D] text-xs font-medium"></textarea>
                </div>

                <div>
                    <label class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EA] hover:bg-[#F4F7FA] text-slate-700 flex items-center justify-center gap-2 cursor-pointer transition text-xs font-semibold">
                        <i class="fa-solid fa-paperclip text-[#8FA3B8]"></i>
                        <span id="file-label">Adjuntar fotografía de recuerdo (Opcional)</span>
                        <input type="file" name="fotografia" accept="image/*" class="hidden" onchange="document.getElementById('file-label').textContent = this.files[0]?.name || 'Adjuntar fotografía de recuerdo'">
                    </label>
                </div>

                <button type="submit" class="w-full btn-touch py-3 px-4 bg-[#162E4D] hover:bg-[#1E3E66] text-white rounded-xl text-xs font-extrabold flex items-center justify-center gap-2 shadow-xs transition border border-[#8FA3B8]/30">
                    <i class="fa-regular fa-paper-plane text-sm text-[#DCE3EA]"></i>
                    <span>Publicar en el Libro de Condolencias</span>
                </button>
            </form>
        </div>
        </section>

        <!-- MURO DE CONDOLENCIAS ENVIADAS -->
        <div class="mt-8 pt-6 border-t border-[#DCE3EA] space-y-4 no-print">
            <h3 class="font-serif-title text-base sm:text-lg font-bold text-[#162E4D] flex items-center gap-2">
                <i class="fa-solid fa-feather text-[#8FA3B8]"></i> Mensajes y Recuerdos Publicados
            </h3>

            <div class="space-y-3">
                @forelse($libro->mensajes as $msg)
                    <div class="p-4 rounded-2xl bg-[#F4F7FA] border border-[#DCE3EA] space-y-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-[#162E4D]">{{ $msg->nombre_visitante }}</span>
                            @if($msg->parentesco)
                                <span class="px-2 py-0.5 rounded-full bg-[#DCE3EA] text-[#162E4D] text-[10px] font-semibold">{{ $msg->parentesco }}</span>
                            @endif
                        </div>
                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed italic">
                            "{{ $msg->mensaje }}"
                        </p>
                        @if($msg->fotografia)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $msg->fotografia) }}" alt="Fotografía conmemorativa" class="max-h-48 rounded-xl object-cover border border-[#DCE3EA]">
                            </div>
                        @endif
                        <p class="text-[10px] text-slate-400 font-medium text-right">
                            {{ $msg->created_at->diffForHumans() }}
                        </p>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-6">Aún no hay mensajes. Sé el primero en dejar un saludo a la familia.</p>
                @endforelse
            </div>
        </div>

    </div>

    <!-- Script de Accesibilidad -->
    <script>
        function setGlobalFontSize(size) {
            document.documentElement.style.fontSize = size;
            try {
                localStorage.setItem('fcr_font_size', size);
            } catch (e) {}
        }
    </script>
</body>
</html>
