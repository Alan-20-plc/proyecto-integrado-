<!DOCTYPE html>
<html lang="es" style="font-size: 18px;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Funeraria Cristo Rey – Portal Oficial Temuco y Padre Las Casas</title>

    <!-- Script de Restauración Inmediata de Tamaño Tipográfico de Accesibilidad -->
    <script>
        (function() {
            try {
                var savedSize = localStorage.getItem('fcr_font_size');
                if (savedSize) {
                    document.documentElement.style.fontSize = savedSize;
                } else {
                    document.documentElement.style.fontSize = '18px';
                }
            } catch (e) {}
        })();
    </script>

    <!-- Favicon Cruz Institucional -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='8' fill='%23162E4D'/><path d='M14 5h4v6h6v4h-6v12h-4V15H8v-4h6V5z' fill='%23DCE3EA'/></svg>">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'DM Sans', sans-serif; background-color: #F8FAFC; color: #1E293B; }
        .font-serif-title { font-family: 'Playfair Display', Georgia, serif; }
        .hero-gradient { background: linear-gradient(135deg, #162E4D 0%, #0F2036 100%); }

        /* Ocultar barra de scroll horizontal en el carrusel de urnas */
        #carrusel-urnas {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        #carrusel-urnas::-webkit-scrollbar {
            display: none;
        }

        #contenedor-servicios {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        #contenedor-servicios::-webkit-scrollbar {
            display: none;
        }

        /* Estilos de Impresión Exclusiva para la Esquela Conmemorativa */
        @media print {
            body * { visibility: hidden !important; }
            #zona-impresion-esquela, #zona-impresion-esquela * { visibility: visible !important; }
            #zona-impresion-esquela {
                position: fixed !important;
                left: 0 !important;
                top: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 20px !important;
                background: white !important;
                box-shadow: none !important;
                border: none !important;
            }
            .no-print { display: none !important; }
            #asistente-publico-widget { display: none !important; }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <!-- BARRA SUPERIOR INSTITUCIONAL Y DE GUARDIA 24/7 (CON SELECTOR DE ACCESIBILIDAD) -->
    <header class="bg-[#0D1B2D] text-white text-xs border-b border-white/10 px-4 py-2">
        <div class="max-w-7xl mx-auto flex flex-col lg:flex-row items-center justify-between gap-2.5">
            <div class="flex flex-wrap items-center gap-3 sm:gap-4 text-slate-300">
                <span class="flex items-center gap-1.5 text-amber-300 font-bold">
                    <i class="fa-solid fa-phone-volume"></i> Guardia 24 Horas: +56 45 221 4567
                </span>
                <span class="hidden md:inline text-slate-400">•</span>
                <span class="hidden md:inline text-slate-300">
                    <i class="fa-solid fa-location-dot text-rose-400 mr-1"></i> Casa Central: Calle Blanco Encalada #840, Temuco
                </span>
            </div>
            
            <div class="flex flex-wrap items-center gap-3">
                <!-- SELECTOR DE ACCESIBILIDAD DE TAMAÑO DE TEXTO (A- | Normal | A+) -->
                <div class="inline-flex items-center gap-1 bg-white/10 px-2.5 py-1 rounded-lg border border-white/20 text-xs">
                    <span class="text-amber-300 font-bold text-[11px] mr-1 flex items-center gap-1">
                        <i class="fa-solid fa-universal-access"></i> <span class="hidden sm:inline">Texto:</span>
                    </span>
                    <button onclick="setGlobalFontSize('16px')" id="btn-font-16" class="px-2 py-0.5 rounded font-extrabold hover:bg-white/20 transition text-[11px]" title="Letra Estándar (16px)">A-</button>
                    <span class="text-white/30">|</span>
                    <button onclick="setGlobalFontSize('18px')" id="btn-font-18" class="px-2 py-0.5 rounded font-extrabold hover:bg-white/20 transition text-[11px]" title="Letra Cómoda Adulto Mayor (18px)">Normal</button>
                    <span class="text-white/30">|</span>
                    <button onclick="setGlobalFontSize('20px')" id="btn-font-20" class="px-2 py-0.5 rounded font-extrabold hover:bg-white/20 transition text-[11px]" title="Letra Grande Accesible (20px)">A+</button>
                </div>

                <span class="text-white/20 hidden sm:inline">|</span>

                <a href="#catalogo-urnas" class="hover:text-amber-300 transition text-xs font-semibold">
                    <i class="fa-solid fa-shapes mr-1 text-[#8FA3B8]"></i> Catálogo de Urnas
                </a>
                <span class="text-white/20">|</span>
                <a href="#velatorios" class="hover:text-amber-300 transition text-xs font-semibold">
                    <i class="fa-solid fa-cross mr-1 text-[#8FA3B8]"></i> Servicios Hoy
                </a>
                <span class="text-white/20">|</span>
                <a href="#convenios" class="hover:text-amber-300 transition text-xs font-semibold">
                    <i class="fa-solid fa-handshake mr-1 text-[#8FA3B8]"></i> Convenios IPS/AFP
                </a>
                <span class="text-white/20">|</span>
                
                @auth
                    <a href="{{ route('dashboard') }}" class="bg-amber-400 hover:bg-amber-300 text-slate-950 px-3 py-1 rounded-lg text-xs font-bold transition flex items-center gap-1.5 shadow-xs">
                        <i class="fa-solid fa-gauge"></i>
                        <span>Panel Sistema</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="bg-white/10 hover:bg-white/20 text-white border border-white/20 px-3 py-1 rounded-lg text-xs font-bold transition flex items-center gap-1.5 shadow-xs">
                        <i class="fa-solid fa-lock text-amber-300"></i>
                        <span>Acceso Intranet</span>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- NAVEGACIÓN PRINCIPAL -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl bg-[#162E4D] text-[#DCE3EA] flex items-center justify-center text-xl shadow-sm border border-[#8FA3B8]/40">
                    <i class="fa-solid fa-cross"></i>
                </div>
                <div>
                    <span class="font-serif-title text-xl sm:text-2xl font-bold text-[#162E4D] leading-none block">
                        Funeraria Cristo Rey
                    </span>
                    <span class="text-xs tracking-widest uppercase font-bold text-slate-500">
                        Siempre Contigo · Temuco y Padre Las Casas
                    </span>
                </div>
            </div>

            <div class="hidden lg:flex items-center gap-6 text-sm font-semibold text-slate-700">
                <a href="#inicio" class="hover:text-[#162E4D] transition">Inicio</a>
                <a href="#catalogo-urnas" class="text-[#162E4D] font-extrabold hover:text-amber-600 transition flex items-center gap-1.5">
                    <i class="fa-solid fa-shapes text-amber-500"></i> Catálogo de Urnas y Ataúdes
                </a>
                <a href="#velatorios" class="hover:text-[#162E4D] transition">Velatorios y Ceremonias</a>
                <a href="#convenios" class="hover:text-[#162E4D] transition">Cuotas Mortuorias (IPS / AFP)</a>
                <a href="#contacto" class="hover:text-[#162E4D] transition">Contacto</a>
            </div>

            <div class="flex items-center gap-2">
                <a href="tel:+56452214567" class="bg-[#162E4D] hover:bg-[#0F2036] text-white px-4 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-2 shadow-xs">
                    <i class="fa-solid fa-headset text-amber-300"></i>
                    <span class="hidden sm:inline">Urgencias 24/7</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section id="inicio" class="hero-gradient text-white py-14 lg:py-18 px-4 relative overflow-hidden">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
            <div class="lg:col-span-7 space-y-4 text-center lg:text-left">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-white/10 text-[#DCE3EA] border border-white/20">
                    <i class="fa-solid fa-award text-amber-400"></i> Tradición, Respeto y Dignidad desde 1998 en La Araucanía
                </span>
                <h1 class="font-serif-title text-3xl sm:text-5xl font-bold leading-tight">
                    Acompañamiento, Serenidad y Dignidad en Cada Momento.
                </h1>
                <p class="text-sm sm:text-base text-slate-300 leading-relaxed max-w-2xl">
                    Brindamos apoyo humano y profesional a las familias de Temuco y Padre Las Casas. Gestión integral de traslados 24/7, catálogo oficial de ataúdes en maderas nobles, capillas velatorias y tramitación 100% asistida de cuotas mortuorias.
                </p>

                <div class="pt-4 flex flex-wrap items-center justify-center lg:justify-start gap-3 text-sm">
                    <a href="#catalogo-urnas" class="bg-amber-400 hover:bg-amber-300 text-slate-950 font-extrabold px-6 py-3.5 rounded-xl shadow-md transition flex items-center gap-2">
                        <i class="fa-solid fa-shapes"></i>
                        <span>Ver Catálogo de Urnas</span>
                    </a>
                    <a href="#velatorios" class="bg-white/10 hover:bg-white/20 text-white font-bold px-6 py-3.5 rounded-xl border border-white/20 transition flex items-center gap-2">
                        <i class="fa-solid fa-magnifying-glass text-[#DCE3EA]"></i>
                        <span>Consultar Velatorios en Curso</span>
                    </a>
                    <a href="https://wa.me/56967294759?text={{ urlencode('Hola Funeraria Cristo Rey, necesito asesoría gratuita para tramitar la Asignación por Muerte IPS o Cuota Mortuoria AFP.') }}" target="_blank"
                       class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-5 py-3.5 rounded-xl transition flex items-center gap-2 shadow-xs">
                        <i class="fa-brands fa-whatsapp text-lg"></i>
                        <span>Asesoría Cuotas IPS / AFP</span>
                    </a>
                </div>
            </div>

            <!-- TARJETA INFORMATIVA / CONTACTO RÁPIDO CON MENSAJE DE WHATSAPP CONTEXTUAL -->
            <div class="lg:col-span-5 bg-white text-slate-800 rounded-3xl p-6 sm:p-8 shadow-2xl border border-white/20 space-y-4">
                <div class="border-b pb-4">
                    <span class="text-xs font-black uppercase tracking-wider text-rose-600 bg-rose-50 px-3 py-1 rounded-md">
                        Atención Inmediata de Urgencia 24/7
                    </span>
                    <h3 class="font-serif-title text-xl sm:text-2xl font-bold text-[#162E4D] mt-2">
                        ¿Necesitas Asistencia Funeraria Ahora?
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Nuestro equipo operativo asiste en el retiro del cuerpo, certificados médicos y traslado inmediato a capilla o domicilio en menos de 30 minutos.
                    </p>
                </div>

                <div class="space-y-3 text-xs sm:text-sm">
                    <div class="flex items-start gap-3 p-3.5 bg-slate-50 rounded-2xl border border-slate-200">
                        <div class="w-9 h-9 rounded-xl bg-[#162E4D] text-[#DCE3EA] flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <strong class="block text-slate-900 font-bold">Teléfono Fijo Central Temuco:</strong>
                            <a href="tel:+56452214567" class="text-base font-extrabold text-[#162E4D] hover:underline font-mono">+56 45 221 4567</a>
                        </div>
                    </div>

                    <!-- BOTÓN WHATSAPP CONTEXTUAL URGENCIAS 24/7 -->
                    <div class="flex items-start gap-3 p-3.5 bg-emerald-50 rounded-2xl border border-emerald-200">
                        <div class="w-9 h-9 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
                            <i class="fa-brands fa-whatsapp text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <strong class="block text-slate-900 font-bold">WhatsApp de Guardia (Asistencia 24 Horas):</strong>
                            <a href="https://wa.me/56967294759?text={{ urlencode('Hola Funeraria Cristo Rey, necesito asistencia funeraria inmediata y orientación para un traslado.') }}"
                               target="_blank" class="text-base font-extrabold text-emerald-700 hover:underline font-mono block">
                                +56 9 6729 4759
                            </a>
                            <span class="text-xs text-emerald-800 font-medium block mt-0.5">
                                <i class="fa-solid fa-bolt text-amber-500 mr-1"></i> Pulsa para solicitar orientación y traslado inmediato
                            </span>
                        </div>
                    </div>

                    <div class="p-3.5 bg-amber-50 rounded-2xl border border-amber-200 text-xs text-amber-950 leading-relaxed">
                        <i class="fa-solid fa-circle-check text-emerald-600 mr-1"></i>
                        <strong>100% de Asesoría Gratuita:</strong> Tramitamos la Asignación por Muerte de IPS ($1.070.000) o Cuota Mortuoria AFP (15 UF) directamente por usted.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 1. CATÁLOGO PÚBLICO DE URNAS Y ATAÚDES (MEJORA 1 & MEJORA 2 VISOR MULTI-IMAGEN) -->
    <!-- ========================================================================= -->
    <section id="catalogo-urnas" class="py-16 px-4 bg-[#F8FAFC] border-b border-slate-200">
        <div class="max-w-7xl mx-auto space-y-8">
            <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-black uppercase tracking-wider text-[#162E4D] bg-[#DCE3EA] px-3 py-1 rounded-md">
                        Catálogo Oficial de Ataúdes
                    </span>
                    <h2 class="font-serif-title text-2xl sm:text-3xl font-bold text-[#162E4D] mt-1">
                        Catálogo de Urnas y Ataúdes
                    </h2>
                    <p class="text-sm text-slate-600 max-w-2xl mt-1">
                        Modelos seleccionados en maderas nobles (Roble, Raulí, Alerce y Pino Oregón), finas terminaciones de tapizado satinado y medidas oficiales reguladas por la Seremi de Salud.
                    </p>
                </div>

                <!-- Filtro de Categorías + Ordenamiento de Urnas -->
                <div class="flex flex-wrap items-center gap-2">
                    <!-- Píldoras de categoría -->
                    <div class="flex flex-wrap items-center gap-1.5 text-xs font-bold">
                        <button onclick="filtrarCategoriaUrnas('todas')" class="btn-filtro-urna active px-3 py-2 rounded-xl bg-[#162E4D] text-white transition shadow-2xs">Todas</button>
                        <button onclick="filtrarCategoriaUrnas('Adulto')" class="btn-filtro-urna px-3 py-2 rounded-xl bg-white text-slate-700 hover:bg-slate-100 border border-slate-200 transition">Adulto</button>
                        <button onclick="filtrarCategoriaUrnas('Tradicional')" class="btn-filtro-urna px-3 py-2 rounded-xl bg-white text-slate-700 hover:bg-slate-100 border border-slate-200 transition">Tradicional</button>
                        <button onclick="filtrarCategoriaUrnas('Especial')" class="btn-filtro-urna px-3 py-2 rounded-xl bg-white text-slate-700 hover:bg-slate-100 border border-slate-200 transition">Especial / XL</button>
                        <button onclick="filtrarCategoriaUrnas('Párvulo')" class="btn-filtro-urna px-3 py-2 rounded-xl bg-white text-slate-700 hover:bg-slate-100 border border-slate-200 transition">Párvulo / Niños</button>
                    </div>
                    <!-- Selector de Ordenamiento por Precio -->
                    <select id="urna-sort-select"
                            onchange="ordenarUrnas()"
                            class="border border-[#DCE3EA] rounded-xl px-3 py-2 text-xs font-semibold text-[#162E4D] bg-white focus:outline-none focus:ring-2 focus:ring-[#c5a059] focus:border-[#c5a059] cursor-pointer shadow-sm hover:border-[#c5a059] transition"
                            style="background-image: url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%23c5a059'%3E%3Cpath fill-rule='evenodd' d='M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z' clip-rule='evenodd'/%3E%3C/svg%3E\"); background-repeat: no-repeat; background-position: right 0.5rem center; background-size: 1.1em; padding-right: 1.9rem; appearance: none;">
                        <option value="destacados">Ordenar: Destacados</option>
                        <option value="mayor">Precio: Mayor a menor</option>
                        <option value="menor">Precio: Menor a mayor</option>
                    </select>
                </div>
            </div>

            <!-- CARRUSEL HORIZONTAL DESLIZABLE DE URNAS EN UNA SOLA FILA -->
            <div class="relative group/carrusel">

                <!-- Botón Flecha Izquierda Flotante (Escritorio) -->
                <button type="button"
                        onclick="deslizarCarruselUrnas(-450)"
                        class="hidden md:flex absolute -left-5 top-1/2 -translate-y-1/2 z-20 w-12 h-12 rounded-full bg-white/95 hover:bg-[#162E4D] text-[#162E4D] hover:text-white shadow-xl border border-slate-200 items-center justify-center transition-all duration-200 hover:scale-110 cursor-pointer select-none"
                        title="Deslizar hacia la izquierda">
                    <i class="fa-solid fa-chevron-left text-base"></i>
                </button>

                <!-- Contenedor Deslizable Horizontal en una Sola Fila -->
                <div id="carrusel-urnas"
                     class="flex overflow-x-auto gap-6 snap-x snap-mandatory scroll-smooth py-3 px-1"
                     style="scrollbar-width: none; -ms-overflow-style: none;">
                    @forelse($urnasPublicas ?? [] as $urnaIndex => $urna)
                        @php
                            $cobertura = $urna->cobertura_ips_afp;
                            $mensajeWaUrna = urlencode("Hola Funeraria Cristo Rey, quisiera consultar disponibilidad y cobertura IPS/AFP para el modelo {$urna->nombre_modelo} (Código: {$urna->codigo_unico}).");
                        @endphp
                        <div class="tarjeta-urna shrink-0 snap-start w-[380px] md:w-[430px] bg-white rounded-3xl border border-slate-200/90 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between overflow-hidden group select-none"
                             data-categoria="{{ $urna->categoria }}"
                             data-precio="{{ (int) $urna->precio }}"
                             data-orden="{{ $urnaIndex }}">
                            
                            <!-- IMAGEN PRINCIPAL CON ZOOM Y ACCESO A GALERÍA -->
                            <div class="relative bg-gradient-to-b from-slate-100 to-slate-200 h-56 overflow-hidden cursor-pointer"
                                 onclick="abrirModalVisorPublico('{{ addslashes($urna->nombre_modelo) }}', '{{ $urna->codigo_unico }}', '{{ addslashes($urna->material ?? 'Madera Noble') }}', {{ json_encode($urna->galeria_urls) }}, '{{ $urna->medidas_completas }}', '{{ number_format($urna->precio, 0, ',', '.') }}', '{{ $cobertura['badge'] }}', '{{ $mensajeWaUrna }}')">
                                
                                <img src="{{ $urna->foto_exterior_url }}" alt="{{ $urna->nombre_modelo }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                
                                <!-- BADGE DE CÓDIGO Y CATEGORÍA -->
                                <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                                    <span class="bg-[#162E4D]/90 backdrop-blur-xs text-white text-[11px] font-mono font-extrabold px-2.5 py-1 rounded-lg shadow-sm">
                                        {{ $urna->codigo_unico }}
                                    </span>
                                    <span class="bg-white/90 backdrop-blur-xs text-slate-800 text-[11px] font-bold px-2.5 py-1 rounded-lg shadow-sm">
                                        {{ $urna->categoria }}
                                    </span>
                                </div>

                                <!-- BOTÓN FLOTANTE: VER DETALLES -->
                                <div class="absolute bottom-3 right-3 bg-white/95 text-slate-900 text-xs font-bold px-3 py-1.5 rounded-xl shadow-md border border-slate-200 flex items-center gap-1.5 group-hover:bg-[#162E4D] group-hover:text-white transition">
                                    <i class="fa-solid fa-camera-rotate text-amber-500"></i>
                                    <span>Ver Detalles de la Urna</span>
                                </div>
                            </div>

                            <!-- CUERPO DE LA FICHA -->
                            <div class="p-6 space-y-4 flex-1 flex flex-col justify-between">
                                <div class="space-y-2">
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="font-serif-title text-xl font-bold text-[#162E4D] leading-tight group-hover:text-amber-800 transition">
                                            {{ $urna->nombre_modelo }}
                                        </h3>
                                    </div>

                                    <!-- ESPECIFICACIONES TÉCNICAS: MADERA Y MEDIDAS OFICIALES -->
                                    <div class="bg-slate-50 rounded-2xl p-3 border border-slate-100 text-xs text-slate-700 space-y-1.5">
                                        <div class="flex items-center justify-between">
                                            <span class="text-slate-500 font-semibold flex items-center gap-1.5">
                                                <i class="fa-solid fa-tree text-amber-700"></i> Tipo de Madera:
                                            </span>
                                            <strong class="text-slate-800">{{ $urna->material ?? 'Madera Noble Tratada' }}</strong>
                                        </div>
                                        <div class="flex items-center justify-between">
                                            <span class="text-slate-500 font-semibold flex items-center gap-1.5">
                                                <i class="fa-solid fa-ruler-combined text-[#162E4D]"></i> Medidas Oficiales:
                                            </span>
                                            <strong class="font-mono text-slate-800">{{ $urna->medidas_completas }}</strong>
                                        </div>
                                    </div>

                                    <!-- PRECIO REFERENCIAL & COBERTURA IPS-AFP -->
                                    <div class="pt-1">
                                        <div class="flex items-baseline justify-between">
                                            <span class="text-xs text-slate-500 font-medium">Precio Referencial:</span>
                                            <span class="font-mono text-2xl font-black text-[#162E4D]">
                                                ${{ number_format($urna->precio, 0, ',', '.') }} <span class="text-xs font-sans font-bold text-slate-500">CLP</span>
                                            </span>
                                        </div>

                                        <!-- BADGE DE COBERTURA IPS / AFP -->
                                        <div class="mt-2 p-2.5 rounded-xl border {{ $cobertura['clase_badge'] }} text-xs font-bold flex items-center gap-2">
                                            <i class="fa-solid fa-circle-check text-sm shrink-0"></i>
                                            <span>{{ $cobertura['badge'] }}</span>
                                        </div>
                                        <p class="text-[11px] text-slate-500 mt-1">
                                            {{ $cobertura['detalle'] }}
                                        </p>
                                    </div>
                                </div>

                                <!-- ACCIONES: BOTÓN CONSULTAR DIRECTA WHATSAPP & BOTÓN VISOR -->
                                <div class="pt-3 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    <button type="button"
                                            onclick="abrirModalVisorPublico('{{ addslashes($urna->nombre_modelo) }}', '{{ $urna->codigo_unico }}', '{{ addslashes($urna->material ?? 'Madera Noble') }}', {{ json_encode($urna->galeria_urls) }}, '{{ $urna->medidas_completas }}', '{{ number_format($urna->precio, 0, ',', '.') }}', '{{ $cobertura['badge'] }}', '{{ $mensajeWaUrna }}')"
                                            class="py-2.5 px-3 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-bold flex items-center justify-center gap-1.5 transition">
                                        <i class="fa-solid fa-eye text-[#162E4D]"></i>
                                        <span>Ver Galería</span>
                                    </button>

                                    <a href="https://wa.me/56967294759?text={{ $mensajeWaUrna }}" target="_blank"
                                       class="py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-extrabold flex items-center justify-center gap-1.5 shadow-sm transition">
                                        <i class="fa-brands fa-whatsapp text-sm"></i>
                                        <span>Consultar</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="w-full p-10 text-center bg-white rounded-3xl border border-slate-200">
                            <i class="fa-solid fa-shapes text-3xl text-slate-400 mb-2"></i>
                            <p class="font-bold text-slate-700">Catálogo en proceso de sincronización con bodega central.</p>
                            <p class="text-xs text-slate-500 mt-1">Consulte disponibilidad inmediata al teléfono de guardia +56 9 6729 4759.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Botón Flecha Derecha Flotante (Escritorio) -->
                <button type="button"
                        onclick="deslizarCarruselUrnas(450)"
                        class="hidden md:flex absolute -right-5 top-1/2 -translate-y-1/2 z-20 w-12 h-12 rounded-full bg-white/95 hover:bg-[#162E4D] text-[#162E4D] hover:text-white shadow-xl border border-slate-200 items-center justify-center transition-all duration-200 hover:scale-110 cursor-pointer select-none"
                        title="Deslizar hacia la derecha">
                    <i class="fa-solid fa-chevron-right text-base"></i>
                </button>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- MODAL VISOR MULTI-IMAGEN LIMPIO PARA EL CATÁLOGO PÚBLICO (MEJORA 2) -->
    <!-- Galería libre N fotos: mini-thumbnails + prev/next + nombre de vista    -->
    <!-- ========================================================================= -->
    <div id="modal-visor-publico" style="display:none;" class="fixed inset-0 z-50 bg-slate-950/85 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-3xl w-full shadow-2xl border border-slate-200 overflow-hidden flex flex-col max-h-[92vh]">
            <!-- Header Modal -->
            <div class="p-5 bg-gradient-to-r from-[#162E4D] to-[#0F2036] text-white flex items-center justify-between border-b border-white/10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white/10 border border-white/20 flex items-center justify-center text-amber-300 text-lg">
                        <i class="fa-solid fa-shapes"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span id="pub-visor-codigo" class="bg-white/20 text-[#DCE3EA] px-2 py-0.5 rounded font-mono text-xs font-bold">URN-0000</span>
                            <span id="pub-visor-material" class="text-xs text-slate-300 font-medium">Roble Seleccionado</span>
                        </div>
                        <h3 id="pub-visor-nombre" class="text-xl font-bold font-serif-title text-white mt-0.5">Nombre de la Urna</h3>
                    </div>
                </div>
                <button onclick="cerrarModalVisorPublico()" class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition text-lg" title="Cerrar">&times;</button>
            </div>

            <!-- Contador de fotos y nombre de perspectiva -->
            <div class="px-5 pt-3 pb-2 bg-slate-100 border-b border-slate-200 flex items-center justify-between gap-2">
                <span id="pub-badge-perspectiva" class="text-xs font-bold text-slate-600 uppercase tracking-wider">Vista Exterior</span>
                <span id="pub-visor-contador" class="text-[11px] font-mono text-slate-400 bg-slate-200 px-2 py-0.5 rounded">1 / 1</span>
            </div>

            <!-- Visor con imagen ampliada + botones prev/next -->
            <div class="relative bg-slate-950 flex items-center justify-center p-4 min-h-[300px] max-h-[420px] overflow-hidden select-none flex-shrink-0">
                <img id="pub-visor-img" src="" alt="Urna" class="max-h-[390px] max-w-full object-contain rounded-xl shadow-2xl transition-all duration-300">

                <!-- Botón ◀ Anterior -->
                <button onclick="navVisorPublico(-1)" id="pub-btn-prev"
                        class="absolute left-4 w-10 h-10 rounded-full bg-slate-900/80 hover:bg-slate-800 text-white flex items-center justify-center transition text-sm shadow-lg border border-white/20" title="Foto anterior">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <!-- Botón ▶ Siguiente -->
                <button onclick="navVisorPublico(1)" id="pub-btn-next"
                        class="absolute right-4 w-10 h-10 rounded-full bg-slate-900/80 hover:bg-slate-800 text-white flex items-center justify-center transition text-sm shadow-lg border border-white/20" title="Foto siguiente">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>

            <!-- Mini-thumbnails de todas las fotos -->
            <div id="pub-visor-thumbs" class="flex gap-2 px-5 py-3 bg-slate-50 border-t border-slate-200 overflow-x-auto" style="scrollbar-width: thin;"></div>

            <!-- Footer con Ficha y Botón de Consulta Dinámica -->
            <div class="p-5 bg-white border-t border-slate-200 flex flex-wrap items-center justify-between gap-4 text-xs">
                <div class="flex items-center gap-4 text-slate-600">
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Medidas Oficiales:</span>
                        <strong id="pub-visor-medidas" class="text-slate-800 font-mono text-sm">200 x 65 x 55 cm</strong>
                    </div>
                    <div class="border-l pl-4 border-slate-200">
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Precio Oficial:</span>
                        <strong id="pub-visor-precio" class="text-[#162E4D] font-mono text-base font-extrabold">$1.450.000</strong>
                    </div>
                    <div class="border-l pl-4 border-slate-200 hidden md:block">
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Cobertura Estimada:</span>
                        <span id="pub-visor-cobertura" class="font-bold text-emerald-700 text-xs">100% Cubierto IPS / AFP</span>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <a id="pub-visor-btn-wa" href="#" target="_blank" class="bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold px-4 py-2.5 rounded-xl text-xs transition flex items-center gap-2 shadow-sm">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>Consultar Disponibilidad</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 2. SECCIÓN: VELATORIOS Y SERVICIOS EN CURSO (OBITUARIO DIGITAL & ESQUELAS) -->
    <!-- ========================================================================= -->
    <section id="velatorios" class="py-14 px-4 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-black uppercase tracking-wider text-amber-700 bg-amber-100 px-3 py-1 rounded-md">
                        Obituario & Servicios en Curso
                    </span>
                    <h2 class="font-serif-title text-2xl sm:text-3xl font-bold text-[#162E4D] mt-1">
                        Información de Velatorios y Horarios de Ceremonia
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500">
                        Consulte los lugares de velatorio, horas de responso y cementerios de destino de las familias acompañadas por Funeraria Cristo Rey.
                    </p>
                </div>

                <div class="w-full md:w-80">
                    <div class="relative">
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3.5 text-slate-400 text-xs"></i>
                        <input type="text" id="filtro-difuntos" oninput="filtrarDifuntos()" placeholder="Buscar por apellido o nombre..."
                               class="w-full pl-9 pr-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm focus:border-[#162E4D] focus:outline-none">
                    </div>
                </div>
            </div>

            <!-- CARRUSEL HORIZONTAL DE SERVICIOS PÚBLICOS -->
            <div class="flex justify-end gap-2" role="group" aria-label="Navegación de velatorios">
                <button id="btn-servicios-anterior"
                        type="button"
                        onclick="deslizarCarruselServicios(-1)"
                        aria-label="Mostrar tarjetas anteriores"
                        aria-controls="contenedor-servicios"
                        disabled
                        class="w-10 h-10 rounded-full bg-white text-[#162E4D] border border-slate-200 shadow-sm hover:bg-[#162E4D] hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 disabled:opacity-40 disabled:cursor-not-allowed transition">
                    <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                </button>
                <button id="btn-servicios-siguiente"
                        type="button"
                        onclick="deslizarCarruselServicios(1)"
                        aria-label="Mostrar tarjetas siguientes"
                        aria-controls="contenedor-servicios"
                        class="w-10 h-10 rounded-full bg-white text-[#162E4D] border border-slate-200 shadow-sm hover:bg-[#162E4D] hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 disabled:opacity-40 disabled:cursor-not-allowed transition">
                    <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                </button>
            </div>

            <div id="contenedor-servicios"
                 class="flex flex-nowrap overflow-x-auto snap-x snap-mandatory scroll-smooth gap-6 pb-4"
                 role="region"
                 aria-label="Tarjetas de información de velatorios">
                @forelse($serviciosPublicos ?? [] as $srv)
                    @php
                        $difunto = $srv->difunto;
                        $fotoUrl = $srv->foto_difunto_url;
                        $lugarVelacion = $srv->libroCondolencias?->esquela_lugar_velacion ?: ($srv->direccion_velatorio ?? 'Casa Central Calle Blanco #840');
                        $destinoFinal = $srv->libroCondolencias?->esquela_destino_final ?: ($difunto?->cementerio_destino ?? 'Cementerio General de Temuco');
                    @endphp
                    <div class="tarjeta-servicio w-full md:w-[calc(50%_-_12px)] lg:w-[calc(33.333%_-_16px)] shrink-0 snap-start bg-[#F8FAFC] rounded-3xl p-5 sm:p-6 border border-slate-200 shadow-sm space-y-4 hover:border-[#162E4D] transition flex flex-col justify-between">
                        
                        <!-- CABECERA: FOLIO Y ESTADO -->
                        <div>
                            <div class="flex items-center justify-between border-b border-slate-200 pb-2.5 mb-3">
                                <span class="text-xs font-mono font-bold text-slate-500">{{ $srv->folio }}</span>
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold 
                                    {{ $srv->estado === 'Finalizado' ? 'bg-slate-200 text-slate-700' : 'bg-emerald-100 text-emerald-800' }}">
                                    {{ $srv->estado === 'Finalizado' ? '✓ Servicio Realizado' : '🕊 En Velatorio / Activo' }}
                                </span>
                            </div>

                            <!-- FOTO CIRCULAR DEL FALLECIDO Y NOMBRE -->
                            <div class="flex items-center gap-3.5">
                                <div class="w-14 h-14 rounded-full overflow-hidden border-2 border-slate-300 shadow-sm shrink-0 bg-slate-200">
                                    <img src="{{ $fotoUrl }}" alt="{{ $difunto?->nombre_completo ?? 'Difunto' }}" class="w-full h-full object-cover">
                                </div>
                                <div class="min-w-0">
                                    <h4 class="nombre-difunto font-serif-title font-bold text-base sm:text-lg text-[#162E4D] leading-snug truncate">
                                        {{ $difunto?->nombre_completo ?? 'Servicio Familiar' }}
                                    </h4>
                                    <p class="text-xs text-slate-500 font-medium mt-0.5">
                                        Fallecimiento: {{ \Carbon\Carbon::parse($srv->fecha_inicio)->translatedFormat('d \\d\\e F \\d\\e Y') }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- COORDENADAS: VELATORIO, CORTEJO Y CEMENTERIO -->
                        <div class="space-y-2 text-xs sm:text-sm text-slate-700 bg-white p-3.5 rounded-2xl border border-slate-100">
                            <div class="flex items-start gap-2">
                                <i class="fa-solid fa-church text-[#8FA3B8] text-sm mt-0.5 shrink-0"></i>
                                <span><strong>Velatorio:</strong> {{ $lugarVelacion }}</span>
                            </div>
                            <div class="flex items-start gap-2">
                                <i class="fa-regular fa-clock text-amber-600 text-sm mt-0.5 shrink-0"></i>
                                <span><strong>Cortejo / Salida:</strong> {{ $srv->hora_esquela_formateada }}</span>
                            </div>
                            <div class="flex items-start gap-2">
                                <i class="fa-solid fa-monument text-slate-500 text-sm mt-0.5 shrink-0"></i>
                                <span><strong>Destino:</strong> {{ $destinoFinal }}</span>
                            </div>
                        </div>

                        <!-- ACCIONES: VER ESQUELA PERSONALIZADA & CONDOLENCIAS -->
                        <div class="pt-3 border-t border-slate-200 flex items-center justify-between gap-2">
                            <a href="{{ route('condolencias.show', $srv->libroCondolencias->codigo_qr_token) }}#esquela-conmemorativa-oficial"
                               class="text-xs font-bold text-[#162E4D] hover:text-amber-800 bg-slate-100 hover:bg-slate-200 px-3 py-1.5 rounded-xl border border-slate-200 flex items-center gap-1.5 transition"
                               aria-label="Ver esquela de {{ $difunto?->nombre_completo ?? 'este servicio' }}">
                                <i class="fa-solid fa-scroll text-amber-600"></i>
                                <span>Ver Esquela</span>
                            </a>

                            <a href="{{ route('condolencias.show', $srv->libroCondolencias->codigo_qr_token) }}#libro-condolencias"
                               class="text-xs font-bold text-rose-700 hover:text-rose-800 bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-xl border border-rose-200 flex items-center gap-1.5 transition">
                                <i class="fa-solid fa-heart text-rose-500"></i>
                                <span>Condolencias</span>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="w-full shrink-0 p-8 text-center bg-white rounded-3xl border border-slate-200">
                        <i class="fa-solid fa-dove text-3xl text-slate-400 mb-2"></i>
                        <p class="font-bold text-slate-700 text-sm">No hay servicios públicos registrados en este momento</p>
                        <p class="text-xs text-slate-500 mt-1">Consulte directamente al teléfono de guardia para información familiar.</p>
                    </div>
                @endforelse
            </div>
            <p id="sin-resultados-servicios" class="hidden text-center text-sm text-slate-500 py-4">
                No se encontraron velatorios para esa búsqueda.
            </p>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- MODAL ESQUELA CONMEMORATIVA PERSONALIZADA (MEJORA 5) -->
    <!-- ========================================================================= -->
    <div id="modal-esquela-publica" style="display:none;" class="fixed inset-0 z-50 bg-slate-950/85 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-xl w-full shadow-2xl border border-slate-200 overflow-hidden flex flex-col max-h-[95vh]">
            
            <!-- Barra Superior del Modal -->
            <div class="px-5 py-3 bg-[#162E4D] text-white flex items-center justify-between border-b border-white/10 no-print">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-scroll text-amber-300"></i>
                    <span class="text-xs font-bold uppercase tracking-wider">Esquela Conmemorativa Oficial</span>
                </div>
                <button onclick="cerrarModalEsquelaPublica()" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-lg transition">&times;</button>
            </div>

            <!-- LIENZO DINÁMICO DE LA ESQUELA CONMEMORATIVA SEGÚN EL BOCETO -->
            <div class="overflow-y-auto p-4 sm:p-6 bg-slate-100 flex items-center justify-center">
                
                <div id="zona-impresion-esquela" class="w-full max-w-md rounded-3xl p-6 sm:p-8 text-center shadow-xl border-4 transition-all duration-300 relative space-y-4">
                    
                    <!-- Adorno Superior -->
                    <div id="esq-adorno-top" class="text-3xl">🕊️</div>

                    <!-- Encabezado Memorial -->
                    <div>
                        <span id="esq-subtitulo-sup" class="text-xs font-extrabold uppercase tracking-[0.2em] opacity-80 block">Ha partido a la presencia del Señor</span>
                        <h2 id="esq-nombre-fallecido" class="font-serif-title text-2xl sm:text-3xl font-bold mt-1 leading-tight">Nombre Completo</h2>
                        <p id="esq-fechas" class="text-xs mt-1 font-medium opacity-90">Fallecimiento: 24 de Noviembre de 2026</p>
                    </div>

                    <!-- Retrato Ovalado / Circular del Fallecido -->
                    <div class="py-2 flex justify-center">
                        <div id="esq-marco-foto" class="w-28 h-28 sm:w-32 sm:h-32 rounded-full overflow-hidden border-4 shadow-xl mx-auto bg-slate-200">
                            <img id="esq-img-fallecido" src="" alt="Fallecido" class="w-full h-full object-cover">
                        </div>
                    </div>

                    <!-- Cita o Lema Memorial -->
                    <div class="px-2">
                        <p id="esq-lema" class="text-xs sm:text-sm italic font-serif leading-relaxed opacity-95">
                            «El Señor es mi pastor, nada me faltará. En lugares de delicados pastos me hará descansar.»
                        </p>
                    </div>

                    <!-- Coordenadas del Velatorio y Sepultación -->
                    <div id="esq-caja-datos" class="rounded-2xl p-4 text-xs sm:text-sm text-left space-y-2 border">
                        <div>
                            <span class="block text-[10px] uppercase font-bold opacity-75">Lugar de Velación:</span>
                            <strong id="esq-lugar-velatorio" class="block font-bold">Capilla Sagrada Familia, Temuco</strong>
                        </div>
                        <div class="grid grid-cols-2 gap-2 pt-1 border-t border-current/15">
                            <div>
                                <span class="block text-[10px] uppercase font-bold opacity-75">Salida Cortejo:</span>
                                <strong id="esq-hora-salida" class="block font-bold">15:00 hrs</strong>
                            </div>
                            <div>
                                <span class="block text-[10px] uppercase font-bold opacity-75">Destino Final:</span>
                                <strong id="esq-cementerio" class="block font-bold">Cementerio General</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Pie Institucional -->
                    <div class="pt-2 border-t border-current/20 flex items-center justify-between text-[11px] opacity-75 font-semibold">
                        <span>Funeraria Cristo Rey · Temuco</span>
                        <span>Siempre Contigo</span>
                    </div>
                </div>
            </div>

            <!-- Botones de Acción (Descargar / Compartir) -->
            <div class="p-4 bg-white border-t border-slate-200 flex flex-wrap items-center justify-between gap-2 text-xs no-print">
                <button type="button" onclick="imprimirEsquela()" class="bg-[#162E4D] hover:bg-[#0F2036] text-white font-bold px-4 py-2.5 rounded-xl transition flex items-center gap-2 shadow-xs">
                    <i class="fa-solid fa-print"></i>
                    <span>Descargar / Imprimir Esquela</span>
                </button>

                <div class="flex items-center gap-2">
                    <a id="esq-btn-wa" href="#" target="_blank" class="bg-[#25D366] hover:bg-[#1EBE5D] text-white font-extrabold px-4 py-2.5 rounded-xl transition flex items-center gap-2 shadow-xs">
                        <i class="fa-brands fa-whatsapp text-base"></i>
                        <span>Compartir por WhatsApp</span>
                    </a>
                    <button type="button" onclick="cerrarModalEsquelaPublica()" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold px-3 py-2.5 rounded-xl transition">
                        Cerrar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 3. SECCIÓN: CONVENIOS PREVISIONALES (IPS Y AFP) CON WHATSAPP CONTEXTUAL -->
    <!-- ========================================================================= -->
    <section id="convenios" class="py-16 px-4 bg-[#F1F5F9] border-b border-slate-200">
        <div class="max-w-7xl mx-auto space-y-8">
            <div class="text-center max-w-2xl mx-auto">
                <span class="text-xs font-black uppercase tracking-wider text-blue-800 bg-blue-100 px-3 py-1 rounded-md">
                    Beneficios y Subsidios del Estado de Chile
                </span>
                <h2 class="font-serif-title text-2xl sm:text-3xl font-bold text-[#162E4D] mt-1">
                    Gestión Gratuita de Cuotas Mortuorias y Asignaciones
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-2">
                    En Funeraria Cristo Rey nos encargamos de todo el trámite ante el Instituto de Previsión Social (IPS) o su Administradora de Fondos de Pensiones (AFP).
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs sm:text-sm">
                <!-- Tarjeta IPS -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-3 flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-900 flex items-center justify-center text-xl font-bold">
                            <i class="fa-solid fa-landmark"></i>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-[#162E4D]">Asignación por Muerte IPS</h3>
                        <p class="text-2xl font-mono font-black text-blue-900">$1.070.000 <span class="text-xs text-slate-500 font-sans font-normal">Aporte Estatal</span></p>
                        <p class="text-slate-600 leading-relaxed text-xs">
                            Beneficio legal para pensionados de la PGU, ex-cajas de previsión (Canaempu, SSS, etc.) o subsidios estatales. Cubre la totalidad o gran parte del plan funerario.
                        </p>
                    </div>
                    <div class="pt-3 border-t border-slate-100">
                        <a href="https://wa.me/56967294759?text={{ urlencode('Hola Funeraria Cristo Rey, necesito asesoría gratuita para tramitar la Asignación por Muerte IPS o Cuota Mortuoria AFP.') }}" target="_blank"
                           class="w-full bg-blue-900 hover:bg-blue-800 text-white font-bold py-2.5 px-3 rounded-xl transition flex items-center justify-center gap-2 text-xs">
                            <i class="fa-brands fa-whatsapp"></i> Consultar Asesoría IPS
                        </a>
                    </div>
                </div>

                <!-- Tarjeta AFP -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-3 flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-800 flex items-center justify-center text-xl font-bold">
                            <i class="fa-solid fa-piggy-bank"></i>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-[#162E4D]">Cuota Mortuoria AFP (15 UF)</h3>
                        <p class="text-2xl font-mono font-black text-amber-800">15 UF <span class="text-xs text-slate-500 font-sans font-normal">(~$592.500 CLP)</span></p>
                        <p class="text-slate-600 leading-relaxed text-xs">
                            Aporte legal financiado con el saldo del afiliado o pensionado en AFP Provida, Habitat, Capital, PlanVital, Cuprum o Modelo. Cobro contra factura oficial.
                        </p>
                    </div>
                    <div class="pt-3 border-t border-slate-100">
                        <a href="https://wa.me/56967294759?text={{ urlencode('Hola Funeraria Cristo Rey, necesito asesoría gratuita para tramitar la Asignación por Muerte IPS o Cuota Mortuoria AFP.') }}" target="_blank"
                           class="w-full bg-amber-600 hover:bg-amber-500 text-white font-bold py-2.5 px-3 rounded-xl transition flex items-center justify-center gap-2 text-xs">
                            <i class="fa-brands fa-whatsapp"></i> Consultar Asesoría AFP
                        </a>
                    </div>
                </div>

                <!-- Tarjeta Fuerzas Armadas y Convenios -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-3 flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-slate-100 text-[#162E4D] flex items-center justify-center text-xl font-bold">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-[#162E4D]">Capredena, Dipreca y Seguros</h3>
                        <p class="text-2xl font-mono font-black text-slate-900">100% <span class="text-xs text-slate-500 font-sans font-normal">Asesoría Legal</span></p>
                        <p class="text-slate-600 leading-relaxed text-xs">
                            Convenios y liquidación para personal activo y en retiro de Fuerzas Armadas, Carabineros y PDI. Activación de seguros de desgravamen y mutualidades.
                        </p>
                    </div>
                    <div class="pt-3 border-t border-slate-100">
                        <a href="https://wa.me/56967294759?text={{ urlencode('Hola Funeraria Cristo Rey, necesito orientación sobre convenios Capredena, Dipreca o seguros de vida.') }}" target="_blank"
                           class="w-full bg-[#162E4D] hover:bg-[#0F2036] text-white font-bold py-2.5 px-3 rounded-xl transition flex items-center justify-center gap-2 text-xs">
                            <i class="fa-brands fa-whatsapp"></i> Consultar Convenios
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER INSTITUCIONAL -->
    <footer id="contacto" class="bg-[#0D1B2D] text-white text-xs sm:text-sm pt-12 pb-8 px-4 border-t border-white/10 mt-auto">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-8 pb-8 border-b border-white/10">
            <div class="space-y-3 md:col-span-2">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-white/10 text-[#DCE3EA] flex items-center justify-center text-base border border-white/20">
                        <i class="fa-solid fa-cross"></i>
                    </div>
                    <span class="font-serif-title text-xl font-bold text-white">Funeraria Cristo Rey</span>
                </div>
                <p class="text-slate-300 max-w-md leading-relaxed text-xs sm:text-sm">
                    Acompañamiento, serenidad y dignidad para las familias de Temuco, Padre Las Casas y toda la Región de La Araucanía. Servicio 24 horas los 365 días del año.
                </p>
            </div>

            <div class="space-y-2 text-xs sm:text-sm">
                <h4 class="font-bold text-white uppercase text-xs tracking-wider text-amber-400">Casa Central</h4>
                <p class="text-slate-300">Calle Blanco Encalada #840</p>
                <p class="text-slate-300">Temuco, Región de La Araucanía</p>
                <p class="text-slate-300">Capillas Velatorias Sagrada Familia</p>
            </div>

            <div class="space-y-2 text-xs sm:text-sm">
                <h4 class="font-bold text-white uppercase text-xs tracking-wider text-amber-400">Contacto Directo</h4>
                <p class="text-slate-300">Teléfono: +56 45 221 4567</p>
                <p class="text-slate-300">Móvil Urgencias: +56 9 6729 4759</p>
                <div class="pt-2">
                    <a href="{{ route('login') }}" class="text-amber-300 hover:text-white underline font-bold flex items-center gap-1 text-xs">
                        <i class="fa-solid fa-lock text-xs"></i> Acceso a Intranet de Trabajadores
                    </a>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto pt-6 flex flex-col sm:flex-row items-center justify-between text-slate-400 text-xs gap-2">
            <p>© {{ date('Y') }} Funeraria Cristo Rey Temuco. Todos los derechos reservados.</p>
            <p>Sistema de Gestión Operativa v2.4 · Accesibilidad Integrada</p>
        </div>
    </footer>

    <!-- JAVASCRIPT: ACCESIBILIDAD, VISOR DE URNAS, FILTROS Y ESQUELAS -->
    <script>
        // 1. CONTROL DE ESCALADO TIPOGRÁFICO GLOBAL (16px | 18px | 20px)
        function setGlobalFontSize(size) {
            document.documentElement.style.fontSize = size;
            try {
                localStorage.setItem('fcr_font_size', size);
            } catch (e) {}

            // Actualizar estilo activo de botones
            ['16px', '18px', '20px'].forEach(s => {
                const id = 'btn-font-' + parseInt(s);
                const btn = document.getElementById(id);
                if (btn) {
                    if (s === size) {
                        btn.className = 'px-2 py-0.5 rounded font-extrabold bg-amber-400 text-slate-950 shadow-xs text-[11px]';
                    } else {
                        btn.className = 'px-2 py-0.5 rounded font-extrabold hover:bg-white/20 transition text-[11px]';
                    }
                }
            });
        }

        // Resaltar botón activo al cargar
        document.addEventListener('DOMContentLoaded', function() {
            var actual = localStorage.getItem('fcr_font_size') || '18px';
            setGlobalFontSize(actual);
        });

        // 2. FILTRADO DE SERVICIOS / OBITUARIO
        function filtrarDifuntos() {
            const input = document.getElementById('filtro-difuntos').value.toLocaleLowerCase('es-CL').trim();
            const contenedor = document.getElementById('contenedor-servicios');
            const tarjetas = contenedor.querySelectorAll('.tarjeta-servicio');
            let resultadosVisibles = 0;

            tarjetas.forEach(tarjeta => {
                const nombre = tarjeta.querySelector('.nombre-difunto').textContent.toLocaleLowerCase('es-CL');
                const coincide = nombre.includes(input);
                tarjeta.style.display = coincide ? '' : 'none';
                resultadosVisibles += coincide ? 1 : 0;
            });

            const avisoSinResultados = document.getElementById('sin-resultados-servicios');
            if (avisoSinResultados) {
                avisoSinResultados.classList.toggle('hidden', tarjetas.length === 0 || resultadosVisibles > 0);
            }

            contenedor.scrollTo({ left: 0, behavior: 'smooth' });
            actualizarEstadoCarruselServicios();
        }

        function actualizarEstadoCarruselServicios() {
            const contenedor = document.getElementById('contenedor-servicios');
            if (!contenedor) return;

            const maxScroll = Math.max(0, contenedor.scrollWidth - contenedor.clientWidth);
            const botonAnterior = document.getElementById('btn-servicios-anterior');
            const botonSiguiente = document.getElementById('btn-servicios-siguiente');

            if (botonAnterior) botonAnterior.disabled = contenedor.scrollLeft <= 1;
            if (botonSiguiente) botonSiguiente.disabled = maxScroll <= 1 || contenedor.scrollLeft >= maxScroll - 1;
        }

        function deslizarCarruselServicios(direccion) {
            const contenedor = document.getElementById('contenedor-servicios');
            if (!contenedor) return;

            const primeraTarjetaVisible = Array.from(contenedor.querySelectorAll('.tarjeta-servicio'))
                .find(tarjeta => getComputedStyle(tarjeta).display !== 'none');
            const anchoTarjeta = primeraTarjetaVisible?.getBoundingClientRect().width || contenedor.clientWidth;
            const espacio = parseFloat(getComputedStyle(contenedor).gap) || 0;

            contenedor.scrollBy({
                left: direccion * (anchoTarjeta + espacio),
                behavior: 'smooth'
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const contenedor = document.getElementById('contenedor-servicios');
            if (!contenedor) return;

            contenedor.addEventListener('scroll', actualizarEstadoCarruselServicios, { passive: true });
            window.addEventListener('resize', actualizarEstadoCarruselServicios);
            actualizarEstadoCarruselServicios();
        });

        // 3. CARRUSEL HORIZONTAL DE URNAS Y ATAÚDES (DESLIZAMIENTO SUAVE)
        function deslizarCarruselUrnas(offset) {
            const contenedor = document.getElementById('carrusel-urnas');
            if (contenedor) {
                contenedor.scrollBy({ left: offset, behavior: 'smooth' });
            }
        }

        // 3.1 FILTRADO DE CATEGORÍAS + ORDENAMIENTO EN CATÁLOGO DE URNAS

        // Categoría activa actual (para que el sort la respete)
        let _categoriaActivaUrnas = 'todas';

        function filtrarCategoriaUrnas(categoria) {
            _categoriaActivaUrnas = categoria;

            // Actualizar estilos de los botones de categoría
            const botones = document.querySelectorAll('.btn-filtro-urna');
            botones.forEach(b => {
                b.classList.remove('bg-[#162E4D]', 'text-white', 'shadow-2xs');
                b.classList.add('bg-white', 'text-slate-700');
            });
            event.target.classList.add('bg-[#162E4D]', 'text-white', 'shadow-2xs');
            event.target.classList.remove('bg-white', 'text-slate-700');

            // Aplicar filtro+orden juntos
            _aplicarFiltroYOrden();
        }

        function ordenarUrnas() {
            _aplicarFiltroYOrden();
        }

        function _aplicarFiltroYOrden() {
            const carrusel = document.getElementById('carrusel-urnas');
            if (!carrusel) return;

            const sort = (document.getElementById('urna-sort-select') || {}).value || 'destacados';
            const tarjetas = Array.from(carrusel.querySelectorAll('.tarjeta-urna'));

            // 1. Ordenar las tarjetas según criterio
            if (sort === 'mayor' || sort === 'menor') {
                tarjetas.sort((a, b) => {
                    const pa = parseInt(a.getAttribute('data-precio') || '0', 10);
                    const pb = parseInt(b.getAttribute('data-precio') || '0', 10);
                    return sort === 'mayor' ? pb - pa : pa - pb;
                });
                // Re-insertar en el DOM en el nuevo orden
                tarjetas.forEach(t => carrusel.appendChild(t));
            } else {
                // "destacados": restaurar orden original del servidor (data-orden)
                tarjetas.sort((a, b) => {
                    const oa = parseInt(a.getAttribute('data-orden') || '0', 10);
                    const ob = parseInt(b.getAttribute('data-orden') || '0', 10);
                    return oa - ob;
                });
                tarjetas.forEach(t => carrusel.appendChild(t));
            }

            // 2. Mostrar/ocultar según categoría activa
            carrusel.querySelectorAll('.tarjeta-urna').forEach(t => {
                const catUrna = t.getAttribute('data-categoria');
                if (_categoriaActivaUrnas === 'todas' || catUrna === _categoriaActivaUrnas) {
                    t.style.display = 'flex';
                } else {
                    t.style.display = 'none';
                }
            });

            // 3. Resetear scroll al inicio
            carrusel.scrollTo({ left: 0, behavior: 'smooth' });
        }

        // 4. MODAL VISOR MULTI-IMAGEN — Galería libre N fotos
        let pubGaleria    = [];   // Array de URLs
        let pubIdxActual  = 0;

        // Labels descriptivos según índice (0=exterior, 1=interior, resto=detalle)
        function pubLabelFoto(idx, total) {
            if (total <= 1) return 'Foto Principal';
            if (idx === 0) return 'Vista Exterior (Cofre Cerrado)';
            if (idx === 1) return 'Vista Interior y Tapizado';
            return 'Detalle Fotográfico #' + idx;
        }

        function abrirModalVisorPublico(nombre, codigo, material, galeria, medidas, precio, cobertura, waQuery) {
            document.getElementById('pub-visor-nombre').textContent    = nombre;
            document.getElementById('pub-visor-codigo').textContent    = codigo;
            document.getElementById('pub-visor-material').textContent  = material || 'Madera Noble Tratada';
            document.getElementById('pub-visor-medidas').textContent   = medidas  || '200 x 65 x 55 cm';
            document.getElementById('pub-visor-precio').textContent    = '$' + precio + ' CLP';
            document.getElementById('pub-visor-cobertura').textContent = cobertura || '100% Cubierto IPS / AFP';
            document.getElementById('pub-visor-btn-wa').href           = 'https://wa.me/56967294759?text=' + waQuery;

            // Acepta tanto un array JSON como dos strings legacy (fotoExt, fotoInt)
            if (Array.isArray(galeria)) {
                pubGaleria = galeria.filter(Boolean);
            } else {
                // fallback legacy: se recibe fotoExt como string y fotoInt sería 5to arg
                pubGaleria = [galeria].filter(Boolean);
            }

            pubIdxActual = 0;
            _renderVisorPublico();
            document.getElementById('modal-visor-publico').style.display = 'flex';
        }

        function _renderVisorPublico() {
            const total = pubGaleria.length;
            const url   = pubGaleria[pubIdxActual] || '';
            const imgEl = document.getElementById('pub-visor-img');

            // Imagen principal
            if (imgEl) {
                if (total === 0) {
                    imgEl.removeAttribute('src');
                    imgEl.alt = 'Sin fotografías disponibles';
                } else {
                    imgEl.src = url;
                    imgEl.alt = 'Fotografía de urna';
                }
            }

            // Badge de perspectiva
            document.getElementById('pub-badge-perspectiva').textContent = total > 0 ? pubLabelFoto(pubIdxActual, total) : 'Sin fotografías';

            // Contador
            const ctr = document.getElementById('pub-visor-contador');
            if (ctr) ctr.textContent = total > 0 ? ((pubIdxActual + 1) + ' / ' + total) : '0 / 0';

            // Visibilidad botones prev/next
            const btnPrev = document.getElementById('pub-btn-prev');
            const btnNext = document.getElementById('pub-btn-next');
            if (btnPrev) btnPrev.style.display = total > 1 ? 'flex' : 'none';
            if (btnNext) btnNext.style.display = total > 1 ? 'flex' : 'none';

            // Mini-thumbnails
            const thumbs = document.getElementById('pub-visor-thumbs');
            if (thumbs) {
                thumbs.innerHTML = '';
                if (total > 1) {
                    pubGaleria.forEach(function(src, i) {
                        var th = document.createElement('button');
                        th.type = 'button';
                        th.title = pubLabelFoto(i, total);
                        th.onclick = function() { pubIdxActual = i; _renderVisorPublico(); };
                        th.className = 'shrink-0 w-14 h-14 rounded-xl overflow-hidden border-2 transition ' +
                            (i === pubIdxActual ? 'border-[#162E4D] shadow-md' : 'border-slate-200 hover:border-slate-400');
                        var img = document.createElement('img');
                        img.src = src;
                        img.className = 'w-full h-full object-cover';
                        th.appendChild(img);
                        thumbs.appendChild(th);
                    });
                }
            }
        }

        function navVisorPublico(dir) {
            pubIdxActual = (pubIdxActual + dir + pubGaleria.length) % pubGaleria.length;
            _renderVisorPublico();
        }

        // Alias de compatibilidad con el botón "Alternar" del footer
        function alternarPerspectivaPublica() { navVisorPublico(1); }
        function cambiarPerspectivaPublica(tipo) {
            var idx = tipo === 'interior' ? 1 : 0;
            pubIdxActual = Math.min(idx, pubGaleria.length - 1);
            _renderVisorPublico();
        }

        function cerrarModalVisorPublico() {
            document.getElementById('modal-visor-publico').style.display = 'none';
        }

        // 5. MODAL ESQUELA CONMEMORATIVA PERSONALIZADA (4 BOCETOS)
        const plantillasEsquelaConfig = {
            'clasico_palomas': {
                adorno: '🕊️',
                lema: '«El Señor es mi pastor, nada me faltará. En lugares de delicados pastos me hará descansar.»',
                claseLienzo: 'bg-gradient-to-b from-slate-50 via-white to-slate-100 text-slate-800 border-slate-300 ring-2 ring-slate-200',
                claseMarco: 'rounded-full border-4 border-slate-300 shadow-md ring-4 ring-white',
                claseCaja: 'bg-white/80 border-slate-200 text-slate-800'
            },
            'solemne_dorado': {
                adorno: '⚜️',
                lema: '«En honra y gratitud a una vida colmada de amor, rectitud y dignidad humana.»',
                claseLienzo: 'bg-gradient-to-b from-[#0A1626] via-[#162E4D] to-[#0A1626] text-amber-200 border-amber-400 ring-4 ring-amber-400/30',
                claseMarco: 'rounded-full border-4 border-amber-400 shadow-xl ring-4 ring-amber-500/40',
                claseCaja: 'bg-black/30 border-amber-500/40 text-amber-100'
            },
            'cruz_tradicional': {
                adorno: '✝',
                lema: '«Yo soy la resurrección y la vida; el que cree en mí, aunque esté muerto, vivirá.» — Juan 11:25',
                claseLienzo: 'bg-gradient-to-b from-[#F8FAFC] via-[#EEF2F6] to-[#E2E8F0] text-[#162E4D] border-[#162E4D] ring-2 ring-[#8FA3B8]',
                claseMarco: 'rounded-full border-4 border-[#162E4D] shadow-md ring-4 ring-white',
                claseCaja: 'bg-white border-slate-300 text-slate-800'
            },
            'sobrio_laico': {
                adorno: '🌿',
                lema: '«Su memoria florece en cada recuerdo, obra sincera y corazón que tuvo la fortuna de conocerle.»',
                claseLienzo: 'bg-gradient-to-b from-[#FDFBF7] via-[#F4EFEA] to-[#EBE4DC] text-[#292524] border-stone-400 ring-2 ring-stone-300',
                claseMarco: 'rounded-2xl border-4 border-stone-400 shadow-md ring-4 ring-white',
                claseCaja: 'bg-white/70 border-stone-300 text-stone-900'
            }
        };

        function abrirModalEsquelaPublica(nombre, fecha, velatorio, hora, cementerio, fotoUrl, plantilla, urlCondolencias) {
            const conf = plantillasEsquelaConfig[plantilla] || plantillasEsquelaConfig['clasico_palomas'];

            document.getElementById('esq-nombre-fallecido').textContent = nombre;
            document.getElementById('esq-fechas').textContent = 'Fallecimiento: ' + fecha;
            document.getElementById('esq-lugar-velatorio').textContent = velatorio;
            document.getElementById('esq-hora-salida').textContent = hora;
            document.getElementById('esq-cementerio').textContent = cementerio;
            document.getElementById('esq-img-fallecido').src = fotoUrl;

            document.getElementById('esq-adorno-top').textContent = conf.adorno;
            document.getElementById('esq-lema').textContent = conf.lema;

            const lienzo = document.getElementById('zona-impresion-esquela');
            lienzo.className = 'w-full max-w-md rounded-3xl p-6 sm:p-8 text-center shadow-xl border-4 transition-all duration-300 relative space-y-4 ' + conf.claseLienzo;

            const marco = document.getElementById('esq-marco-foto');
            marco.className = 'w-28 h-28 sm:w-32 sm:h-32 overflow-hidden mx-auto ' + conf.claseMarco;

            const caja = document.getElementById('esq-caja-datos');
            caja.className = 'rounded-2xl p-4 text-xs sm:text-sm text-left space-y-2 ' + conf.claseCaja;

            // Enlace dinámico de WhatsApp para compartir esquela
            const linkCond = urlCondolencias || window.location.href;
            const textoShare = "🕊️ Esquela Conmemorativa en Memoria de " + nombre + ".\nVelatorio: " + velatorio + "\nCortejo: " + hora + " hacia " + cementerio + ".\nPuedes dejar tus condolencias y encender una vela virtual aquí:\n" + linkCond;
            document.getElementById('esq-btn-wa').href = 'https://wa.me/?text=' + encodeURIComponent(textoShare);

            document.getElementById('modal-esquela-publica').style.display = 'flex';
        }

        function cerrarModalEsquelaPublica() {
            document.getElementById('modal-esquela-publica').style.display = 'none';
        }

        function imprimirEsquela() {
            window.print();
        }
    </script>

    <!-- Asistente de Orientación 24/7 - Funeraria Cristo Rey (Portal Público) -->
    <div id="asistente-publico-widget"
         class="fixed bottom-5 right-5 z-50 no-print flex flex-col items-end"
         style="position: fixed; bottom: 1.25rem; right: 1.25rem; z-index: 50;">
        <!-- Ventana de Chat -->
        <div id="asistente-pub-ventana"
             class="hidden mb-3 w-[380px] h-[520px] max-w-[calc(100vw-2rem)] bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col transition-all duration-200">
            <!-- Header Azul Marino + Dorado -->
            <div class="bg-gradient-to-r from-[#0F2036] via-[#162E4D] to-[#1E3E66] px-4 py-3 flex items-center justify-between border-b-2 border-[#c5a059] shrink-0">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-full bg-[#162E4D] border-2 border-[#c5a059] flex items-center justify-center overflow-hidden p-1 shadow-xs">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="w-full h-full object-contain" aria-label="Funeraria Cristo Rey">
                            <rect width="32" height="32" rx="16" fill="#162E4D"/>
                            <path d="M14 5h4v6h6v4h-6v12h-4V15H8v-4h6V5z" fill="#DCE3EA"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-white leading-tight">Asistente Cristo Rey</p>
                        <p class="text-[10px] text-slate-200/85">Atención y Orientación 24/7</p>
                    </div>
                </div>
                <div class="flex items-center gap-1">
                    <button type="button" onclick="toggleExpandirAsistentePublico()" title="Expandir / Contraer ventana"
                            class="text-white/75 hover:text-[#c5a059] transition p-1.5 text-xs">
                        <i id="asistente-pub-expand-icon" class="fa-solid fa-up-right-and-down-left-from-center"></i>
                    </button>
                    <button type="button" onclick="limpiarHistorialPublico()" title="Limpiar conversación"
                            class="text-white/75 hover:text-[#c5a059] transition p-1.5 text-xs">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                    <button type="button" onclick="toggleAsistentePublico()" title="Cerrar asistente"
                            class="text-white/75 hover:text-[#c5a059] transition p-1.5">
                        <i class="fa-solid fa-xmark text-base"></i>
                    </button>
                </div>
            </div>

            <!-- 3 Preguntas Frecuentes de Orientación Familiar -->
            <div class="bg-slate-50 px-3 py-2 border-b border-slate-200 flex flex-wrap gap-1.5 shrink-0">
                <button type="button" onclick="enviarConsultaRapidaPublica('¿Qué trámites se hacen primero?')"
                        class="text-[11px] font-semibold bg-white hover:bg-[#162E4D] hover:text-white text-[#162E4D] border border-slate-200 rounded-full px-2.5 py-1 transition shadow-xs">
                    📋 ¿Qué trámites se hacen primero?
                </button>
                <button type="button" onclick="enviarConsultaRapidaPublica('¿Cómo funciona la cuota mortuoria IPS/AFP?')"
                        class="text-[11px] font-semibold bg-white hover:bg-[#162E4D] hover:text-white text-[#162E4D] border border-slate-200 rounded-full px-2.5 py-1 transition shadow-xs">
                    💰 ¿Cómo funciona la cuota mortuoria IPS/AFP?
                </button>
                <button type="button" onclick="enviarConsultaRapidaPublica('Dirección y contacto 24/7')"
                        class="text-[11px] font-semibold bg-white hover:bg-[#162E4D] hover:text-white text-[#162E4D] border border-slate-200 rounded-full px-2.5 py-1 transition shadow-xs">
                    📍 Dirección y contacto 24/7
                </button>
            </div>

            <!-- Mensajes -->
            <div id="asistente-pub-mensajes" class="flex-1 overflow-y-auto p-3.5 space-y-3 bg-white text-xs text-[#162E4D]"></div>

            <!-- Formulario -->
            <form onsubmit="enviarConsultaPublica(event)"
                  class="p-2.5 bg-slate-50 border-t border-slate-200 flex items-center gap-2 shrink-0">
                <input id="asistente-pub-input" type="text" maxlength="600" autocomplete="off"
                       placeholder="Escríbenos tu consulta aquí..."
                       class="flex-1 bg-white border border-slate-200 focus:border-[#162E4D] focus:outline-none rounded-xl px-3 py-2 text-xs text-[#162E4D] placeholder-slate-400">
                <button type="submit"
                        class="bg-[#162E4D] hover:bg-[#0F2036] text-white border border-[#c5a059]/60 rounded-xl px-3 py-2 text-xs font-bold transition flex items-center justify-center">
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>
        </div>

        <!-- Botón Flotante -->
        <button type="button" onclick="toggleAsistentePublico()"
                class="flex items-center gap-2.5 bg-[#162E4D] hover:bg-[#0F2036] text-white border-2 border-[#c5a059] rounded-full pl-2 pr-4 py-1.5 shadow-2xl transition-all duration-200 hover:scale-105">
            <span class="w-8 h-8 rounded-full bg-[#0F2036] border border-[#c5a059] flex items-center justify-center overflow-hidden p-1">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="w-full h-full object-contain" aria-label="Logo Cristo Rey">
                    <rect width="32" height="32" rx="16" fill="#162E4D"/>
                    <path d="M14 5h4v6h6v4h-6v12h-4V15H8v-4h6V5z" fill="#c5a059"/>
                </svg>
            </span>
            <span class="text-xs font-bold tracking-wide">Asistente Cristo Rey 24/7</span>
        </button>
    </div>

    <script>
        const FCR_PUB_CHAT_KEY = 'fcr_pub_ia_chat_v1';

        function obtenerHistorialPublico() {
            try {
                const raw = sessionStorage.getItem(FCR_PUB_CHAT_KEY);
                return raw ? JSON.parse(raw) : [];
            } catch (e) {
                return [];
            }
        }

        function guardarHistorialPublico(lista) {
            try {
                sessionStorage.setItem(FCR_PUB_CHAT_KEY, JSON.stringify(lista.slice(-16)));
            } catch (e) {}
        }

        function renderizarBienvenidaPublica() {
            const cont = document.getElementById('asistente-pub-mensajes');
            if (!cont) return;
            cont.innerHTML = `
                <div class="bg-slate-50 border border-slate-200 rounded-xl rounded-tl-none p-3 leading-relaxed">
                    <p class="font-bold text-[#162E4D] mb-1">Bienvenido a Funeraria Cristo Rey 🕊️</p>
                    <p class="text-slate-600 text-[11px]">Estamos contigo las <strong>24 horas</strong> para orientarte en cada paso. Puedes elegir una pregunta frecuente o escribirnos directamente.</p>
                </div>
            `;
        }

        function restaurarChatPublico() {
            const historial = obtenerHistorialPublico();
            renderizarBienvenidaPublica();
            historial.forEach(item => {
                if (item.role === 'user') {
                    agregarBurbujaUsuarioPublica(item.text);
                } else {
                    agregarBurbujaAsistentePublica({
                        tipo: item.tipo || 'info',
                        mensaje: item.text,
                        acciones: item.acciones || []
                    });
                }
            });
        }

        function limpiarHistorialPublico() {
            try { sessionStorage.removeItem(FCR_PUB_CHAT_KEY); } catch (e) {}
            renderizarBienvenidaPublica();
        }

        function toggleAsistentePublico() {
            const ventana = document.getElementById('asistente-pub-ventana');
            const input = document.getElementById('asistente-pub-input');
            if (!ventana) return;
            ventana.classList.toggle('hidden');
            if (!ventana.classList.contains('hidden') && input) {
                setTimeout(() => input.focus(), 80);
            }
        }

        let asistentePubExpandido = false;
        function toggleExpandirAsistentePublico() {
            const ventana = document.getElementById('asistente-pub-ventana');
            const icono = document.getElementById('asistente-pub-expand-icon');
            if (!ventana) return;
            asistentePubExpandido = !asistentePubExpandido;
            if (asistentePubExpandido) {
                ventana.classList.remove('w-[380px]', 'h-[520px]', 'max-w-[calc(100vw-2rem)]');
                ventana.classList.add('w-[560px]', 'h-[78vh]', 'max-w-[92vw]');
                if (icono) icono.className = 'fa-solid fa-down-left-and-up-right-to-center';
            } else {
                ventana.classList.remove('w-[560px]', 'h-[78vh]', 'max-w-[92vw]');
                ventana.classList.add('w-[380px]', 'h-[520px]', 'max-w-[calc(100vw-2rem)]');
                if (icono) icono.className = 'fa-solid fa-up-right-and-down-left-from-center';
            }
        }

        function enviarConsultaRapidaPublica(texto) {
            procesarConsultaPublica(texto);
        }

        function enviarConsultaPublica(event) {
            event.preventDefault();
            const input = document.getElementById('asistente-pub-input');
            if (!input) return;
            const texto = input.value.trim();
            if (!texto) return;
            input.value = '';
            procesarConsultaPublica(texto);
        }

        function agregarBurbujaUsuarioPublica(texto) {
            const cont = document.getElementById('asistente-pub-mensajes');
            if (!cont) return;
            const div = document.createElement('div');
            div.className = 'flex justify-end';
            const burbuja = document.createElement('div');
            burbuja.className = 'bg-[#162E4D] text-white rounded-xl rounded-tr-none px-3 py-2 max-w-[85%] text-xs leading-relaxed shadow-xs';
            burbuja.textContent = texto;
            div.appendChild(burbuja);
            cont.appendChild(div);
            cont.scrollTop = cont.scrollHeight;
        }

        function agregarBurbujaAsistentePublica(data) {
            const cont = document.getElementById('asistente-pub-mensajes');
            if (!cont) return;

            const div = document.createElement('div');
            div.className = 'flex justify-start';

            const burbuja = document.createElement('div');
            burbuja.className = 'border border-slate-200 bg-slate-50 rounded-xl rounded-tl-none p-3 max-w-[92%] text-xs text-[#162E4D] leading-relaxed shadow-xs';

            const cuerpo = document.createElement('div');
            cuerpo.innerHTML = data.mensaje || 'Sin respuesta.';
            burbuja.appendChild(cuerpo);

            if (Array.isArray(data.acciones) && data.acciones.length > 0) {
                const accionesDiv = document.createElement('div');
                accionesDiv.className = 'mt-2.5 pt-2 border-t border-slate-200 flex flex-wrap gap-1.5';
                data.acciones.forEach(acc => {
                    const link = document.createElement('a');
                    link.href = acc.url;
                    if (acc.external) {
                        link.target = '_blank';
                        link.rel = 'noopener';
                    }
                    link.className = 'inline-flex items-center gap-1 bg-[#162E4D] hover:bg-[#0F2036] text-white border border-[#c5a059]/70 text-[11px] font-semibold px-2.5 py-1 rounded-lg transition';
                    link.textContent = acc.texto;
                    accionesDiv.appendChild(link);
                });
                burbuja.appendChild(accionesDiv);
            }

            div.appendChild(burbuja);
            cont.appendChild(div);
            cont.scrollTop = cont.scrollHeight;
        }

        async function procesarConsultaPublica(texto) {
            const historialPrevio = obtenerHistorialPublico().map(m => ({
                role: m.role === 'model' ? 'model' : 'user',
                text: m.rawText || m.text
            }));

            agregarBurbujaUsuarioPublica(texto);

            const hist = obtenerHistorialPublico();
            hist.push({ role: 'user', text: texto, rawText: texto });
            guardarHistorialPublico(hist);

            const cont = document.getElementById('asistente-pub-mensajes');
            const loadingId = 'asistente-pub-loading-' + Date.now();
            if (cont) {
                const loadingDiv = document.createElement('div');
                loadingDiv.id = loadingId;
                loadingDiv.className = 'text-[11px] text-slate-500 italic px-1 flex items-center gap-1.5';
                loadingDiv.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin text-[#c5a059]"></i> <span>Escribiendo...</span>';
                cont.appendChild(loadingDiv);
                cont.scrollTop = cont.scrollHeight;
            }

            try {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const resp = await fetch('{{ route("asistente.publico.consultar") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    body: JSON.stringify({
                        consulta: texto,
                        historial: historialPrevio
                    })
                });

                document.getElementById(loadingId)?.remove();

                const data = await resp.json().catch(() => null);
                if (!resp.ok || !data) {
                    agregarBurbujaAsistentePublica({
                        tipo: 'alerta',
                        mensaje: 'No pudimos procesar tu consulta en este momento. Puedes escribirnos directo al WhatsApp 24/7 (+56 9 6729 4759).'
                    });
                    return;
                }

                agregarBurbujaAsistentePublica(data);

                const histActual = obtenerHistorialPublico();
                histActual.push({
                    role: 'model',
                    tipo: data.tipo || 'info',
                    text: data.mensaje || '',
                    rawText: (data.mensaje || '').replace(/<[^>]+>/g, ' '),
                    acciones: data.acciones || []
                });
                guardarHistorialPublico(histActual);
            } catch (e) {
                document.getElementById(loadingId)?.remove();
                agregarBurbujaAsistentePublica({
                    tipo: 'alerta',
                    mensaje: 'Error de conexión. Para atención inmediata 24/7 escríbenos al WhatsApp +56 9 6729 4759.'
                });
            }
        }

        document.addEventListener('DOMContentLoaded', restaurarChatPublico);
    </script>
</body>
</html>
