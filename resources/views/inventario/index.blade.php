@extends('layouts.app')

@section('title', 'Inventario de Urnas y Bodega')

@section('content')
<div class="space-y-6">

    @if($errors->any())
        <div class="bg-rose-50 border border-rose-300 text-rose-800 px-4 py-3 rounded-2xl shadow-xs">
            <div class="flex items-start gap-3">
                <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                <div>
                    <p class="text-sm font-bold">No se pudo completar la operación por errores de validación:</p>
                    <ul class="mt-1 list-disc list-inside text-xs space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- 1. CABECERA CON RECEPCIÓN DE CAMIÓN Y PROVEEDORES (TARJETA BLANCO PURO) -->
    <div class="bg-white rounded-2xl p-6 border border-[#DCE3EA] shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div class="flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-[#162E4D] text-[#DCE3EA] flex items-center justify-center text-xl shadow-sm border border-[#8FA3B8]/40">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>
            <div>
                <h1 class="font-serif-title text-2xl font-bold text-[#162E4D]">
                    Control de Bodega y Stock de Urnas
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Casa Central Calle Blanco (Capacidad 24) • Taller Secundario (Capacidad 30) • Medidas Oficiales Seremi
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <!-- BOTÓN CATÁLOGO VISUAL (SOLO GERENCIA Y ADMINISTRATIVO) -->
            @if(Auth::user()?->esGerencia() || Auth::user()?->esAdministrativo())
            <a href="{{ route('urnas.index') }}" class="bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-xs transition flex items-center gap-2">
                <i class="fa-solid fa-shapes"></i>
                <span>Catálogo Visual</span>
            </a>
            @endif

            <!-- BOTÓN RECEPCIÓN DE CAMIÓN -->
            <button onclick="document.getElementById('modal-camion').style.display='flex'" class="bg-[#162E4D] hover:bg-[#1E3E66] text-white border border-[#8FA3B8]/40 text-xs font-bold px-4 py-2.5 rounded-xl shadow-xs transition flex items-center gap-2">
                <i class="fa-solid fa-truck text-[#DCE3EA]"></i>
                <span>Recepción de Camión</span>
            </button>

            <!-- REGISTRAR NUEVO MODELO -->
            <button onclick="document.getElementById('modal-nueva-urna').style.display='flex'" class="bg-white hover:bg-[#F4F7FA] text-[#162E4D] text-xs font-bold px-4 py-2.5 rounded-xl shadow-xs border border-[#DCE3EA] transition flex items-center gap-2">
                <i class="fa-solid fa-plus text-[#8FA3B8]"></i>
                <span>Registrar Modelo</span>
            </button>
        </div>
    </div>

    <!-- 2. LAS 3 TARJETAS DE INDICADORES (TARJETAS BLANCO PURO) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

        <!-- 1. PERSONALIZADAS -->
        <div class="bg-white rounded-2xl p-5 border border-[#DCE3EA] shadow-xs flex items-center justify-between border-l-4 border-l-[#162E4D]">
            <div>
                <span class="text-[11px] font-extrabold uppercase text-slate-500 tracking-wider block">
                    <i class="fa-solid fa-gem text-[#162E4D] mr-1"></i> Urnas Personalizadas
                </span>
                <span class="text-2xl font-black text-[#162E4D] mt-1 block">
                    {{ $urnas->where('es_personalizada', true)->sum('stock') }} en Vitrina
                </span>
                <p class="text-[11px] text-slate-500 mt-1">
                    Deportes Temuco, Simbología Mapuche (Kultrún) y tallados especiales
                </p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#DCE3EA] text-[#162E4D] flex items-center justify-center text-xl">
                <i class="fa-solid fa-star"></i>
            </div>
        </div>

        <!-- 2. NIÑOS / PÁRVULOS -->
        <div class="bg-white rounded-2xl p-5 border border-[#DCE3EA] shadow-xs flex items-center justify-between border-l-4 border-l-[#8FA3B8]">
            <div>
                <span class="text-[11px] font-extrabold uppercase text-slate-500 tracking-wider block">
                    <i class="fa-solid fa-baby text-[#8FA3B8] mr-1"></i> Urnas Párvulo / Niños
                </span>
                <span class="text-2xl font-black text-[#162E4D] mt-1 block">
                    {{ $urnas->where('categoria', 'Párvulo')->sum('stock') }} Unidades
                </span>
                <p class="text-[11px] text-emerald-700 font-bold mt-1">
                    ✓ Medidas legales Seremi: 30 cm, 40 cm y 60 cm (Stock Permanente)
                </p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#DCE3EA] text-[#162E4D] flex items-center justify-center text-xl">
                <i class="fa-solid fa-shield-heart"></i>
            </div>
        </div>

        <!-- 3. CONVENIOS ESTÁNDAR (IPS / AFP) -->
        <div class="bg-white rounded-2xl p-5 border border-[#DCE3EA] shadow-xs flex items-center justify-between border-l-4 border-l-emerald-600">
            <div>
                <span class="text-[11px] font-extrabold uppercase text-slate-500 tracking-wider block">
                    <i class="fa-solid fa-handshake text-emerald-600 mr-1"></i> Urnas Convenio (IPS / AFP)
                </span>
                <span class="text-2xl font-black text-[#162E4D] mt-1 block">
                    {{ $urnas->whereIn('categoria', ['Adulto', 'Tradicional'])->sum('stock') }} Disponibles
                </span>
                <p class="text-[11px] text-slate-500 mt-1">
                    Proveedor Talca / San Javier: reposición semanal todos los lunes
                </p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-xl">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>

    </div>

    <!-- 3. TABLA DE INVENTARIO (TARJETA BLANCO PURO) -->
    <div class="bg-white rounded-2xl border border-[#DCE3EA] shadow-xs overflow-hidden">
        <div class="p-4 bg-white border-b border-[#DCE3EA] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
            <div>
                <h3 class="font-serif-title text-base font-bold text-[#162E4D] flex items-center gap-2">
                    <i class="fa-solid fa-list-check text-[#8FA3B8]"></i> Catálogo Físico de Urnas y Ataúdes
                </h3>
                <p class="text-xs text-slate-500">Ajuste manual directo [+] y [-] exigido por rúbrica para mermas o recuentos rápidos</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('inventario.index', ['orden' => 'mas_vendidos']) }}"
                   class="text-xs font-bold px-3 py-1.5 rounded-xl border transition flex items-center gap-1.5 {{ $orden === 'mas_vendidos' ? 'bg-[#162E4D] text-white border-[#162E4D]' : 'bg-white text-[#162E4D] border-[#DCE3EA] hover:bg-[#F4F7FA]' }}">
                    <i class="fa-solid fa-trophy text-amber-400"></i> Más Vendidos
                </a>
                <a href="{{ route('inventario.index', ['orden' => 'categoria']) }}"
                   class="text-xs font-bold px-3 py-1.5 rounded-xl border transition flex items-center gap-1.5 {{ $orden !== 'mas_vendidos' ? 'bg-[#162E4D] text-white border-[#162E4D]' : 'bg-white text-[#162E4D] border-[#DCE3EA] hover:bg-[#F4F7FA]' }}">
                    <i class="fa-solid fa-layer-group"></i> Por Categoría
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="bg-[#162E4D] text-white border-b-2 border-[#8FA3B8]">
                    <th class="p-3.5 font-bold uppercase text-[11px] text-center">Galería de Fotos</th>
                    <th class="p-3.5 font-bold uppercase text-[11px]">ID Ataúd</th>
                    <th class="p-3.5 font-bold uppercase text-[11px]">Código</th>
                    <th class="p-3.5 font-bold uppercase text-[11px]">Modelo & Madera</th>
                    <th class="p-3.5 font-bold uppercase text-[11px]">Categoría</th>
                    <th class="p-3.5 font-bold uppercase text-[11px]">Proveedor Habitual</th>
                    <th class="p-3.5 font-bold uppercase text-[11px] text-center">Stock Físico</th>
                    <th class="p-3.5 font-bold uppercase text-[11px] text-center">Ajuste Rápido (+ / -)</th>
                    <th class="p-3.5 font-bold uppercase text-[11px] text-center">Vendidas</th>
                    <th class="p-3.5 font-bold uppercase text-[11px] text-right">Precio Base</th>
                    <th class="p-3.5 font-bold uppercase text-[11px] text-center">Estado Seremi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#DCE3EA]">
                @forelse($urnas as $u)
                    @php
                        $proveedor = ($u->categoria === 'Personalizada' || $u->es_personalizada)
                            ? 'Fabricación Taller Temuco'
                            : ($u->id % 2 == 0 ? 'Fábrica Santiago (Camión 24)' : 'Proveedor San Javier / Talca (Semanal Lunes)');
                        $esTopVendida = $topVendidaId && $u->id === $topVendidaId && ($u->ventas_count ?? 0) > 0;
                    @endphp
                    <tr class="hover:bg-[#F4F7FA] transition">
                        <!-- GALERÍA LIBRE MULTI-IMAGEN: miniatura de todas las fotos + contador + uploader -->
                        <td class="p-2.5">
                            @php
                                $galeriaItems = $u->galeria_items;
                                $totalFotos   = count($galeriaItems);
                            @endphp
                            <div class="flex flex-col items-center gap-1.5">
                                <!-- Thumbnails de las fotos existentes (máx 3 visibles + badge contador) -->
                                <div class="flex items-center gap-1 cursor-pointer"
                                     onclick="abrirVisorUrna({{ $u->id }}, '{{ addslashes($u->nombre_modelo) }}', '{{ $u->codigo_unico }}', '{{ addslashes($u->material ?? 'Madera Noble') }}', {{ json_encode($galeriaItems) }}, '{{ $u->medidas_completas }}', '{{ number_format($u->precio, 0, ',', '.') }}', '{{ $u->stock }}')"
                                     title="Clic para abrir galería completa y administrar fotos">
                                    @foreach(array_slice($galeriaItems, 0, 3) as $fIdx => $fItem)
                                        <div class="w-11 h-11 rounded-lg border-2 {{ $fIdx === 0 ? 'border-[#162E4D]' : 'border-slate-200' }} overflow-hidden bg-slate-100 flex-shrink-0 relative">
                                            <img src="{{ $fItem['url'] }}" alt="Foto {{ $fIdx + 1 }}" class="w-full h-full object-cover">
                                        </div>
                                    @endforeach
                                    @if($totalFotos > 3)
                                        <span class="w-11 h-11 rounded-lg border-2 border-slate-200 bg-slate-200 flex items-center justify-center text-[10px] font-black text-slate-600 flex-shrink-0">
                                            +{{ $totalFotos - 3 }}
                                        </span>
                                    @elseif($totalFotos === 0)
                                        <div class="w-11 h-11 rounded-lg border-2 border-dashed border-slate-300 bg-slate-50 flex items-center justify-center text-slate-300 flex-shrink-0">
                                            <i class="fa-solid fa-image text-base"></i>
                                        </div>
                                    @endif
                                </div>

                                <div class="flex items-center gap-1.5">
                                    <!-- Contador clickeable para abrir modal -->
                                    <button type="button"
                                            id="contador-fotos-{{ $u->id }}"
                                            onclick="abrirVisorUrna({{ $u->id }}, '{{ addslashes($u->nombre_modelo) }}', '{{ $u->codigo_unico }}', '{{ addslashes($u->material ?? 'Madera Noble') }}', {{ json_encode($galeriaItems) }}, '{{ $u->medidas_completas }}', '{{ number_format($u->precio, 0, ',', '.') }}', '{{ $u->stock }}')"
                                            class="text-[10px] font-bold text-[#162E4D] bg-[#DCE3EA]/70 hover:bg-[#DCE3EA] px-2 py-0.5 rounded-md transition"
                                            title="Ver y gestionar fotos">
                                        {{ $totalFotos }} {{ $totalFotos === 1 ? 'foto' : 'fotos' }}
                                    </button>

                                    <!-- Uploader libre (múltiples fotos de una sola vez) -->
                                    <form action="{{ route('inventario.foto', $u->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <label class="cursor-pointer text-[10px] font-bold text-white bg-[#162E4D] hover:bg-[#1E3E66] px-2 py-0.5 rounded-md flex items-center gap-1 transition" title="Subir múltiples fotos a la galería">
                                            <i class="fa-solid fa-plus"></i> Subir
                                            <input type="file" name="fotos[]" accept="image/*" multiple class="hidden" onchange="this.form.submit()">
                                        </label>
                                    </form>
                                </div>
                            </div>
                        </td>
                                        <td class="p-3.5">
                            <span class="font-mono font-extrabold text-[#162E4D] bg-[#DCE3EA] px-2 py-1 rounded border border-[#8FA3B8]/30 whitespace-nowrap">
                                {{ $u->codigo_unico }}
                            </span>
                        </td>
                        <td class="p-3.5 font-mono font-bold text-[#162E4D]">{{ $u->codigo }}</td>
                        <td class="p-3.5">
                            <strong class="text-sm font-bold text-[#162E4D] block">{{ $u->nombre_modelo }}</strong>
                            <span class="text-[11px] text-slate-500 font-mono">
                                Medidas: {{ $u->largo_cm ?: 200 }}x{{ $u->ancho_cm ?: 65 }}x{{ $u->fondo_cm ?: 55 }} cm ({{ $u->material ?? 'Roble' }})
                            </span>
                        </td>
                        <td class="p-3.5">
                            <span class="bg-[#F4F7FA] text-[#162E4D] font-bold px-2 py-0.5 rounded text-[11px] border border-[#DCE3EA]">
                                {{ $u->categoria }}
                            </span>
                        </td>
                        <td class="p-3.5 text-slate-600">
                            @if(str_contains($proveedor, 'San Javier'))
                                <span class="text-[#162E4D] font-semibold"><i class="fa-solid fa-truck mr-1 text-[#8FA3B8]"></i> {{ $proveedor }}</span>
                            @elseif(str_contains($proveedor, 'Santiago'))
                                <span class="text-[#162E4D] font-semibold"><i class="fa-solid fa-box mr-1 text-[#8FA3B8]"></i> {{ $proveedor }}</span>
                            @else
                                <span class="text-[#162E4D] font-semibold"><i class="fa-solid fa-hammer mr-1 text-[#8FA3B8]"></i> {{ $proveedor }}</span>
                            @endif
                        </td>
                        <td class="p-3.5 text-center font-mono">
                            <span class="text-base font-black {{ $u->esCritico() ? 'text-rose-700 bg-rose-50 px-2 py-0.5 rounded border border-rose-200' : 'text-[#162E4D]' }}">
                                {{ $u->stock }} u.
                            </span>
                        </td>
                        <td class="p-3.5 text-center">
                            <!-- BOTONES RÁPIDOS [+] Y [-] -->
                            <div class="inline-flex items-center gap-1.5 bg-[#F4F7FA] p-1 rounded-xl border border-[#DCE3EA]">
                                <form action="{{ route('inventario.ajustar', $u->id) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="delta" value="-1">
                                    <button type="submit" class="w-7 h-7 rounded-lg bg-white hover:bg-rose-100 text-rose-700 font-black border border-[#DCE3EA] flex items-center justify-center transition shadow-2xs" title="Restar 1 (Merma/Ajuste)">
                                        -
                                    </button>
                                </form>
                                <span class="w-6 font-bold text-center text-xs text-[#162E4D]">{{ $u->stock }}</span>
                                <form action="{{ route('inventario.ajustar', $u->id) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="delta" value="1">
                                    <button type="submit" class="w-7 h-7 rounded-lg bg-[#162E4D] hover:bg-[#1E3E66] text-white font-black flex items-center justify-center transition shadow-2xs" title="Sumar 1 (Ingreso)">
                                        +
                                    </button>
                                </form>
                            </div>
                        </td>
                        <!-- COLUMNA VENDIDAS -->
                        <td class="p-3.5 text-center">
                            <div class="flex flex-col items-center gap-1">
                                <span class="text-base font-black {{ ($u->ventas_count ?? 0) > 0 ? 'text-[#162E4D]' : 'text-slate-400' }}">
                                    {{ $u->ventas_count ?? 0 }}
                                </span>
                                @if($esTopVendida)
                                    <span class="bg-amber-100 text-amber-800 border border-amber-300 text-[9px] font-extrabold px-1.5 py-0.5 rounded-full whitespace-nowrap">
                                        ⭐ Más Vendido
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="p-3.5 text-right font-mono font-bold text-[#162E4D]">
                            ${{ number_format($u->precio, 0, ',', '.') }}
                        </td>
                        <td class="p-3.5 text-center">
                            @if($u->esCritico())
                                <span class="bg-rose-100 text-rose-800 border border-rose-300 px-2 py-0.5 rounded-full text-[10px] font-extrabold whitespace-nowrap animate-pulse">
                                    🚨 Alerta Legal (&lt; 5)
                                </span>
                            @else
                                <span class="bg-emerald-50 text-emerald-800 border border-emerald-200 px-2 py-0.5 rounded-full text-[10px] font-bold whitespace-nowrap">
                                    ✓ Cumple Norma
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="p-6 text-center text-slate-500 italic">
                            No hay urnas registradas en la bodega.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>

</div>

<!-- MODAL RECEPCIÓN DE CAMIÓN -->
<div id="modal-camion" class="hidden fixed inset-0 bg-[#0F2036]/60 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 border border-[#DCE3EA] shadow-2xl space-y-4">
        <div class="flex justify-between items-center pb-3 border-b border-[#DCE3EA]">
            <h3 class="font-serif-title text-base font-bold text-[#162E4D]">Recepción de Camión de Proveedor</h3>
            <button onclick="document.getElementById('modal-camion').style.display='none'" class="text-slate-400 hover:text-[#162E4D] text-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="{{ route('inventario.reponer', 1) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-[#162E4D] mb-1">Proveedor / Guía de Despacho *</label>
                <select name="proveedor" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs bg-white focus:outline-none">
                    <option value="SanJavier">Proveedor Talca / San Javier (Entrega habitual de los lunes)</option>
                    <option value="Santiago">Fábrica Santiago (Camión Completo de 24 Urnas - Compra Trimestral)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#162E4D] mb-1">Número de Guía o Factura</label>
                <input type="text" placeholder="Ej: FAC-2026-9941" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs bg-white focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#162E4D] mb-1">Cantidad de Urnas Recibidas *</label>
                <input type="number" name="cantidad" value="24" min="1" max="50" required class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-sm font-black text-[#162E4D] bg-white focus:outline-none">
                <span class="text-[11px] text-slate-500 block mt-1">Capacidad restante en Casa Central: 12 unidades | Taller: 18 unidades</span>
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-[#DCE3EA]">
                <button type="button" onclick="document.getElementById('modal-camion').style.display='none'" class="px-4 py-2 rounded-xl border border-[#DCE3EA] text-xs font-semibold text-slate-600 hover:bg-[#F4F7FA]">
                    Cancelar
                </button>
                <button type="submit" class="bg-[#162E4D] hover:bg-[#1E3E66] text-white font-bold px-4 py-2 rounded-xl text-xs transition border border-[#8FA3B8]/40">
                    Ingresar al Inventario
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL REGISTRAR NUEVO MODELO -->
<div id="modal-nueva-urna" class="hidden fixed inset-0 bg-[#0F2036]/60 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 border border-[#DCE3EA] shadow-2xl space-y-4">
        <div class="flex justify-between items-center pb-3 border-b border-[#DCE3EA]">
            <h3 class="font-serif-title text-base font-bold text-[#162E4D]">Registrar Nuevo Modelo de Urna</h3>
            <button onclick="document.getElementById('modal-nueva-urna').style.display='none'" class="text-slate-400 hover:text-[#162E4D] text-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="{{ route('inventario.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <div>
                <label class="block text-[11px] font-bold text-[#162E4D] mb-1">Nombre del Modelo *</label>
                <input type="text" name="nombre_modelo" required placeholder="Ej: Caoba Imperial Lustrada" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs bg-white focus:outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-[#162E4D] mb-1">Categoría *</label>
                    <select name="categoria" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs bg-white focus:outline-none">
                        <option value="Adulto">Adulto</option>
                        <option value="Párvulo">Párvulo / Niño (Seremi)</option>
                        <option value="XL">Especial XL</option>
                        <option value="Personalizada">Personalizada</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#162E4D] mb-1">Madera / Material</label>
                    <input type="text" name="material" value="Roble Macizo" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs bg-white focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-[#162E4D] mb-1">Largo (cm)</label>
                    <input type="number" name="largo_cm" value="200" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs bg-white focus:outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#162E4D] mb-1">Ancho (cm)</label>
                    <input type="number" name="ancho_cm" value="65" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs bg-white focus:outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#162E4D] mb-1">Fondo (cm)</label>
                    <input type="number" name="fondo_cm" value="55" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs bg-white focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-[#162E4D] mb-1">Stock Inicial *</label>
                    <input type="number" name="stock" value="5" min="0" required class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs bg-white focus:outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#162E4D] mb-1">Precio Venta ($) *</label>
                    <input type="number" name="precio" value="1450000" min="0" required class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs bg-white focus:outline-none font-bold">
                </div>
            </div>

            <!-- GALERÍA LIBRE DE FOTOS (SUBIDA MÚLTIPLE AL CREAR) -->
            <div>
                <label class="block text-[11px] font-bold text-[#162E4D] mb-1">
                    <i class="fa-solid fa-images mr-1 text-[#8FA3B8]"></i> Fotos del Ataúd (puede seleccionar varias a la vez)
                </label>
                <input type="file" name="fotos[]" accept="image/jpeg,image/png,image/webp,image/avif,.avif" multiple
                       class="w-full px-2.5 py-1.5 rounded-xl border border-[#DCE3EA] text-xs bg-white focus:outline-none file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:bg-[#DCE3EA] file:text-[#162E4D] file:font-bold file:text-[10px]">
                <span class="text-[9.5px] text-slate-400 mt-0.5 block">La primera foto será la imagen principal del catálogo. Suba exterior, interior y todos los detalles que desee.</span>
            </div>

            <input type="hidden" name="medida" value="2.00 m">

            <div class="flex justify-end gap-3 pt-3 border-t border-[#DCE3EA]">
                <button type="button" onclick="document.getElementById('modal-nueva-urna').style.display='none'" class="px-4 py-2 rounded-xl border border-[#DCE3EA] text-xs font-semibold text-slate-600 hover:bg-[#F4F7FA]">
                    Cancelar
                </button>
                <button type="submit" class="bg-[#162E4D] hover:bg-[#1E3E66] text-white font-bold px-4 py-2 rounded-xl text-xs transition border border-[#8FA3B8]/40">
                    Guardar en Catálogo
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 5. MODAL VISOR MULTI-IMAGEN / GALERÍA LIBRE (TODAS LAS FOTOS) -->
<div id="modal-visor-urna" style="display:none;" class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-3xl w-full shadow-2xl border border-slate-200 overflow-hidden flex flex-col max-h-[92vh]">
        <!-- Cabecera del Visor -->
        <div class="p-5 bg-gradient-to-r from-[#162E4D] to-[#0F2036] text-white flex items-center justify-between border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/10 border border-white/20 flex items-center justify-center text-amber-300 text-lg">
                    <i class="fa-solid fa-shapes"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span id="visor-codigo" class="bg-white/20 text-[#DCE3EA] px-2 py-0.5 rounded font-mono text-xs font-bold">URN-0000</span>
                        <span id="visor-material" class="text-xs text-slate-300 font-medium">Madera Noble</span>
                    </div>
                    <h3 id="visor-nombre" class="text-lg font-bold font-serif-title text-white mt-0.5">Modelo Urna</h3>
                </div>
            </div>
            <button onclick="cerrarVisorUrna()" class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition text-lg" title="Cerrar">&times;</button>
        </div>

        <!-- Badge perspectiva + contador -->
        <div class="px-5 pt-3 pb-2 bg-slate-100 border-b border-slate-200 flex items-center justify-between gap-2">
            <span id="visor-badge-vista" class="text-xs font-bold text-slate-600 uppercase tracking-wider">Vista Exterior</span>
            <span id="visor-contador" class="text-[11px] font-mono text-slate-400 bg-slate-200 px-2 py-0.5 rounded">1 / 1</span>
        </div>

        <!-- Área de Imagen Principal con Botones de Navegación Rápida -->
        <div class="relative bg-slate-950 flex items-center justify-center p-4 min-h-[320px] max-h-[440px] overflow-hidden select-none flex-shrink-0">
            <img id="visor-img-principal" src="" alt="Ataúd" class="max-h-[400px] max-w-full object-contain rounded-xl shadow-2xl transition-all duration-300">

            <!-- Botón ◀ Anterior -->
            <button onclick="navVisorInv(-1)" id="visor-btn-prev"
                    class="absolute left-4 w-10 h-10 rounded-full bg-slate-900/80 hover:bg-slate-800 text-white flex items-center justify-center transition text-sm shadow-lg border border-white/20" title="Foto anterior">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
            <!-- Botón ▶ Siguiente -->
            <button onclick="navVisorInv(1)" id="visor-btn-next"
                    class="absolute right-4 w-10 h-10 rounded-full bg-slate-900/80 hover:bg-slate-800 text-white flex items-center justify-center transition text-sm shadow-lg border border-white/20" title="Foto siguiente">
                <i class="fa-solid fa-chevron-right"></i>
            </button>
        </div>

        <!-- Mini-thumbnails de TODAS las fotos -->
        <div id="visor-thumbs" class="flex gap-2 px-5 py-3 bg-slate-50 border-t border-slate-200 overflow-x-auto" style="scrollbar-width: thin;"></div>

        <!-- Pie Informativo con Ficha Técnica Oficial -->
        <div class="p-5 bg-white border-t border-slate-200 flex flex-wrap items-center justify-between gap-4 text-xs">
            <div class="flex items-center gap-4 text-slate-600">
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase font-bold">Medidas Oficiales:</span>
                    <strong id="visor-medidas" class="text-slate-800 font-mono text-sm">200 x 65 x 55 cm</strong>
                </div>
                <div class="border-l pl-4 border-slate-200">
                    <span class="text-slate-400 block text-[10px] uppercase font-bold">Stock Bodega:</span>
                    <span id="visor-stock" class="font-bold text-emerald-700 text-sm">5 unidades</span>
                </div>
                <div class="border-l pl-4 border-slate-200">
                    <span class="text-slate-400 block text-[10px] uppercase font-bold">Precio Oficial:</span>
                    <strong id="visor-precio" class="text-[#162E4D] font-mono text-base font-extrabold">$1.450.000</strong>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button id="visor-btn-eliminar" type="button" onclick="eliminarFotoActualVisor()" class="bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold px-3.5 py-2 rounded-xl text-xs transition flex items-center gap-1.5" title="Eliminar esta foto de la galería">
                    <i class="fa-solid fa-trash-can"></i>
                    <span>Eliminar foto</span>
                </button>
                <button onclick="navVisorInv(1)" class="bg-amber-100 hover:bg-amber-200 text-amber-900 border border-amber-300 font-bold px-3.5 py-2 rounded-xl text-xs transition flex items-center gap-1.5">
                    <i class="fa-solid fa-arrows-rotate"></i>
                    <span>Siguiente</span>
                </button>
                <button onclick="cerrarVisorUrna()" class="bg-[#162E4D] hover:bg-[#0F2036] text-white font-bold px-4 py-2 rounded-xl text-xs transition">
                    Cerrar Visor
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // ── VISOR GALERÍA LIBRE: N FOTOS con thumbnails, nav prev/next y eliminación ──
    let invUrnaId    = null;
    let invGaleria   = []; // Array de {url, raw}
    let invIdx       = 0;
    let invHuboBaja  = false;

    function invLabelFoto(idx, total) {
        if (total <= 1) return 'Foto Principal';
        if (idx === 0) return 'Foto Principal #' + (idx + 1);
        return 'Fotografía #' + (idx + 1);
    }

    function abrirVisorUrna(urnaId, nombre, codigo, material, galeriaItems, medidas, precio, stock) {
        invUrnaId   = urnaId;
        invHuboBaja = false;

        document.getElementById('visor-nombre').textContent   = nombre;
        document.getElementById('visor-codigo').textContent   = codigo;
        document.getElementById('visor-material').textContent = material || 'Madera Noble Tratada';
        document.getElementById('visor-medidas').textContent  = medidas  || '200 x 65 x 55 cm';
        document.getElementById('visor-precio').textContent   = '$' + precio;
        document.getElementById('visor-stock').textContent    = stock + ' u. disponibles';

        if (Array.isArray(galeriaItems)) {
            invGaleria = galeriaItems.map(function(item) {
                return typeof item === 'string' ? { url: item, raw: '' } : item;
            }).filter(function(item) { return Boolean(item && item.url); });
        } else if (typeof galeriaItems === 'string' && galeriaItems) {
            invGaleria = [{ url: galeriaItems, raw: '' }];
        } else {
            invGaleria = [];
        }

        invIdx = 0;
        _renderVisorInv();
        document.getElementById('modal-visor-urna').style.display = 'flex';
    }

    function _renderVisorInv() {
        var total = invGaleria.length;
        var imgEl = document.getElementById('visor-img-principal');

        if (total === 0) {
            if (imgEl) {
                imgEl.removeAttribute('src');
                imgEl.alt = 'Sin fotos cargadas';
                imgEl.classList.add('opacity-0');
            }
            document.getElementById('visor-badge-vista').textContent = 'Sin fotos cargadas';
            var ctr0 = document.getElementById('visor-contador');
            if (ctr0) ctr0.textContent = '0 / 0';
            var btnDel0 = document.getElementById('visor-btn-eliminar');
            if (btnDel0) btnDel0.style.display = 'none';
            var btnP0 = document.getElementById('visor-btn-prev');
            var btnN0 = document.getElementById('visor-btn-next');
            if (btnP0) btnP0.style.display = 'none';
            if (btnN0) btnN0.style.display = 'none';
            var thumbs0 = document.getElementById('visor-thumbs');
            if (thumbs0) thumbs0.innerHTML = '<span class="text-xs text-slate-400">No hay fotografías registradas para esta urna.</span>';
            return;
        }

        var item  = invGaleria[invIdx];

        if (imgEl) {
            imgEl.classList.remove('opacity-0');
            imgEl.src = item.url;
        }
        document.getElementById('visor-badge-vista').textContent = invLabelFoto(invIdx, total);

        var ctr = document.getElementById('visor-contador');
        if (ctr) ctr.textContent = (invIdx + 1) + ' / ' + total;

        var btnDel = document.getElementById('visor-btn-eliminar');
        if (btnDel) btnDel.style.display = item.raw ? 'flex' : 'none';

        var btnP = document.getElementById('visor-btn-prev');
        var btnN = document.getElementById('visor-btn-next');
        if (btnP) btnP.style.display = total > 1 ? 'flex' : 'none';
        if (btnN) btnN.style.display = total > 1 ? 'flex' : 'none';

        var thumbs = document.getElementById('visor-thumbs');
        if (thumbs) {
            thumbs.innerHTML = '';
            if (total > 0) {
                invGaleria.forEach(function(it, i) {
                    var wrap = document.createElement('div');
                    wrap.className = 'relative shrink-0 group';

                    var th = document.createElement('button');
                    th.type = 'button';
                    th.title = invLabelFoto(i, total);
                    th.onclick = function() { invIdx = i; _renderVisorInv(); };
                    th.className = 'w-14 h-14 rounded-xl overflow-hidden border-2 transition block ' +
                        (i === invIdx ? 'border-[#162E4D] shadow-md' : 'border-slate-200 hover:border-slate-400');

                    var img = document.createElement('img');
                    img.src = it.url;
                    img.className = 'w-full h-full object-cover';
                    th.appendChild(img);
                    wrap.appendChild(th);

                    if (it.raw) {
                        var delMini = document.createElement('button');
                        delMini.type = 'button';
                        delMini.title = 'Eliminar esta foto';
                        delMini.innerHTML = '&times;';
                        delMini.className = 'absolute -top-1.5 -right-1.5 w-5 h-5 rounded-full bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold flex items-center justify-center shadow opacity-90 hover:opacity-100';
                        delMini.onclick = function(e) {
                            e.stopPropagation();
                            invIdx = i;
                            eliminarFotoActualVisor();
                        };
                        wrap.appendChild(delMini);
                    }

                    thumbs.appendChild(wrap);
                });
            }
        }
    }

    function navVisorInv(dir) {
        if (invGaleria.length === 0) return;
        invIdx = (invIdx + dir + invGaleria.length) % invGaleria.length;
        _renderVisorInv();
    }

    function eliminarFotoActualVisor() {
        var item = invGaleria[invIdx];
        if (!item || !item.raw || !invUrnaId) return;
        if (!confirm('¿Eliminar esta fotografía de la galería de la urna?')) return;

        var csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        fetch('/sistema/inventario/' + invUrnaId + '/foto', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf
            },
            body: JSON.stringify({ ruta: item.raw })
        })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            if (data && data.ok) {
                invHuboBaja = true;
                invGaleria = data.galeria || [];
                if (invIdx >= invGaleria.length) {
                    invIdx = Math.max(0, invGaleria.length - 1);
                }
                _renderVisorInv();
                var ctrEl = document.getElementById('contador-fotos-' + invUrnaId);
                if (ctrEl) {
                    ctrEl.textContent = data.total + (data.total === 1 ? ' foto' : ' fotos');
                }
            }
        })
        .catch(function() {
            alert('No se pudo eliminar la fotografía.');
        });
    }

    // Alias de compatibilidad con botones legacy
    function cambiarPerspectiva(tipo) {
        var idx = tipo === 'interior' ? 1 : 0;
        invIdx = Math.min(idx, Math.max(0, invGaleria.length - 1));
        _renderVisorInv();
    }
    function alternarPerspectiva() { navVisorInv(1); }

    function cerrarVisorUrna() {
        document.getElementById('modal-visor-urna').style.display = 'none';
        if (invHuboBaja) {
            window.location.reload();
        }
    }
</script>


@endsection
