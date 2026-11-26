@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- ENCABEZADO Y ACCIONES PRINCIPALES -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold tracking-wider text-amber-700 uppercase">
                <i class="fa-solid fa-shapes"></i> Taller & Inventario de Ataúdes
            </div>
            <h1 class="text-2xl font-bold text-[#162E4D] font-serif-title mt-1">
                Inventario y Fabricación de Ataúdes
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Control por ID único escaneable, semáforo de 4 estados, medidas exactas y reserva mediante abonos.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <!-- Botón Ir a Bodega y Stock -->
            <a href="{{ route('inventario.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition border border-slate-200">
                <i class="fa-solid fa-boxes-stacked text-[#162E4D]"></i>
                <span>Control Bodega</span>
            </a>

            <!-- Botón Exportar Excel -->
            <a href="{{ route('export.urnas') }}" class="inline-flex items-center gap-2 px-3.5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-xl shadow-sm transition">
                <i class="fa-solid fa-file-excel"></i>
                <span>Exportar Excel</span>
            </a>

            <!-- Botón Papelera -->
            <a href="{{ route('urnas.papelera') }}" class="inline-flex items-center gap-2 px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition border border-slate-200">
                <i class="fa-solid fa-trash-can text-slate-500"></i>
                <span>Papelera</span>
                @if($stats['papelera'] > 0)
                    <span class="bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.2 rounded-full">{{ $stats['papelera'] }}</span>
                @endif
            </a>

            <!-- Botón Nueva Urna -->
            <button onclick="document.getElementById('modalNuevaUrna').classList.remove('hidden')" class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#162E4D] hover:bg-[#0D1C30] text-white text-xs font-bold rounded-xl shadow-sm transition">
                <i class="fa-solid fa-plus"></i>
                <span>Nueva Urna</span>
            </button>
        </div>
    </div>

    <!-- SEMÁFORO DE RESUMEN Y FILTROS -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
        <!-- Todos -->
        <a href="{{ route('urnas.index') }}" class="p-3.5 rounded-xl border transition {{ !$filtroEstado ? 'bg-[#162E4D] text-white border-[#162E4D] shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
            <div class="text-[10px] font-bold uppercase tracking-wider {{ !$filtroEstado ? 'text-slate-300' : 'text-slate-400' }}">Total Catálogo</div>
            <div class="text-2xl font-black mt-1">{{ $stats['total'] }}</div>
            <div class="text-[10px] mt-0.5 opacity-80">Ver todas</div>
        </a>

        <!-- Disponibles (Verde) -->
        <a href="{{ route('urnas.index', ['estado' => 'disponible']) }}" class="p-3.5 rounded-xl border transition {{ $filtroEstado === 'disponible' ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm' : 'bg-white text-slate-700 border-emerald-200 hover:bg-emerald-50/50' }}">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold uppercase tracking-wider {{ $filtroEstado === 'disponible' ? 'text-emerald-100' : 'text-emerald-700' }}">Disponibles</span>
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 {{ $filtroEstado === 'disponible' ? 'ring-2 ring-white' : '' }}"></span>
            </div>
            <div class="text-2xl font-black mt-1 text-emerald-600 {{ $filtroEstado === 'disponible' ? '!text-white' : '' }}">{{ $stats['disponibles'] }}</div>
            <div class="text-[10px] text-emerald-600 {{ $filtroEstado === 'disponible' ? '!text-emerald-100' : '' }}">En bodega / listas</div>
        </a>

        <!-- Preordenadas (Ámbar) -->
        <a href="{{ route('urnas.index', ['estado' => 'preordenada']) }}" class="p-3.5 rounded-xl border transition {{ $filtroEstado === 'preordenada' ? 'bg-amber-600 text-white border-amber-600 shadow-sm' : 'bg-white text-slate-700 border-amber-200 hover:bg-amber-50/50' }}">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold uppercase tracking-wider {{ $filtroEstado === 'preordenada' ? 'text-amber-100' : 'text-amber-700' }}">Preordenadas</span>
                <span class="w-2.5 h-2.5 rounded-full bg-amber-500 {{ $filtroEstado === 'preordenada' ? 'ring-2 ring-white' : '' }}"></span>
            </div>
            <div class="text-2xl font-black mt-1 text-amber-600 {{ $filtroEstado === 'preordenada' ? '!text-white' : '' }}">{{ $stats['preordenadas'] }}</div>
            <div class="text-[10px] text-amber-600 {{ $filtroEstado === 'preordenada' ? '!text-amber-100' : '' }}">Con abono inicial</div>
        </a>

        <!-- Compradas (Azul) -->
        <a href="{{ route('urnas.index', ['estado' => 'comprada']) }}" class="p-3.5 rounded-xl border transition {{ $filtroEstado === 'comprada' ? 'bg-blue-600 text-white border-blue-600 shadow-sm' : 'bg-white text-slate-700 border-blue-200 hover:bg-blue-50/50' }}">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold uppercase tracking-wider {{ $filtroEstado === 'comprada' ? 'text-blue-100' : 'text-blue-700' }}">Compradas</span>
                <span class="w-2.5 h-2.5 rounded-full bg-blue-500 {{ $filtroEstado === 'comprada' ? 'ring-2 ring-white' : '' }}"></span>
            </div>
            <div class="text-2xl font-black mt-1 text-blue-600 {{ $filtroEstado === 'comprada' ? '!text-white' : '' }}">{{ $stats['compradas'] }}</div>
            <div class="text-[10px] text-blue-600 {{ $filtroEstado === 'comprada' ? '!text-blue-100' : '' }}">En cortejo / pagadas</div>
        </a>

        <!-- Dañadas (Rojo) -->
        <a href="{{ route('urnas.index', ['estado' => 'dañada']) }}" class="p-3.5 rounded-xl border transition {{ $filtroEstado === 'dañada' ? 'bg-red-600 text-white border-red-600 shadow-sm' : 'bg-white text-slate-700 border-red-200 hover:bg-red-50/50' }}">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold uppercase tracking-wider {{ $filtroEstado === 'dañada' ? 'text-red-100' : 'text-red-700' }}">Dañadas / Baja</span>
                <span class="w-2.5 h-2.5 rounded-full bg-red-500 {{ $filtroEstado === 'dañada' ? 'ring-2 ring-white' : '' }}"></span>
            </div>
            <div class="text-2xl font-black mt-1 text-red-600 {{ $filtroEstado === 'dañada' ? '!text-white' : '' }}">{{ $stats['dañadas'] }}</div>
            <div class="text-[10px] text-red-600 {{ $filtroEstado === 'dañada' ? '!text-red-100' : '' }}">Salida por daño</div>
        </a>
    </div>

    <!-- TABLERO DE ATAÚDES -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($urnas as $urna)
            @php
                $color = $urna->semaforo_color;
                $fotos = $urna->fotos;
            @endphp
            <div class="urna-scrum-card bg-white rounded-2xl border {{ $color['border'] }} overflow-hidden flex flex-col justify-between" id="urna-card-{{ $urna->id }}">
                
                <!-- CABECERA DE LA TARJETA CON SEMÁFORO -->
                <div class="p-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono font-extrabold text-xs text-[#162E4D] bg-slate-200/80 px-2 py-0.5 rounded-md">
                                {{ $urna->codigo_unico }}
                            </span>
                            <span class="text-[11px] font-medium text-slate-500">
                                {{ $urna->categoria }}
                            </span>
                        </div>
                        <h3 class="font-bold text-slate-800 text-sm mt-1 leading-snug">
                            {{ $urna->nombre_modelo }}
                        </h3>
                    </div>

                    <!-- BADGE SEMÁFORO -->
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold {{ $color['bg'] }} {{ $color['text'] }}">
                        <span class="w-2 h-2 rounded-full {{ $color['dot'] }} dot-pulse"></span>
                        {{ $color['label'] }}
                    </span>
                </div>

                <!-- FICHA TÉCNICA Y MODELO VISUAL (CLIC PARA ABRIR VISOR EXTERIOR / INTERIOR) -->
                <div class="p-4 bg-slate-50 border-b border-slate-100">
                    <div onclick="abrirVisorUrna('{{ addslashes($urna->nombre_modelo) }}', '{{ $urna->codigo_unico }}', '{{ addslashes($urna->material ?? 'Roble') }}', '{{ $urna->foto_exterior_url }}', '{{ $urna->foto_interior_url }}', '{{ $urna->medidas_completas }}', '{{ number_format($urna->precio, 0, ',', '.') }}', '{{ $urna->stock }}')"
                         class="relative w-full h-44 rounded-xl overflow-hidden bg-slate-900 border border-slate-200/60 shadow-inner flex flex-col items-center justify-center cursor-pointer group">
                        
                        <img src="{{ $urna->foto_exterior_url }}" alt="{{ $urna->nombre_modelo }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">

                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent flex flex-col justify-end p-3">
                            <span class="font-mono text-xs font-extrabold text-white tracking-widest">{{ $urna->codigo_unico ?? 'URN-XXXX' }}</span>
                            <span class="text-[11px] text-[#DCE3EA] font-bold truncate max-w-[220px]">{{ $urna->nombre_modelo }}</span>
                        </div>

                        <!-- Badge Visor Galería -->
                        <div class="absolute top-2 left-2 bg-[#162E4D]/85 text-white text-[10px] font-bold px-2 py-0.5 rounded shadow-sm">
                            <i class="fa-solid fa-camera-rotate text-amber-400 mr-1"></i> Ext & Int
                        </div>

                        <!-- Badge QR Flotante -->
                        @if($urna->qr_code)
                            <button onclick="event.stopPropagation(); verQrModal('{{ $urna->codigo_unico }}', '{{ $urna->qr_code }}')" 
                                    title="Escanear Código QR"
                                    class="absolute top-2 right-2 p-1.5 bg-white/90 hover:bg-white text-slate-800 rounded-lg shadow-sm border border-slate-300 text-xs transition">
                                <i class="fa-solid fa-qrcode"></i> QR
                            </button>
                        @endif
                    </div>

                    <!-- Especificaciones Rápidas -->
                    <div class="grid grid-cols-3 gap-2 mt-2 text-center text-[10px] font-bold text-slate-600">
                        <div class="py-1 px-1 rounded-lg bg-white border border-slate-200">
                            <i class="fa-solid fa-layer-group text-[#8FA3B8] mr-0.5"></i> {{ $urna->material ?? 'Roble' }}
                        </div>
                        <div class="py-1 px-1 rounded-lg bg-white border border-slate-200">
                            <i class="fa-solid fa-ruler-combined text-[#8FA3B8] mr-0.5"></i> {{ $urna->medida ?? 'Estándar' }}
                        </div>
                        <div class="py-1 px-1 rounded-lg bg-white border border-slate-200">
                            <i class="fa-solid fa-boxes-stacked text-[#8FA3B8] mr-0.5"></i> Stock: {{ $urna->stock }}
                        </div>
                    </div>
                </div>

                <!-- DETALLES DE MEDIDAS, TALLA Y PRECIO (Pizarra del Profe) -->
                <div class="p-4 space-y-3">
                    <div class="flex items-baseline justify-between">
                        <span class="text-xs text-slate-500 font-medium">Precio Oficial</span>
                        <span class="text-xl font-extrabold text-[#162E4D]">
                            ${{ number_format($urna->precio, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="bg-slate-50 rounded-xl p-2.5 border border-slate-200/60 text-xs space-y-1">
                        <div class="flex justify-between text-slate-600">
                            <span class="font-semibold text-slate-700"><i class="fa-solid fa-ruler-combined text-slate-400"></i> Medidas:</span>
                            <span class="font-mono font-medium">{{ $urna->medidas_completas }}</span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span class="font-semibold text-slate-700"><i class="fa-solid fa-tree text-slate-400"></i> Material:</span>
                            <span>{{ $urna->material ?? 'Madera Noble' }}</span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span class="font-semibold text-slate-700"><i class="fa-solid fa-boxes-stacked text-slate-400"></i> Stock en Sala:</span>
                            <span class="font-bold {{ $urna->stock > 0 ? 'text-emerald-700' : 'text-red-600' }}">{{ $urna->stock }} unidades</span>
                        </div>
                    </div>
                </div>

                <!-- ACCIONES DE TARJETA: PREORDENAR, EDITAR, DETALLE, BAJA -->
                <div class="p-4 pt-0 grid grid-cols-2 gap-2">
                    <!-- Botón Preordenar / Reservar -->
                    @if($urna->estado === 'disponible')
                        <button onclick="abrirModalPreorden({{ $urna->id }}, '{{ $urna->codigo_unico }}', '{{ $urna->nombre_modelo }}', {{ $urna->precio }})" 
                                class="col-span-2 py-2.5 px-3 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold rounded-xl shadow-sm transition flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-file-invoice-dollar"></i>
                            <span>Pre-ordenar con Abono</span>
                        </button>
                    @elseif($urna->estado === 'preordenada')
                        <button onclick="abrirModalPreorden({{ $urna->id }}, '{{ $urna->codigo_unico }}', '{{ $urna->nombre_modelo }}', {{ $urna->precio }})" 
                                class="col-span-2 py-2.5 px-3 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-sm transition flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-credit-card"></i>
                            <span>Completar Pago / Compra</span>
                        </button>
                    @else
                        <div class="col-span-2 py-2 px-3 bg-slate-100 text-slate-500 text-xs font-medium rounded-xl text-center">
                            {{ ucfirst($urna->estado) }}
                        </div>
                    @endif

                    <!-- Botón Editar -->
                    <button onclick="abrirModalEditar({{ json_encode($urna) }})" 
                            class="py-2 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl border border-slate-200 transition flex items-center justify-center gap-1">
                        <i class="fa-solid fa-pen-to-square"></i>
                        <span>Editar</span>
                    </button>

                    <!-- Botón Dar de Baja / Papelera -->
                    <button onclick="abrirModalBaja({{ $urna->id }}, '{{ $urna->codigo_unico }}')" 
                            class="py-2 px-3 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold rounded-xl border border-red-200 transition flex items-center justify-center gap-1">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <span>Baja / Daño</span>
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-3 p-12 bg-white rounded-2xl border border-slate-200 text-center">
                <i class="fa-solid fa-box-open text-4xl text-slate-300 mb-3"></i>
                <p class="text-base font-bold text-slate-700">No se encontraron urnas en este filtro.</p>
                <p class="text-xs text-slate-500 mt-1">Puedes registrar una nueva urna o limpiar los filtros del semáforo.</p>
            </div>
        @endforelse
    </div>
</div>

<!-- MODAL PRE-ORDEN / RESERVA CON ABONO -->
<div id="modalPreorden" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-amber-600">Reserva de Ataúd</span>
                <h3 class="text-lg font-bold text-[#162E4D]" id="preordenTitulo">Pre-ordenar Urna</h3>
            </div>
            <button onclick="cerrarModalPreorden()" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>

        <form id="formPreorden" method="POST" action="" class="space-y-4 mt-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Cliente Contratante:</label>
                <select name="cliente_id" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-amber-500 bg-white">
                    <option value="">-- Seleccionar Cliente --</option>
                    @foreach($clientes as $cli)
                        <option value="{{ $cli->id }}">{{ $cli->nombre_completo }} ({{ $cli->rut }})</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tipo de Operación:</label>
                    <select name="tipo_pago" id="tipoPago" onchange="ajustarTipoPago()" class="w-full text-xs p-2.5 rounded-xl border border-slate-300">
                        <option value="abono">Abono Inicial (Reserva)</option>
                        <option value="total">Pago Total (Compra Inmediata)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Monto a Pagar (CLP):</label>
                    <input type="number" name="monto" id="inputMonto" value="100000" min="1" step="any" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300 font-bold">
                    <span class="text-[10px] text-slate-500">Ej: $100.000 para abono</span>
                </div>
            </div>

            <!-- PASARELA DE PAGO: TARJETAS CRÉDITO / DÉBITO / EFECTIVO / STRIPE -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Método de Pago:</label>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <label class="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                        <input type="radio" name="metodo_pago" value="tarjeta_debito" checked class="text-amber-600">
                        <i class="fa-solid fa-credit-card text-blue-600"></i>
                        <span class="font-semibold text-slate-700">Tarjeta Débito</span>
                    </label>
                    <label class="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                        <input type="radio" name="metodo_pago" value="tarjeta_credito" class="text-amber-600">
                        <i class="fa-regular fa-credit-card text-amber-600"></i>
                        <span class="font-semibold text-slate-700">Tarjeta Crédito</span>
                    </label>
                    <label class="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                        <input type="radio" name="metodo_pago" value="transferencia" class="text-amber-600">
                        <i class="fa-solid fa-money-bill-transfer text-emerald-600"></i>
                        <span class="font-semibold text-slate-700">Transferencia</span>
                    </label>
                    <label class="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                        <input type="radio" name="metodo_pago" value="efectivo" class="text-amber-600">
                        <i class="fa-solid fa-money-bill-wave text-green-600"></i>
                        <span class="font-semibold text-slate-700">Efectivo en Caja</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Observaciones / Notas:</label>
                <textarea name="observaciones" rows="2" placeholder="Ej: Abono acordado por familia con entrega el fin de semana..." class="w-full text-xs p-2.5 rounded-xl border border-slate-300"></textarea>
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="cerrarModalPreorden()" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Cancelar</button>
                <button type="submit" class="px-5 py-2.5 text-xs font-bold bg-amber-500 hover:bg-amber-600 text-white rounded-xl shadow-sm transition">
                    Confirmar Abono y Reservar
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDITAR URNA -->
<div id="modalEditarUrna" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-lg font-bold text-[#162E4D]" id="editTitulo">Editar Urna</h3>
            <button onclick="document.getElementById('modalEditarUrna').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>

        <form id="formEditarUrna" method="POST" action="" class="space-y-3 mt-3">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nombre del Modelo:</label>
                <input type="text" name="nombre_modelo" id="editNombre" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Precio (CLP):</label>
                    <input type="number" name="precio" id="editPrecio" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300 font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Estado Semáforo:</label>
                    <select name="estado" id="editEstado" class="w-full text-xs p-2.5 rounded-xl border border-slate-300 font-semibold">
                        <option value="disponible">🟢 Disponible</option>
                        <option value="preordenada">🟡 Preordenada</option>
                        <option value="comprada">🔵 Comprada</option>
                        <option value="dañada">🔴 Dañada</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-2">
                <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Largo (cm):</label>
                    <input type="number" name="largo_cm" id="editLargo" class="w-full text-xs p-2 rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Ancho (cm):</label>
                    <input type="number" name="ancho_cm" id="editAncho" class="w-full text-xs p-2 rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Fondo (cm):</label>
                    <input type="number" name="fondo_cm" id="editFondo" class="w-full text-xs p-2 rounded-xl border border-slate-300">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Stock en Sala:</label>
                    <input type="number" name="stock" id="editStock" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Material:</label>
                    <input type="text" name="material" id="editMaterial" class="w-full text-xs p-2.5 rounded-xl border border-slate-300">
                </div>
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modalEditarUrna').classList.add('hidden')" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Cancelar</button>
                <button type="submit" class="px-5 py-2.5 text-xs font-bold bg-[#162E4D] hover:bg-[#0D1C30] text-white rounded-xl shadow-sm transition">
                    Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL DAR DE BAJA / PAPELERA -->
<div id="modalBaja" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
        <h3 class="text-base font-bold text-red-700 flex items-center gap-2">
            <i class="fa-solid fa-triangle-exclamation"></i> Dar de Baja o Enviar a Papelera
        </h3>
        <p class="text-xs text-slate-600 mt-1" id="bajaUrnaCodigo"></p>

        <form id="formBaja" method="POST" action="" class="space-y-3 mt-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Acción a Realizar:</label>
                <select name="accion" class="w-full text-xs p-2.5 rounded-xl border border-slate-300">
                    <option value="dañada">Marcar como Dañada (Semáforo Rojo)</option>
                    <option value="papelera">Mover a la Papelera (Recuperable)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Motivo de la Salida / Daño:</label>
                <textarea name="motivo_baja" rows="2" placeholder="Ej: Barniz rayado en traslado, astilladura lateral..." class="w-full text-xs p-2.5 rounded-xl border border-slate-300"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalBaja').classList.add('hidden')" class="px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Cancelar</button>
                <button type="submit" class="px-4 py-2 text-xs font-bold bg-red-600 hover:bg-red-700 text-white rounded-xl">Confirmar</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL VISOR QR GRANDE -->
<div id="modalQr" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-xs w-full p-6 text-center shadow-2xl border border-slate-200">
        <h4 class="font-bold text-slate-800 text-sm" id="qrTituloModal">Código QR</h4>
        <p class="text-[11px] text-slate-500 mb-3">Escaneable por la app móvil o cámara</p>
        <img id="qrImagenModal" src="" alt="Código QR" class="w-48 h-48 mx-auto border border-slate-200 rounded-xl p-2 bg-white">
        <button onclick="document.getElementById('modalQr').classList.add('hidden')" class="mt-4 px-4 py-2 bg-slate-800 text-white text-xs font-bold rounded-xl w-full">Cerrar</button>
    </div>
</div>

<!-- MODAL REGISTRO NUEVA URNA -->
<div id="modalNuevaUrna" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-lg font-bold text-[#162E4D]">Registrar Nueva Urna al Catálogo</h3>
            <button onclick="document.getElementById('modalNuevaUrna').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
        </div>

        <form method="POST" action="{{ route('urnas.store') }}" class="space-y-3 mt-3">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nombre del Modelo:</label>
                <input type="text" name="nombre_modelo" placeholder="Ej: Catedral Roble Imperial" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Categoría:</label>
                    <select name="categoria" class="w-full text-xs p-2.5 rounded-xl border border-slate-300">
                        <option value="Adulto Estándar">Adulto Estándar</option>
                        <option value="Adulto Tallada">Adulto Tallada</option>
                        <option value="Párvulo / Niño">Párvulo / Niño</option>
                        <option value="Bariátrica / XL">Bariátrica / XL</option>
                        <option value="Ecológica">Ecológica</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Material:</label>
                    <input type="text" name="material" value="Madera Raulí / Roble" class="w-full text-xs p-2.5 rounded-xl border border-slate-300">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Precio (CLP):</label>
                    <input type="number" name="precio" placeholder="750000" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300 font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Stock Inicial:</label>
                    <input type="number" name="stock" value="1" min="0" required class="w-full text-xs p-2.5 rounded-xl border border-slate-300">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-2">
                <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Largo (cm):</label>
                    <input type="number" name="largo_cm" value="200" class="w-full text-xs p-2 rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Ancho (cm):</label>
                    <input type="number" name="ancho_cm" value="65" class="w-full text-xs p-2 rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Fondo (cm):</label>
                    <input type="number" name="fondo_cm" value="55" class="w-full text-xs p-2 rounded-xl border border-slate-300">
                </div>
            </div>

            <p class="text-[11px] text-slate-500 italic">
                * El código único escaneable (URN-XXXX) y el código QR se generarán automáticamente.
            </p>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modalNuevaUrna').classList.add('hidden')" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Cancelar</button>
                <button type="submit" class="px-5 py-2.5 text-xs font-bold bg-[#162E4D] hover:bg-[#0D1C30] text-white rounded-xl shadow-sm transition">
                    Guardar Urna
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let precioUrnaActual = 0;

    function abrirModalPreorden(id, codigo, modelo, precio) {
        precioUrnaActual = precio;
        document.getElementById('preordenTitulo').innerText = 'Reservar ' + codigo + ' - ' + modelo;
        document.getElementById('formPreorden').action = '/sistema/urnas/' + id + '/preorden';
        document.getElementById('inputMonto').value = 100000;
        document.getElementById('modalPreorden').classList.remove('hidden');
    }

    function cerrarModalPreorden() {
        document.getElementById('modalPreorden').classList.add('hidden');
    }

    function ajustarTipoPago() {
        const tipo = document.getElementById('tipoPago').value;
        if (tipo === 'total') {
            document.getElementById('inputMonto').value = precioUrnaActual;
        } else {
            document.getElementById('inputMonto').value = 100000;
        }
    }

    function abrirModalEditar(urna) {
        document.getElementById('editTitulo').innerText = 'Editar Urna ' + (urna.codigo || ('URN-' + urna.id));
        document.getElementById('formEditarUrna').action = '/sistema/urnas/' + urna.id + '/editar';
        document.getElementById('editNombre').value = urna.nombre_modelo || '';
        document.getElementById('editPrecio').value = urna.precio || 0;
        document.getElementById('editEstado').value = urna.estado || 'disponible';
        document.getElementById('editLargo').value = urna.largo_cm || 200;
        document.getElementById('editAncho').value = urna.ancho_cm || 65;
        document.getElementById('editFondo').value = urna.fondo_cm || 55;
        document.getElementById('editStock').value = urna.stock || 0;
        document.getElementById('editMaterial').value = urna.material || '';
        document.getElementById('modalEditarUrna').classList.remove('hidden');
    }

    function abrirModalBaja(id, codigo) {
        document.getElementById('bajaUrnaCodigo').innerText = 'Urna seleccionada: ' + codigo;
        document.getElementById('formBaja').action = '/sistema/urnas/' + id + '/baja';
        document.getElementById('modalBaja').classList.remove('hidden');
    }

    function verQrModal(codigo, qrUrl) {
        document.getElementById('qrTituloModal').innerText = 'Código QR: ' + codigo;
        document.getElementById('qrImagenModal').src = qrUrl;
        document.getElementById('modalQr').classList.remove('hidden');
    }

    let urnaVisorExt = '';
    let urnaVisorInt = '';
    let urnaVisorTipo = 'exterior';

    function abrirVisorUrna(nombre, codigo, material, fotoExt, fotoInt, medidas, precio, stock) {
        document.getElementById('visorUrnaNombre').textContent = nombre;
        document.getElementById('visorUrnaCodigo').textContent = codigo;
        document.getElementById('visorUrnaMaterial').textContent = material;
        document.getElementById('visorUrnaMedidas').textContent = medidas;
        document.getElementById('visorUrnaPrecio').textContent = '$' + precio;
        document.getElementById('visorUrnaStock').textContent = stock + ' unidades';

        urnaVisorExt = fotoExt;
        urnaVisorInt = fotoInt;

        cambiarPerspectivaUrna('exterior');
        document.getElementById('modalVisorUrnaScrum').classList.remove('hidden');
    }

    function cambiarPerspectivaUrna(tipo) {
        urnaVisorTipo = tipo;
        const img = document.getElementById('visorUrnaImg');
        const tabExt = document.getElementById('tabUrnaExt');
        const tabInt = document.getElementById('tabUrnaInt');

        if (tipo === 'exterior') {
            img.src = urnaVisorExt;
            tabExt.className = 'px-4 py-2 rounded-xl text-xs font-bold transition bg-[#162E4D] text-white shadow-xs';
            tabInt.className = 'px-4 py-2 rounded-xl text-xs font-bold transition bg-slate-100 text-slate-700 hover:bg-slate-200';
        } else {
            img.src = urnaVisorInt;
            tabInt.className = 'px-4 py-2 rounded-xl text-xs font-bold transition bg-amber-600 text-white shadow-xs';
            tabExt.className = 'px-4 py-2 rounded-xl text-xs font-bold transition bg-slate-100 text-slate-700 hover:bg-slate-200';
        }
    }

    function alternarPerspectivaUrna() {
        if (urnaVisorTipo === 'exterior') {
            cambiarPerspectivaUrna('interior');
        } else {
            cambiarPerspectivaUrna('exterior');
        }
    }

    function cerrarVisorUrnaModal() {
        document.getElementById('modalVisorUrnaScrum').classList.add('hidden');
    }
</script>

<!-- MODAL VISOR EXTERIOR / INTERIOR TABLERO SCRUM -->
<div id="modalVisorUrnaScrum" class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-3xl max-w-2xl w-full shadow-2xl border border-slate-200 overflow-hidden flex flex-col">
        <div class="p-5 bg-gradient-to-r from-[#162E4D] to-[#0F2036] text-white flex items-center justify-between">
            <div>
                <span id="visorUrnaCodigo" class="bg-white/20 text-[#DCE3EA] px-2 py-0.5 rounded font-mono text-xs font-bold">URN-0000</span>
                <h3 id="visorUrnaNombre" class="text-lg font-bold font-serif-title mt-1">Modelo Urna</h3>
            </div>
            <button onclick="cerrarVisorUrnaModal()" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-lg transition">&times;</button>
        </div>

        <div class="p-4 bg-slate-100 border-b border-slate-200 flex items-center justify-between gap-2">
            <div class="flex gap-2">
                <button id="tabUrnaExt" onclick="cambiarPerspectivaUrna('exterior')" class="px-4 py-2 rounded-xl text-xs font-bold bg-[#162E4D] text-white">
                    <i class="fa-solid fa-tree mr-1"></i> Vista Exterior
                </button>
                <button id="tabUrnaInt" onclick="cambiarPerspectivaUrna('interior')" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-700">
                    <i class="fa-solid fa-couch text-amber-600 mr-1"></i> Tapizado Interior
                </button>
            </div>
            <button onclick="alternarPerspectivaUrna()" class="text-xs font-bold text-amber-800 hover:text-amber-900 flex items-center gap-1">
                <i class="fa-solid fa-arrows-rotate"></i> Alternar
            </button>
        </div>

        <div class="bg-slate-950 p-4 flex items-center justify-center min-h-[300px] max-h-[420px]">
            <img id="visorUrnaImg" src="" alt="Urna" class="max-h-[380px] max-w-full object-contain rounded-xl shadow-lg">
        </div>

        <div class="p-4 bg-white border-t border-slate-200 flex flex-wrap items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-4 text-slate-600">
                <span>Madera: <strong id="visorUrnaMaterial" class="text-slate-900">Roble</strong></span>
                <span>Medidas: <strong id="visorUrnaMedidas" class="font-mono text-slate-900">200x65x55 cm</strong></span>
                <span>Stock: <strong id="visorUrnaStock" class="text-emerald-700 font-bold">5</strong></span>
                <span>Precio: <strong id="visorUrnaPrecio" class="text-[#162E4D] font-extrabold text-sm">$1.450.000</strong></span>
            </div>
            <button onclick="cerrarVisorUrnaModal()" class="bg-[#162E4D] text-white font-bold px-4 py-2 rounded-xl text-xs hover:bg-[#0D1C30] transition">
                Cerrar
            </button>
        </div>
    </div>
</div>
@endsection
