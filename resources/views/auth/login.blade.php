<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso al Sistema - Funeraria Cristo Rey</title>
    <!-- Favicon Cruz Institucional Funeraria Cristo Rey -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='8' fill='%23162E4D'/><path d='M14 5h4v6h6v4h-6v12h-4V15H8v-4h6V5z' fill='%23DCE3EA'/></svg>">
    <link rel="shortcut icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='8' fill='%23162E4D'/><path d='M14 5h4v6h6v4h-6v12h-4V15H8v-4h6V5z' fill='%23DCE3EA'/></svg>">
    <!-- Tailwind CSS v3 via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, rgba(22, 46, 77, 0.86) 0%, rgba(15, 32, 54, 0.90) 100%),
                        url('{{ asset('images/portada-cristo-rey.png') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            color: #162E4D;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .font-serif-title {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>
<body>

<div class="w-full max-w-5xl bg-white rounded-3xl border border-[#DCE3EA] shadow-2xl overflow-hidden grid grid-cols-1 lg:grid-cols-12 min-h-[580px]">
    
    <!-- PANEL IZQUIERDO INSTITUCIONAL (AZUL MARINO #162E4D SOLEMNE ERP DE ESCRITORIO) -->
    <div class="lg:col-span-5 bg-gradient-to-b from-[#162E4D] via-[#10233A] to-[#0A1626] text-white p-8 md:p-10 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-[#8FA3B8]/30 relative overflow-hidden">
        <div class="relative z-10">
            <div class="w-16 h-16 rounded-2xl bg-white/10 border border-[#8FA3B8]/50 flex items-center justify-center text-3xl text-[#DCE3EA] shadow-lg mb-6">
                <i class="fa-solid fa-cross"></i>
            </div>
            
            <h1 class="font-serif-title text-3xl font-bold tracking-wide text-white leading-tight">
                Funeraria<br><span class="text-[#DCE3EA]">Cristo Rey</span>
            </h1>
            <p class="text-xs text-[#8FA3B8] font-bold tracking-[.18em] uppercase mt-2">
                Siempre Contigo · Desde 1998
            </p>
            <p class="text-xs text-[#DCE3EA]/80 mt-1">
                Casa Central: Blanco Encalada #510, Temuco
            </p>

            <div class="mt-8 space-y-3">
                <div class="flex items-center gap-3 text-xs text-slate-300">
                    <span class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center text-amber-300 text-xs">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </span>
                    <span>Bodega de Urnas y Fabricación</span>
                </div>
                <div class="flex items-center gap-3 text-xs text-slate-300">
                    <span class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center text-emerald-300 text-xs">
                        <i class="fa-solid fa-truck-fast"></i>
                    </span>
                    <span>Control de Flota y Hojas de Ruta</span>
                </div>
                <div class="flex items-center gap-3 text-xs text-slate-300">
                    <span class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center text-sky-300 text-xs">
                        <i class="fa-solid fa-users-gear"></i>
                    </span>
                    <span>Personal y Turnos 24/7</span>
                </div>
            </div>
        </div>

        <div class="relative z-10 pt-8 mt-6 border-t border-white/10">
            <span class="inline-flex items-center gap-2 bg-white/10 text-[#DCE3EA] px-3 py-1.5 rounded-xl text-[10px] font-mono border border-white/15">
                <i class="fa-solid fa-server text-[#8FA3B8]"></i> Servidor Central Temuco · v2.4 Estable
            </span>
            <p class="text-[10px] text-slate-400 mt-2">
                Terminal Corporativo Seguro · Conexión TLS 1.3
            </p>
        </div>
    </div>

    <!-- PANEL DERECHO: FORMULARIO Y DEMOSTRACIÓN DE ROLES -->
    <div class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-between bg-white">
        
        <div>
            <div class="flex items-center justify-between pb-4 border-b border-[#DCE3EA] mb-6">
                <div>
                    <h2 class="font-serif-title text-xl font-bold text-[#162E4D]">Acceso al Sistema</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Gestión Interna de Funeraria Cristo Rey</p>
                </div>
                <a href="{{ route('home') }}" class="text-[11px] font-bold text-[#162E4D] bg-[#F4F7FA] hover:bg-[#DCE3EA] border border-[#DCE3EA] px-3 py-1.5 rounded-xl transition flex items-center gap-1.5 shadow-2xs">
                    <i class="fa-solid fa-arrow-left text-[#8FA3B8]"></i>
                    <span>Volver al Sitio Web</span>
                </a>
            </div>

            @if($errors->any())
                <div class="mb-4 bg-rose-50 border border-rose-300 text-rose-800 p-3 rounded-xl text-xs font-semibold">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-extrabold uppercase text-[#162E4D] mb-1">
                            <i class="fa-solid fa-id-card text-[#8FA3B8] mr-1"></i> RUT o Correo
                        </label>
                        <input type="text" id="rut_input" name="email" value="renato@cristorey.cl" required placeholder="Ej: 10.432.118-5 o correo" class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EA] text-xs font-medium focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold uppercase text-[#162E4D] mb-1">
                            <i class="fa-solid fa-user-tag text-[#8FA3B8] mr-1"></i> Perfil / Cargo
                        </label>
                        <select id="cargo_input" name="cargo" class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EA] text-xs bg-white focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] focus:outline-none font-semibold">
                            <option value="gerencia">Gerente General (Don Renato Osses)</option>
                            <option value="administrativo">Secretaría / Administración (Carolina Morales)</option>
                            <option value="chofer">Chofer Móvil 01 (Carlos Muñoz)</option>
                            <option value="chofer_2">Chofer Móvil 02 (Pedro Sandoval)</option>
                            <option value="taller">Taller y Fabricación (Matías Riquelme)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-extrabold uppercase text-[#162E4D] mb-1">
                        <i class="fa-solid fa-lock text-[#8FA3B8] mr-1"></i> Contraseña / PIN de Acceso
                    </label>
                    <input type="password" id="pin_input" name="password" value="admin123" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EA] text-xs font-medium focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] focus:outline-none">
                </div>

                <button type="submit" class="w-full bg-[#162E4D] hover:bg-[#1E3E66] text-white border border-[#8FA3B8]/40 font-black py-3 rounded-xl text-xs uppercase tracking-wider transition shadow-md flex items-center justify-center gap-2">
                    <i class="fa-solid fa-right-to-bracket text-[#DCE3EA]"></i>
                    <span>Ingresar al Sistema Seguro</span>
                </button>
            </form>

            <!-- BOTONES DE ACCESO RÁPIDO PARA EVALUACIÓN DOCENTE -->
            <div class="mt-6 pt-5 border-t border-[#DCE3EA] space-y-2">
                <span class="text-[10.5px] font-extrabold uppercase tracking-wide text-slate-500 block text-center">
                    ⚡ Demostración de Roles para el Docente (1 Clic)
                </span>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs">
                    <button type="button" onclick="rellenar('renato@cristorey.cl', 'gerencia')" class="bg-[#F4F7FA] hover:bg-[#DCE3EA] border border-[#DCE3EA] p-2.5 rounded-xl text-left transition shadow-2xs">
                        <strong class="text-[#162E4D] block font-bold text-xs">👑 Don Renato</strong>
                        <span class="text-[10px] text-slate-500 font-semibold">Gerente General</span>
                    </button>
                    <button type="button" onclick="rellenar('secretaria@cristorey.cl', 'administrativo')" class="bg-[#F4F7FA] hover:bg-[#DCE3EA] border border-[#DCE3EA] p-2.5 rounded-xl text-left transition shadow-2xs">
                        <strong class="text-[#162E4D] block font-bold text-xs">📋 Carolina</strong>
                        <span class="text-[10px] text-slate-500 font-semibold">Secretaría</span>
                    </button>
                    <button type="button" onclick="rellenar('chofer@cristorey.cl', 'chofer')" class="bg-[#F4F7FA] hover:bg-[#DCE3EA] border border-[#DCE3EA] p-2.5 rounded-xl text-left transition shadow-2xs">
                        <strong class="text-[#162E4D] block font-bold text-xs">🚐 Chofer 1</strong>
                        <span class="text-[10px] text-emerald-700 font-semibold">Carlos Muñoz</span>
                    </button>
                    <button type="button" onclick="rellenar('chofer2@cristorey.cl', 'chofer_2')" class="bg-[#F4F7FA] hover:bg-[#DCE3EA] border border-[#DCE3EA] p-2.5 rounded-xl text-left transition shadow-2xs">
                        <strong class="text-[#162E4D] block font-bold text-xs">🚐 Chofer 2</strong>
                        <span class="text-[10px] text-emerald-700 font-semibold">Pedro Sandoval</span>
                    </button>
                </div>
                <button type="button" onclick="rellenar('taller@cristorey.cl', 'taller')" class="w-full bg-[#F4F7FA] hover:bg-[#DCE3EA] border border-[#DCE3EA] p-2.5 rounded-xl text-left transition shadow-2xs flex items-center justify-between">
                    <div>
                        <strong class="text-[#162E4D] block font-bold text-xs">🔨 Matías Riquelme</strong>
                        <span class="text-[10px] text-slate-500 font-semibold">Taller y Fabricación de Ataúdes</span>
                    </div>
                    <span class="text-[10px] bg-amber-100 text-amber-800 border border-amber-300 px-2 py-0.5 rounded font-bold">Bodega Física</span>
                </button>
            </div>
        </div>

        <div class="text-center pt-4 border-t border-[#DCE3EA] mt-4">
            <span class="text-[10px] text-slate-400 font-medium">
                Funeraria Cristo Rey · Sistema de Gestión Interna · Temuco, Chile
            </span>
        </div>

    </div>

</div>

<script>
    function rellenar(email, cargo) {
        document.getElementById('rut_input').value = email;
        document.getElementById('cargo_input').value = cargo;
        document.getElementById('pin_input').value = 'admin123';
    }
</script>

</body>
</html>
