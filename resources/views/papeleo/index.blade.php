@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- 1. HERO BANNER AZUL MARINO INSTITUCIONAL -->
    <div class="hero-banner rounded-2xl p-6 text-white soft-shadow flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#DCE3EA]">
                <i class="fa-solid fa-file-shield"></i> Archivo Digital &amp; Respaldo Documental
            </div>
            <h1 class="font-serif-title text-2xl sm:text-3xl font-bold mt-1">
                Historial de Papeleo / Documentos
            </h1>
            <p class="text-xs sm:text-sm text-[#DCE3EA] mt-1">
                Repositorio centralizado de Certificados de Defunción, Pases de Sepultación, Contratos y Asignaciones IPS/AFP.
            </p>
        </div>

        <button type="button"
                onclick="document.getElementById('modal-subir-documento').style.display='flex'"
                class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-white hover:bg-[#DCE3EA] text-[#162E4D] font-extrabold text-xs sm:text-sm shadow-md transition shrink-0 cursor-pointer">
            <i class="fa-solid fa-plus"></i>
            <span>Subir Documento</span>
        </button>
    </div>

    <!-- ALERTAS DE SESIÓN -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-xs sm:text-sm font-semibold flex items-center gap-2">
            <i class="fa-solid fa-circle-check text-emerald-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-xs sm:text-sm font-semibold flex items-center gap-2">
            <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-xs sm:text-sm">
            <p class="font-bold mb-1">Revise los campos del formulario:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- 2. TARJETAS DE RESUMEN -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-[#DCE3EA] shadow-xs flex items-center justify-between border-l-4 border-l-[#162E4D]">
            <div>
                <span class="text-[11px] font-extrabold uppercase text-slate-500 tracking-wider block">Total Archivados</span>
                <span class="text-2xl font-black text-[#162E4D] mt-1 block">{{ $stats['total'] }}</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-[#DCE3EA] text-[#162E4D] flex items-center justify-center text-lg">
                <i class="fa-solid fa-folder-tree"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-[#DCE3EA] shadow-xs flex items-center justify-between border-l-4 border-l-slate-500">
            <div>
                <span class="text-[11px] font-extrabold uppercase text-slate-500 tracking-wider block">Cert. Defunción</span>
                <span class="text-2xl font-black text-[#162E4D] mt-1 block">{{ $stats['defunciones'] }}</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-slate-100 text-slate-700 flex items-center justify-center text-lg">
                <i class="fa-solid fa-file-medical"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-[#DCE3EA] shadow-xs flex items-center justify-between border-l-4 border-l-amber-500">
            <div>
                <span class="text-[11px] font-extrabold uppercase text-slate-500 tracking-wider block">Pases Sepultación</span>
                <span class="text-2xl font-black text-[#162E4D] mt-1 block">{{ $stats['pases'] }}</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center text-lg">
                <i class="fa-solid fa-stamp"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-[#DCE3EA] shadow-xs flex items-center justify-between border-l-4 border-l-emerald-600">
            <div>
                <span class="text-[11px] font-extrabold uppercase text-slate-500 tracking-wider block">Asig. IPS / AFP</span>
                <span class="text-2xl font-black text-[#162E4D] mt-1 block">{{ $stats['ips_afp'] }}</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-lg">
                <i class="fa-solid fa-landmark"></i>
            </div>
        </div>
    </div>

    <!-- 3. BARRA DE BÚSQUEDA Y FILTROS (RUT, NOMBRE, TIPO, AÑO / MES) -->
    <div class="bg-white rounded-2xl p-5 border border-[#DCE3EA] shadow-xs">
        <form method="GET" action="{{ route('papeleo.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            <div class="md:col-span-4">
                <label class="block text-[11px] font-bold text-[#162E4D] uppercase tracking-wider mb-1">
                    <i class="fa-solid fa-magnifying-glass mr-1 text-[#8FA3B8]"></i> Buscar por RUT, Título o Tipo
                </label>
                <input type="text" name="buscar" value="{{ $buscar }}"
                       placeholder="Ej: 12.345.678-9, Pase, Contrato..."
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EA] text-xs sm:text-sm focus:border-[#162E4D] focus:outline-none">
            </div>

            <div class="md:col-span-3">
                <label class="block text-[11px] font-bold text-[#162E4D] uppercase tracking-wider mb-1">
                    Tipo de Documento
                </label>
                <select name="tipo" class="w-full px-3 py-2.5 rounded-xl border border-[#DCE3EA] text-xs sm:text-sm bg-white focus:border-[#162E4D] focus:outline-none">
                    <option value="">Todos los tipos</option>
                    @foreach($tipos as $t)
                        <option value="{{ $t }}" {{ $tipo === $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-[11px] font-bold text-[#162E4D] uppercase tracking-wider mb-1">
                    Año
                </label>
                <select name="anio" class="w-full px-3 py-2.5 rounded-xl border border-[#DCE3EA] text-xs sm:text-sm bg-white focus:border-[#162E4D] focus:outline-none">
                    <option value="">Todos</option>
                    @foreach($aniosDisponibles as $a)
                        <option value="{{ $a }}" {{ (string)$anio === (string)$a ? 'selected' : '' }}>{{ $a }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-[11px] font-bold text-[#162E4D] uppercase tracking-wider mb-1">
                    Mes
                </label>
                @php
                    $mesesNombre = [
                        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
                        5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
                        9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
                    ];
                @endphp
                <select name="mes" class="w-full px-3 py-2.5 rounded-xl border border-[#DCE3EA] text-xs sm:text-sm bg-white focus:border-[#162E4D] focus:outline-none">
                    <option value="">Todos</option>
                    @foreach($mesesNombre as $num => $nom)
                        <option value="{{ $num }}" {{ (string)$mes === (string)$num ? 'selected' : '' }}>{{ $nom }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-1 flex gap-1.5">
                <button type="submit"
                        class="w-full py-2.5 px-3 rounded-xl bg-[#162E4D] hover:bg-[#1E3E66] text-white font-bold text-xs transition flex items-center justify-center gap-1"
                        title="Filtrar">
                    <i class="fa-solid fa-filter"></i>
                    <span class="md:hidden">Filtrar</span>
                </button>
                @if($buscar !== '' || $tipo !== '' || $anio !== '' || $mes !== '')
                    <a href="{{ route('papeleo.index') }}"
                       class="py-2.5 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs transition flex items-center justify-center"
                       title="Limpiar filtros">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- 4. TABLA HISTORIAL DE DOCUMENTOS -->
    <div class="bg-white rounded-2xl border border-[#DCE3EA] shadow-xs overflow-hidden">
        <div class="p-4 bg-white border-b border-[#DCE3EA] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="font-serif-title text-base font-bold text-[#162E4D] flex items-center gap-2">
                    <i class="fa-solid fa-box-archive text-[#8FA3B8]"></i> Documentos Registrados ({{ $documentos->count() }})
                </h3>
                <p class="text-xs text-slate-500">Haga clic en «Ver» para previsualizar PDFs o imágenes en pantalla sin salir del sistema.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead>
                    <tr class="bg-[#162E4D] text-white border-b-2 border-[#8FA3B8]">
                        <th class="p-3.5 font-bold uppercase text-[11px]">Tipo</th>
                        <th class="p-3.5 font-bold uppercase text-[11px]">Título &amp; Observaciones</th>
                        <th class="p-3.5 font-bold uppercase text-[11px]">RUT Asociado</th>
                        <th class="p-3.5 font-bold uppercase text-[11px]">Fecha Emisión</th>
                        <th class="p-3.5 font-bold uppercase text-[11px] text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#DCE3EA]">
                    @forelse($documentos as $doc)
                        <tr class="hover:bg-[#F4F7FA] transition">
                            <td class="p-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border text-xs font-bold {{ $doc->badge_clase }}">
                                    <i class="fa-solid {{ $doc->es_pdf ? 'fa-file-pdf text-rose-600' : 'fa-file-image text-blue-600' }}"></i>
                                    {{ $doc->tipo_documento }}
                                </span>
                            </td>
                            <td class="p-3.5">
                                <strong class="text-[#162E4D] font-bold block">{{ $doc->titulo }}</strong>
                                @if($doc->observaciones)
                                    <span class="text-xs text-slate-500 block mt-0.5">{{ $doc->observaciones }}</span>
                                @endif
                                @if($doc->nombre_original)
                                    <span class="text-[11px] font-mono text-slate-400 block mt-0.5">{{ $doc->nombre_original }}</span>
                                @endif
                            </td>
                            <td class="p-3.5 whitespace-nowrap">
                                @if($doc->rut_asociado)
                                    <span class="font-mono font-bold text-[#162E4D] bg-[#DCE3EA]/70 px-2.5 py-1 rounded-lg border border-[#8FA3B8]/30">
                                        {{ $doc->rut_asociado }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400 italic">Documento General</span>
                                @endif
                            </td>
                            <td class="p-3.5 whitespace-nowrap font-mono text-xs text-slate-700">
                                {{ $doc->fecha_emision ? $doc->fecha_emision->format('d/m/Y') : $doc->created_at->format('d/m/Y') }}
                            </td>
                            <td class="p-3.5">
                                <div class="flex items-center justify-center gap-1.5">
                                    <!-- Ver en pantalla -->
                                    <button type="button"
                                            onclick="abrirVisorPapeleo('{{ addslashes($doc->titulo) }}', '{{ addslashes($doc->tipo_documento) }}', '{{ route('papeleo.ver', $doc->id) }}', {{ $doc->es_pdf ? 'true' : 'false' }}, '{{ route('papeleo.descargar', $doc->id) }}')"
                                            class="px-2.5 py-1.5 rounded-lg bg-[#162E4D] hover:bg-[#1E3E66] text-white text-xs font-bold inline-flex items-center gap-1 transition cursor-pointer"
                                            title="Ver en pantalla">
                                        <i class="fa-solid fa-eye"></i>
                                        <span>Ver</span>
                                    </button>

                                    <!-- Descargar -->
                                    <a href="{{ route('papeleo.descargar', $doc->id) }}"
                                       class="px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold inline-flex items-center gap-1 transition"
                                       title="Descargar archivo">
                                        <i class="fa-solid fa-download"></i>
                                        <span>Descargar</span>
                                    </a>

                                    <!-- Eliminar -->
                                    <form action="{{ route('papeleo.destroy', $doc->id) }}" method="POST"
                                          onsubmit="return confirm('¿Eliminar permanentemente el documento «{{ addslashes($doc->titulo) }}»?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 text-xs font-bold inline-flex items-center gap-1 transition cursor-pointer"
                                                title="Eliminar documento">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-10 text-center text-slate-500">
                                <i class="fa-solid fa-folder-open text-3xl text-slate-300 mb-2 block"></i>
                                <p class="font-bold text-[#162E4D]">No se encontraron documentos con los filtros actuales.</p>
                                <p class="text-xs mt-1">Use el botón «+ Subir Documento» para archivar certificados, pases o contratos.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL: + SUBIR DOCUMENTO -->
<div id="modal-subir-documento" style="display:none;" class="fixed inset-0 z-50 bg-slate-950/75 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-xl w-full shadow-2xl border border-[#DCE3EA] overflow-hidden max-h-[92vh] flex flex-col">
        <div class="p-5 bg-gradient-to-r from-[#162E4D] to-[#0F2036] text-white flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/10 border border-white/20 flex items-center justify-center text-amber-300">
                    <i class="fa-solid fa-file-arrow-up"></i>
                </div>
                <div>
                    <h3 class="font-serif-title text-lg font-bold">Subir Nuevo Documento</h3>
                    <p class="text-xs text-[#DCE3EA]">PDF o imagen (máx. 10 MB)</p>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('modal-subir-documento').style.display='none'"
                    class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-lg cursor-pointer">&times;</button>
        </div>

        <form action="{{ route('papeleo.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 overflow-y-auto">
            @csrf

            <div>
                <label class="block text-xs font-bold text-[#162E4D] mb-1">Título / Nombre del Documento *</label>
                <input type="text" name="titulo" required placeholder="Ej: Certificado de Defunción - Juan Pérez"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EA] text-xs sm:text-sm focus:border-[#162E4D] focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#162E4D] mb-1">Tipo de Documento *</label>
                    <select name="tipo_documento" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EA] text-xs sm:text-sm bg-white focus:border-[#162E4D] focus:outline-none">
                        @foreach($tipos as $t)
                            <option value="{{ $t }}">{{ $t }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#162E4D] mb-1">Fecha de Emisión</label>
                    <input type="date" name="fecha_emision" value="{{ date('Y-m-d') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EA] text-xs sm:text-sm focus:border-[#162E4D] focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#162E4D] mb-1">
                    RUT de Expediente Asociado <span class="text-slate-400 font-normal">(Opcional — dejar vacío para Documento General)</span>
                </label>
                <input type="text" name="rut_asociado" list="lista-ruts-expedientes"
                       placeholder="Ej: 12.345.678-9 o seleccione un expediente..."
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#DCE3EA] text-xs sm:text-sm font-mono focus:border-[#162E4D] focus:outline-none">
                <datalist id="lista-ruts-expedientes">
                    @foreach($expedientes as $exp)
                        @if($exp->difunto && $exp->difunto->rut_difunto)
                            <option value="{{ $exp->difunto->rut_difunto }}">Fallecido: {{ $exp->difunto->nombre_completo }} ({{ $exp->folio }})</option>
                        @endif
                        @if($exp->cliente && $exp->cliente->rut)
                            <option value="{{ $exp->cliente->rut }}">Contratante: {{ $exp->cliente->nombre_completo }} ({{ $exp->folio }})</option>
                        @endif
                    @endforeach
                </datalist>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#162E4D] mb-1">Archivo Adjunto (PDF, JPG, PNG, WEBP) *</label>
                <input type="file" name="archivo" required accept=".pdf,application/pdf,image/jpeg,image/png,image/webp"
                       class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs bg-[#F4F7FA] file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-[#162E4D] file:text-white file:font-bold file:text-xs">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#162E4D] mb-1">Observaciones</label>
                <textarea name="observaciones" rows="2" placeholder="Notas internas, folio de registro civil, oficina emisora..."
                          class="w-full px-3.5 py-2 rounded-xl border border-[#DCE3EA] text-xs sm:text-sm focus:border-[#162E4D] focus:outline-none"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-[#DCE3EA]">
                <button type="button" onclick="document.getElementById('modal-subir-documento').style.display='none'"
                        class="px-4 py-2.5 rounded-xl border border-[#DCE3EA] text-xs font-bold text-slate-600 hover:bg-slate-100 cursor-pointer">
                    Cancelar
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#162E4D] hover:bg-[#1E3E66] text-white text-xs font-extrabold transition cursor-pointer">
                    Guardar Documento
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: VER DOCUMENTO EN PANTALLA -->
<div id="modal-visor-papeleo" style="display:none;" class="fixed inset-0 z-50 bg-slate-950/85 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-4xl w-full shadow-2xl border border-[#DCE3EA] overflow-hidden flex flex-col h-[88vh]">
        <div class="p-4 bg-gradient-to-r from-[#162E4D] to-[#0F2036] text-white flex items-center justify-between gap-3">
            <div class="min-w-0">
                <span id="papeleo-visor-tipo" class="text-[11px] font-bold uppercase tracking-wider text-amber-300 block">Documento</span>
                <h3 id="papeleo-visor-titulo" class="font-serif-title text-lg font-bold truncate">Vista Previa</h3>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a id="papeleo-visor-descargar" href="#"
                   class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold inline-flex items-center gap-1.5 transition">
                    <i class="fa-solid fa-download"></i>
                    <span>Descargar</span>
                </a>
                <button type="button" onclick="cerrarVisorPapeleo()"
                        class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-lg cursor-pointer">&times;</button>
            </div>
        </div>

        <div class="flex-1 bg-slate-900 flex items-center justify-center overflow-hidden p-2">
            <iframe id="papeleo-visor-iframe" src="" class="w-full h-full rounded-xl bg-white hidden"></iframe>
            <img id="papeleo-visor-img" src="" alt="Documento" class="max-h-full max-w-full object-contain rounded-xl hidden">
        </div>
    </div>
</div>

<script>
    function abrirVisorPapeleo(titulo, tipo, urlVer, esPdf, urlDescargar) {
        document.getElementById('papeleo-visor-titulo').textContent = titulo;
        document.getElementById('papeleo-visor-tipo').textContent   = tipo;
        document.getElementById('papeleo-visor-descargar').href     = urlDescargar;

        var iframe = document.getElementById('papeleo-visor-iframe');
        var img    = document.getElementById('papeleo-visor-img');

        if (esPdf) {
            img.classList.add('hidden');
            img.src = '';
            iframe.src = urlVer;
            iframe.classList.remove('hidden');
        } else {
            iframe.classList.add('hidden');
            iframe.src = '';
            img.src = urlVer;
            img.classList.remove('hidden');
        }

        document.getElementById('modal-visor-papeleo').style.display = 'flex';
    }

    function cerrarVisorPapeleo() {
        document.getElementById('modal-visor-papeleo').style.display = 'none';
        document.getElementById('papeleo-visor-iframe').src = '';
        document.getElementById('papeleo-visor-img').src    = '';
    }
</script>
@endsection
