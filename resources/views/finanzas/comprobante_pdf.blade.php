<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante de Ingreso {{ $comprobante->numero_comprobante }}</title>
    <style>
        @page {
            margin: 26px 32px 32px 32px;
            size: letter portrait;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #162E4D;
            font-size: 10.5px;
            line-height: 1.35;
            background: #ffffff;
            margin: 0;
            padding: 0;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            border-bottom: 2px solid #162E4D;
            padding-bottom: 10px;
        }
        .company-title {
            font-size: 18px;
            font-weight: bold;
            color: #162E4D;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .company-subtitle {
            font-size: 8.5px;
            color: #64748B;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-top: 2px;
        }
        .company-address {
            font-size: 8.5px;
            color: #8FA3B8;
            margin-top: 2px;
        }
        .receipt-box {
            border: 2px solid #162E4D;
            border-radius: 6px;
            padding: 8px 12px;
            text-align: center;
            background: #F4F7FA;
            width: 220px;
        }
        .receipt-rut {
            font-size: 9.5px;
            font-weight: bold;
            color: #162E4D;
            letter-spacing: 0.5px;
        }
        .receipt-name {
            font-size: 10.5px;
            font-weight: bold;
            color: #162E4D;
            text-transform: uppercase;
            margin: 2px 0;
        }
        .receipt-number {
            font-size: 12.5px;
            font-weight: bold;
            color: #B91C1C;
            font-family: 'Courier New', monospace;
        }
        .receipt-date {
            font-size: 8px;
            color: #64748B;
            margin-top: 2px;
        }
        .receipt-sii {
            font-size: 7.5px;
            color: #78350F;
            font-weight: bold;
            background: #FEF3C7;
            padding: 2px 4px;
            border-radius: 3px;
            margin-top: 3px;
            display: inline-block;
        }
        .badge-modalidad {
            background-color: #F1F5F9;
            border: 1px solid #CBD5E1;
            border-radius: 6px;
            padding: 6px 10px;
            margin-bottom: 12px;
            font-size: 9px;
        }
        .section-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .section-col {
            width: 50%;
            vertical-align: top;
            padding: 0 5px;
        }
        .card {
            border: 1px solid #DCE3EA;
            border-radius: 6px;
            padding: 8px 10px;
            background: #ffffff;
        }
        .card-header {
            font-size: 9.5px;
            font-weight: bold;
            color: #162E4D;
            text-transform: uppercase;
            border-bottom: 1.5px solid #8FA3B8;
            padding-bottom: 3px;
            margin-bottom: 5px;
            letter-spacing: 0.5px;
        }
        .card-row {
            margin-bottom: 3px;
            font-size: 9.5px;
        }
        .card-label {
            color: #64748B;
            font-weight: bold;
            display: inline-block;
            width: 90px;
        }
        .card-value {
            color: #162E4D;
            font-weight: 600;
        }
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            border: 1px solid #DCE3EA;
            border-radius: 5px;
        }
        .table-data th {
            background-color: #162E4D;
            color: #ffffff;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 6px 8px;
            text-align: left;
        }
        .table-data td {
            padding: 8px 8px;
            border-bottom: 1px solid #DCE3EA;
            font-size: 9.5px;
        }
        .totals-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .totals-label {
            text-align: right;
            padding: 3px 8px;
            font-size: 10px;
            color: #64748B;
            font-weight: 600;
        }
        .totals-value {
            text-align: right;
            padding: 3px 8px;
            font-size: 10px;
            font-weight: bold;
            color: #162E4D;
            width: 120px;
        }
        .totals-highlight {
            background-color: #ECFDF5;
            border-top: 1.5px solid #059669;
            border-bottom: 1.5px solid #059669;
        }
        .totals-highlight .totals-label {
            color: #065F46;
            font-size: 10.5px;
            font-weight: bold;
        }
        .totals-highlight .totals-value {
            color: #065F46;
            font-size: 11.5px;
            font-weight: bold;
        }
        .remaining-balance {
            color: #B91C1C !important;
            font-size: 12px !important;
            font-weight: bold;
        }
        .signatures-table {
            width: 100%;
            margin-top: 32px;
            border-collapse: collapse;
        }
        .signature-cell {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding: 0 20px;
        }
        .signature-line {
            border-bottom: 1px solid #8FA3B8;
            margin-bottom: 5px;
            height: 30px;
        }
        .signature-title {
            font-size: 9.5px;
            font-weight: bold;
            color: #162E4D;
        }
        .signature-sub {
            font-size: 8px;
            color: #64748B;
        }
        .footer-note {
            margin-top: 24px;
            padding-top: 8px;
            border-top: 1px solid #DCE3EA;
            font-size: 7.5px;
            color: #64748B;
            text-align: center;
            line-height: 1.3;
        }
    </style>
</head>
<body>

    <!-- CABECERA OFICIAL -->
    <table class="header-table">
        <tr>
            <td style="vertical-align: top;">
                <div class="company-title">Funeraria Cristo Rey</div>
                <div class="company-subtitle">Servicios Funerarios Integrales • Siempre Contigo</div>
                <div class="company-address">
                    Calle Blanco Encalada #840, Temuco, Región de La Araucanía<br>
                    Atención 24 Horas: +56 9 9123 4567 • www.funerariacristorey.cl
                </div>
            </td>
            <td style="vertical-align: top; width: 230px;" align="right">
                <div class="receipt-box">
                    <div class="receipt-rut">R.U.T. 76.842.190-5</div>
                    <div class="receipt-name">Comprobante de Ingreso</div>
                    <div class="receipt-number">{{ $comprobante->numero_comprobante }}</div>
                    <div class="receipt-date">Emisión: {{ $comprobante->fecha_emision ? $comprobante->fecha_emision->format('d/m/Y H:i') : now()->format('d/m/Y H:i') }}</div>
                    <div class="receipt-sii">DOCUMENTO INTERNO • NO VÁLIDO SII</div>
                </div>
            </td>
        </tr>
    </table>

    <!-- MODALIDAD DE LIQUIDACIÓN -->
    @php
        $esPrevision = str_contains(strtoupper($comprobante->abono?->medio_pago ?? ''), 'AFP') || 
                       str_contains(strtoupper($comprobante->abono?->medio_pago ?? ''), 'IPS') ||
                       str_contains(strtoupper($comprobante->abono?->medio_pago ?? ''), 'CAPREDENA');
    @endphp
    <div class="badge-modalidad">
        <strong>Modalidad de Operación:</strong>
        @if($esPrevision)
            <span>Mandato Previsional en Trámite (Por liquidar contra factura en AFP/IPS). Certificación de inicio de gestión con poder simple firmado.</span>
        @else
            <span>Ingreso Efectivo Verificado en Caja Central / Cuenta Bancaria. Fondos recibidos a conformidad.</span>
        @endif
    </div>

    <!-- DATOS EN 2 COLUMNAS (FAMILIAR Y SERVICIO) -->
    <table class="section-table">
        <tr>
            <td class="section-col" style="padding-left: 0;">
                <div class="card">
                    <div class="card-header">Familiar Responsable (Contratante)</div>
                    <div class="card-row">
                        <span class="card-label">Nombre:</span>
                        <span class="card-value">{{ $comprobante->servicio?->cliente?->nombre_completo ?? 'No informado' }}</span>
                    </div>
                    <div class="card-row">
                        <span class="card-label">RUT:</span>
                        <span class="card-value">{{ $comprobante->servicio?->cliente?->rut ?? '—' }}</span>
                    </div>
                    <div class="card-row">
                        <span class="card-label">Parentesco:</span>
                        <span class="card-value">{{ $comprobante->servicio?->cliente?->parentesco_habitual ?? 'Familiar' }}</span>
                    </div>
                    <div class="card-row">
                        <span class="card-label">Teléfono:</span>
                        <span class="card-value">{{ $comprobante->servicio?->cliente?->telefono ?? '—' }}</span>
                    </div>
                    <div class="card-row">
                        <span class="card-label">Dirección:</span>
                        <span class="card-value">{{ $comprobante->servicio?->cliente?->direccion ?? 'Temuco' }}</span>
                    </div>
                </div>
            </td>
            <td class="section-col" style="padding-right: 0;">
                <div class="card">
                    <div class="card-header">Datos del Servicio y Fallecido</div>
                    <div class="card-row">
                        <span class="card-label">En Memoria de:</span>
                        <span class="card-value">{{ $comprobante->servicio?->difunto?->nombre_completo ?? '—' }}</span>
                    </div>
                    <div class="card-row">
                        <span class="card-label">RUT Fallecido:</span>
                        <span class="card-value">{{ $comprobante->servicio?->difunto?->rut_difunto ?? '—' }}</span>
                    </div>
                    <div class="card-row">
                        <span class="card-label">Folio Expediente:</span>
                        <span class="card-value" style="font-family: 'Courier New', monospace; color: #162E4D; font-weight: bold;">
                            {{ $comprobante->servicio?->folio }}
                        </span>
                    </div>
                    <div class="card-row">
                        <span class="card-label">Modelo Ataúd:</span>
                        <span class="card-value">{{ $comprobante->servicio?->urna?->nombre_modelo ?? 'Ataúd Estándar' }}</span>
                    </div>
                    <div class="card-row">
                        <span class="card-label">Destino Final:</span>
                        <span class="card-value">{{ $comprobante->servicio?->nombre_cementerio ?? $comprobante->servicio?->difunto?->cementerio_destino ?? 'Cementerio General' }} ({{ $comprobante->servicio?->tipo_cementerio ?? 'Municipal' }})</span>
                    </div>
                    @if($comprobante->servicio?->numero_orden_municipal)
                        <div class="card-row">
                            <span class="card-label">N° Orden Mun.:</span>
                            <span class="card-value" style="font-family: 'Courier New', monospace; font-size: 8.5px;">{{ $comprobante->servicio->numero_orden_municipal }}</span>
                        </div>
                    @elseif($comprobante->servicio?->sector_sepultura)
                        <div class="card-row">
                            <span class="card-label">Sector Parque:</span>
                            <span class="card-value" style="font-size: 8.5px;">{{ $comprobante->servicio->sector_sepultura }}</span>
                        </div>
                    @endif
                </div>
            </td>
        </tr>
    </table>

    <!-- DETALLE DEL ABONO REGISTRADO -->
    <table class="table-data">
        <thead>
            <tr>
                <th style="width: 50%;">Concepto / Detalle de Liquidación</th>
                <th style="width: 25%;">Medio de Pago / Institución</th>
                <th style="width: 25%; text-align: right;">Monto Abonado</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <strong style="color: #162E4D; font-size: 10.5px;">{{ $comprobante->detalle ?? 'Abono a Contrato Funerario' }}</strong><br>
                    <span style="color: #64748B; font-size: 8.5px;">
                        Expediente Oficial Folio {{ $comprobante->servicio?->folio }} • Registrado por: {{ $comprobante->abono?->usuario?->name ?? 'Secretaría / Caja' }}
                    </span>
                    @if($comprobante->abono?->notas)
                        <div style="margin-top: 3px; font-size: 8px; color: #475569; font-style: italic;">
                            Nota: {{ $comprobante->abono->notas }}
                        </div>
                    @endif
                </td>
                <td>
                    <strong>{{ $comprobante->abono?->medio_pago ?? 'Efectivo / Transferencia' }}</strong>
                    @if($comprobante->abono?->institucion)
                        <br><span style="color: #64748B; font-size: 8px;">{{ $comprobante->abono->institucion }}</span>
                    @endif
                </td>
                <td style="text-align: right; font-weight: bold; font-size: 11.5px; color: #162E4D;">
                    ${{ number_format($comprobante->monto, 0, ',', '.') }}
                </td>
            </tr>
        </tbody>
    </table>

    <!-- RESUMEN DE SALDOS MATEMÁTICAMENTE EXACTO (CON SEPARACIÓN DE SUPLIDOS Y DERECHOS DE CEMENTERIO) -->
    @php
        $montoTotalServicio = (float)($comprobante->servicio?->monto_total ?? 0);
        $derechosCementerio = (float)($comprobante->servicio?->monto_derechos_cementerio ?? 0);
        $totalConSuplidos   = $montoTotalServicio + $derechosCementerio;
        $montoEsteAbono     = (float)$comprobante->monto;
        $saldoRestante      = (float)($comprobante->servicio?->saldo_pendiente ?? 0);
        $abonosAnteriores   = max(0, $montoTotalServicio - $saldoRestante - $montoEsteAbono);
    @endphp
    <table class="totals-table">
        <tr>
            <td class="totals-label">Subtotal Servicio Funerario:</td>
            <td class="totals-value">${{ number_format($montoTotalServicio, 0, ',', '.') }}</td>
        </tr>
        @if($derechosCementerio > 0)
            <tr style="background-color: #F1F5F9;">
                <td class="totals-label" style="color: #1E3A8A;">(+) Derechos de Cementerio ({{ $comprobante->servicio?->tipo_cementerio ?? 'Municipal' }} - Suplido):</td>
                <td class="totals-value" style="color: #1E3A8A; font-weight: bold;">+${{ number_format($derechosCementerio, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="totals-label" style="font-weight: bold; color: #162E4D;">Total General a Liquidar:</td>
                <td class="totals-value" style="font-weight: bold; color: #162E4D;">${{ number_format($totalConSuplidos, 0, ',', '.') }}</td>
            </tr>
        @endif
        @if($abonosAnteriores > 0)
            <tr>
                <td class="totals-label">(-) Abonos Anteriores Registrados:</td>
                <td class="totals-value" style="color: #475569;">
                    -${{ number_format($abonosAnteriores, 0, ',', '.') }}
                </td>
            </tr>
        @endif
        <tr class="totals-highlight">
            <td class="totals-label">(-) Monto Abonado en este Comprobante:</td>
            <td class="totals-value">${{ number_format($montoEsteAbono, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="totals-label" style="padding-top: 5px; font-weight: bold; color: #162E4D;">SALDO PENDIENTE RESTANTE:</td>
            <td class="totals-value remaining-balance" style="padding-top: 5px;">
                ${{ number_format($saldoRestante, 0, ',', '.') }}
            </td>
        </tr>
    </table>

    <!-- FIRMAS LEGALES Y CAJERO RBAC -->
    <table class="signatures-table">
        <tr>
            <td class="signature-cell">
                <div class="signature-line"></div>
                <div class="signature-title">Renato Osses / Funeraria Cristo Rey</div>
                <div class="signature-sub">Representante Legal • Timbre Emisor</div>
                <div style="font-size: 7.5px; color: #94A3B8; margin-top: 3px;">
                    Cajero: {{ $comprobante->abono?->usuario?->name ?? 'Secretaría Central' }}
                </div>
            </td>
            <td class="signature-cell">
                <div class="signature-line"></div>
                <div class="signature-title">{{ $comprobante->servicio?->cliente?->nombre_completo ?? 'Familiar Contratante' }}</div>
                <div class="signature-sub">Familiar Responsable • RUT: {{ $comprobante->servicio?->cliente?->rut ?? '—' }}</div>
                <div style="font-size: 7.5px; color: #94A3B8; margin-top: 3px;">
                    Conformidad de Recepción de Fondos
                </div>
            </td>
        </tr>
    </table>

    <!-- NOTA DE PIE DE PÁGINA Y AVISO LEGAL SII -->
    <div class="footer-note">
        <strong>AVISO TRIBUTARIO:</strong> Este documento corresponde a un comprobante interno de recaudación y abono. No válido como boleta o factura electrónica ante el Servicio de Impuestos Internos (SII).<br>
        Válido para gestiones de Cuota Mortuoria y Asignación por Muerte ante el Instituto de Previsión Social (IPS), AFP, Capredena y Dipreca conforme al D.L. 3.500.<br>
        Funeraria Cristo Rey • Casa Matriz: Calle Blanco Encalada #840, Temuco • Hash de auditoría inmutable del expediente digital.
    </div>

</body>
</html>
