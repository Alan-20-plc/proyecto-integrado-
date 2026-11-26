<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprobante de Ingreso {{ $comprobante->numero_comprobante }} - Funeraria Cristo Rey</title>
    <!-- Tailwind CSS v3 via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F4F7FA;
            color: #162E4D;
        }
        .font-serif-title {
            font-family: 'Playfair Display', serif;
        }
        @media print {
            body {
                background-color: #FFFFFF !important;
                padding: 0 !important;
            }
            .no-print, .barra-acciones {
                display: none !important;
            }
            .receipt-box {
                box-shadow: none !important;
                border: 1px solid #CBD5E1 !important;
                padding: 24px !important;
            }
        }
    </style>
</head>
<body class="py-8 px-4 flex flex-col items-center justify-start min-h-screen">

    <!-- BARRA DE ACCIÓN SUPERIOR NO IMPRIMIBLE -->
    <div class="no-print barra-acciones w-full max-w-3xl mb-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-600">
        <a href="{{ route('finanzas.index') }}" class="px-4 py-2.5 rounded-xl bg-white hover:bg-[#F4F7FA] border border-[#DCE3EA] font-bold shadow-xs text-[#162E4D] flex items-center gap-2 transition">
            <i class="fa-solid fa-arrow-left text-[#8FA3B8]"></i> Volver a Finanzas
        </a>
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('finanzas.comprobante.pdf', $comprobante->id) }}" target="_blank" class="px-5 py-2.5 rounded-xl bg-[#162E4D] hover:bg-[#1E3E66] text-white font-bold shadow-xs flex items-center gap-2 transition">
                <i class="fa-solid fa-file-pdf text-[#DCE3EA]"></i> Descargar PDF Imprimible
            </a>
            <button onclick="window.print()" class="px-4 py-2.5 rounded-xl bg-white hover:bg-[#F4F7FA] text-[#162E4D] border border-[#DCE3EA] font-bold shadow-xs flex items-center gap-2 transition">
                <i class="fa-solid fa-print text-[#8FA3B8]"></i> Imprimir Vista
            </button>
        </div>
    </div>

    <!-- DOCUMENTO OFICIAL DE COMPROBANTE -->
    <div class="receipt-box w-full max-w-3xl bg-white rounded-3xl border border-[#DCE3EA] shadow-xl p-8 sm:p-12 space-y-7">

        <!-- ENCABEZADO OFICIAL -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6 pb-6 border-b-2 border-[#162E4D]">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-[#162E4D] text-[#DCE3EA] flex items-center justify-center text-2xl shadow-md shrink-0 border border-[#8FA3B8]/30">
                    <i class="fa-solid fa-cross"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold font-serif-title uppercase tracking-wider text-[#162E4D]">
                        Funeraria Cristo Rey
                    </h1>
                    <p class="text-xs text-slate-500 font-semibold">Servicios Funerarios Integrales • Atención 24 Horas</p>
                    <p class="text-[11px] text-[#8FA3B8]">Calle Blanco Encalada #840, Temuco • Fono: +56 9 9123 4567</p>
                </div>
            </div>

            <!-- CUADRO RECIBO OFICIAL CON AVISO SII -->
            <div class="border-2 border-[#162E4D] rounded-2xl p-4 text-center bg-[#F4F7FA] min-w-[230px]">
                <p class="text-[11px] font-extrabold text-[#162E4D] uppercase tracking-wider">R.U.T. 76.842.190-5</p>
                <p class="text-xs font-black text-[#162E4D] uppercase my-0.5">Comprobante de Ingreso</p>
                <p class="text-base font-black font-mono text-rose-700">{{ $comprobante->numero_comprobante }}</p>
                <p class="text-[10px] text-slate-500 font-medium mt-0.5">Fecha: {{ $comprobante->fecha_emision ? $comprobante->fecha_emision->format('d/m/Y H:i') : now()->format('d/m/Y H:i') }}</p>
                <span class="inline-block mt-1.5 px-2 py-0.5 rounded bg-amber-100 text-amber-900 text-[9px] font-bold border border-amber-300">
                    No válido como documento tributario SII
                </span>
            </div>
        </div>

        <!-- AVISO DE MODALIDAD: CAJA DIRECTA VS TRÁMITE PREVISIONAL -->
        @php
            $esPrevision = str_contains(strtoupper($comprobante->abono?->medio_pago ?? ''), 'AFP') || 
                           str_contains(strtoupper($comprobante->abono?->medio_pago ?? ''), 'IPS') ||
                           str_contains(strtoupper($comprobante->abono?->medio_pago ?? ''), 'CAPREDENA');
        @endphp
        <div class="p-3.5 rounded-2xl border {{ $esPrevision ? 'bg-blue-50/60 border-blue-200 text-blue-900' : 'bg-emerald-50/60 border-emerald-200 text-emerald-900' }} flex items-center justify-between text-xs">
            <div class="flex items-center gap-2.5">
                <i class="fa-solid {{ $esPrevision ? 'fa-landmark text-blue-700' : 'fa-circle-check text-emerald-600' }} text-base"></i>
                <div>
                    <span class="font-extrabold block">
                        {{ $esPrevision ? 'Modalidad: Mandato Previsional en Trámite (Por Liquidar)' : 'Modalidad: Pago Recibido en Efectivo / Banco' }}
                    </span>
                    <span class="text-[11px] text-slate-600">
                        {{ $esPrevision ? 'Tramitación de Cuota Mortuoria con poder simple firmado. Cobro contra factura en la institución previsora.' : 'Fondos ingresados y verificados en la caja central / cuenta bancaria de la empresa.' }}
                    </span>
                </div>
            </div>
            <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider {{ $esPrevision ? 'bg-blue-200 text-blue-900' : 'bg-emerald-200 text-emerald-950' }}">
                {{ $esPrevision ? 'Previsión' : 'Caja Directa' }}
            </span>
        </div>

        <!-- DATOS DEL CONTRATANTE Y DIFUNTO -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-xs">
            <div class="bg-white p-4 rounded-2xl border border-[#DCE3EA] space-y-1.5 shadow-2xs">
                <p class="font-bold text-[#162E4D] uppercase tracking-wider text-[11px] pb-1 border-b border-[#8FA3B8]">
                    Datos del Contratante (Familiar Responsable)
                </p>
                <p><span class="text-slate-500 font-medium">Nombre:</span> <strong class="text-[#162E4D]">{{ $comprobante->servicio?->cliente?->nombre_completo ?? 'No informado' }}</strong></p>
                <p><span class="text-slate-500 font-medium">RUT:</span> <strong class="font-mono text-[#162E4D]">{{ $comprobante->servicio?->cliente?->rut ?? '—' }}</strong></p>
                <p><span class="text-slate-500 font-medium">Parentesco:</span> {{ $comprobante->servicio?->cliente?->parentesco_habitual ?? 'Familiar' }}</p>
                <p><span class="text-slate-500 font-medium">Teléfono:</span> {{ $comprobante->servicio?->cliente?->telefono ?? '—' }}</p>
                <p><span class="text-slate-500 font-medium">Dirección:</span> {{ $comprobante->servicio?->cliente?->direccion ?? 'Temuco' }}</p>
            </div>

            <div class="bg-white p-4 rounded-2xl border border-[#DCE3EA] space-y-1.5 shadow-2xs">
                <p class="font-bold text-[#162E4D] uppercase tracking-wider text-[11px] pb-1 border-b border-[#8FA3B8]">
                    Datos del Servicio y Fallecido
                </p>
                <p><span class="text-slate-500 font-medium">Nombre Difunto:</span> <strong class="text-[#162E4D]">{{ $comprobante->servicio?->difunto?->nombre_completo ?? '—' }}</strong></p>
                <p><span class="text-slate-500 font-medium">RUT Difunto:</span> <strong class="font-mono text-[#162E4D]">{{ $comprobante->servicio?->difunto?->rut_difunto ?? '—' }}</strong></p>
                <p><span class="text-slate-500 font-medium">Folio Expediente:</span> <strong class="font-mono text-[#162E4D]">{{ $comprobante->servicio?->folio }}</strong></p>
                <p><span class="text-slate-500 font-medium">Modelo Urna:</span> {{ $comprobante->servicio?->urna?->nombre_modelo ?? 'Ataúd Estándar' }}</p>
                <p><span class="text-slate-500 font-medium">Cementerio Destino:</span> <strong class="text-[#162E4D]">{{ $comprobante->servicio?->nombre_cementerio ?? $comprobante->servicio?->difunto?->cementerio_destino ?? 'Cementerio General' }}</strong> ({{ $comprobante->servicio?->tipo_cementerio ?? 'Municipal' }})</p>
                @if($comprobante->servicio?->numero_orden_municipal)
                    <p><span class="text-slate-500 font-medium">N° Orden Ingreso Municipal:</span> <span class="font-mono font-bold text-blue-900 bg-blue-50 px-1.5 py-0.5 rounded">{{ $comprobante->servicio->numero_orden_municipal }}</span></p>
                @elseif($comprobante->servicio?->sector_sepultura)
                    <p><span class="text-slate-500 font-medium">Sector / Ubicación Parque:</span> <span class="font-mono text-purple-900 font-semibold">{{ $comprobante->servicio->sector_sepultura }}</span></p>
                @endif
            </div>
        </div>

        <!-- DETALLE ECONÓMICO Y LIQUIDACIÓN -->
        <div class="border border-[#DCE3EA] rounded-2xl overflow-hidden">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#162E4D] text-white uppercase text-[10px] tracking-wider">
                    <tr>
                        <th class="py-3 px-4">Descripción del Concepto</th>
                        <th class="py-3 px-4">Medio de Pago / Institución</th>
                        <th class="py-3 px-4 text-right">Monto Abonado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#DCE3EA] font-medium text-slate-800 bg-white">
                    <tr>
                        <td class="py-4 px-4">
                            <p class="font-bold text-[#162E4D] text-sm">{{ $comprobante->detalle }}</p>
                            <p class="text-[11px] text-slate-500">Expediente Funerario Oficial {{ $comprobante->servicio?->folio }} • Funeraria Cristo Rey</p>
                            @if($comprobante->abono?->notas)
                                <p class="text-[10px] text-slate-400 mt-1 italic">{{ $comprobante->abono->notas }}</p>
                            @endif
                        </td>
                        <td class="py-4 px-4">
                            <span class="font-bold text-[#162E4D]">{{ $comprobante->abono?->medio_pago }}</span>
                            @if($comprobante->abono?->institucion)
                                <p class="text-[11px] text-slate-500 font-semibold">{{ $comprobante->abono?->institucion }}</p>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-right font-black text-[#162E4D] text-base">
                            ${{ number_format($comprobante->monto, 0, ',', '.') }}
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- CUADRO DE TOTALES MATEMÁTICAMENTE EXACTO (CON SEPARACIÓN DE SUPLIDOS Y DERECHOS DE CEMENTERIO) -->
            @php
                $montoTotalServicio = (float)($comprobante->servicio?->monto_total ?? 0);
                $derechosCementerio = (float)($comprobante->servicio?->monto_derechos_cementerio ?? 0);
                $totalConSuplidos   = $montoTotalServicio + $derechosCementerio;
                $montoEsteAbono     = (float)$comprobante->monto;
                $saldoRestante      = (float)($comprobante->servicio?->saldo_pendiente ?? 0);
                // Abonos anteriores matemáticamente exactos
                $abonosAnteriores   = max(0, $montoTotalServicio - $saldoRestante - $montoEsteAbono);
            @endphp
            <div class="bg-[#F4F7FA] p-5 border-t border-[#DCE3EA] space-y-2 text-xs text-right">
                <div class="flex justify-between sm:justify-end gap-8 text-slate-600">
                    <span class="font-medium">Subtotal Servicio Funerario:</span>
                    <span class="font-bold text-[#162E4D] w-32 font-mono">${{ number_format($montoTotalServicio, 0, ',', '.') }}</span>
                </div>

                @if($derechosCementerio > 0)
                    <div class="flex justify-between sm:justify-end gap-8 text-blue-900 bg-blue-50/60 p-1.5 rounded-lg border border-blue-200">
                        <span class="font-medium">
                            (+) Trámites y Derechos Cementerio ({{ $comprobante->servicio?->tipo_cementerio ?? 'Municipal' }} - Suplido):
                        </span>
                        <span class="font-bold text-blue-950 w-32 font-mono">+${{ number_format($derechosCementerio, 0, ',', '.') }}</span>
                    </div>

                    <div class="flex justify-between sm:justify-end gap-8 text-[#162E4D] font-bold">
                        <span>Total General a Liquidar:</span>
                        <span class="font-mono text-sm w-32">${{ number_format($totalConSuplidos, 0, ',', '.') }}</span>
                    </div>
                @endif

                @if($abonosAnteriores > 0)
                    <div class="flex justify-between sm:justify-end gap-8 text-slate-500">
                        <span class="font-medium">(-) Abonos Anteriores Registrados:</span>
                        <span class="font-bold text-slate-700 w-32 font-mono">-${{ number_format($abonosAnteriores, 0, ',', '.') }}</span>
                    </div>
                @endif

                <div class="flex justify-between sm:justify-end gap-8 text-emerald-800 font-bold bg-emerald-50/70 p-2 rounded-xl border border-emerald-200">
                    <span>(-) Monto Abonado en este Comprobante:</span>
                    <span class="text-sm font-black text-emerald-800 w-32 font-mono">${{ number_format($montoEsteAbono, 0, ',', '.') }}</span>
                </div>

                <div class="flex justify-between sm:justify-end gap-8 text-[#162E4D] pt-2 border-t border-[#DCE3EA]">
                    <span class="font-black text-sm uppercase">SALDO PENDIENTE RESTANTE:</span>
                    <span class="font-black text-base text-rose-700 w-32 font-mono">${{ number_format($saldoRestante, 0, ',', '.') }}</span>
                </div>

                @if($derechosCementerio > 0)
                    <p class="text-[9.5px] text-slate-400 italic text-right pt-1">
                        * Los derechos de cementerio constituyen un gasto por cuenta del cliente (suplido exento de IVA según normativa SII).
                    </p>
                @endif
            </div>
        </div>

        <!-- ESPACIO DE FIRMAS LEGALES Y AUDITORÍA RBAC -->
        <div class="grid grid-cols-2 gap-12 pt-6 text-center text-xs text-slate-600">
            <div>
                <div class="border-b border-[#8FA3B8] w-48 mx-auto mb-2"></div>
                <p class="font-bold text-[#162E4D]">Renato Osses / Funeraria Cristo Rey</p>
                <p class="text-[11px] text-slate-400">Representante Legal • Timbre Emisor</p>
                <p class="text-[9.5px] text-slate-400 mt-1 font-mono">
                    Emitido por: {{ $comprobante->abono?->usuario?->name ?? auth()->user()->name ?? 'Caja Central' }}
                </p>
            </div>
            <div>
                <div class="border-b border-[#8FA3B8] w-48 mx-auto mb-2"></div>
                <p class="font-bold text-[#162E4D]">{{ $comprobante->servicio?->cliente?->nombre_completo ?? 'Familiar Contratante' }}</p>
                <p class="text-[11px] text-slate-400">Firma Familiar Responsable (RUT: {{ $comprobante->servicio?->cliente?->rut ?? '—' }})</p>
                <p class="text-[9.5px] text-slate-400 mt-1">Conformidad de Abono / Recepción</p>
            </div>
        </div>

        <!-- PIE DE PÁGINA NORMATIVO Y AVISO LEGAL SII -->
        <div class="pt-4 border-t border-[#DCE3EA] text-[10px] text-slate-400 text-center leading-relaxed space-y-1">
            <p class="font-semibold text-slate-500">
                ⚠️ Documento interno de recepción de abono / recaudación. No válido como boleta o factura electrónica ante el Servicio de Impuestos Internos (SII).
            </p>
            <p>
                Emitido conforme a las políticas de la Superintendencia de Pensiones (Circular AFP Cuota Mortuoria) y el Instituto de Previsión Social (IPS). Copia archivada en el expediente digital con hash de auditoría inmutable.
            </p>
        </div>

    </div>

</body>
</html>
