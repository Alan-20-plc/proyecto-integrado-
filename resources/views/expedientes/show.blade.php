@extends('layouts.app')
@section('title', 'Expediente ' . $servicio->folio)
@section('content')

<style>
    .detail-card { background: #FFFFFF; border: 1px solid #DCE3EA; border-radius: 18px; padding: 24px; box-shadow: 0 2px 8px rgba(22, 46, 77, 0.04); }
    .detail-row { display: flex; justify-content: space-between; padding: 9px 0; border-bottom: 1px solid #DCE3EA; font-size: 13px; }
    .detail-label { color: #64748B; font-weight: 600; }
    .detail-val { color: #162E4D; font-weight: 700; }
</style>

{{-- MENSAJES DE ÉXITO / ERROR --}}
@if(session('success'))
    <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 text-xs font-bold px-4 py-3 rounded-xl mb-4 flex items-center gap-2 shadow-xs">
        <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i> {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="bg-rose-50 border border-rose-300 text-rose-800 text-xs font-bold px-4 py-3 rounded-xl mb-4 flex items-center gap-2 shadow-xs">
        <i class="fa-solid fa-triangle-exclamation text-rose-600 text-sm"></i> {{ session('error') }}
    </div>
@endif

{{-- AVISO SI EL EXPEDIENTE ESTÁ ANULADO O ARCHIVADO --}}
@if($servicio->motivo_anulacion)
    <div class="bg-rose-100 border-2 border-rose-500 text-rose-950 text-xs font-bold p-4 rounded-2xl mb-4 flex items-start gap-3 shadow-sm">
        <i class="fa-solid fa-ban text-rose-600 text-lg mt-0.5"></i>
        <div>
            <span class="text-sm font-extrabold uppercase text-rose-900 block">EXPEDIENTE ANULADO FORMALMENTE</span>
            <p class="text-rose-800 mt-1 font-normal"><strong>Motivo registrado:</strong> {{ $servicio->motivo_anulacion }}</p>
            <span class="text-[10px] text-rose-700 mt-0.5 block">Fecha de anulación: {{ $servicio->deleted_at ? $servicio->deleted_at->format('d/m/Y H:i') : now()->format('d/m/Y') }}</span>
        </div>
    </div>
@elseif($servicio->trashed())
    <div class="bg-slate-100 border border-slate-300 text-slate-700 text-xs font-bold px-4 py-3 rounded-xl mb-4 flex items-center gap-2">
        <i class="fa-solid fa-box-archive"></i>
        Este expediente está archivado desde el {{ $servicio->deleted_at->format('d/m/Y H:i') }}. Se conserva como respaldo legal y no puede modificarse.
    </div>
@endif

{{-- ALERTA DE BLOQUEO SANITARIO SI FALTA PASE DE SEPULTACIÓN --}}
@if($servicio->tiene_bloqueo_sanitario)
    <div class="bg-rose-50 border-2 border-rose-400 text-rose-900 text-xs font-bold p-4 rounded-2xl mb-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 shadow-sm animate-pulse">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-rose-200 text-rose-800 flex items-center justify-center text-lg flex-shrink-0">
                <i class="fa-solid fa-ban"></i>
            </div>
            <div>
                <span class="text-sm font-extrabold uppercase text-rose-900 block">BLOQUEO OPERATIVO SANITARIO (D.S. 357)</span>
                <span class="text-rose-700 font-medium">Falta adjuntar el Pase de Sepultación emitido por el Registro Civil. Prohibido despachar carroza a cementerio.</span>
            </div>
        </div>
        <button onclick="document.getElementById('modal-subir-doc').style.display='flex'" class="bg-rose-700 hover:bg-rose-800 text-white text-xs font-extrabold px-4 py-2 rounded-xl transition flex items-center gap-1.5 shadow-xs whitespace-nowrap">
            <i class="fa-solid fa-upload"></i> Subir Pase de Sepultación
        </button>
    </div>
@endif

<!-- CABECERA (TARJETA BLANCO PURO) -->
<div class="bg-white rounded-2xl p-6 border border-[#DCE3EA] shadow-xs flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-3 flex-wrap">
            <span class="bg-[#162E4D] text-[#DCE3EA] font-mono text-base font-black px-3.5 py-1 rounded-xl border border-[#8FA3B8]/40">
                {{ $servicio->folio }}
            </span>
            <span class="bg-blue-100 text-blue-800 border border-blue-300 text-xs font-extrabold px-3 py-1 rounded-full flex items-center gap-1.5">
                <i class="fa-solid fa-truck-moving"></i> {{ $servicio->estado }}
            </span>
            @if($servicio->trashed())
                <span class="bg-slate-100 text-slate-700 border border-slate-300 text-xs font-extrabold px-3 py-1 rounded-full flex items-center gap-1.5">
                    <i class="fa-solid fa-box-archive"></i> Archivado
                </span>
            @endif
        </div>
        <h1 class="font-serif-title text-2xl font-bold text-[#162E4D] mt-2">
            En Memoria de {{ $servicio->difunto?->nombre_completo }}
        </h1>
        <p class="text-xs text-slate-500 mt-0.5">Aperturado el {{ $servicio->created_at->format('d/m/Y') }} • Funeraria Cristo Rey</p>
    </div>

    <div class="flex items-center gap-2 flex-wrap">
        <a href="{{ route('expedientes.pdf', $servicio->id) }}" target="_blank" class="bg-[#162E4D] hover:bg-[#1E3E66] text-white border border-[#8FA3B8]/40 text-xs font-bold px-3.5 py-2.5 rounded-xl transition flex items-center gap-2">
            <i class="fa-solid fa-file-pdf text-rose-400 text-sm"></i> <span>Orden de Servicio (PDF)</span>
        </a>
        <a href="{{ route('expedientes.medidas.pdf', $servicio->id) }}" target="_blank" class="bg-[#8FA3B8] hover:bg-[#68829C] text-white text-xs font-extrabold px-3.5 py-2.5 rounded-xl transition flex items-center gap-2">
            <i class="fa-solid fa-ruler-combined text-white"></i> <span>Hoja Medidas Fosa (PDF)</span>
        </a>
        <a href="{{ route('chofer.movil', ['servicio_id' => $servicio->id]) }}" class="bg-[#162E4D] hover:bg-[#1E3E66] text-[#DCE3EA] text-xs font-bold px-3.5 py-2.5 rounded-xl transition flex items-center gap-1.5">
            <i class="fa-solid fa-mobile-screen-button"></i> <span>Móvil Chofer</span>
        </a>

        @if($servicio->libroCondolencias)
            <a href="{{ route('condolencias.show', $servicio->libroCondolencias->codigo_qr_token) }}" target="_blank" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold px-3.5 py-2.5 rounded-xl transition flex items-center gap-1.5">
                <i class="fa-solid fa-qrcode"></i> <span>Portal Familiar</span>
            </a>
        @endif

        {{-- BOTÓN MODIFICAR ESQUELA Y FOTO (MEJORA 5) --}}
        @if(!$servicio->trashed())
            <button onclick="document.getElementById('modal-editar-esquela').style.display='flex'" class="bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold px-3.5 py-2.5 rounded-xl transition flex items-center gap-1.5 shadow-2xs">
                <i class="fa-solid fa-scroll"></i> <span>Boceto Esquela & Foto</span>
            </button>
        @endif

        {{-- BOTÓN ANULAR EXPEDIENTE (SOLO GERENCIA / ADMIN) --}}
        @if(optional(Auth::user())->esGerencia() && !$servicio->trashed() && !$servicio->motivo_anulacion)
            <button onclick="document.getElementById('modal-anular-expediente').style.display='flex'" class="bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-300 px-3.5 py-2.5 rounded-xl text-xs font-bold flex items-center gap-2 transition">
                <i class="fa-solid fa-ban"></i> <span>Anular Expediente</span>
            </button>
        @endif

        {{-- BOTÓN ARCHIVAR --}}
        @if(optional(Auth::user())->esGerencia() && !$servicio->trashed())
            <form action="{{ route('expedientes.destroy', $servicio->id) }}" method="POST"
                  onsubmit="return confirm('¿Archivar este expediente? Los datos se conservan como respaldo legal.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-[#F4F7FA] hover:bg-[#DCE3EA] text-[#162E4D] border border-[#DCE3EA] px-3.5 py-2.5 rounded-xl text-xs font-bold flex items-center gap-2 transition">
                    <i class="fa-solid fa-box-archive"></i> <span>Archivar expediente</span>
                </button>
            </form>
        @endif
    </div>
</div>

<!-- TARJETAS DE DETALLE PRINCIPAL -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
    <!-- DIFUNTO Y ESQUELA CONMEMORATIVA -->
    <div class="detail-card">
        <div class="flex items-center justify-between pb-2 border-b-2 border-[#8FA3B8] mb-3">
            <h3 class="font-serif-title text-base font-bold text-[#162E4D] flex items-center gap-2">
                <i class="fa-solid fa-cross text-[#8FA3B8]"></i> Datos del Fallecido
            </h3>
            <button type="button" onclick="document.getElementById('modal-editar-esquela').style.display='flex'" class="text-[11px] font-bold text-amber-900 bg-amber-100 hover:bg-amber-200 px-2.5 py-1 rounded-lg transition border border-amber-300 flex items-center gap-1">
                <i class="fa-solid fa-pen-to-square"></i> Esquela / Foto
            </button>
        </div>

        <!-- RETRATO Y PLANTILLA DE ESQUELA -->
        <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-2xl border border-slate-200 mb-3">
            <div class="w-14 h-14 rounded-full overflow-hidden border-2 border-slate-300 shadow-sm shrink-0 bg-slate-200">
                <img src="{{ $servicio->foto_difunto_url }}" alt="{{ $servicio->difunto?->nombre_completo }}" class="w-full h-full object-cover">
            </div>
            <div class="min-w-0">
                <span class="text-[10px] uppercase font-bold text-slate-400 block">Boceto Esquela Activo:</span>
                <span class="font-bold text-xs text-[#162E4D] block">{{ $servicio->plantilla_info['adorno'] }} {{ $servicio->plantilla_info['nombre'] }}</span>
                <span class="text-[10.5px] text-slate-500 truncate block">{{ $servicio->plantilla_info['subtitulo'] }}</span>
            </div>
        </div>

        <div class="detail-row"><span class="detail-label">Nombre:</span> <span class="detail-val">{{ $servicio->difunto?->nombre_completo }}</span></div>
        <div class="detail-row"><span class="detail-label">RUT:</span> <span class="detail-val font-mono">{{ $servicio->difunto?->rut_difunto }}</span></div>
        <div class="detail-row"><span class="detail-label">Reg. Civil:</span> <span class="detail-val font-mono text-[#162E4D]">{{ $servicio->nro_inscripcion_registro_civil ? 'N° ' . $servicio->nro_inscripcion_registro_civil . ' (' . ($servicio->circunscripcion_registro_civil ?? 'Temuco') . ')' : 'Por registrar' }}</span></div>
        <div class="detail-row"><span class="detail-label">Escolaridad:</span> <span class="detail-val text-[#162E4D] font-extrabold">{{ $servicio->difunto?->escolaridad ?? 'Media Completa' }}</span></div>
        <div class="detail-row"><span class="detail-label">Oficio:</span> <span class="detail-val">{{ $servicio->difunto?->ultimo_oficio ?? 'Jubilado' }}</span></div>
        <div class="detail-row border-none"><span class="detail-label">Cementerio:</span> <span class="detail-val text-[#162E4D]">{{ $servicio->difunto?->cementerio_destino }}</span></div>
    </div>

    <!-- CONTRATANTE Y PREVISIÓN -->
    <div class="detail-card">
        <h3 class="font-serif-title text-base font-bold text-[#162E4D] mb-3 pb-2 border-b-2 border-[#8FA3B8] flex items-center gap-2">
            <i class="fa-solid fa-user-group text-[#8FA3B8]"></i> Familiar Contratante
        </h3>
        <div class="detail-row"><span class="detail-label">Nombre:</span> <span class="detail-val">{{ $servicio->cliente?->nombre_completo ?? 'Contratante por registrar' }}</span></div>
        <div class="detail-row"><span class="detail-label">Parentesco:</span> <span class="detail-val">{{ $servicio->cliente?->parentesco_habitual ?? 'Sin información' }}</span></div>
        <div class="detail-row"><span class="detail-label">Teléfono:</span> <span class="detail-val">{{ $servicio->cliente?->telefono ?? 'Sin contacto registrado' }}</span></div>

        @if($servicio->segundo_contacto_nombre)
        <div class="mt-2 pt-2 border-t border-slate-100 text-[11px] text-slate-600 bg-white p-2 rounded-lg border border-slate-100">
            <span class="text-slate-400 font-bold uppercase text-[9.5px] block">2° Contacto de Emergencia:</span>
            <strong class="text-[#162E4D] block">{{ $servicio->segundo_contacto_nombre }} ({{ $servicio->segundo_contacto_parentesco ?? 'Familiar' }})</strong>
            <a href="tel:{{ $servicio->segundo_contacto_telefono }}" class="text-emerald-700 font-mono font-bold hover:underline flex items-center gap-1 mt-0.5">
                <i class="fa-solid fa-phone text-[9px]"></i> {{ $servicio->segundo_contacto_telefono }}
            </a>
        </div>
        @endif

        <div class="mt-4 pt-3 border-t border-slate-100 bg-[#F4F7FA] p-3 rounded-xl text-xs space-y-1">
            <span class="font-bold text-[#162E4D] block">Previsión / Cuota Mortuoria:</span>
            <div class="flex items-center justify-between text-[11px] pt-1">
                <span class="text-slate-600">Institución: <strong>{{ $servicio->institucion_prevision ?? 'IPS' }}</strong></span>
                <span class="text-blue-900 font-bold">${{ number_format($servicio->monto_cuota_mortuoria, 0, ',', '.') }}</span>
            </div>
            <div class="flex items-center justify-between text-[11px]">
                <span class="text-slate-600">Copago Familiar:</span>
                <span class="text-rose-700 font-extrabold">${{ number_format($servicio->copago_familiar, 0, ',', '.') }}</span>
            </div>
            <p class="text-[10.5px] text-slate-500 pt-0.5">Estado: <span class="font-semibold text-slate-800">{{ $servicio->estado_tramite_cuota }}</span></p>
        </div>
    </div>

    <!-- URNA Y LOGÍSTICA -->
    <div class="detail-card">
        <h3 class="font-serif-title text-base font-bold text-[#162E4D] mb-3 pb-2 border-b-2 border-[#8FA3B8] flex items-center gap-2">
            <i class="fa-solid fa-ruler-combined text-[#8FA3B8]"></i> Urna y Logística
        </h3>
        <div class="detail-row">
            <span class="detail-label">ID Ataúd:</span>
            <span class="detail-val font-mono bg-[#DCE3EA] text-[#162E4D] px-2 py-0.5 rounded border border-[#8FA3B8]/30">{{ $servicio->urna?->codigo_unico ?? 'No asignado' }}</span>
        </div>
        <div class="detail-row"><span class="detail-label">Modelo Ataúd:</span> <span class="detail-val">{{ $servicio->urna?->nombre_modelo ?? 'Pendiente de asignar' }}</span></div>
        <div class="detail-row"><span class="detail-label">Fosa Mínima:</span> <span class="detail-val font-mono font-bold text-emerald-700">{{ ($servicio->urna?->largo_cm ?: 200) + 20 }} x {{ ($servicio->urna?->ancho_cm ?: 65) + 15 }} cm</span></div>
        <div class="detail-row border-none"><span class="detail-label">Carroza:</span> <span class="detail-val">{{ $servicio->vehiculo?->nombre ?? 'Carroza 01' }}</span></div>
    </div>
</div>

<!-- SECCIÓN: GESTIÓN DE CEMENTERIO Y DERECHOS (MUNICIPAL VS PRIVADO / PARQUE) -->
<div class="bg-white rounded-2xl p-6 border border-[#DCE3EA] shadow-xs mb-6">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 pb-4 border-b border-[#DCE3EA]">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl {{ $servicio->es_municipal ? 'bg-blue-100 text-[#162E4D]' : 'bg-purple-100 text-purple-900' }} flex items-center justify-center text-lg">
                <i class="fa-solid {{ $servicio->es_municipal ? 'fa-landmark' : 'fa-tree' }}"></i>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h3 class="font-serif-title text-base font-bold text-[#162E4D]">Trámite y Derechos de Cementerio</h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider {{ $servicio->es_municipal ? 'bg-blue-100 text-blue-900 border border-blue-200' : 'bg-purple-100 text-purple-900 border border-purple-200' }}">
                        {{ $servicio->tipo_cementerio ?? 'Municipal' }}
                    </span>
                </div>
                <p class="text-xs text-slate-500">Gestión de inhumación, orden municipal o parque y gastos por cuenta de la familia (Suplidos)</p>
            </div>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('expedientes.medidas.pdf', $servicio->id) }}" target="_blank" class="bg-[#F4F7FA] hover:bg-[#DCE3EA] text-[#162E4D] border border-[#DCE3EA] px-3 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                <i class="fa-solid fa-file-pdf text-rose-600"></i>
                <span>Ficha Medidas Panteonero</span>
            </a>
            <button onclick="document.getElementById('modal-cementerio').style.display='flex'" class="bg-[#162E4D] hover:bg-[#1E3E66] text-white px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                <i class="fa-solid fa-pen-to-square text-[#DCE3EA]"></i>
                <span>Gestionar Trámite Cementerio</span>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
        <!-- DETALLES DE DESTINO Y SEPULTURA -->
        <div class="bg-[#F4F7FA] p-4 rounded-xl border border-[#DCE3EA] space-y-2 text-xs">
            <span class="text-[10px] font-extrabold uppercase text-slate-500 tracking-wider block">Ubicación y Destino Final</span>
            <div>
                <span class="text-slate-500 text-[11px] block">Cementerio:</span>
                <strong class="text-sm text-[#162E4D]">{{ $servicio->nombre_cementerio ?? $servicio->difunto?->cementerio_destino ?? 'Cementerio General de Temuco' }}</strong>
            </div>
            @if($servicio->es_municipal)
                <div>
                    <span class="text-slate-500 text-[11px] block">Tipo de Sepultura Municipal:</span>
                    <strong class="text-[#162E4D]">{{ $servicio->tipo_sepultura ?? 'Nicho Temporal (5 Años)' }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 text-[11px] block">N° Orden de Ingreso Municipal:</span>
                    @if($servicio->numero_orden_municipal)
                        <span class="font-mono font-bold text-blue-900 bg-blue-100 px-2 py-0.5 rounded border border-blue-200">
                            {{ $servicio->numero_orden_municipal }}
                        </span>
                    @else
                        <span class="text-amber-700 italic">Pendiente de ingreso en Tesorería</span>
                    @endif
                </div>
            @else
                <div>
                    <span class="text-slate-500 text-[11px] block">Propiedad de Sepultura:</span>
                    <strong class="text-[#162E4D]">{{ $servicio->tiene_sepultura_propia ? '✓ Cuenta con Sepultura Pre-adquirida' : 'Adquisición de Sepultura en Parque' }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 text-[11px] block">Sector / Manzana / N°:</span>
                    <strong class="text-purple-950 font-mono">{{ $servicio->sector_sepultura ?? 'Sector Los Robles - Manzana B' }}</strong>
                </div>
                <div>
                    <span class="text-slate-500 text-[11px] block">Hora Límite de Llegada al Parque:</span>
                    <span class="font-mono font-black text-rose-700 bg-rose-50 px-2 py-0.5 rounded border border-rose-200">
                        <i class="fa-solid fa-clock mr-1"></i> {{ $servicio->hora_limite_parque ?? '16:30 hrs' }} (Puntualidad estricta)
                    </span>
                </div>
            @endif
        </div>

        <!-- GASTOS POR CUENTA DE TERCEROS (SUPLIDOS) -->
        <div class="bg-white p-4 rounded-xl border border-[#DCE3EA] space-y-2 text-xs shadow-2xs">
            <span class="text-[10px] font-extrabold uppercase text-slate-500 tracking-wider block">Derechos y Aranceles (Suplidos)</span>
            <div>
                <span class="text-slate-500 text-[11px] block">Monto Arancel / Derechos de Sepultación:</span>
                <span class="text-xl font-black font-mono text-[#162E4D] block mt-0.5">
                    ${{ number_format($servicio->monto_derechos_cementerio, 0, ',', '.') }}
                </span>
                <span class="text-[10px] text-slate-500">Gasto reembolsable por el cliente (no constituye venta)</span>
            </div>
            <div>
                <span class="text-slate-500 text-[11px] block">Estado del Pago:</span>
                @php
                    $badgeClase = match($servicio->estado_pago_cementerio) {
                        'Pagado por Funeraria (Suplido)' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                        'Pagado Directo por Familia' => 'bg-blue-100 text-blue-800 border-blue-300',
                        default => 'bg-amber-100 text-amber-800 border-amber-300'
                    };
                @endphp
                <span class="inline-block mt-1 px-2.5 py-1 rounded-lg text-[10.5px] font-bold border {{ $badgeClase }}">
                    {{ $servicio->estado_pago_cementerio ?? 'Pendiente' }}
                </span>
            </div>
            <div class="pt-2 border-t border-slate-100">
                <span class="text-slate-500 text-[11px] block">Comprobante / Orden Adjunta:</span>
                @if($servicio->comprobante_cementerio)
                    <a href="{{ asset($servicio->comprobante_cementerio) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs text-blue-700 font-bold hover:underline mt-1">
                        <i class="fa-solid fa-file-invoice"></i> Ver Recibo / Orden Adjunta
                    </a>
                @else
                    <span class="text-[11px] text-slate-400 italic">Sin respaldo digital adjunto</span>
                @endif
            </div>
        </div>

        <!-- MEDIDAS Y RESUMEN OPERATIVO -->
        <div class="bg-[#F4F7FA] p-4 rounded-xl border border-[#DCE3EA] space-y-2 text-xs flex flex-col justify-between">
            <div>
                <span class="text-[10px] font-extrabold uppercase text-slate-500 tracking-wider block">Ficha Técnica para Panteoneros</span>
                <div class="mt-2 space-y-1.5">
                    <p><span class="text-slate-500">Modelo Urna:</span> <strong class="text-[#162E4D]">{{ $servicio->urna?->nombre_modelo }}</strong></p>
                    <p><span class="text-slate-500">Medidas Exteriores:</span> <span class="font-mono font-bold">{{ $servicio->urna?->largo_cm ?: 200 }} cm x {{ $servicio->urna?->ancho_cm ?: 65 }} cm</span></p>
                    <div class="bg-emerald-50 border border-emerald-200 p-2 rounded-lg text-emerald-900 mt-2">
                        <span class="text-[10px] font-bold uppercase block text-emerald-800">Dimensión Mínima de Fosa / Nicho:</span>
                        <strong class="font-mono text-sm">{{ ($servicio->urna?->largo_cm ?: 200) + 20 }} x {{ ($servicio->urna?->ancho_cm ?: 65) + 15 }} cm</strong>
                    </div>
                </div>
            </div>
            <div class="pt-2 border-t border-[#DCE3EA] text-[10px] text-slate-500">
                Normativa D.S. 357 de Policía Sanitaria Mortuoria de Cementerios (Chile).
            </div>
        </div>
    </div>
</div>

<!-- TARJETA EXCLUSIVA: RENTABILIDAD Y COSTOS DE PROVEEDORES (MENTALIDAD DE DUEÑO - DON RENATO) -->
@if(optional(Auth::user())->esGerencia())
<div class="bg-white rounded-2xl p-6 border border-[#DCE3EA] shadow-xs mb-6">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 pb-3 border-b border-[#DCE3EA]">
        <div>
            <h3 class="font-serif-title text-base font-bold text-[#162E4D] flex items-center gap-2">
                <i class="fa-solid fa-chart-pie text-[#162E4D]"></i> Análisis de Costos y Utilidad Neta Real del Servicio
            </h3>
            <p class="text-xs text-slate-500">Cuentas por pagar a proveedores (cementerio, floristas, urna y viáticos) vs total cobrado al cliente</p>
        </div>
        <button onclick="document.getElementById('modal-costos').style.display='flex'" class="bg-[#162E4D] hover:bg-[#1E3E66] text-white text-xs font-bold px-3.5 py-2 rounded-xl transition flex items-center gap-1.5 shadow-2xs">
            <i class="fa-solid fa-pen-to-square text-[#DCE3EA]"></i>
            <span>Actualizar Costos Proveedores</span>
        </button>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-4">
        <div class="bg-[#F4F7FA] p-3.5 rounded-xl border border-[#DCE3EA]">
            <span class="text-[10px] font-bold uppercase text-slate-500 block">Total Cobrado</span>
            <span class="text-base font-mono font-extrabold text-[#162E4D] mt-0.5 block">${{ number_format($servicio->monto_total, 0, ',', '.') }}</span>
            <span class="text-[10px] text-slate-500">Plan: {{ $servicio->tipo_plan }}</span>
        </div>

        <div class="bg-[#F4F7FA] p-3.5 rounded-xl border border-[#DCE3EA]">
            <span class="text-[10px] font-bold uppercase text-slate-500 block">Costos de Proveedores</span>
            <span class="text-base font-mono font-extrabold text-slate-700 mt-0.5 block">${{ number_format($servicio->costo_total_operativo, 0, ',', '.') }}</span>
            <span class="text-[10px] text-slate-500">Urna + Cementerio + Flores</span>
        </div>

        <div class="bg-emerald-50 p-3.5 rounded-xl border border-emerald-200">
            <span class="text-[10px] font-bold uppercase text-emerald-800 block">Utilidad Neta Real</span>
            <span class="text-base font-mono font-black text-emerald-700 mt-0.5 block">${{ number_format($servicio->utilidad_neta, 0, ',', '.') }}</span>
            <span class="text-[10px] text-emerald-800 font-semibold">Ganancia líquida para la funeraria</span>
        </div>

        <div class="bg-blue-50 p-3.5 rounded-xl border border-blue-200">
            <span class="text-[10px] font-bold uppercase text-blue-800 block">Margen Comercial</span>
            <span class="text-base font-mono font-black text-blue-900 mt-0.5 block">{{ $servicio->margen_utilidad_porcentaje }}%</span>
            <span class="text-[10px] text-blue-800 font-semibold">Retorno sobre precio de venta</span>
        </div>
    </div>
</div>
@endif

<!-- CHECKLIST DOCUMENTAL LEGAL Y REGISTRO HISTÓRICO -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- CHECKLIST DOCUMENTAL -->
    <div class="detail-card">
        <div class="flex items-center justify-between pb-3 border-b-2 border-[#8FA3B8] mb-3">
            <h3 class="font-serif-title text-base font-bold text-[#162E4D] flex items-center gap-2">
                <i class="fa-solid fa-file-shield text-[#8FA3B8]"></i> Checklist Sanitario y Legal (D.S. 357)
            </h3>
            <button onclick="document.getElementById('modal-subir-doc').style.display='flex'" class="text-xs text-[#162E4D] font-bold hover:underline flex items-center gap-1">
                <i class="fa-solid fa-plus text-[#8FA3B8]"></i> Adjuntar
            </button>
        </div>

        <div class="space-y-3">
            @foreach($servicio->documentos_checklist as $clave => $doc)
                <div class="p-3 rounded-xl border {{ !empty($doc['archivo']) ? 'bg-emerald-50/50 border-emerald-200' : 'bg-rose-50/40 border-rose-200' }} flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg {{ !empty($doc['archivo']) ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }} flex items-center justify-center text-sm">
                            <i class="fa-solid {{ $doc['icono'] }}"></i>
                        </div>
                        <div>
                            <span class="text-xs font-bold text-[#162E4D] block">{{ $doc['titulo'] }}</span>
                            <span class="text-[10px] text-slate-500">{{ $doc['descripcion'] }}</span>
                        </div>
                    </div>
                    @if(!empty($doc['archivo']))
                        <a href="{{ asset($doc['archivo']) }}" target="_blank" class="px-2.5 py-1 rounded-lg bg-white border border-emerald-300 text-emerald-800 text-[11px] font-bold hover:bg-emerald-100 transition">
                            <i class="fa-solid fa-eye mr-1"></i> Ver
                        </a>
                    @else
                        <span class="px-2 py-0.5 rounded-md bg-rose-100 text-rose-800 text-[10px] font-extrabold">Pendiente</span>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <!-- NOTAS HISTORIAL Y AUDITORÍA INMUTABLE -->
    <div class="detail-card">
        <h3 class="font-serif-title text-base font-bold text-[#162E4D] mb-3 pb-2 border-b-2 border-[#8FA3B8] flex items-center gap-2">
            <i class="fa-solid fa-clock-rotate-left text-[#8FA3B8]"></i> Bitácora de Auditoría e Historial
        </h3>

        <div class="space-y-3 max-h-80 overflow-y-auto pr-1">
            @forelse($servicio->notasHistorial as $nota)
                <div class="p-3 rounded-xl bg-[#F4F7FA] border border-[#DCE3EA] text-xs space-y-1">
                    <div class="flex items-center justify-between text-[11px]">
                        <strong class="text-[#162E4D]">{{ $nota->usuario?->name ?? 'Sistema' }}</strong>
                        <span class="text-slate-400 font-mono">{{ $nota->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <p class="text-slate-700">{{ $nota->descripcion }}</p>
                </div>
            @empty
                <p class="text-xs text-slate-400 italic text-center py-6">Sin movimientos registrados aún.</p>
            @endforelse
        </div>
    </div>
</div>

<!-- MODAL ACTUALIZAR COSTOS DE PROVEEDORES -->
<div id="modal-costos" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl border border-[#DCE3EA] shadow-2xl w-full max-w-md overflow-hidden animate-fadeIn">
        <div class="bg-gradient-to-r from-[#162E4D] to-[#0F2036] text-white p-5 flex items-center justify-between border-b-2 border-[#8FA3B8]">
            <h3 class="font-serif-title text-base font-bold text-white">Costos de Proveedores: {{ $servicio->folio }}</h3>
            <button onclick="document.getElementById('modal-costos').style.display='none'" class="text-[#DCE3EA] hover:text-white text-xl font-bold">&times;</button>
        </div>
        <form action="{{ route('expedientes.costos', $servicio->id) }}" method="POST" class="p-6 space-y-3.5 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-[#162E4D] mb-1 uppercase text-[10px]">Costo de Adquisición Urna ($ CLP) *</label>
                <input type="number" name="costo_urna" value="{{ (int)$servicio->costo_urna }}" required min="0" step="any" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] font-mono font-bold">
            </div>
            <div>
                <label class="block font-bold text-[#162E4D] mb-1 uppercase text-[10px]">Arancel Cementerio / Crematorio ($ CLP) *</label>
                <input type="number" name="costo_cementerio_crematorio" value="{{ (int)$servicio->costo_cementerio_crematorio }}" required min="0" step="any" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] font-mono font-bold">
            </div>
            <div>
                <label class="block font-bold text-[#162E4D] mb-1 uppercase text-[10px]">Florería y Coronas ($ CLP) *</label>
                <input type="number" name="costo_flores" value="{{ (int)$servicio->costo_flores }}" required min="0" step="any" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] font-mono font-bold">
            </div>
            <div>
                <label class="block font-bold text-[#162E4D] mb-1 uppercase text-[10px]">Otros Proveedores / Combustible / Viáticos ($ CLP) *</label>
                <input type="number" name="costo_otros_proveedores" value="{{ (int)$servicio->costo_otros_proveedores }}" required min="0" step="any" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] font-mono font-bold">
            </div>
            <div class="pt-3 border-t border-[#DCE3EA] flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-costos').style.display='none'" class="px-4 py-2 rounded-xl border border-[#DCE3EA] font-bold text-slate-600">Cancelar</button>
                <button type="submit" class="bg-[#162E4D] text-white px-5 py-2 rounded-xl font-bold">Calcular Utilidad</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL SUBIR DOCUMENTO LEGAL -->
<div id="modal-subir-doc" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl border border-[#DCE3EA] shadow-2xl w-full max-w-md overflow-hidden animate-fadeIn">
        <div class="bg-gradient-to-r from-[#162E4D] to-[#0F2036] text-white p-5 flex items-center justify-between border-b-2 border-[#8FA3B8]">
            <h3 class="font-serif-title text-base font-bold text-white">Subir Documento Sanitario</h3>
            <button onclick="document.getElementById('modal-subir-doc').style.display='none'" class="text-[#DCE3EA] hover:text-white text-xl font-bold">&times;</button>
        </div>
        <form action="{{ route('expedientes.subir_documento', $servicio->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-[#162E4D] mb-1 uppercase text-[10px]">Tipo de Documento *</label>
                <select name="tipo_documento" required class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] bg-white text-xs">
                    <option value="doc_pase_sepultacion">Pase de Sepultación (Registro Civil)</option>
                    <option value="doc_certificado_medico">Certificado Médico de Defunción</option>
                    <option value="doc_inscripcion_civil">Inscripción en Registro Civil</option>
                    <option value="doc_autorizacion_traslado">Autorización Sanitaria SEREMI</option>
                </select>
            </div>
            <div>
                <label class="block font-bold text-[#162E4D] mb-1 uppercase text-[10px]">Archivo Digital (PDF o Imagen) *</label>
                <input type="file" name="archivo" required accept=".pdf,image/*" class="w-full text-xs text-slate-600 border border-[#DCE3EA] rounded-xl p-2">
            </div>
            <div class="pt-3 border-t border-[#DCE3EA] flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-subir-doc').style.display='none'" class="px-4 py-2 rounded-xl border border-[#DCE3EA] font-bold text-slate-600">Cancelar</button>
                <button type="submit" class="bg-[#162E4D] text-white px-5 py-2 rounded-xl font-bold">Adjuntar y Respaldar</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL GESTIONAR TRÁMITE DE CEMENTERIO (MUNICIPAL VS PRIVADO) -->
<div id="modal-cementerio" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl border border-[#DCE3EA] shadow-2xl w-full max-w-lg overflow-hidden animate-fadeIn">
        <div class="bg-gradient-to-r from-[#162E4D] to-[#0F2036] text-white p-5 flex items-center justify-between border-b-2 border-[#8FA3B8]">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-monument text-lg text-[#DCE3EA]"></i>
                <h3 class="font-serif-title text-base font-bold text-white">Gestionar Trámite de Cementerio y Suplidos</h3>
            </div>
            <button onclick="document.getElementById('modal-cementerio').style.display='none'" class="text-[#DCE3EA] hover:text-white text-xl font-bold">&times;</button>
        </div>

        <form action="{{ route('expedientes.cementerio', $servicio->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 text-xs">
            @csrf

            <!-- SELECTOR TIPO DE CEMENTERIO -->
            <div>
                <label class="block font-bold text-[#162E4D] mb-1.5 uppercase text-[10px]">Tipo de Cementerio *</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="border-2 border-[#DCE3EA] rounded-xl p-3 flex items-center gap-2 cursor-pointer hover:border-[#162E4D] has-[:checked]:border-[#162E4D] has-[:checked]:bg-blue-50/50">
                        <input type="radio" name="tipo_cementerio" value="Municipal" {{ $servicio->es_municipal ? 'checked' : '' }} onchange="cambiarTipoCementerio(this.value)" class="text-[#162E4D] focus:ring-[#162E4D]">
                        <div>
                            <span class="font-bold text-[#162E4D] block">🏛️ Municipal</span>
                            <span class="text-[10px] text-slate-500">General, Padre Las Casas</span>
                        </div>
                    </label>

                    <label class="border-2 border-[#DCE3EA] rounded-xl p-3 flex items-center gap-2 cursor-pointer hover:border-[#162E4D] has-[:checked]:border-[#162E4D] has-[:checked]:bg-purple-50/50">
                        <input type="radio" name="tipo_cementerio" value="Privado - Parque" {{ $servicio->es_parque ? 'checked' : '' }} onchange="cambiarTipoCementerio(this.value)" class="text-[#162E4D] focus:ring-[#162E4D]">
                        <div>
                            <span class="font-bold text-[#162E4D] block">🌳 Privado / Parque</span>
                            <span class="text-[10px] text-slate-500">Parque del Recuerdo, Sendero</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- NOMBRE DEL CEMENTERIO -->
            <div>
                <label class="block font-bold text-[#162E4D] mb-1 uppercase text-[10px]">Nombre del Cementerio de Destino *</label>
                <input type="text" name="nombre_cementerio" value="{{ old('nombre_cementerio', $servicio->nombre_cementerio ?? $servicio->difunto?->cementerio_destino ?? 'Cementerio General de Temuco') }}" required class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:outline-none">
            </div>

            <!-- BLOQUE DINÁMICO: CEMENTERIO MUNICIPAL -->
            <div id="bloque-municipal" class="{{ $servicio->es_municipal ? '' : 'hidden' }} space-y-3 bg-blue-50/50 p-3.5 rounded-2xl border border-blue-200">
                <span class="text-[10px] font-extrabold uppercase text-blue-900 tracking-wider block">Trámite Municipal (Tesorería / Rentas)</span>
                <div>
                    <label class="block font-bold text-[#162E4D] mb-1 uppercase text-[10px]">Tipo de Sepultura Municipal</label>
                    <select name="tipo_sepultura" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] bg-white text-xs">
                        <option value="Nicho Temporal (5 Años)" {{ ($servicio->tipo_sepultura == 'Nicho Temporal (5 Años)') ? 'selected' : '' }}>Nicho Temporal (5 Años)</option>
                        <option value="Nicho Temporal (10 Años)" {{ ($servicio->tipo_sepultura == 'Nicho Temporal (10 Años)') ? 'selected' : '' }}>Nicho Temporal (10 Años)</option>
                        <option value="Nicho Perpetuo" {{ ($servicio->tipo_sepultura == 'Nicho Perpetuo') ? 'selected' : '' }}>Nicho Perpetuo</option>
                        <option value="Tierra / Fosa Común" {{ ($servicio->tipo_sepultura == 'Tierra / Fosa Común') ? 'selected' : '' }}>Tierra / Fosa Común</option>
                        <option value="Mausoleo Familiar Antiguo" {{ ($servicio->tipo_sepultura == 'Mausoleo Familiar Antiguo') ? 'selected' : '' }}>Mausoleo Familiar Antiguo</option>
                        <option value="Reducción de Restos" {{ ($servicio->tipo_sepultura == 'Reducción de Restos') ? 'selected' : '' }}>Reducción de Restos</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-[#162E4D] mb-1 uppercase text-[10px]">N° Orden de Ingreso Municipal / Comprobante Tesorería</label>
                    <input type="text" name="numero_orden_municipal" value="{{ old('numero_orden_municipal', $servicio->numero_orden_municipal) }}" placeholder="Ej: ORD-MUN-2026-8492" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] font-mono text-xs bg-white">
                </div>
            </div>

            <!-- BLOQUE DINÁMICO: CEMENTERIO PRIVADO / PARQUE -->
            <div id="bloque-parque" class="{{ $servicio->es_parque ? '' : 'hidden' }} space-y-3 bg-purple-50/50 p-3.5 rounded-2xl border border-purple-200">
                <span class="text-[10px] font-extrabold uppercase text-purple-950 tracking-wider block">Trámite Privado / Parque del Recuerdo</span>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="tiene_sepultura_propia" id="tiene_sepultura_propia" value="1" {{ $servicio->tiene_sepultura_propia ? 'checked' : '' }} class="rounded text-purple-900 focus:ring-purple-900">
                    <label for="tiene_sepultura_propia" class="font-bold text-[#162E4D] text-xs cursor-pointer">
                        La familia cuenta con sepultura propia / contrato previo en el parque
                    </label>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-[#162E4D] mb-1 uppercase text-[10px]">Sector / Manzana / Bóveda</label>
                        <input type="text" name="sector_sepultura" value="{{ old('sector_sepultura', $servicio->sector_sepultura) }}" placeholder="Ej: Los Robles - Manzana B, Sep. 14" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs bg-white">
                    </div>
                    <div>
                        <label class="block font-bold text-[#162E4D] mb-1 uppercase text-[10px]">Hora Límite de Llegada al Parque</label>
                        <input type="text" name="hora_limite_parque" value="{{ old('hora_limite_parque', $servicio->hora_limite_parque ?? '16:30 hrs') }}" placeholder="Ej: 16:30 hrs" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs bg-white font-mono">
                    </div>
                </div>
            </div>

            <!-- ARANCEL Y SUPLIDO FINANCIERO -->
            <div class="grid grid-cols-2 gap-3 bg-[#F4F7FA] p-3 rounded-2xl border border-[#DCE3EA]">
                <div>
                    <label class="block font-bold text-[#162E4D] mb-1 uppercase text-[10px]">Monto Derechos / Arancel ($ CLP) *</label>
                    <input type="number" name="monto_derechos_cementerio" value="{{ (int)$servicio->monto_derechos_cementerio }}" required min="0" step="any" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] font-mono font-bold text-xs bg-white">
                </div>
                <div>
                    <label class="block font-bold text-[#162E4D] mb-1 uppercase text-[10px]">Estado del Pago *</label>
                    <select name="estado_pago_cementerio" required class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] bg-white text-xs">
                        <option value="Pagado por Funeraria (Suplido)" {{ ($servicio->estado_pago_cementerio == 'Pagado por Funeraria (Suplido)') ? 'selected' : '' }}>Pagado por Funeraria (Suplido)</option>
                        <option value="Pagado Directo por Familia" {{ ($servicio->estado_pago_cementerio == 'Pagado Directo por Familia') ? 'selected' : '' }}>Pagado Directo por Familia</option>
                        <option value="Pendiente" {{ ($servicio->estado_pago_cementerio == 'Pendiente') ? 'selected' : '' }}>Pendiente de Pago</option>
                    </select>
                </div>
            </div>

            <!-- SUBIR COMPROBANTE O RECIBO -->
            <div>
                <label class="block font-bold text-[#162E4D] mb-1 uppercase text-[10px]">Adjuntar Comprobante o Recibo de Pago (PDF / Imagen)</label>
                <input type="file" name="comprobante_archivo" accept=".pdf,image/*" class="w-full text-xs text-slate-600 border border-[#DCE3EA] rounded-xl p-2 bg-white">
                @if($servicio->comprobante_cementerio)
                    <p class="text-[10.5px] text-emerald-700 mt-1">✓ Ya cuenta con archivo adjunto: {{ basename($servicio->comprobante_cementerio) }}</p>
                @endif
            </div>

            <div class="pt-3 border-t border-[#DCE3EA] flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-cementerio').style.display='none'" class="px-4 py-2 rounded-xl border border-[#DCE3EA] font-bold text-slate-600">Cancelar</button>
                <button type="submit" class="bg-[#162E4D] text-white px-5 py-2 rounded-xl font-bold shadow-xs">Guardar Trámite de Cementerio</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL ANULAR EXPEDIENTE FORMALMENTE -->
<div id="modal-anular-expediente" class="fixed inset-0 bg-black/60 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl border border-[#DCE3EA] shadow-2xl w-full max-w-md overflow-hidden animate-fadeIn">
        <div class="bg-rose-700 text-white p-5 flex items-center justify-between border-b-2 border-rose-900">
            <h3 class="font-serif-title text-base font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation"></i>
                Anulación Formal de Expediente {{ $servicio->folio }}
            </h3>
            <button onclick="document.getElementById('modal-anular-expediente').style.display='none'" class="text-rose-200 hover:text-white text-xl font-bold">&times;</button>
        </div>
        <form action="{{ route('expedientes.anular', $servicio->id) }}" method="POST" class="p-6 space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-slate-800 mb-1 uppercase text-[10px]">
                    Motivo Detallado de la Anulación (Obligatorio) *
                </label>
                <textarea name="motivo_anulacion" rows="3" required minlength="10" placeholder="Ej: Servicio desistido por la familia por traslado directo a Santiago en avión ambulancia..." class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:border-rose-500 focus:ring-1 focus:ring-rose-500 text-xs text-slate-700"></textarea>
                <span class="text-[10px] text-slate-500 mt-1 block">El motivo quedará registrado en la bitácora histórica para auditoría de Gerencia.</span>
            </div>

            <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl text-[11px] text-rose-900 leading-relaxed">
                <i class="fa-solid fa-circle-exclamation mr-1"></i>
                Esta acción liberará la carroza y la urna reservadas, archivando el expediente formalmente.
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-anular-expediente').style.display='none'" class="px-4 py-2 rounded-xl border border-slate-300 font-bold text-slate-600 hover:bg-slate-50">Cancelar</button>
                <button type="submit" class="bg-rose-700 hover:bg-rose-800 text-white px-5 py-2 rounded-xl font-bold shadow-xs">Confirmar Anulación</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDITAR FOTO DIFUNTO Y BOCETO DE ESQUELA (MEJORA 5) -->
<div id="modal-editar-esquela" style="display:none;" class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-xl w-full shadow-2xl border border-slate-200 overflow-hidden flex flex-col max-h-[92vh]">
        <div class="p-5 bg-gradient-to-r from-[#162E4D] to-[#0F2036] text-white flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center text-amber-300">
                    <i class="fa-solid fa-scroll"></i>
                </div>
                <div>
                    <h3 class="font-serif-title text-base font-bold text-white">Editar Boceto de Esquela y Foto</h3>
                    <p class="text-[11px] text-[#DCE3EA]">Actualiza la plantilla conmemorativa y el retrato oficial del fallecido</p>
                </div>
            </div>
            <button onclick="document.getElementById('modal-editar-esquela').style.display='none'" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-lg transition">&times;</button>
        </div>

        <form action="{{ route('expedientes.esquela', $servicio->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 overflow-y-auto text-xs">
            @csrf

            <!-- FOTO DEL DIFUNTO -->
            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 flex flex-col sm:flex-row items-center gap-4 text-center sm:text-left">
                <div class="relative w-24 h-24 rounded-full overflow-hidden border-4 border-slate-300 shadow-sm shrink-0 bg-slate-200">
                    <img id="edit-preview-foto-difunto" src="{{ $servicio->foto_difunto_url }}" alt="Foto difunto" class="w-full h-full object-cover">
                </div>
                <div class="space-y-1.5 flex-1">
                    <label class="block font-extrabold text-[#162E4D] uppercase text-[11px]">Fotografía del Fallecido</label>
                    <p class="text-[10.5px] text-slate-500">Formato recomendado: JPG, PNG o WebP, retrato centrado.</p>
                    <input type="file" name="foto_difunto" accept="image/*" class="w-full text-xs text-slate-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-[#162E4D] file:text-white file:font-bold file:text-[10px]" onchange="if(this.files && this.files[0]){const r=new FileReader();r.onload=(e)=>{document.getElementById('edit-preview-foto-difunto').src=e.target.result;};r.readAsDataURL(this.files[0]);}">
                </div>
            </div>

            <!-- SELECTOR DE PLANTILLAS -->
            <div class="space-y-2">
                <label class="block font-extrabold text-[#162E4D] uppercase text-[11px]">
                    Seleccionar Boceto Visual de Esquela:
                </label>

                @php
                    $actualPlantilla = $servicio->plantilla_esquela;
                @endphp

                @include('expedientes.partials.plantillas-esquela', [
                    'plantillasEsquela' => $plantillasEsquela,
                    'plantillaActual' => $actualPlantilla,
                ])
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-editar-esquela').style.display='none'" class="px-4 py-2 rounded-xl border border-slate-300 font-bold text-slate-600 hover:bg-slate-50">Cancelar</button>
                <button type="submit" class="bg-[#162E4D] hover:bg-[#1E3E66] text-white px-5 py-2 rounded-xl font-bold shadow-xs">Guardar Cambios de Esquela</button>
            </div>
        </form>
    </div>
</div>

<script>
function cambiarTipoCementerio(tipo) {
    const bloqueMun = document.getElementById('bloque-municipal');
    const bloquePar = document.getElementById('bloque-parque');
    if (tipo === 'Municipal') {
        bloqueMun.classList.remove('hidden');
        bloquePar.classList.add('hidden');
    } else {
        bloqueMun.classList.add('hidden');
        bloquePar.classList.remove('hidden');
    }
}
</script>

@endsection
