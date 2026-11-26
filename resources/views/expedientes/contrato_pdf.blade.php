<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Orden de Servicio {{ $servicio->folio }} - Funeraria Cristo Rey</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 13px;
            color: #1E293B; /* Color texto principal */
            margin: 0;
            padding: 10px 20px;
        }
        
        /* CABECERA ESTILO SISTEMA (Azul Marino y Oro) */
        .header {
            text-align: center;
            border-bottom: 3px solid #D4AF37; /* Dorado / Gold */
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .logo {
            font-size: 28px;
            font-weight: 800;
            color: #1A2B4A; /* Azul Marino Corporativo */
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .sub-logo {
            font-size: 12px;
            color: #64748B;
            margin-bottom: 2px;
        }
        
        .title-box {
            background-color: #1A2B4A; /* Azul Marino */
            color: white;
            padding: 10px;
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
            border-radius: 4px;
        }

        .meta-info {
            text-align: right;
            font-size: 11px;
            color: #64748B;
            margin-bottom: 20px;
        }

        /* TÍTULOS DE SECCIÓN */
        .section-title {
            background-color: #F8F6F0; /* Crema / Marfil */
            color: #1A2B4A; /* Azul Marino */
            padding: 8px 12px;
            font-weight: bold;
            font-size: 14px;
            border-left: 4px solid #D4AF37; /* Borde Gold */
            border-bottom: 1px solid #E2E8F0;
            margin-top: 20px;
            margin-bottom: 10px;
        }

        /* TABLAS DE DATOS */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        td, th {
            padding: 8px 5px;
            vertical-align: top;
        }
        .label {
            font-weight: bold;
            color: #334155;
            width: 35%;
        }
        .value {
            width: 65%;
            border-bottom: 1px dashed #CBD5E1;
            color: #0F172A;
        }

        /* TABLA FINANCIERA ELEGANTE */
        .financial-table {
            border: 1px solid #E2E8F0;
            margin-top: 15px;
        }
        .financial-table th, .financial-table td {
            border: 1px solid #E2E8F0;
            text-align: right;
            padding: 10px;
        }
        .financial-table th {
            background-color: #1A2B4A;
            color: white;
            font-weight: bold;
            text-align: center;
        }
        .financial-table .total-row td {
            font-weight: 800;
            background-color: #F8F6F0; /* Crema */
            font-size: 15px;
            color: #DC2626; /* Rojo para saldo */
        }
        
        .observations {
            background-color: #F8FAFC;
            border: 1px solid #E2E8F0;
            padding: 10px;
            font-size: 11px;
            margin-top: 15px;
            border-radius: 4px;
            color: #475569;
        }

        /* FIRMAS */
        .signatures {
            margin-top: 70px;
            width: 100%;
            text-align: center;
        }
        .signature-box {
            width: 45%;
            display: inline-block;
            text-align: center;
            vertical-align: top;
        }
        .signature-line {
            border-top: 1px solid #1A2B4A;
            margin: 0 30px;
            padding-top: 8px;
            font-weight: bold;
            color: #1A2B4A;
        }
        .signature-sub {
            font-size: 10px;
            color: #64748B;
            font-weight: normal;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 9px;
            color: #94A3B8;
            border-top: 1px solid #E2E8F0;
            padding-top: 10px;
        }
    </style>
</head>
<body>

    <!-- Encabezado -->
    <div class="header">
        <div class="logo">FUNERARIA CRISTO REY</div>
        <div class="sub-logo">Servicios Funerarios Integrales - Temuco, Región de La Araucanía</div>
        <div class="sub-logo">Atención 24 Horas | Teléfono: +56 9 1234 5678</div>
    </div>

    <div class="title-box">
        ORDEN DE SERVICIO FUNERARIO {{ $servicio->folio }}
    </div>
    
    <div class="meta-info">
        <strong>Fecha de Emisión:</strong> {{ now()->format('d/m/Y H:i') }}
    </div>

    <!-- 1. Datos del Contratante -->
    <div class="section-title">1. DATOS DEL CLIENTE CONTRATANTE</div>
    <table>
        <tr>
            <td class="label">Nombre Completo:</td>
            <td class="value">{{ $servicio->cliente->nombre_completo ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="label">RUT / Identificación:</td>
            <td class="value">{{ $servicio->cliente->rut ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="label">Teléfono de Contacto:</td>
            <td class="value">{{ $servicio->cliente->telefono ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="label">Parentesco con el difunto:</td>
            <td class="value">{{ $servicio->cliente->parentesco_habitual ?? 'N/A' }}</td>
        </tr>
        @if($servicio->segundo_contacto_nombre)
        <tr>
            <td class="label">Segundo Contacto (Emergencia):</td>
            <td class="value"><strong>{{ $servicio->segundo_contacto_nombre }}</strong> (Tel: {{ $servicio->segundo_contacto_telefono ?? 'N/A' }} • {{ $servicio->segundo_contacto_parentesco ?? 'Familiar' }})</td>
        </tr>
        @endif
    </table>

    <!-- 2. Datos del Difunto -->
    <div class="section-title">2. DATOS DEL FALLECIDO</div>
    <table>
        <tr>
            <td class="label">Nombre Completo:</td>
            <td class="value"><strong>{{ $servicio->difunto->nombre_completo ?? 'N/A' }}</strong></td>
        </tr>
        <tr>
            <td class="label">RUT / Identificación:</td>
            <td class="value">{{ $servicio->difunto->rut_difunto ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="label">Inscripción Registro Civil:</td>
            <td class="value">{{ $servicio->nro_inscripcion_registro_civil ? 'N° ' . $servicio->nro_inscripcion_registro_civil . ' (Circunscripción ' . ($servicio->circunscripcion_registro_civil ?? 'Temuco') . ')' : 'En trámite de inscripción' }}</td>
        </tr>
        <tr>
            <td class="label">Fecha de Fallecimiento:</td>
            <td class="value">{{ $servicio->difunto ? \Carbon\Carbon::parse($servicio->difunto->fecha_fallecimiento)->format('d/m/Y') : 'N/A' }}</td>
        </tr>
        <tr>
            <td class="label">Cementerio de Destino:</td>
            <td class="value">{{ $servicio->difunto->cementerio_destino ?? 'N/A' }}</td>
        </tr>
    </table>

   <!-- 3. Datos del Servicio y Urna -->
    <div class="section-title">3. DETALLE DE LOGÍSTICA Y RECURSOS</div>
    <table>
        <tr>
            <td class="label">ID Único del Ataúd:</td>
            <td class="value"><strong>{{ $servicio->urna?->codigo_unico ?? 'No asignado' }}</strong></td>
        </tr>
        <tr>
            <td class="label">Modelo de Urna Asignada:</td>
            <td class="value"><strong>{{ $servicio->urna->nombre_modelo ?? 'No asignada' }}</strong> ({{ $servicio->urna->medida ?? '' }})</td>
        </tr>
        <tr>
            <td class="label">Lugar de Velatorio:</td>
            <td class="value">{{ $servicio->direccion_velatorio ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="label">Fecha y Hora de Salida:</td>
            <td class="value">{{ \Carbon\Carbon::parse($servicio->fecha_inicio)->format('d/m/Y') }} a las {{ $servicio->hora_salida ?? 'N/A' }} hrs.</td>
        </tr>
        <tr>
            <td class="label">Vehículo de Traslado:</td>
            <td class="value">{{ $servicio->vehiculo->patente ?? 'Pendiente' }} ({{ $servicio->vehiculo->tipo ?? 'Carroza' }})</td>
        </tr>
    </table>

    <!-- 4. Resumen Financiero -->
    <div class="section-title">4. RESUMEN FINANCIERO DE LA OPERACIÓN</div>
    <table class="financial-table">
        <tr>
            <th style="text-align: left;">Concepto / Descripción</th>
            <th style="width: 150px;">Monto (CLP)</th>
        </tr>
        <tr>
            <td style="text-align: left;">Valor Total del Servicio Contratado</td>
            <td>$ {{ number_format($servicio->monto_total, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td style="text-align: left; color: #059669;">(-) Abonos Registrados (Cuota Inicial / Previsión)</td>
            <td style="color: #059669;">$ {{ number_format(($servicio->monto_total - $servicio->saldo_pendiente), 0, ',', '.') }}</td>
        </tr>
        <tr class="total-row">
            <td style="text-align: right;">SALDO PENDIENTE POR COBRAR:</td>
            <td>$ {{ number_format($servicio->saldo_pendiente, 0, ',', '.') }}</td>
        </tr>
    </table>
    
    @if($servicio->observaciones)
    <div class="observations">
        <strong>Notas / Observaciones del Servicio:</strong> {{ $servicio->observaciones }}
    </div>
    @endif

    <!-- Firmas -->
    <div class="signatures">
        <div class="signature-box">
            <div class="signature-line">
                {{ $servicio->cliente->nombre_completo ?? 'Firma Cliente Contratante' }}
            </div>
            <div class="signature-sub">
                RUT: {{ $servicio->cliente->rut ?? '_________________' }}<br>
                Cliente Contratante
            </div>
        </div>
        <div class="signature-box">
            <div class="signature-line">
                Renato Osses (Gerencia)
            </div>
            <div class="signature-sub">
                Firma Representante Legal<br>
                Funeraria Cristo Rey
            </div>
        </div>
    </div>

    <!-- Pie de página -->
    <div class="footer">
        Documento interno de prestación de servicios funerarios. No válido como documento tributario electrónico (Boleta o Factura SII).<br>
        Este documento constituye la Orden de Servicio oficial emitida por el Sistema de Gestión Interna de Funeraria Cristo Rey (Folio {{ $servicio->folio }}) el {{ now()->format('d/m/Y H:i:s') }}.
    </div>

</body>
</html>