<!DOCTYPE html>
<html lang="es" style="font-size: 18px;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Funeraria Cristo Rey - Sistema de Gestión Integral</title>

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
            } catch(e) {}
        })();
    </script>

    <!-- Favicon Cruz Institucional Funeraria Cristo Rey -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='8' fill='%23162E4D'/><path d='M14 5h4v6h6v4h-6v12h-4V15H8v-4h6V5z' fill='%23DCE3EA'/></svg>">
    <link rel="shortcut icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='8' fill='%23162E4D'/><path d='M14 5h4v6h6v4h-6v12h-4V15H8v-4h6V5z' fill='%23DCE3EA'/></svg>">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        marino: {
                            DEFAULT: '#162E4D',
                            dark: '#0F2036',
                            light: '#1E3E66'
                        },
                        nube: {
                            DEFAULT: '#8FA3B8',
                            light: '#DCE3EA',
                            dark: '#68829C'
                        },
                        fondo: '#F4F7FA',
                        superficie: '#FFFFFF'
                    }
                }
            }
        }
    </script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --page-bg: #F4F7FA;
            --surface: #FFFFFF;
            --marino: #162E4D;
            --marino-dark: #0F2036;
            --nube: #8FA3B8;
            --nube-light: #DCE3EA;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--page-bg);
            color: #162E4D;
        }

        .font-serif-title { font-family: 'Playfair Display', serif; }

        /* MENÚ LATERAL EN AZUL MARINO #162E4D */
        .sidebar-bg {
            background: linear-gradient(180deg, #162E4D 0%, #0F2036 100%) !important;
            border-right: 1px solid #DCE3EA !important;
        }

        .hero-banner {
            background: linear-gradient(100deg, #162E4D 0%, #1E3E66 100%);
            border: 1px solid #DCE3EA;
        }

        .soft-shadow { box-shadow: 0 8px 24px rgba(22, 46, 77, 0.08); }

        ::-webkit-scrollbar { width: 7px; height: 7px; }
        ::-webkit-scrollbar-track { background: var(--page-bg); }
        ::-webkit-scrollbar-thumb { background: #8FA3B8; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #162E4D; }

        @media (max-width: 767px) {
            .desktop-sidebar { display: none; }
            .mobile-topbar { display: flex; }
        }

        @media print {
            #asistente-interno-widget { display: none !important; }
        }
    </style>

    @stack('styles')
</head>

@php
    $usuario = Auth::user();
    $rolActual = $usuario->rol ?? '';
    $esGerencia = $usuario && method_exists($usuario, 'esGerencia') && $usuario->esGerencia();
    $esAdministrativo = in_array($rolActual, ['administrativo', 'secretaria'], true);
    $esLogistica = $rolActual === 'logistica';
    $esChofer = $rolActual === 'chofer';
    $esTaller = $rolActual === 'taller';
@endphp

<body class="min-h-screen flex flex-col bg-[#F4F7FA]">

    <!-- BARRA SUPERIOR INSTITUCIONAL (AZUL MARINO #162E4D Y GRIS NUBE #DCE3EA) -->
    <div class="bg-[#162E4D] border-b border-[#8FA3B8]/30 text-white text-[11px] px-5 md:px-6 py-2 flex flex-wrap items-center justify-between gap-2 z-50">
        <div class="flex flex-wrap items-center gap-3">
            <span class="text-[#DCE3EA] font-extrabold flex items-center">
                <i class="fa-solid fa-cross mr-1.5 text-[#DCE3EA]"></i>
                Funeraria Cristo Rey · Sistema de Gestión Operativa
            </span>
            <span class="hidden md:inline text-[#8FA3B8]">Temuco, Chile</span>
            <span class="bg-white/10 text-[#DCE3EA] border border-white/15 px-2 py-1 rounded-md text-[10px] font-mono">
                <i class="fa-solid fa-server mr-1 text-[#DCE3EA]"></i> Servidor Central Temuco · v2.4 Estable
            </span>
        </div>

        <!-- Accesos de demostración multi-rol y Selector de Accesibilidad -->
        <div class="flex flex-wrap items-center gap-2">
            <!-- Selector Discreto de Accesibilidad Tipográfica (A- | Normal | A+) -->
            <div class="inline-flex items-center gap-1 bg-white/10 px-2.5 py-1 rounded-md border border-white/20 text-xs text-white">
                <span class="text-amber-300 font-bold text-[10px] mr-0.5 flex items-center gap-1">
                    <i class="fa-solid fa-universal-access"></i> Texto:
                </span>
                <button onclick="setGlobalFontSize('16px')" id="app-btn-font-16" class="px-1.5 py-0.2 rounded font-extrabold hover:bg-white/20 transition text-[11px]" title="Tamaño 16px">A-</button>
                <span class="text-white/30">|</span>
                <button onclick="setGlobalFontSize('18px')" id="app-btn-font-18" class="px-1.5 py-0.2 rounded font-extrabold hover:bg-white/20 transition text-[11px]" title="Tamaño Cómodo 18px">Normal</button>
                <span class="text-white/30">|</span>
                <button onclick="setGlobalFontSize('20px')" id="app-btn-font-20" class="px-1.5 py-0.2 rounded font-extrabold hover:bg-white/20 transition text-[11px]" title="Tamaño Grande 20px">A+</button>
            </div>

            <span class="text-white/20 hidden md:inline">|</span>

            <span class="text-[#8FA3B8] hidden lg:inline mr-1">Demostración:</span>
            <a href="{{ route('switch.role', 1) }}" class="px-2 py-1 rounded-md transition {{ $rolActual === 'gerencia' ? 'bg-[#DCE3EA] text-[#162E4D] font-bold shadow-xs' : 'bg-white/10 hover:bg-white/20 text-[#DCE3EA]' }}">Gerencia</a>
            <a href="{{ route('switch.role', 2) }}" class="px-2 py-1 rounded-md transition {{ $esAdministrativo ? 'bg-[#DCE3EA] text-[#162E4D] font-bold shadow-xs' : 'bg-white/10 hover:bg-white/20 text-[#DCE3EA]' }}">Secretaría</a>
            <a href="{{ route('switch.role', 3) }}" class="px-2 py-1 rounded-md transition {{ $esChofer ? 'bg-[#DCE3EA] text-[#162E4D] font-bold shadow-xs' : 'bg-white/10 hover:bg-white/20 text-[#DCE3EA]' }}">Chofer</a>
            <a href="{{ route('switch.role', 6) }}" class="px-2 py-1 rounded-md transition {{ $esTaller ? 'bg-[#DCE3EA] text-[#162E4D] font-bold shadow-xs' : 'bg-white/10 hover:bg-white/20 text-[#DCE3EA]' }}">Taller</a>
        </div>
    </div>

    <div class="flex flex-1 min-h-[calc(100vh-40px)]">

        <!-- MENÚ LATERAL / SIDEBAR (AZUL MARINO #162E4D) -->
        <aside class="desktop-sidebar w-64 sidebar-bg text-white flex-shrink-0 flex flex-col justify-between shadow-xl select-none sticky top-0 h-[calc(100vh-40px)]">
            <div class="overflow-y-auto">
                <div class="pt-6 pb-5 px-5 text-center border-b border-white/10">
                    <div class="relative w-14 h-14 mx-auto mb-3 flex items-center justify-center rounded-2xl bg-white/10 border border-[#8FA3B8]/40">
                        <i class="fa-solid fa-cross text-2xl text-[#DCE3EA]"></i>
                    </div>
                    <h1 class="font-serif-title text-xl font-bold leading-tight tracking-wide text-white">
                        Funeraria<br><span class="text-[#DCE3EA]">Cristo Rey</span>
                    </h1>
                    <p class="text-[10px] text-[#8FA3B8] font-semibold tracking-[.16em] uppercase mt-2">Siempre contigo</p>
                    <p class="text-[10px] text-[#8FA3B8]/75 mt-1">Temuco · Desde 1998</p>
                </div>

                <nav class="space-y-2 mt-5 px-3.5 pb-5 text-[13px] font-medium">

                    <!-- 1. DASHBOARD: GERENCIA Y SECRETARÍA -->
                    @if($esGerencia || $esAdministrativo)
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-white/15 text-white font-bold border-l-4 border-[#8FA3B8]' : 'text-[#DCE3EA] hover:bg-white/10 hover:text-white' }}">
                            <i class="fa-solid fa-house w-5 text-center text-[#8FA3B8]"></i>
                            <span>Dashboard</span>
                        </a>
                    @endif

                    <!-- 2. EXPEDIENTES: GERENCIA Y SECRETARÍA -->
                    @if($esGerencia || $esAdministrativo)
                        <a href="{{ route('expedientes.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('expedientes.*') ? 'bg-white/15 text-white font-bold border-l-4 border-[#8FA3B8]' : 'text-[#DCE3EA] hover:bg-white/10 hover:text-white' }}">
                            <i class="fa-solid fa-folder-open w-5 text-center text-[#8FA3B8]"></i>
                            <span>Expedientes (RUT)</span>
                        </a>
                        <a href="{{ route('papeleo.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('papeleo.*') ? 'bg-white/15 text-white font-bold border-l-4 border-[#8FA3B8]' : 'text-[#DCE3EA] hover:bg-white/10 hover:text-white' }}">
                            <i class="fa-solid fa-file-shield w-5 text-center text-[#8FA3B8]"></i>
                            <span>Historial de Papeleo</span>
                        </a>
                        <a href="{{ route('condolencias.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('condolencias.index') ? 'bg-white/15 text-white font-bold border-l-4 border-[#8FA3B8]' : 'text-[#DCE3EA] hover:bg-white/10 hover:text-white' }}">
                            <i class="fa-solid fa-dove w-5 text-center text-[#8FA3B8]"></i>
                            <span>Formatos de Condolencias</span>
                        </a>
                        <a href="{{ route('servicios.calendario') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('servicios.calendario*') ? 'bg-white/15 text-white font-bold border-l-4 border-[#8FA3B8]' : 'text-[#DCE3EA] hover:bg-white/10 hover:text-white' }}">
                            <i class="fa-regular fa-calendar-days w-5 text-center text-[#8FA3B8]"></i>
                            <span>Calendario Servicios</span>
                        </a>
                    @endif

                    <!-- TALLER Y BODEGA DE URNAS (RUTA EXACTA inventario.index) -->
                    @if($esGerencia || $esAdministrativo || $esTaller)
                        <a href="{{ route('inventario.index') }}" class="flex items-center justify-between gap-2 px-4 py-3 rounded-xl transition {{ request()->routeIs('inventario.*') || request()->routeIs('urnas.*') ? 'bg-white/15 text-white font-bold border-l-4 border-amber-400' : 'text-[#DCE3EA] hover:bg-white/10 hover:text-white' }}">
                            <span class="flex items-center gap-3">
                                <i class="fa-solid fa-shapes w-5 text-center text-amber-400"></i>
                                <span>{{ $esTaller ? 'Bodega y Fabricación' : 'Bodega de Urnas' }}</span>
                            </span>
                            <span class="bg-amber-400/20 text-amber-300 text-[9px] px-2 py-0.5 rounded font-extrabold border border-amber-400/30">OPERACIÓN</span>
                        </a>
                    @endif

                    <!-- SEGUIMIENTO EN RUTA (SUPERVISIÓN) -->
                    @if($esGerencia || $esAdministrativo)
                        <a href="{{ route('monitor.index') }}" class="flex items-center justify-between gap-2 px-4 py-3 rounded-xl transition {{ request()->routeIs('monitor.*') ? 'bg-white/15 text-white font-bold border-l-4 border-emerald-400' : 'text-[#DCE3EA] hover:bg-white/10 hover:text-white' }}">
                            <span class="flex items-center gap-3">
                                <i class="fa-solid fa-route w-5 text-center text-emerald-400"></i>
                                <span>Seguimiento en Ruta</span>
                            </span>
                            <span class="bg-emerald-400/20 text-emerald-300 text-[9px] px-2 py-0.5 rounded font-extrabold border border-emerald-400/30">EN VIVO</span>
                        </a>
                    @endif

                    <!-- 3. CONTROL LOGÍSTICO Y FLOTA (DESTACADO PARA GERENCIA Y SECRETARÍA) -->
                    @if($esGerencia || $esAdministrativo || $esLogistica)
                        <a href="{{ route('logistica.index') }}" class="flex items-center justify-between gap-2 px-4 py-3 rounded-xl transition {{ request()->routeIs('logistica.*') ? 'bg-white/15 text-white font-bold border-l-4 border-[#8FA3B8]' : 'text-[#DCE3EA] hover:bg-white/10 hover:text-white' }}">
                            <span class="flex items-center gap-3">
                                <i class="fa-solid fa-truck-fast w-5 text-center text-[#8FA3B8]"></i>
                                <span>Control Logístico y Flota</span>
                            </span>
                            <span class="bg-[#8FA3B8] text-[#162E4D] text-[9px] px-2 py-1 rounded-md font-extrabold">24/7</span>
                        </a>
                    @endif

                    <!-- 4. FINANZAS: EXCLUSIVO GERENCIA (OCULTO A SECRETARÍA) -->
                    @if($esGerencia)
                        <a href="{{ route('finanzas.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('finanzas.*') ? 'bg-white/15 text-white font-bold border-l-4 border-[#8FA3B8]' : 'text-[#DCE3EA] hover:bg-white/10 hover:text-white' }}">
                            <i class="fa-solid fa-hand-holding-dollar w-5 text-center text-[#8FA3B8]"></i>
                            <span>Finanzas y AFP</span>
                        </a>
                    @endif

                    <!-- 6. PERSONAL Y TURNOS: SOLO GERENCIA -->
                    @if($esGerencia)
                        <a href="{{ route('usuarios.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('usuarios.*') ? 'bg-white/15 text-white font-bold border-l-4 border-[#8FA3B8]' : 'text-[#DCE3EA] hover:bg-white/10 hover:text-white' }}">
                            <i class="fa-solid fa-users-gear w-5 text-center text-[#8FA3B8]"></i>
                            <span>Personal y Turnos</span>
                        </a>
                    @endif
                    @if(in_array(Auth::user()->rol ?? '', ['admin', 'gerencia', 'secretaria']))
    <a href="{{ route('convenios.index') }}"
       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('convenios.*') ? 'bg-amber-400 text-[#090E1A] font-bold' : 'text-slate-300 hover:bg-slate-800/60' }}">
        <i class="fa-solid fa-handshake-angle w-4 text-center"></i>
        <span>Auspicios y Convenios</span>
    </a>
@endif

                    <div class="border-t border-white/15 my-4"></div>

                    <!-- 7. APP MÓVIL: SOLO CHOFER -->
                    @if($esChofer)
                        <a href="{{ route('chofer.inicio') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#DCE3EA] bg-white/10 hover:bg-white/15 font-bold transition">
                            <i class="fa-solid fa-mobile-screen w-5 text-center"></i>
                            <span>Mi Hoja de Ruta</span>
                        </a>
                    @endif
                </nav>
            </div>

            <!-- CERRAR SESIÓN -->
            <div class="p-4 border-t border-white/10 bg-[#0F2036]">
                <div class="flex items-center gap-2 px-2 mb-3">
                    <div class="w-8 h-8 rounded-full bg-[#8FA3B8] text-[#162E4D] flex items-center justify-center font-bold text-xs">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-white truncate">{{ $usuario->name ?? 'Usuario' }}</p>
                        <p class="text-[10px] text-[#8FA3B8]">{{ $usuario->cargo ?? ucfirst($rolActual) }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-[#DCE3EA] hover:bg-white/10 hover:text-white text-xs font-semibold transition">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Cerrar sesión</span>
                    </button>
                </form>
                <p class="text-[9px] text-[#8FA3B8] text-center mt-2 font-mono">Terminal Central Temuco · v2.4 Estable</p>
            </div>
        </aside>

        <!-- CONTENIDO DERECHO -->
        <div class="flex-1 flex flex-col min-w-0">

            <!-- HEADER INTERNO SUPERIOR -->
            <header class="bg-white border-b border-[#DCE3EA] px-5 md:px-8 py-4 flex items-center justify-between gap-4 sticky top-0 z-30 shadow-xs">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-[#DCE3EA] text-[#162E4D] flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-cross"></i>
                    </div>
                    <div class="min-w-0">
                        <h2 class="font-serif-title text-lg md:text-xl font-bold text-[#162E4D] leading-tight">
                            Bienvenido, {{ $usuario->name ?? 'Don Renato Osses' }}
                        </h2>
                        <p class="text-[11px] md:text-xs text-slate-500 truncate">
                            Casa Central: Calle Blanco Encalada #840 · Temuco
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3 md:gap-5 flex-shrink-0">
                    @if($esGerencia || $esAdministrativo)
                        <a href="{{ route('expedientes.index') }}" class="hidden sm:flex items-center gap-2 px-3 py-2 rounded-xl bg-[#F4F7FA] border border-[#8FA3B8]/30 text-[#162E4D] hover:bg-[#DCE3EA] transition text-xs font-bold">
                            <span class="w-2 h-2 rounded-full bg-[#162E4D] animate-pulse"></span>
                            <span>Revisar alertas</span>
                        </a>
                    @endif
                    <div class="flex items-center gap-2 md:gap-3 pl-3 border-l border-[#DCE3EA]">
                        <div class="w-9 h-9 rounded-full bg-[#162E4D] text-[#DCE3EA] flex items-center justify-center text-xs">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                        <div class="hidden sm:block text-xs">
                            <p class="font-bold text-[#162E4D] leading-tight">{{ $usuario->name ?? 'Usuario' }}</p>
                            <p class="text-slate-500 text-[11px]">{{ $usuario->cargo ?? ucfirst($rolActual) }}</p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- LIENZO PRINCIPAL -->
            <main class="p-4 md:p-7 space-y-6 flex-1 overflow-y-auto bg-[#F4F7FA]">

                <!-- BANNER INSTITUCIONAL (AZUL MARINO #162E4D) -->
                <div class="hero-banner rounded-2xl p-5 md:p-6 text-white soft-shadow flex flex-col md:flex-row items-start md:items-center justify-between gap-4 relative overflow-hidden">
                    <div class="flex items-center gap-4 relative z-10">
                        <div class="hidden sm:flex w-14 h-14 rounded-2xl bg-white/10 border border-white/20 items-center justify-center">
                            <i class="fa-solid fa-dove text-2xl text-[#DCE3EA]"></i>
                        </div>
                        <div class="border-l-2 border-[#8FA3B8] pl-4">
                            <p class="text-[10px] uppercase tracking-[.18em] text-[#DCE3EA] font-bold mb-1">Funeraria Cristo Rey</p>
                            <h3 class="font-serif-title text-lg md:text-2xl font-semibold leading-snug text-white">
                                Acompañamiento, serenidad y dignidad.
                            </h3>
                            <p class="text-xs md:text-sm text-[#DCE3EA] mt-1">
                                Estamos contigo y tu familia en cada momento.
                            </p>
                        </div>
                    </div>
                    <div class="relative z-10 bg-[#0F2036]/60 border border-white/20 px-4 py-2.5 rounded-xl text-xs flex items-center gap-2">
                        <i class="fa-regular fa-calendar-check text-[#DCE3EA]"></i>
                        <span class="font-semibold text-white">{{ now()->translatedFormat('l, d \\d\\e F \\d\\e Y') }}</span>
                    </div>
                    <div class="absolute -right-8 -top-12 w-48 h-48 rounded-full border border-white/10"></div>
                    <div class="absolute -right-2 -top-6 w-32 h-32 rounded-full border border-white/10"></div>
                </div>

                <!-- MENSAJES FLASH -->
                @if(session('success'))
                    <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 text-sm px-4 py-3 rounded-xl flex items-center gap-3 shadow-xs">
                        <i class="fa-solid fa-circle-check text-lg"></i>
                        <span class="font-semibold">{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-rose-50 border border-rose-300 text-rose-800 text-sm px-4 py-3 rounded-xl flex items-center gap-3 shadow-xs">
                        <i class="fa-solid fa-triangle-exclamation text-lg"></i>
                        <span class="font-semibold">{{ session('error') }}</span>
                    </div>
                @endif

                @if(session('info'))
                    <div class="bg-blue-50 border border-blue-200 text-blue-900 text-sm px-4 py-3 rounded-xl flex items-center gap-3 shadow-xs">
                        <i class="fa-solid fa-circle-info text-lg"></i>
                        <span class="font-semibold">{{ session('info') }}</span>
                    </div>
                @endif

                <!-- CONTENIDO DE CADA VISTA -->
                @yield('content')

                <!-- FOOTER -->
                <footer class="pt-6 border-t border-[#DCE3EA] text-center text-xs text-slate-500 space-y-1">
                    <p class="font-semibold text-[#162E4D]">
                        Funeraria Cristo Rey · Sistema Web de Gestión Integral
                    </p>
                    <p class="text-[11px] text-slate-400">
                        Funeraria Cristo Rey • Sistema de Gestión Interna • Temuco, Chile
                    </p>
                </footer>

            </main>
        </div>
    </div>

    @stack('scripts')

    <script>
        function setGlobalFontSize(size) {
            document.documentElement.style.fontSize = size;
            try {
                localStorage.setItem('fcr_font_size', size);
            } catch (e) {}

            ['16px', '18px', '20px'].forEach(s => {
                const id = 'app-btn-font-' + parseInt(s);
                const btn = document.getElementById(id);
                if (btn) {
                    if (s === size) {
                        btn.className = 'px-1.5 py-0.2 rounded font-extrabold bg-amber-400 text-slate-950 shadow-2xs text-[11px]';
                    } else {
                        btn.className = 'px-1.5 py-0.2 rounded font-extrabold hover:bg-white/20 transition text-[11px] text-white';
                    }
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            var actual = localStorage.getItem('fcr_font_size') || '18px';
            setGlobalFontSize(actual);
        });
    </script>

    @if(auth()->check() && request()->is('sistema*'))
    <!-- Asistente IA Cristo Rey -->
    <div id="asistente-interno-widget" class="fixed bottom-5 right-5 z-50 flex flex-col items-end">
        <!-- Ventana Conversacional -->
        <div id="asistente-ventana"
             onwheel="event.stopPropagation()"
             class="hidden mb-3 w-[380px] h-[520px] max-w-[calc(100vw-2rem)] bg-white rounded-2xl shadow-2xl border border-[#DCE3EA] overflow-hidden flex flex-col transition-all duration-200">
            <!-- Header -->
            <div class="bg-gradient-to-r from-[#0F2036] via-[#162E4D] to-[#1E3E66] px-4 py-3 flex items-center justify-between border-b-2 border-[#c5a059] shrink-0">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-full bg-[#162E4D] border-2 border-[#c5a059] flex items-center justify-center overflow-hidden p-1 shadow-xs">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="w-full h-full object-contain" aria-label="Funeraria Cristo Rey">
                            <rect width="32" height="32" rx="16" fill="#162E4D"/>
                            <path d="M14 5h4v6h6v4h-6v12h-4V15H8v-4h6V5z" fill="#DCE3EA"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-white leading-tight">Asistente IA Cristo Rey</p>
                        <p class="text-[10px] text-[#DCE3EA]/85">Siempre Contigo • Gestión Interna</p>
                    </div>
                </div>
                <div class="flex items-center gap-1">
                    <button type="button" id="asistente-expand-btn" onclick="toggleExpandirAsistente()" title="Expandir / Contraer ventana"
                            class="text-white/75 hover:text-[#c5a059] transition p-1.5 text-xs">
                        <i id="asistente-expand-icon" class="fa-solid fa-up-right-and-down-left-from-center"></i>
                    </button>
                    <button type="button" onclick="limpiarHistorialIA()" title="Limpiar conversación"
                            class="text-white/75 hover:text-[#c5a059] transition p-1.5 text-xs">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                    <button type="button" onclick="toggleAsistenteWidget()" title="Cerrar asistente"
                            class="text-white/75 hover:text-[#c5a059] transition p-1.5">
                        <i class="fa-solid fa-xmark text-base"></i>
                    </button>
                </div>
            </div>

            <!-- 3 Sugerencias Iniciales Limpias -->
            <div id="asistente-sugerencias" class="bg-[#F4F7FA] px-3 py-2 border-b border-[#DCE3EA] flex flex-wrap gap-1.5 shrink-0">
                <button type="button" onclick="enviarSugerenciaIA('¿Qué urnas tienen stock crítico en bodega?')"
                        class="text-[11px] font-semibold bg-white hover:bg-[#162E4D] hover:text-white text-[#162E4D] border border-[#DCE3EA] rounded-full px-2.5 py-1 transition shadow-2xs">
                    📦 Stock crítico en bodega
                </button>
                <button type="button" onclick="enviarSugerenciaIA('Dame un resumen de los últimos expedientes')"
                        class="text-[11px] font-semibold bg-white hover:bg-[#162E4D] hover:text-white text-[#162E4D] border border-[#DCE3EA] rounded-full px-2.5 py-1 transition shadow-2xs">
                    📋 Últimos expedientes
                </button>
                <button type="button" onclick="enviarSugerenciaIA('¿Cómo creo una tarjeta de condolencia?')"
                        class="text-[11px] font-semibold bg-white hover:bg-[#162E4D] hover:text-white text-[#162E4D] border border-[#DCE3EA] rounded-full px-2.5 py-1 transition shadow-2xs">
                    🕯️ Crear condolencia
                </button>
            </div>

            <!-- Historial de Mensajes -->
            <div id="asistente-mensajes" class="min-h-0 flex-1 overflow-y-auto overscroll-contain p-3.5 space-y-3 bg-white text-xs text-[#162E4D]"></div>

            <!-- Campo de Entrada (Enter para enviar) -->
            <form id="asistente-form" onsubmit="enviarConsultaAsistente(event)"
                  class="p-2.5 bg-[#F4F7FA] border-t border-[#DCE3EA] flex items-center gap-2 shrink-0">
                <input id="asistente-input" type="text" maxlength="1000" autocomplete="off"
                       placeholder="Pregúntale lo que necesites a la IA..."
                       class="flex-1 bg-white border border-[#DCE3EA] focus:border-[#162E4D] focus:outline-none rounded-xl px-3 py-2 text-xs text-[#162E4D] placeholder-slate-400">
                <button id="asistente-btn-enviar" type="submit"
                        class="bg-[#162E4D] hover:bg-[#0F2036] text-white border border-[#c5a059]/60 rounded-xl px-3 py-2 text-xs font-bold transition flex items-center justify-center">
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>
        </div>

        <!-- Botón Flotante -->
        <button type="button" id="asistente-toggle-btn" onclick="toggleAsistenteWidget()"
                class="group flex items-center gap-2.5 bg-[#162E4D] hover:bg-[#0F2036] text-white border-2 border-[#c5a059] rounded-full pl-2 pr-4 py-1.5 shadow-xl transition-all duration-200 hover:scale-105">
            <span class="w-8 h-8 rounded-full bg-[#0F2036] border border-[#c5a059] flex items-center justify-center overflow-hidden p-1">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="w-full h-full object-contain" aria-label="Logo Cristo Rey">
                    <rect width="32" height="32" rx="16" fill="#162E4D"/>
                    <path d="M14 5h4v6h6v4h-6v12h-4V15H8v-4h6V5z" fill="#c5a059"/>
                </svg>
            </span>
            <span class="text-xs font-bold tracking-wide">Asistente IA Cristo Rey</span>
        </button>
    </div>

    <script>
        const FCR_CHAT_KEY = 'fcr_ia_chat_history_v1';

        function obtenerHistorialIA() {
            try {
                const raw = sessionStorage.getItem(FCR_CHAT_KEY);
                return raw ? JSON.parse(raw) : [];
            } catch (e) {
                return [];
            }
        }

        function guardarHistorialIA(lista) {
            try {
                sessionStorage.setItem(FCR_CHAT_KEY, JSON.stringify(lista.slice(-20)));
            } catch (e) {}
        }

        function renderizarBienvenidaIA() {
            const cont = document.getElementById('asistente-mensajes');
            if (!cont) return;
            cont.innerHTML = `
                <div class="bg-[#F4F7FA] border border-[#DCE3EA] rounded-xl rounded-tl-none p-3 leading-relaxed">
                    <p class="font-bold text-[#162E4D] mb-1">¡Hola, {{ auth()->user()->name ?? 'Equipo' }}! ✨</p>
                    <p class="text-slate-600 text-[11px]">Soy el <strong>Asistente IA Cristo Rey</strong>. Puedes preguntarme sobre expedientes, stock de urnas, trámites o cualquier duda del día a día.</p>
                </div>
            `;
        }

        function restaurarChatIA() {
            const cont = document.getElementById('asistente-mensajes');
            if (!cont) return;
            const historial = obtenerHistorialIA();
            renderizarBienvenidaIA();
            historial.forEach(item => {
                if (item.role === 'user') {
                    dibujarBurbujaUsuarioIA(item.text);
                } else {
                    dibujarBurbujaAsistenteIA({
                        tipo: item.tipo || 'info',
                        mensaje: item.text,
                        acciones: item.acciones || []
                    });
                }
            });
        }

        function limpiarHistorialIA() {
            try { sessionStorage.removeItem(FCR_CHAT_KEY); } catch (e) {}
            renderizarBienvenidaIA();
        }

        function toggleAsistenteWidget() {
            const ventana = document.getElementById('asistente-ventana');
            const input = document.getElementById('asistente-input');
            if (!ventana) return;
            ventana.classList.toggle('hidden');
            if (!ventana.classList.contains('hidden') && input) {
                setTimeout(() => input.focus(), 80);
            }
        }

        let asistenteExpandido = false;
        function toggleExpandirAsistente() {
            const ventana = document.getElementById('asistente-ventana');
            const icono = document.getElementById('asistente-expand-icon');
            if (!ventana) return;
            asistenteExpandido = !asistenteExpandido;
            if (asistenteExpandido) {
                ventana.classList.remove('w-[380px]', 'h-[520px]', 'max-w-[calc(100vw-2rem)]');
                ventana.classList.add('w-[560px]', 'h-[78vh]', 'max-w-[92vw]');
                if (icono) icono.className = 'fa-solid fa-down-left-and-up-right-to-center';
            } else {
                ventana.classList.remove('w-[560px]', 'h-[78vh]', 'max-w-[92vw]');
                ventana.classList.add('w-[380px]', 'h-[520px]', 'max-w-[calc(100vw-2rem)]');
                if (icono) icono.className = 'fa-solid fa-up-right-and-down-left-from-center';
            }
        }

        function enviarSugerenciaIA(texto) {
            procesarConsultaIA(texto);
        }

        function enviarConsultaAsistente(event) {
            event.preventDefault();
            const input = document.getElementById('asistente-input');
            if (!input) return;
            const texto = input.value.trim();
            if (!texto) return;
            input.value = '';
            procesarConsultaIA(texto);
        }

        function dibujarBurbujaUsuarioIA(texto) {
            const cont = document.getElementById('asistente-mensajes');
            if (!cont) return;
            const div = document.createElement('div');
            div.className = 'flex justify-end';
            const burbuja = document.createElement('div');
            burbuja.className = 'bg-[#162E4D] text-white rounded-xl rounded-tr-none px-3 py-2 max-w-[85%] text-xs leading-relaxed shadow-2xs';
            burbuja.textContent = texto;
            div.appendChild(burbuja);
            cont.appendChild(div);
            cont.scrollTop = cont.scrollHeight;
        }

        function dibujarBurbujaAsistenteIA(data) {
            const cont = document.getElementById('asistente-mensajes');
            if (!cont) return;

            const bordePorTipo = {
                alerta: 'border-amber-300 bg-amber-50/80',
                exito: 'border-emerald-200 bg-emerald-50/70',
                info: 'border-[#DCE3EA] bg-[#F4F7FA]'
            };
            const estilo = bordePorTipo[data.tipo] || bordePorTipo.info;

            const div = document.createElement('div');
            div.className = 'flex justify-start';

            const burbuja = document.createElement('div');
            burbuja.className = `border ${estilo} rounded-xl rounded-tl-none p-3 max-w-[92%] text-xs text-[#162E4D] leading-relaxed shadow-2xs`;

            const cuerpo = document.createElement('div');
            cuerpo.innerHTML = data.mensaje || 'Sin respuesta.';
            burbuja.appendChild(cuerpo);

            if (Array.isArray(data.acciones) && data.acciones.length > 0) {
                const accionesDiv = document.createElement('div');
                accionesDiv.className = 'mt-2.5 pt-2 border-t border-[#DCE3EA] flex flex-wrap gap-1.5';
                data.acciones.forEach(acc => {
                    const link = document.createElement('a');
                    link.href = acc.url;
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

        async function procesarConsultaIA(texto) {
            const historialPrevio = obtenerHistorialIA().map(m => ({
                role: m.role === 'model' ? 'model' : 'user',
                text: m.rawText || m.text
            }));

            dibujarBurbujaUsuarioIA(texto);

            const historial = obtenerHistorialIA();
            historial.push({ role: 'user', text: texto, rawText: texto });
            guardarHistorialIA(historial);

            const cont = document.getElementById('asistente-mensajes');
            const loadingId = 'asistente-loading-' + Date.now();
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
                const resp = await fetch('{{ route("asistente.consultar") }}', {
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
                    const msgErr = data?.message || `Error HTTP ${resp.status}`;
                    dibujarBurbujaAsistenteIA({ tipo: 'alerta', mensaje: msgErr });
                    return;
                }

                dibujarBurbujaAsistenteIA(data);

                const histActual = obtenerHistorialIA();
                histActual.push({
                    role: 'model',
                    tipo: data.tipo || 'info',
                    text: data.mensaje || '',
                    rawText: (data.mensaje || '').replace(/<[^>]+>/g, ' '),
                    acciones: data.acciones || []
                });
                guardarHistorialIA(histActual);
            } catch (e) {
                document.getElementById(loadingId)?.remove();
                dibujarBurbujaAsistenteIA({
                    tipo: 'alerta',
                    mensaje: 'Error Gemini API: [red] ' + (e?.message || 'Error de conexión.')
                });
            }
        }

        document.addEventListener('DOMContentLoaded', restaurarChatIA);
    </script>
    @endif
</body>
</html>
