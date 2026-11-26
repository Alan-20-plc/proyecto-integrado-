@extends('layouts.app')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Great+Vibes&display=swap" rel="stylesheet">
<style>
    .font-caligrafia { font-family: 'Great Vibes', cursive; }
    .font-ceremonial { font-family: 'Cormorant Garamond', Georgia, serif; }

    /* Textura mármol / nubes suaves */
    .bg-marmol-suave {
        background-color: #F7F5F0;
        background-image:
            radial-gradient(at 18% 22%, rgba(255,255,255,0.95) 0px, transparent 55%),
            radial-gradient(at 82% 28%, rgba(226,232,240,0.65) 0px, transparent 50%),
            radial-gradient(at 45% 75%, rgba(255,255,255,0.9) 0px, transparent 60%),
            radial-gradient(at 85% 85%, rgba(220,227,234,0.55) 0px, transparent 55%);
    }

    .bg-cielo-celestial {
        background: linear-gradient(180deg, #B9E0FA 0%, #E0F2FE 42%, #F8FAFC 100%);
    }

    .bg-crema-perlado {
        background-color: #FCF9F2;
        background-image:
            radial-gradient(at 50% 35%, rgba(255,255,255,0.95) 0px, transparent 65%),
            radial-gradient(at 15% 85%, rgba(245,235,214,0.7) 0px, transparent 55%);
    }

    .bg-marino-solemne {
        background: linear-gradient(165deg, #091424 0%, #162E4D 50%, #091424 100%);
    }

    @media print {
        aside,
        header,
        .mobile-topbar,
        .no-print {
            display: none !important;
        }

        body,
        main {
            background: #ffffff !important;
            margin: 0 !important;
            padding: 0 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        #area-impresion-condolencia {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 auto !important;
            padding: 0 !important;
            box-shadow: none !important;
            border: none !important;
        }

        #preview-wrapper {
            padding: 0 !important;
            background: #ffffff !important;
            border: none !important;
            box-shadow: none !important;
        }

        #tarjeta-condolencia-preview {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            box-shadow: none !important;
            max-width: 480px !important;
        }
    }
</style>
@endpush

@section('content')
<div class="space-y-6">

    <!-- 1. HERO BANNER AZUL MARINO INSTITUCIONAL -->
    <div class="hero-banner rounded-2xl p-6 text-white soft-shadow flex flex-col sm:flex-row sm:items-center justify-between gap-4 no-print">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#DCE3EA]">
                <i class="fa-solid fa-dove"></i> Funeraria Cristo Rey &middot; Renato Osses
            </div>
            <h1 class="font-serif-title text-2xl sm:text-3xl font-bold mt-1">
                Formatos Oficiales de Condolencias
            </h1>
            <p class="text-xs sm:text-sm text-[#DCE3EA] mt-1">
                Diseño vertical tipo afiche con marcos florales, palomas, retrato del fallecido y carga de plantillas gráficas personalizadas.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white border border-white/25 font-bold text-xs sm:text-sm transition cursor-pointer">
                <i class="fa-solid fa-print"></i>
                <span>Imprimir Tarjeta</span>
            </button>
            <button type="submit" form="form-condolencias" formaction="{{ route('condolencias.pdf') }}" formnovalidate
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white hover:bg-[#DCE3EA] text-[#162E4D] font-extrabold text-xs sm:text-sm shadow-md transition cursor-pointer">
                <i class="fa-solid fa-file-pdf text-rose-600"></i>
                <span>Descargar PDF</span>
            </button>
        </div>
    </div>

    @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-xs sm:text-sm no-print">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- 2. CONTENEDOR PRINCIPAL: FORMULARIO + VISTA PREVIA VERTICAL -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- COLUMNA IZQUIERDA: SELECTOR DE PLANTILLAS, FOTO Y FORMULARIO -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-[#DCE3EA] shadow-xs p-5 space-y-5 no-print">
            <form id="form-condolencias" action="{{ route('condolencias.esquela') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <!-- 1. Selector de Plantilla + "+ Crear Nueva Plantilla" -->
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <label class="text-xs font-extrabold uppercase tracking-wider text-[#162E4D]">
                            1. Plantilla Gráfica
                        </label>
                        <button type="button"
                                onclick="document.getElementById('modal-nueva-plantilla').style.display='flex'"
                                class="text-[11px] font-bold text-white bg-[#162E4D] hover:bg-[#1E3E66] px-2.5 py-1 rounded-lg inline-flex items-center gap-1 transition cursor-pointer">
                            <i class="fa-solid fa-plus"></i> Crear Nueva Plantilla
                        </button>
                    </div>

                    <div class="grid grid-cols-1 gap-1.5 max-h-72 overflow-y-auto pr-1">
                        <label class="flex-1 cursor-pointer flex items-center gap-3 p-2.5 rounded-xl transition plantilla-opcion {{ $plantillasPersonalizadas->isEmpty() ? 'border-2 border-[#162E4D] bg-[#F4F7FA]' : 'border border-[#DCE3EA] bg-white hover:bg-[#F4F7FA]' }}"
                               data-tpl="palomas"
                               data-encabezado="RENATO OSSES"
                               data-imagen-fondo="{{ asset('images/esquelas/palomas.svg') }}">
                            <input type="radio" name="plantilla" value="palomas" {{ old('plantilla', $plantillasPersonalizadas->isEmpty() ? 'palomas' : 'custom_'.$plantillasPersonalizadas->first()->id) === 'palomas' ? 'checked' : '' }}
                                   class="accent-[#162E4D]" onchange="seleccionarPlantilla(this.value)">
                            <span class="text-xl">🕊️</span>
                            <div class="min-w-0">
                                <span class="font-bold text-xs text-[#162E4D] block">Clásico con Palomas</span>
                                <span class="text-[10px] text-slate-500 block">Diseño institucional</span>
                            </div>
                        </label>
                        @forelse($plantillasPersonalizadas as $idx => $cp)
                            <div class="flex items-center gap-1.5">
                                <label class="flex-1 cursor-pointer flex items-center gap-3 p-2.5 rounded-xl transition plantilla-opcion {{ $idx === 0 ? 'border-2 border-[#162E4D] bg-[#F4F7FA]' : 'border border-[#DCE3EA] bg-white hover:bg-[#F4F7FA]' }}"
                                       data-tpl="custom_{{ $cp->id }}"
                                       data-custom-id="{{ $cp->id }}"
                                       data-tema="{{ $cp->tema_fondo }}"
                                       data-encabezado="{{ $cp->encabezado }}"
                                       data-mensaje="{{ $cp->mensaje_predeterminado }}"
                                       data-color="{{ $cp->color_acento }}"
                                       data-imagen-fondo="{{ $cp->imagen_fondo_url ?? '' }}"
                                       data-ajustes='@json($cp->ajustes_layout ?? [])'>
                                    <input type="radio" name="plantilla" value="custom_{{ $cp->id }}" {{ old('plantilla', $idx === 0 ? 'custom_'.$cp->id : '') === 'custom_'.$cp->id ? 'checked' : '' }}
                                           class="accent-[#162E4D]" onchange="seleccionarPlantilla(this.value)">
                                    @if($cp->imagen_fondo_url)
                                        <img src="{{ $cp->imagen_fondo_url }}" alt="Fondo" class="w-6 h-8 rounded object-cover border border-slate-300 shrink-0">
                                    @else
                                        <span class="w-3 h-3 rounded-full shrink-0" style="background-color: {{ $cp->color_acento }};"></span>
                                    @endif
                                    <div class="min-w-0">
                                        <span class="font-bold text-xs text-[#162E4D] block truncate">{{ $cp->nombre }}</span>
                                        <span class="text-[10px] text-slate-500 block truncate">
                                            {{ $cp->imagen_fondo_url ? 'Imagen de fondo personalizada' : ($temasFondo[$cp->tema_fondo] ?? $cp->tema_fondo) }}
                                        </span>
                                    </div>
                                </label>
                                <button type="button"
                                        onclick="eliminarPlantillaPersonalizada({{ $cp->id }}, '{{ addslashes($cp->nombre) }}')"
                                        class="p-2 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition cursor-pointer"
                                        title="Eliminar plantilla">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            </div>
                        @empty
                            <div class="p-4 rounded-xl border border-dashed border-[#8FA3B8] bg-[#F4F7FA] text-center space-y-1.5">
                                <i class="fa-solid fa-images text-xl text-[#8FA3B8]"></i>
                                <p class="text-xs font-bold text-[#162E4D]">Aún no hay plantillas guardadas</p>
                                <p class="text-[11px] text-slate-500">
                                    Haga clic en <strong>«+ Crear Nueva Plantilla»</strong> para subir su primer diseño gráfico y reutilizarlo aquí.
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- 2. Retrato & Ajuste de Posición y Tamaño (Editor Visual) -->
                <div class="pt-3 border-t border-[#DCE3EA] space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <label class="text-xs font-extrabold uppercase tracking-wider text-[#162E4D]">
                            2. Retrato &amp; Ajuste de Posición y Tamaño
                        </label>
                        <button type="button" onclick="restablecerAjustesLayout()"
                                class="text-[10px] font-bold text-slate-500 hover:text-[#162E4D] underline cursor-pointer">
                            Restablecer
                        </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Subir fotografía</label>
                            <input type="file" id="inp-foto" name="esquela_foto" accept="image/*"
                                   onchange="previsualizarFoto(event)"
                                   class="w-full px-2 py-1.5 rounded-xl border border-[#DCE3EA] text-[11px] bg-[#F4F7FA] file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-[#162E4D] file:text-white file:font-bold file:text-[10px]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Estilo de marco</label>
                            <select id="inp-marco" name="marco_foto" onchange="actualizarVistaPrevia()"
                                    class="w-full px-2.5 py-2 rounded-xl border border-[#DCE3EA] text-xs bg-white focus:border-[#162E4D] focus:outline-none">
                                <option value="circular_dorado">Circular Dorado</option>
                                <option value="ovalado_clasico">Ovalado Clásico</option>
                                <option value="sin_foto">Sin Foto</option>
                            </select>
                        </div>
                    </div>

                    <!-- Controles interactivos del Retrato -->
                    <div class="bg-[#F4F7FA] p-3 rounded-xl border border-[#DCE3EA] space-y-2.5">
                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#162E4D]">
                            <i class="fa-solid fa-up-down-left-right mr-1 text-amber-600"></i> Retrato (o arrastre directo en la tarjeta)
                        </p>

                        <div>
                            <div class="flex justify-between text-[10px] font-bold text-slate-600 mb-0.5">
                                <span>Tamaño círculo</span>
                                <span id="lbl-foto-tamano">130px</span>
                            </div>
                            <input type="range" id="inp-foto-tamano" name="foto_tamano" min="80" max="260" value="130"
                                   oninput="actualizarVistaPrevia()" class="w-full accent-[#162E4D] cursor-pointer">
                        </div>

                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <div class="flex justify-between text-[10px] font-bold text-slate-600 mb-0.5">
                                    <span>Posición X (Izq/Der)</span>
                                    <span id="lbl-foto-x">0px</span>
                                </div>
                                <input type="range" id="inp-foto-offset-x" name="foto_offset_x" min="-120" max="120" value="0"
                                       oninput="actualizarVistaPrevia()" class="w-full accent-[#162E4D] cursor-pointer">
                            </div>
                            <div>
                                <div class="flex justify-between text-[10px] font-bold text-slate-600 mb-0.5">
                                    <span>Posición Y (Arr/Aba)</span>
                                    <span id="lbl-foto-offset">0px</span>
                                </div>
                                <input type="range" id="inp-foto-offset-y" name="foto_offset_y" min="-120" max="120" value="0"
                                       oninput="actualizarVistaPrevia()" class="w-full accent-[#162E4D] cursor-pointer">
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-2">
                            <div>
                                <div class="flex justify-between text-[10px] font-bold text-slate-600 mb-0.5">
                                    <span>Zoom</span>
                                    <span id="lbl-foto-zoom">1.0x</span>
                                </div>
                                <input type="range" id="inp-foto-zoom" name="foto_zoom" min="1" max="2.5" step="0.05" value="1"
                                       oninput="actualizarVistaPrevia()" class="w-full accent-[#162E4D] cursor-pointer">
                            </div>
                            <div>
                                <div class="flex justify-between text-[10px] font-bold text-slate-600 mb-0.5">
                                    <span>Encuadre X</span>
                                    <span id="lbl-foto-pos-x">50%</span>
                                </div>
                                <input type="range" id="inp-foto-pos-x" name="foto_pos_x" min="0" max="100" value="50"
                                       oninput="actualizarVistaPrevia()" class="w-full accent-[#162E4D] cursor-pointer">
                            </div>
                            <div>
                                <div class="flex justify-between text-[10px] font-bold text-slate-600 mb-0.5">
                                    <span>Encuadre Y</span>
                                    <span id="lbl-foto-pos-y">50%</span>
                                </div>
                                <input type="range" id="inp-foto-pos-y" name="foto_pos_y" min="0" max="100" value="50"
                                       oninput="actualizarVistaPrevia()" class="w-full accent-[#162E4D] cursor-pointer">
                            </div>
                        </div>

                        <label class="flex items-center gap-2 pt-1 cursor-pointer">
                            <input type="checkbox" id="inp-foto-sin-borde" name="foto_sin_borde" value="1"
                                   onchange="actualizarVistaPrevia()" class="w-3.5 h-3.5 accent-[#162E4D] rounded">
                            <span class="text-[11px] font-bold text-slate-700">Ocultar borde blanco/dorado del código</span>
                        </label>
                    </div>

                    <!-- Controles rápidos para Fechas, Nombre y Cuadro Velorio -->
                    <div class="bg-[#F4F7FA] p-3 rounded-xl border border-[#DCE3EA] space-y-2.5">
                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#162E4D]">
                            <i class="fa-solid fa-text-height mr-1 text-amber-600"></i> Bloques de Texto (Y &amp; Tamaño)
                        </p>

                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <div class="flex justify-between text-[10px] font-bold text-slate-600">
                                    <span>Fechas Y</span><span id="lbl-fechas-y">0px</span>
                                </div>
                                <input type="range" id="inp-fechas-y" name="fechas_y" min="-150" max="150" value="0"
                                       oninput="actualizarVistaPrevia()" class="w-full accent-[#162E4D] cursor-pointer">
                            </div>
                            <div>
                                <div class="flex justify-between text-[10px] font-bold text-slate-600">
                                    <span>Fechas Tam.</span><span id="lbl-fechas-size">11px</span>
                                </div>
                                <input type="range" id="inp-fechas-size" name="fechas_size" min="9" max="20" value="11"
                                       oninput="actualizarVistaPrevia()" class="w-full accent-[#162E4D] cursor-pointer">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <div class="flex justify-between text-[10px] font-bold text-slate-600">
                                    <span>Nombre Y</span><span id="lbl-nombre-y">0px</span>
                                </div>
                                <input type="range" id="inp-nombre-y" name="nombre_y" min="-150" max="150" value="0"
                                       oninput="actualizarVistaPrevia()" class="w-full accent-[#162E4D] cursor-pointer">
                            </div>
                            <div>
                                <div class="flex justify-between text-[10px] font-bold text-slate-600">
                                    <span>Nombre Tam.</span><span id="lbl-nombre-size">34px</span>
                                </div>
                                <input type="range" id="inp-nombre-size" name="nombre_size" min="22" max="58" value="34"
                                       oninput="actualizarVistaPrevia()" class="w-full accent-[#162E4D] cursor-pointer">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <div class="flex justify-between text-[10px] font-bold text-slate-600">
                                    <span>Velorio/Funeral Y</span><span id="lbl-caja-y">0px</span>
                                </div>
                                <input type="range" id="inp-caja-y" name="caja_y" min="-150" max="150" value="0"
                                       oninput="actualizarVistaPrevia()" class="w-full accent-[#162E4D] cursor-pointer">
                            </div>
                            <div>
                                <div class="flex justify-between text-[10px] font-bold text-slate-600">
                                    <span>Velorio Tam.</span><span id="lbl-caja-size">11px</span>
                                </div>
                                <input type="range" id="inp-caja-size" name="caja_size" min="9" max="18" value="11"
                                       oninput="actualizarVistaPrevia()" class="w-full accent-[#162E4D] cursor-pointer">
                            </div>
                        </div>

                        <label class="flex items-center gap-2 pt-1 cursor-pointer">
                            <input type="checkbox" id="inp-caja-sin-fondo" name="caja_sin_fondo" value="1"
                                   onchange="actualizarVistaPrevia()" class="w-3.5 h-3.5 accent-[#162E4D] rounded">
                            <span class="text-[11px] font-bold text-slate-700">Quitar fondo blanco sólido del recuadro</span>
                        </label>
                    </div>

                    <!-- Interruptor para ocultar encabezado institucional cuando la imagen ya lo trae -->
                    <label class="flex items-center gap-2.5 p-2.5 rounded-xl border border-[#DCE3EA] bg-white hover:bg-[#F4F7FA] cursor-pointer transition">
                        <input type="checkbox" id="inp-ocultar-encabezado" name="ocultar_encabezado" value="1"
                               onchange="actualizarVistaPrevia()" class="w-4 h-4 accent-[#162E4D] rounded">
                        <span class="text-xs font-bold text-[#162E4D]">
                            Ocultar encabezado institucional <span class="font-normal text-slate-500">(ya viene en el fondo)</span>
                        </span>
                    </label>

                    <!-- Botón Guardar Ajuste en esta Plantilla -->
                    <div id="wrap-guardar-ajustes" class="hidden">
                        <button type="button" onclick="guardarPosicionesPlantilla()"
                                class="w-full py-2 px-3 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-extrabold text-xs transition flex items-center justify-center gap-1.5 shadow-xs cursor-pointer">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>Guardar posiciones para esta plantilla</span>
                        </button>
                        <p id="msg-guardado-ajustes" class="hidden text-[11px] font-bold text-emerald-700 text-center mt-1"></p>
                    </div>
                </div>

                <!-- 3. Autocompletar desde Expediente (RUT) -->
                <div class="pt-3 border-t border-[#DCE3EA]">
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-[#162E4D] mb-1.5">
                        3. Autocompletar desde Expediente (RUT)
                    </label>
                    <select id="selector-expediente" name="servicio_id" onchange="autocompletarExpediente(this.value)"
                            class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs bg-[#F4F7FA] focus:border-[#162E4D] focus:outline-none">
                        <option value="" {{ old('servicio_id') ? '' : 'selected' }}>-- Ingreso manual o seleccione un RUT / Folio --</option>
                        @foreach($expedientesJson as $exp)
                            <option value="{{ $exp['id'] }}" {{ (string) old('servicio_id') === (string) $exp['id'] ? 'selected' : '' }}>
                                {{ $exp['folio'] }} &middot; {{ $exp['nombre'] }} {{ $exp['rut'] ? '(' . $exp['rut'] . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                    <div class="mt-2">
                        <label for="inp-fecha-expediente" class="block text-xs font-bold text-[#162E4D] mb-1">
                            Fecha de fallecimiento del expediente
                        </label>
                        <input type="date" id="inp-fecha-expediente" name="fecha_fallecimiento_expediente"
                               value="{{ old('fecha_fallecimiento_expediente') }}"
                               onchange="actualizarFechaVista()"
                               class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs bg-white focus:border-[#162E4D] focus:outline-none">
                        <p class="text-[10px] text-slate-500 mt-1">Obligatoria para crear una persona nueva; al elegir un expediente existente permite actualizar su fecha.</p>
                    </div>
                </div>

                <!-- 4. Datos del Servicio -->
                <div class="space-y-2.5 pt-3 border-t border-[#DCE3EA]">
                    <div>
                        <label class="block text-xs font-bold text-[#162E4D] mb-1">Título / encabezado de la esquela</label>
                        <input type="text" id="inp-titulo-esquela" name="esquela_titulo" maxlength="180"
                               value="{{ old('esquela_titulo', '') }}"
                               oninput="actualizarVistaPrevia()"
                               class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs sm:text-sm focus:border-[#162E4D] focus:outline-none">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <div>
                            <label for="inp-nombre" class="block text-xs font-bold text-[#162E4D] mb-1">Nombre completo del fallecido *</label>
                            <input type="text" id="inp-nombre" name="nombre_fallecido" required
                                   value="{{ old('nombre_fallecido', '') }}"
                                   placeholder="Escriba el nombre completo"
                                   oninput="actualizarVistaPrevia()"
                                   class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs sm:text-sm focus:border-[#162E4D] focus:outline-none">
                        </div>
                        <div>
                            <label for="inp-rut" class="block text-xs font-bold text-[#162E4D] mb-1">RUT del fallecido *</label>
                            <input type="text" id="inp-rut" name="rut_fallecido"
                                   value="{{ old('rut_fallecido', '') }}"
                                   placeholder="12.345.678-K"
                                   maxlength="15"
                                   autocomplete="off"
                                   {{ old('servicio_id') ? '' : 'required' }}
                                   {{ old('servicio_id') ? 'readonly' : '' }}
                                   class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs sm:text-sm focus:border-[#162E4D] focus:outline-none">
                            <p class="text-[10px] text-slate-500 mt-1">Obligatorio al crear manualmente; se completa al seleccionar un expediente.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-xs font-bold text-[#162E4D] mb-1">Fecha Nacimiento</label>
                            <input type="text" id="inp-nac" name="esquela_fecha_nacimiento" value="{{ old('esquela_fecha_nacimiento', '14 DE MAYO 1948') }}"
                                   oninput="actualizarVistaPrevia()"
                                   class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#162E4D] mb-1">Fecha Fallecimiento</label>
                            <input type="text" id="inp-fall" name="esquela_fecha_fallecimiento" value="{{ old('esquela_fecha_fallecimiento', strtoupper(now()->translatedFormat('d \\D\\E F Y'))) }}"
                                   readonly
                                   class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#162E4D] mb-1">Lugar / Dirección del Velorio</label>
                        <input type="text" id="inp-velorio" name="esquela_lugar_velacion"
                               value="{{ old('esquela_lugar_velacion', 'SALÓN VELATORIO CRISTO REY, CALLE BLANCO ENCALADA #840, TEMUCO') }}"
                               oninput="actualizarVistaPrevia()"
                               class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-xs font-bold text-[#162E4D] mb-1">Fecha y Hora Funeral</label>
                            <input type="text" id="inp-funeral" name="fecha_hora_funeral" value="{{ old('fecha_hora_funeral', 'MAÑANA A LAS 15:00 HRS') }}"
                                   oninput="actualizarVistaPrevia()"
                                   class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#162E4D] mb-1">Cementerio</label>
                            <input type="text" id="inp-cementerio" name="esquela_destino_final" value="{{ old('esquela_destino_final', 'CEMENTERIO GENERAL DE TEMUCO') }}"
                                   oninput="actualizarVistaPrevia()"
                                   class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#162E4D] mb-1">Hora de salida del cortejo</label>
                        <input type="text" id="inp-hora-salida-esquela" name="esquela_hora_salida" maxlength="80"
                               value="{{ old('esquela_hora_salida', '15:00') }}"
                               class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#162E4D] mb-1">Mensaje / Verso Opcional</label>
                        <textarea id="inp-mensaje" name="esquela_dedicatoria" rows="2" oninput="actualizarVistaPrevia()"
                                  placeholder="Opcional: verso bíblico o frase breve..."
                                  class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:outline-none">{{ old('esquela_dedicatoria') }}</textarea>
                    </div>
                </div>

                <div class="pt-2 flex gap-2">
                    <button type="button" onclick="window.print()"
                            class="flex-1 py-2.5 px-4 rounded-xl border border-[#DCE3EA] bg-[#F4F7FA] hover:bg-[#DCE3EA] text-[#162E4D] font-bold text-xs transition flex items-center justify-center gap-1.5 cursor-pointer">
                        <i class="fa-solid fa-print"></i> Imprimir
                    </button>
                    <button type="submit" formaction="{{ route('condolencias.esquela') }}"
                            class="flex-1 py-2.5 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-extrabold text-xs transition flex items-center justify-center gap-1.5 cursor-pointer">
                        <i class="fa-solid fa-cloud-arrow-up"></i> Guardar y publicar
                    </button>
                    <button type="submit" formaction="{{ route('condolencias.pdf') }}" formnovalidate
                            class="flex-1 py-2.5 px-4 rounded-xl bg-[#162E4D] hover:bg-[#1E3E66] text-white font-extrabold text-xs transition flex items-center justify-center gap-1.5 cursor-pointer">
                        <i class="fa-solid fa-file-pdf"></i> Descargar PDF
                    </button>
                </div>
            </form>

            <form id="form-eliminar-plantilla" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        </div>

        <!-- COLUMNA DERECHA: VISTA PREVIA VERTICAL TIPO AFICHE OFICIAL -->
        <div class="lg:col-span-7" id="area-impresion-condolencia">
            <div class="bg-white rounded-2xl border border-[#DCE3EA] shadow-xs p-4 sm:p-6" id="preview-wrapper">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-[#DCE3EA] no-print">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-[#162E4D] flex items-center gap-2">
                        <i class="fa-solid fa-eye text-amber-600"></i> Vista Previa Oficial (Formato 3:4)
                    </span>
                    <span id="badge-plantilla-activa" class="text-[11px] font-bold bg-[#DCE3EA] text-[#162E4D] px-2.5 py-1 rounded-lg">
                        Floral Palomas y Eucalipto (Oficial)
                    </span>
                </div>

                @include('condolencias.partials.esquela-afiche', ['modoPublico' => false])
            </div>
        </div>

    </div>
</div>

<!-- MODAL: + CREAR NUEVA PLANTILLA (CON IMAGEN DE FONDO CANVA/PHOTOSHOP) -->
<div id="modal-nueva-plantilla" style="display:none;" class="fixed inset-0 z-50 bg-slate-950/75 backdrop-blur-xs flex items-center justify-center p-4 no-print">
    <div class="bg-white rounded-3xl max-w-lg w-full shadow-2xl border border-[#DCE3EA] overflow-hidden max-h-[92vh] flex flex-col">
        <div class="p-5 bg-gradient-to-r from-[#162E4D] to-[#0F2036] text-white flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/10 border border-white/20 flex items-center justify-center text-amber-300">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                </div>
                <div>
                    <h3 class="font-serif-title text-lg font-bold">Crear Nueva Plantilla</h3>
                    <p class="text-xs text-[#DCE3EA]">Suba un diseño propio (Canva/Photoshop) o elija un tema base</p>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('modal-nueva-plantilla').style.display='none'"
                    class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-lg cursor-pointer">&times;</button>
        </div>

        <form action="{{ route('condolencias.plantillas.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 overflow-y-auto">
            @csrf

            <div>
                <label class="block text-xs font-bold text-[#162E4D] mb-1">Nombre de la Plantilla *</label>
                <input type="text" name="nombre" required placeholder="Ej: Marco Rosas Blancas Canva"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EA] text-xs sm:text-sm focus:border-[#162E4D] focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#162E4D] mb-1">
                    Imagen de Fondo Personalizada <span class="text-slate-400 font-normal">(Opcional — JPG/PNG/WEBP, ideal formato 3:4)</span>
                </label>
                <input type="file" name="imagen_fondo" accept="image/*"
                       class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs bg-[#F4F7FA] file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-[#162E4D] file:text-white file:font-bold file:text-xs">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#162E4D] mb-1">Tema de Respaldo / Estilo *</label>
                    <select name="tema_fondo" required
                            class="w-full px-3 py-2.5 rounded-xl border border-[#DCE3EA] text-xs sm:text-sm bg-white focus:border-[#162E4D] focus:outline-none">
                        @foreach($temasFondo as $tKey => $tLabel)
                            <option value="{{ $tKey }}">{{ $tLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#162E4D] mb-1">Color de Acento / Borde</label>
                    <input type="color" name="color_acento" value="#c5a059"
                           class="w-full h-10 p-1 rounded-xl border border-[#DCE3EA] bg-white cursor-pointer">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#162E4D] mb-1">Subtítulo / Encabezado</label>
                <input type="text" name="encabezado" value="RENATO OSSES"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EA] text-xs sm:text-sm focus:border-[#162E4D] focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#162E4D] mb-1">Mensaje Predeterminado (Opcional)</label>
                <textarea name="mensaje_predeterminado" rows="2"
                          placeholder="Verso o mensaje breve que se cargará al seleccionar esta plantilla..."
                          class="w-full px-3.5 py-2 rounded-xl border border-[#DCE3EA] text-xs sm:text-sm focus:border-[#162E4D] focus:outline-none"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-[#DCE3EA]">
                <button type="button" onclick="document.getElementById('modal-nueva-plantilla').style.display='none'"
                        class="px-4 py-2.5 rounded-xl border border-[#DCE3EA] text-xs font-bold text-slate-600 hover:bg-slate-100 cursor-pointer">
                    Cancelar
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#162E4D] hover:bg-[#1E3E66] text-white text-xs font-extrabold transition cursor-pointer">
                    Guardar Plantilla
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const expedientesData = @json($expedientesJson);
    let fotoDataUrlActual = '';

    const temasConfig = {
        'floral_oficial': {
            nombre: 'Floral Palomas y Eucalipto (Oficial)',
            bgClass: 'bg-marmol-suave text-[#1E293B] border border-[#c5a059]/70',
            cajaClass: 'border border-[#c5a059] bg-white/80 text-[#1E293B]',
            esOscuro: false
        },
        'cielo_celestial': {
            nombre: 'Cielo Celestial y Nubes Doradas',
            bgClass: 'bg-cielo-celestial text-[#162E4D] border border-[#c5a059]/80',
            cajaClass: 'border border-[#c5a059] bg-white/85 text-[#162E4D]',
            esOscuro: false
        },
        'rosas_lirios': {
            nombre: 'Rosas Blancas y Lirios de Paz',
            bgClass: 'bg-crema-perlado text-[#2F2A24] border border-[#c5a059]/80',
            cajaClass: 'border border-[#c5a059] bg-white/85 text-[#2F2A24]',
            esOscuro: false
        },
        'solemne_marino': {
            nombre: 'Solemne Azul Marino y Oro',
            bgClass: 'bg-marino-solemne text-white border-2 border-[#c5a059]',
            cajaClass: 'border border-[#c5a059] bg-[#0F2036]/85 text-white',
            esOscuro: true
        }
    };

    function previsualizarFoto(event) {
        const file = event.target.files && event.target.files[0];
        if (!file) {
            fotoDataUrlActual = '';
            actualizarVistaPrevia();
            return;
        }
        const reader = new FileReader();
        reader.onload = function(e) {
            fotoDataUrlActual = e.target.result;
            actualizarVistaPrevia();
        };
        reader.readAsDataURL(file);
    }

    function autocompletarExpediente(id) {
        const fechaExpediente = document.getElementById('inp-fecha-expediente');
        const rutInput = document.getElementById('inp-rut');
        fechaExpediente.required = !id;
        rutInput.required = !id;
        rutInput.readOnly = Boolean(id);
        if (!id) {
            rutInput.value = '';
            return;
        }
        const exp = expedientesData.find(e => String(e.id) === String(id));
        if (!exp) return;

        rutInput.value = exp.rut || '';
        const plantillaGrafica = exp.plantilla_grafica || 'palomas';
        const radioPlantilla = document.querySelector('input[name="plantilla"][value="' + plantillaGrafica + '"]');
        if (radioPlantilla) {
            radioPlantilla.checked = true;
            seleccionarPlantilla(plantillaGrafica);
        }
        document.getElementById('inp-marco').value = exp.esquela_marco_foto || 'circular_dorado';
        document.getElementById('inp-nombre').value = exp.nombre || '';
        document.getElementById('inp-nac').value = exp.esquela_fecha_nacimiento || '';
        document.getElementById('inp-fall').value = (exp.esquela_fecha_fallecimiento || exp.fecha_fallecimiento || '').toUpperCase();
        fechaExpediente.value = exp.fecha_fallecimiento_iso || '';
        document.getElementById('inp-velorio').value = (exp.esquela_lugar_velacion || exp.velorio || '').toUpperCase();
        document.getElementById('inp-funeral').value = (exp.funeral || '').toUpperCase();
        document.getElementById('inp-cementerio').value = (exp.esquela_destino_final || exp.cementerio || '').toUpperCase();
        document.getElementById('inp-titulo-esquela').value = exp.esquela_titulo || '';
        document.getElementById('inp-hora-salida-esquela').value = exp.esquela_hora_salida || exp.hora_salida || '15:00';
        document.getElementById('inp-mensaje').value = exp.esquela_dedicatoria || '';
        if (exp.esquela_ajustes) {
            aplicarAjustesAFormulario(exp.esquela_ajustes);
        }
        fotoDataUrlActual = exp.esquela_foto_url || exp.foto_url || '';

        actualizarVistaPrevia();
    }

    function actualizarFechaVista() {
        const fecha = document.getElementById('inp-fecha-expediente').value;
        if (!fecha) return;

        const [year, month, day] = fecha.split('-').map(Number);
        document.getElementById('inp-fall').value = new Intl.DateTimeFormat('es-CL', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        }).format(new Date(year, month - 1, day, 12)).toUpperCase();
        actualizarVistaPrevia();
    }

    function aplicarAjustesAFormulario(aj) {
        aj = aj || {};
        document.getElementById('inp-foto-tamano').value       = aj.foto_tamano ?? 130;
        document.getElementById('inp-foto-offset-x').value     = aj.foto_offset_x ?? 0;
        document.getElementById('inp-foto-offset-y').value     = aj.foto_offset_y ?? 0;
        document.getElementById('inp-foto-zoom').value         = aj.foto_zoom ?? 1;
        document.getElementById('inp-foto-pos-x').value        = aj.foto_pos_x ?? 50;
        document.getElementById('inp-foto-pos-y').value        = aj.foto_pos_y ?? 50;
        document.getElementById('inp-foto-sin-borde').checked  = Boolean(aj.foto_sin_borde);
        document.getElementById('inp-fechas-y').value          = aj.fechas_y ?? 0;
        document.getElementById('inp-fechas-size').value       = aj.fechas_size ?? 11;
        document.getElementById('inp-nombre-y').value          = aj.nombre_y ?? 0;
        document.getElementById('inp-nombre-size').value       = aj.nombre_size ?? 34;
        document.getElementById('inp-caja-y').value            = aj.caja_y ?? 0;
        document.getElementById('inp-caja-size').value         = aj.caja_size ?? 11;
        document.getElementById('inp-caja-sin-fondo').checked  = Boolean(aj.caja_sin_fondo);
        if (typeof aj.ocultar_encabezado !== 'undefined') {
            document.getElementById('inp-ocultar-encabezado').checked = Boolean(aj.ocultar_encabezado);
        }
    }

    function obtenerAjustesActuales() {
        return {
            foto_tamano:        parseInt(document.getElementById('inp-foto-tamano').value || '130', 10),
            foto_offset_x:      parseInt(document.getElementById('inp-foto-offset-x').value || '0', 10),
            foto_offset_y:      parseInt(document.getElementById('inp-foto-offset-y').value || '0', 10),
            foto_zoom:          parseFloat(document.getElementById('inp-foto-zoom').value || '1'),
            foto_pos_x:         parseInt(document.getElementById('inp-foto-pos-x').value || '50', 10),
            foto_pos_y:         parseInt(document.getElementById('inp-foto-pos-y').value || '50', 10),
            foto_sin_borde:     document.getElementById('inp-foto-sin-borde').checked,
            fechas_y:           parseInt(document.getElementById('inp-fechas-y').value || '0', 10),
            fechas_size:        parseInt(document.getElementById('inp-fechas-size').value || '11', 10),
            nombre_y:           parseInt(document.getElementById('inp-nombre-y').value || '0', 10),
            nombre_size:        parseInt(document.getElementById('inp-nombre-size').value || '34', 10),
            caja_y:             parseInt(document.getElementById('inp-caja-y').value || '0', 10),
            caja_size:          parseInt(document.getElementById('inp-caja-size').value || '11', 10),
            caja_sin_fondo:     document.getElementById('inp-caja-sin-fondo').checked,
            ocultar_encabezado: document.getElementById('inp-ocultar-encabezado').checked
        };
    }

    function restablecerAjustesLayout() {
        const plantillaKey = document.querySelector('input[name="plantilla"]:checked')?.value || 'floral_oficial';
        const label = document.querySelector('.plantilla-opcion[data-tpl="' + plantillaKey + '"]');
        const tieneFondoPropio = Boolean(label && label.getAttribute('data-imagen-fondo'));
        aplicarAjustesAFormulario({ ocultar_encabezado: tieneFondoPropio });
        actualizarVistaPrevia();
    }

    function seleccionarPlantilla(key) {
        const label = document.querySelector('.plantilla-opcion[data-tpl="' + key + '"]');
        const chkEnc = document.getElementById('inp-ocultar-encabezado');
        if (label) {
            const msgCustom = label.getAttribute('data-mensaje');
            if (msgCustom) {
                document.getElementById('inp-mensaje').value = msgCustom;
            }
            const tieneFondoPropio = Boolean(label.getAttribute('data-imagen-fondo'));
            let ajGuardados = {};
            try {
                ajGuardados = JSON.parse(label.getAttribute('data-ajustes') || '{}') || {};
            } catch (e) { ajGuardados = {}; }

            if (Object.keys(ajGuardados).length > 0) {
                aplicarAjustesAFormulario(ajGuardados);
            } else {
                aplicarAjustesAFormulario({ ocultar_encabezado: tieneFondoPropio });
            }
        } else if (chkEnc) {
            aplicarAjustesAFormulario({ ocultar_encabezado: false });
        }
        actualizarVistaPrevia();
    }

    function guardarPosicionesPlantilla() {
        const plantillaKey = document.querySelector('input[name="plantilla"]:checked')?.value || '';
        const label = document.querySelector('.plantilla-opcion[data-tpl="' + plantillaKey + '"]');
        const customId = label?.getAttribute('data-custom-id');
        if (!customId) return;

        const ajustes = obtenerAjustesActuales();
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const msgEl = document.getElementById('msg-guardado-ajustes');

        fetch('/sistema/condolencias/plantillas/' + customId + '/ajustes', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf
            },
            body: JSON.stringify({ ajustes: ajustes })
        })
        .then(r => r.json())
        .then(data => {
            if (data && data.ok) {
                label.setAttribute('data-ajustes', JSON.stringify(data.ajustes));
                if (msgEl) {
                    msgEl.textContent = '✓ ' + data.message;
                    msgEl.classList.remove('hidden');
                    setTimeout(() => msgEl.classList.add('hidden'), 3500);
                }
            }
        })
        .catch(() => alert('No se pudieron guardar las posiciones de la plantilla.'));
    }

    function eliminarPlantillaPersonalizada(id, nombre) {
        if (!confirm('¿Eliminar la plantilla «' + nombre + '»?')) return;
        const form = document.getElementById('form-eliminar-plantilla');
        form.action = '/sistema/condolencias/plantillas/' + id;
        form.submit();
    }

    function actualizarVistaPrevia() {
        const plantillaKey = document.querySelector('input[name="plantilla"]:checked')?.value || 'floral_oficial';
        const labelEl      = document.querySelector('.plantilla-opcion[data-tpl="' + plantillaKey + '"]');

        let temaVisual   = plantillaKey;
        let subtitulo    = 'RENATO OSSES';
        let colorAcento  = '#c5a059';
        let imagenFondo  = labelEl?.getAttribute('data-imagen-fondo') || '';
        let nombreBadge  = null;
        let esCustom     = false;

        if (plantillaKey.startsWith('custom_') && labelEl) {
            esCustom    = true;
            temaVisual  = labelEl.getAttribute('data-tema') || 'floral_oficial';
            subtitulo   = labelEl.getAttribute('data-encabezado') || 'RENATO OSSES';
            colorAcento = labelEl.getAttribute('data-color') || '#c5a059';
            imagenFondo = labelEl.getAttribute('data-imagen-fondo') || '';
            nombreBadge = labelEl.querySelector('.font-bold')?.textContent || 'Personalizada';
        }

        document.getElementById('wrap-guardar-ajustes').classList.toggle('hidden', !esCustom);

        const esFondoPropio = Boolean(imagenFondo);
        const cfg = temasConfig[temaVisual] || temasConfig['floral_oficial'];
        const aj  = obtenerAjustesActuales();

        // Actualizar etiquetas de sliders
        document.getElementById('lbl-foto-tamano').textContent = aj.foto_tamano + 'px';
        document.getElementById('lbl-foto-x').textContent      = (aj.foto_offset_x > 0 ? '+' : '') + aj.foto_offset_x + 'px';
        document.getElementById('lbl-foto-offset').textContent = (aj.foto_offset_y > 0 ? '+' : '') + aj.foto_offset_y + 'px';
        document.getElementById('lbl-foto-zoom').textContent   = aj.foto_zoom.toFixed(2) + 'x';
        document.getElementById('lbl-foto-pos-x').textContent  = aj.foto_pos_x + '%';
        document.getElementById('lbl-foto-pos-y').textContent  = aj.foto_pos_y + '%';
        document.getElementById('lbl-fechas-y').textContent    = (aj.fechas_y > 0 ? '+' : '') + aj.fechas_y + 'px';
        document.getElementById('lbl-fechas-size').textContent = aj.fechas_size + 'px';
        document.getElementById('lbl-nombre-y').textContent    = (aj.nombre_y > 0 ? '+' : '') + aj.nombre_y + 'px';
        document.getElementById('lbl-nombre-size').textContent = aj.nombre_size + 'px';
        document.getElementById('lbl-caja-y').textContent      = (aj.caja_y > 0 ? '+' : '') + aj.caja_y + 'px';
        document.getElementById('lbl-caja-size').textContent   = aj.caja_size + 'px';

        // Resaltar tarjeta seleccionada en el listado
        document.querySelectorAll('.plantilla-opcion').forEach(card => {
            const esActiva = card.getAttribute('data-tpl') === plantillaKey;
            card.className = 'flex-1 cursor-pointer flex items-center gap-3 p-2.5 rounded-xl transition plantilla-opcion ' +
                (esActiva ? 'border-2 border-[#162E4D] bg-[#F4F7FA]' : 'border border-[#DCE3EA] bg-white hover:bg-[#F4F7FA]');
        });

        document.getElementById('badge-plantilla-activa').textContent = nombreBadge || cfg.nombre;

        // Aplicar fondo al lienzo 3:4
        const tarjeta = document.getElementById('tarjeta-condolencia-preview');
        const velo    = document.getElementById('prev-velo-fondo');

        if (esFondoPropio) {
            tarjeta.className = 'relative overflow-hidden max-w-[460px] min-h-[615px] aspect-[3/4] mx-auto shadow-2xl flex flex-col justify-between px-7 py-8 text-center text-[#1E293B] bg-cover bg-center border-0 select-none';
            tarjeta.style.backgroundImage = "url('" + imagenFondo + "')";
            tarjeta.style.backgroundSize  = 'cover';
            tarjeta.style.backgroundPosition = 'center';
            velo.classList.add('hidden');
        } else {
            tarjeta.style.backgroundImage = '';
            velo.classList.add('hidden');
            tarjeta.className = 'relative overflow-hidden max-w-[460px] min-h-[615px] aspect-[3/4] mx-auto shadow-2xl flex flex-col justify-between px-7 py-8 text-center transition-all duration-300 select-none ' + cfg.bgClass;
        }

        // Ocultar ornamentos SVG, palomas y cruz entre fechas cuando hay fondo personalizado
        ['floral_oficial', 'cielo_celestial', 'rosas_lirios', 'solemne_marino'].forEach(k => {
            const orn = document.getElementById('orn-' + k);
            if (orn) orn.classList.toggle('hidden', esFondoPropio || k !== temaVisual);
        });
        document.getElementById('prev-paloma-izq').classList.toggle('hidden', esFondoPropio);
        document.getElementById('prev-paloma-der').classList.toggle('hidden', esFondoPropio);
        document.getElementById('prev-cruz-fechas').classList.toggle('hidden', esFondoPropio);

        // Interruptor "Ocultar encabezado institucional"
        document.getElementById('prev-encabezado-bloque').classList.toggle('hidden', aj.ocultar_encabezado);
        document.getElementById('prev-en-memoria').classList.toggle('hidden', aj.ocultar_encabezado);

        // Caja inferior (arrastrable Y, tamaño, opción quitar fondo blanco sólido)
        const caja = document.getElementById('prev-caja-dorada');
        if (aj.caja_sin_fondo) {
            caja.className = 'relative z-10 px-4 py-2 text-center space-y-1 cursor-move hover:outline-dashed hover:outline-1 hover:outline-amber-500/70 ' +
                (!esFondoPropio && cfg.esOscuro ? 'text-white' : 'text-[#1E293B]');
            caja.style.borderColor = 'transparent';
        } else if (esFondoPropio) {
            caja.className = 'relative z-10 px-4 py-3 text-center space-y-1.5 border border-[#c5a059] bg-white/95 text-[#1E293B] shadow-sm cursor-move hover:outline-dashed hover:outline-1 hover:outline-amber-500/70';
            caja.style.borderColor = colorAcento;
        } else {
            caja.className = 'relative z-10 px-4 py-3 text-center space-y-1.5 backdrop-blur-[1px] cursor-move hover:outline-dashed hover:outline-1 hover:outline-amber-500/70 ' + cfg.cajaClass;
            caja.style.borderColor = colorAcento;
        }
        caja.style.transform = 'translateY(' + aj.caja_y + 'px)';
        document.getElementById('prev-texto-velorio').style.fontSize = aj.caja_size + 'px';
        document.getElementById('prev-texto-funeral').style.fontSize = aj.caja_size + 'px';

        // Colores del logo y corona según fondo claro/oscuro
        document.getElementById('prev-logo-subtitulo').textContent = subtitulo;
        document.getElementById('prev-corona-svg').style.color = (!esFondoPropio && cfg.esOscuro) ? '#FDE68A' : '#0F172A';

        // Retrato, marco, posición X/Y, zoom, encuadre y opción sin borde
        const marco     = document.getElementById('inp-marco').value;
        const fotoWrap  = document.getElementById('prev-foto-wrap');
        const fotoMarco = document.getElementById('prev-foto-marco');
        const fotoImg   = document.getElementById('prev-foto-img');
        const fotoPh    = document.getElementById('prev-foto-placeholder');

        if (marco === 'sin_foto') {
            fotoWrap.classList.add('hidden');
        } else {
            fotoWrap.classList.remove('hidden');
            fotoWrap.className = 'flex items-center justify-center gap-3 my-1 cursor-move';
            fotoWrap.style.transform = 'translate(' + aj.foto_offset_x + 'px, ' + aj.foto_offset_y + 'px)';

            const radioClase = marco === 'ovalado_clasico' ? 'rounded-[50%] ' : 'rounded-full ';
            const bordeClase = aj.foto_sin_borde ? 'border-0 shadow-none bg-transparent ' : 'border-4 shadow-lg bg-white ';
            fotoMarco.className = radioClase + bordeClase + 'overflow-hidden flex items-center justify-center shrink-0 hover:outline-dashed hover:outline-1 hover:outline-amber-500/70';
            fotoMarco.style.width       = aj.foto_tamano + 'px';
            fotoMarco.style.height      = (marco === 'ovalado_clasico' ? Math.round(aj.foto_tamano * 1.24) : aj.foto_tamano) + 'px';
            fotoMarco.style.borderColor = aj.foto_sin_borde ? 'transparent' : colorAcento;

            if (fotoDataUrlActual) {
                fotoImg.src = fotoDataUrlActual;
                fotoImg.style.objectPosition = aj.foto_pos_x + '% ' + aj.foto_pos_y + '%';
                fotoImg.style.transform      = 'scale(' + aj.foto_zoom + ')';
                fotoImg.classList.remove('hidden');
                fotoPh.classList.add('hidden');
            } else {
                fotoImg.classList.add('hidden');
                fotoPh.classList.remove('hidden');
            }
        }

        // Fechas y Nombre (arrastrables Y, tamaño y halo blanco sobre fondos propios)
        const fechasWrap = document.getElementById('prev-fechas-wrap');
        const nombreEl   = document.getElementById('prev-nombre');

        fechasWrap.style.transform = 'translateY(' + aj.fechas_y + 'px)';
        fechasWrap.style.fontSize  = aj.fechas_size + 'px';
        nombreEl.style.transform   = 'translateY(' + aj.nombre_y + 'px)';
        nombreEl.style.fontSize    = aj.nombre_size + 'px';

        if (esFondoPropio) {
            fechasWrap.className = 'flex items-center justify-center gap-10 font-ceremonial font-bold tracking-wider uppercase cursor-move hover:outline-dashed hover:outline-1 hover:outline-amber-500/70';
            fechasWrap.style.textShadow = '0 0 8px rgba(255,255,255,0.95)';
            nombreEl.style.textShadow   = '0 0 8px rgba(255,255,255,0.95), 0 0 14px rgba(255,255,255,0.85)';
        } else {
            fechasWrap.className = 'flex items-center justify-center gap-2.5 font-ceremonial font-bold tracking-wider uppercase cursor-move hover:outline-dashed hover:outline-1 hover:outline-amber-500/70';
            fechasWrap.style.textShadow = '';
            nombreEl.style.textShadow   = '';
        }
        nombreEl.className = 'font-caligrafia leading-tight px-2 pt-1 cursor-move hover:outline-dashed hover:outline-1 hover:outline-amber-500/70';

        // Actualizar textos
        const nombre  = document.getElementById('inp-nombre').value.trim() || 'Nombre del Fallecido';
        const titulo  = document.getElementById('inp-titulo-esquela').value.trim() || 'En Memoria de';
        const nac     = document.getElementById('inp-nac').value.trim() || '—';
        const fall    = document.getElementById('inp-fall').value.trim() || '—';
        const velorio = document.getElementById('inp-velorio').value.trim() || 'POR CONFIRMAR';
        const funeral = document.getElementById('inp-funeral').value.trim() || 'POR CONFIRMAR';
        const cement  = document.getElementById('inp-cementerio').value.trim() || 'POR CONFIRMAR';
        const mensaje = document.getElementById('inp-mensaje').value.trim();

        document.getElementById('prev-nombre').textContent = nombre;
        document.getElementById('prev-en-memoria').textContent = titulo;
        document.getElementById('prev-nac').textContent    = nac;
        document.getElementById('prev-fall').textContent   = fall;

        const msgEl = document.getElementById('prev-mensaje');
        if (mensaje) {
            msgEl.textContent = '«' + mensaje + '»';
            msgEl.classList.remove('hidden');
        } else {
            msgEl.classList.add('hidden');
        }

        document.getElementById('prev-texto-velorio').textContent =
            'SU VELORIO SE ESTÁ REALIZANDO EN ' + velorio.toUpperCase() + '.';
        document.getElementById('prev-texto-funeral').textContent =
            'SU FUNERAL SE LLEVARÁ A CABO EL DÍA ' + funeral.toUpperCase() + ' EN EL ' + cement.toUpperCase() + '.';
    }

    // Arrastre con mouse (mousedown + mousemove + mouseup) para mover libremente los bloques en la vista previa
    function habilitarArrastre(elId, inputXId, inputYId) {
        const el = document.getElementById(elId);
        if (!el) return;

        let arrastrando = false;
        let startMouseX = 0, startMouseY = 0;
        let origX = 0, origY = 0;

        el.addEventListener('mousedown', function(e) {
            arrastrando = true;
            startMouseX = e.clientX;
            startMouseY = e.clientY;
            origX = inputXId ? parseInt(document.getElementById(inputXId).value || '0', 10) : 0;
            origY = parseInt(document.getElementById(inputYId).value || '0', 10);
            e.preventDefault();
        });

        document.addEventListener('mousemove', function(e) {
            if (!arrastrando) return;
            const dx = Math.round(e.clientX - startMouseX);
            const dy = Math.round(e.clientY - startMouseY);

            if (inputXId) {
                const inpX = document.getElementById(inputXId);
                inpX.value = Math.max(parseInt(inpX.min, 10), Math.min(parseInt(inpX.max, 10), origX + dx));
            }
            const inpY = document.getElementById(inputYId);
            inpY.value = Math.max(parseInt(inpY.min, 10), Math.min(parseInt(inpY.max, 10), origY + dy));
            actualizarVistaPrevia();
        });

        document.addEventListener('mouseup', function() {
            arrastrando = false;
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const servicioSeleccionado = document.getElementById('selector-expediente').value;
        const rutInput = document.getElementById('inp-rut');
        document.getElementById('inp-fecha-expediente').required = !servicioSeleccionado;
        rutInput.required = !servicioSeleccionado;
        rutInput.readOnly = Boolean(servicioSeleccionado);
        if (servicioSeleccionado && !rutInput.value) {
            const expediente = expedientesData.find(e => String(e.id) === String(servicioSeleccionado));
            rutInput.value = expediente ? expediente.rut || '' : '';
        }
        habilitarArrastre('prev-foto-wrap',   'inp-foto-offset-x', 'inp-foto-offset-y');
        habilitarArrastre('prev-fechas-wrap', null,                'inp-fechas-y');
        habilitarArrastre('prev-nombre',      null,                'inp-nombre-y');
        habilitarArrastre('prev-caja-dorada', null,                'inp-caja-y');

        const seleccionada = document.querySelector('input[name="plantilla"]:checked');
        if (seleccionada) {
            seleccionarPlantilla(seleccionada.value);
        } else {
            actualizarVistaPrevia();
        }
    });
</script>
@endsection
