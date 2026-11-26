<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Asignación de Flota – Funeraria Cristo Rey</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #F4F7FA; margin: 0; }
        .phone-frame { max-width: 430px; margin: 0 auto; min-height: 100vh; background: #F4F7FA; box-shadow: 0 10px 40px rgba(22,46,77,0.12); display: flex; flex-direction: column; }
    </style>
</head>
<body class="sm:py-6 flex flex-col items-center justify-start min-h-screen">

    <div class="phone-frame w-full rounded-none sm:rounded-[36px] overflow-hidden relative">

        <!-- HEADER AZUL MARINO #162E4D -->
        <div style="background: #162E4D; border-bottom: 3px solid #8FA3B8;" class="text-white px-6 pt-10 pb-8 text-center rounded-b-3xl shadow-md z-10 relative">
            <div class="w-16 h-16 mx-auto rounded-full mb-3 flex items-center justify-center border-2 bg-white/10 border-[#8FA3B8]/40">
                <i class="fa-solid fa-key text-2xl text-[#DCE3EA]"></i>
            </div>
            <h1 class="text-xl font-extrabold leading-tight text-white">
                Bienvenido, {{ Auth::user()->name ?? 'Conductor' }}
            </h1>
            <p class="text-xs text-[#DCE3EA] mt-2 font-medium max-w-xs mx-auto">
                Antes de iniciar tu jornada y ver tus rutas asignadas, por favor declara el vehículo que vas a operar hoy.
            </p>
        </div>

        <!-- FORMULARIO DE SELECCIÓN -->
        <div class="p-6 flex-1 flex flex-col">
            <form action="{{ route('chofer.asignar_vehiculo') }}" method="POST" class="space-y-5 flex-1 flex flex-col">
                @csrf
                
                <div>
                    <label class="block text-xs font-extrabold text-[#162E4D] uppercase tracking-wide mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-car text-[#8FA3B8]"></i> Vehículos Disponibles en Flota
                    </label>

                    <div class="space-y-3">
                        <!-- Opción 1: Carroza 01 -->
                        <label class="block cursor-pointer">
                            <input type="radio" name="vehiculo_id" value="1" class="peer sr-only" required>
                            <div class="bg-white rounded-2xl p-4 border-2 border-[#DCE3EA] peer-checked:border-[#162E4D] peer-checked:bg-white transition-all flex items-center justify-between shadow-xs">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-[#162E4D] text-[#DCE3EA] flex items-center justify-center">
                                        <i class="fa-solid fa-car-side"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-[#162E4D] text-sm">Carroza 01 (Mercedes-Benz)</p>
                                        <p class="text-[10px] text-slate-500 font-mono">Patente: CR-01-24 • Estado: OK</p>
                                    </div>
                                </div>
                                <div class="w-5 h-5 rounded-full border-2 border-slate-300 peer-checked:border-[#162E4D] peer-checked:bg-[#162E4D] flex items-center justify-center">
                                    <i class="fa-solid fa-check text-white text-[10px] opacity-0 peer-checked:opacity-100"></i>
                                </div>
                            </div>
                        </label>

                        <!-- Opción 2: Carroza 02 -->
                        <label class="block cursor-pointer">
                            <input type="radio" name="vehiculo_id" value="2" class="peer sr-only">
                            <div class="bg-white rounded-2xl p-4 border-2 border-[#DCE3EA] peer-checked:border-[#162E4D] peer-checked:bg-white transition-all flex items-center justify-between shadow-xs">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-[#162E4D] text-[#DCE3EA] flex items-center justify-center">
                                        <i class="fa-solid fa-car-side"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-[#162E4D] text-sm">Carroza 02 (Ford)</p>
                                        <p class="text-[10px] text-slate-500 font-mono">Patente: FR-02-25 • Estado: OK</p>
                                    </div>
                                </div>
                                <div class="w-5 h-5 rounded-full border-2 border-slate-300 peer-checked:border-[#162E4D] peer-checked:bg-[#162E4D] flex items-center justify-center">
                                    <i class="fa-solid fa-check text-white text-[10px] opacity-0 peer-checked:opacity-100"></i>
                                </div>
                            </div>
                        </label>

                        <!-- Opción 3: Van de Apoyo / Convenio -->
                        <label class="block cursor-pointer">
                            <input type="radio" name="vehiculo_id" value="3" class="peer sr-only">
                            <div class="bg-white rounded-2xl p-4 border-2 border-[#DCE3EA] peer-checked:border-[#162E4D] peer-checked:bg-white transition-all flex items-center justify-between shadow-xs">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-[#8FA3B8] text-[#162E4D] flex items-center justify-center">
                                        <i class="fa-solid fa-van-shuttle"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-[#162E4D] text-sm">Vehículo de Apoyo (Convenio)</p>
                                        <p class="text-[10px] text-slate-500 font-mono">Uso excepcional</p>
                                    </div>
                                </div>
                                <div class="w-5 h-5 rounded-full border-2 border-slate-300 peer-checked:border-[#162E4D] peer-checked:bg-[#162E4D] flex items-center justify-center">
                                    <i class="fa-solid fa-check text-white text-[10px] opacity-0 peer-checked:opacity-100"></i>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- ESTADO INICIAL DEL VEHÍCULO -->
                <div class="mt-4">
                    <label class="block text-xs font-extrabold text-[#162E4D] uppercase tracking-wide mb-2 flex items-center gap-2">
                        <i class="fa-solid fa-clipboard-list text-[#8FA3B8]"></i> Reporte Inicial (Opcional)
                    </label>
                    <textarea name="novedades_iniciales" rows="2" class="w-full bg-white border border-[#DCE3EA] rounded-xl p-3 text-xs text-slate-700 focus:ring-1 focus:ring-[#162E4D] focus:border-[#162E4D] focus:outline-none placeholder-slate-400" placeholder="Ej: Neumático bajo, luces fallando, interior sucio... Deja en blanco si todo está OK."></textarea>
                </div>

                <div class="mt-auto pt-6">
                    <button type="submit" class="w-full py-4 rounded-2xl text-sm font-extrabold text-white shadow-md transition-all flex justify-center items-center gap-2 bg-[#162E4D] hover:bg-[#1E3E66] border border-[#8FA3B8]/30">
                        Iniciar Jornada y Ver Rutas
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
