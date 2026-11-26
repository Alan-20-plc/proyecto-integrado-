@extends('layouts.app')

@section('title', 'Código QR Libro de Condolencias')
@section('page_title', 'Código QR - Libro de Condolencias Digital')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-3xl p-8 border border-slate-200 shadow-md text-center space-y-6">

    <div class="w-16 h-16 rounded-2xl bg-amber-500/10 text-amber-700 flex items-center justify-center mx-auto text-2xl">
        <i class="fa-solid fa-qrcode"></i>
    </div>

    <div>
        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold font-mono">
            Folio {{ $servicio->folio }}
        </span>
        <h2 class="text-2xl font-serif-title font-bold text-slate-900 mt-2">
            En Memoria de {{ $servicio->difunto?->nombre_completo }}
        </h2>
        <p class="text-xs text-slate-500 mt-1">
            Escanea el código con cualquier celular para firmar el libro de condolencias digital
        </p>
    </div>

    <!-- CÓDIGO QR GENERADO DINÁMICAMENTE -->
    <div class="p-6 bg-slate-50 border-2 border-dashed border-slate-300 rounded-3xl inline-block shadow-inner">
        @php
            $urlCondolencias = route('condolencias.show', $libro->codigo_qr_token);
            $qrApiUrl = "https://api.qrserver.com/v1/create-qr-code/?size=260x260&data=" . urlencode($urlCondolencias);
        @endphp
        <img src="{{ $qrApiUrl }}" alt="Código QR Condolencias" class="w-56 h-56 mx-auto rounded-xl shadow-sm border border-white">
        <p class="text-[11px] font-mono text-slate-400 mt-3 font-semibold tracking-wider">
            TOKEN: {{ $libro->codigo_qr_token }}
        </p>
    </div>

    <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200 text-slate-800 text-xs sm:text-sm text-left flex items-start gap-3">
        <i class="fa-solid fa-circle-info text-amber-700 text-base mt-0.5"></i>
        <div>
            <strong class="font-bold text-amber-950">Instrucción para el personal de velatorio:</strong>
            <p class="mt-0.5 text-slate-600">Este cartel se puede imprimir y colocar en un portaretrato a la entrada del velatorio ({{ $servicio->direccion_velatorio }}). Permite a los familiares y amigos dejar mensajes y fotos sin riesgo de pérdida del libro físico.</p>
        </div>
    </div>

    <!-- BOTONES DE ACCIÓN -->
    <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
        <button onclick="window.print()" class="btn-touch px-6 py-3 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-sm font-bold gap-2">
            <i class="fa-solid fa-print"></i> Imprimir Cartel para Velatorio
        </button>
        <a href="{{ $urlCondolencias }}" target="_blank" class="btn-touch px-6 py-3 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-sm font-bold gap-2">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> Abrir Libro en Celular
        </a>
        <a href="{{ route('expedientes.show', $servicio->id) }}" class="btn-touch px-5 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-sm font-bold">
            Volver al Expediente
        </a>
    </div>

</div>
@endsection
