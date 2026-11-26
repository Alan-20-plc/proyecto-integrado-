<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Restringido - Funeraria Cristo Rey</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'DM Sans', sans-serif; background-color: #F4F7FA; color: #162E4D; }
        .font-serif-title { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">
    <div class="max-w-md w-full bg-white rounded-3xl border border-[#DCE3EA] shadow-xl p-8 text-center space-y-6">
        <div class="w-20 h-20 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 flex items-center justify-center text-3xl mx-auto shadow-md">
            <i class="fa-solid fa-shield-halved"></i>
        </div>

        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-rose-700">Acceso Denegado (403)</span>
            <h1 class="font-serif-title text-2xl font-bold text-[#162E4D] mt-1">
                Área Restringida por Rol
            </h1>
            <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                Tu perfil de usuario no posee los permisos necesarios para acceder a este módulo según la política de seguridad RBAC de Funeraria Cristo Rey.
            </p>
        </div>

        <div class="pt-2 flex flex-col sm:flex-row gap-2 justify-center">
            @php
                $destinoHome = route('dashboard');
                if (Auth::check()) {
                    if (Auth::user()->esChofer()) {
                        $destinoHome = route('chofer.inicio');
                    } elseif (Auth::user()->esTaller()) {
                        $destinoHome = route('inventario.index');
                    }
                }
            @endphp
            <a href="{{ $destinoHome }}" class="bg-[#162E4D] hover:bg-[#1E3E66] text-white font-bold px-5 py-3 rounded-xl text-xs transition flex items-center justify-center gap-2 shadow-xs">
                <i class="fa-solid fa-house text-[#DCE3EA]"></i>
                <span>Ir a Mi Panel</span>
            </a>
            <a href="{{ url()->previous() }}" class="bg-white hover:bg-[#F4F7FA] text-[#162E4D] border border-[#DCE3EA] font-bold px-4 py-3 rounded-xl text-xs transition">
                <span>Volver Atrás</span>
            </a>
        </div>

        <div class="pt-4 border-t border-[#DCE3EA] text-[10px] text-slate-400">
            Control de Seguridad RBAC · Funeraria Cristo Rey · Temuco, Chile
        </div>
    </div>
</body>
</html>
