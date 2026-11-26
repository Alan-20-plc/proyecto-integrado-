<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ficha Técnica de Medidas para Fosa - Folio {{ $servicio->folio }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 13px;
            color: #111C35;
            margin: 0;
            padding: 15px 25px;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #D4AF37;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .logo-title {
            font-size: 24px;
            font-weight: 800;
            color: #090E1A;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .logo-sub {
            font-size: 11px;
            color: #5B6B82;
            margin-top: 3px;
        }
        .title-box {
            background-color: #090E1A;
            color: #D4AF37;
            padding: 10px;
            text-align: center;
            font-size: 15px;
            font-weight: 800;
            border-radius: 6px;
            margin-bottom: 15px;
            text-transform: uppercase;
        }
        .warning-box {
            background-color: #FEF3C7;
            border: 2px solid #D97706;
            color: #92400E;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 12px;
            line-height: 1.4;
        }
        .section-title {
            background-color: #F5F2EB;
            color: #090E1A;
            padding: 8px 12px;
            font-weight: bold;
            font-size: 13px;
            border-left: 5px solid #D4AF37;
            margin-top: 18px;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        th, td {
            padding: 8px 10px;
            border: 1px solid #CBD5E1;
            font-size: 12px;
        }
        th {
            background-color: #0D1527;
            color: white;
            font-weight: bold;
            text-align: left;
        }
        .highlight-cell {
            background-color: #ECFDF5;
            color: #065F46;
            font-weight: 800;
            font-size: 14px;
            text-align: center;
        }
        .id-cell {
            background-color: #FFFBEB;
            color: #090E1A;
            font-weight: 800;
            font-size: 15px;
            text-align: center;
            letter-spacing: 1px;
            font-family: 'Courier', monospace;
        }
        .archived-tag {
            background-color: #E2E8F0;
            color: #334155;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #64748B;
            border-top: 1px solid #E2E8F0;
            padding-top: 10px;
        }
        .signatures {
            margin-top: 50px;
            width: 100%;
        }
        .sig-box {
            width: 48%;
            display: inline-block;
            text-align: center;
            vertical-align: top;
        }
        .sig-line {
            border-top: 1px solid #090E1A;
            margin: 0 30px;
            padding-top: 6px;
            font-weight: bold;
            font-size: 12px;
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="logo-title">FUNERARIA CRISTO REY · TEMUCO</div>
        <div class="logo-sub">Calle Blanco Encalada #840 (Frente al Hospital Regional) · Teléfono 24 Horas: +56 9 9123 4567</div>
        <div class="logo-sub">Plataforma Cloud AWS EC2 · https://gestion.funerariacristorey.cl</div>
    </div>

    <div class="title-box">
        FICHA TÉCNICA DE MEDIDAS DE URNA PARA EL PANTEONERO (CEMENTERIO)
    </div>

    <div class="warning-box">
        <strong>⚠️ DOCUMENTO OBLIGATORIO PARA EL PERSONAL DE EXCAVACIÓN Y PANTEONEROS:</strong><br>
        Esta hoja certifica las dimensiones exteriores exactas de la urna asignada para el servicio <strong>{{ $servicio->folio }}</strong>
        (ID Ataúd: <strong>{{ $servicio->urna?->codigo_unico ?? 'No asignado' }}</strong>).
        Se exige verificar las medidas y el ID de la urna antes de la faena de excavación para garantizar holgura adecuada, maniobra de descenso segura con huinchas y cumplimiento del Código Sanitario Seremi La Araucanía.
    </div>

    <div class="section-title">1. IDENTIFICACIÓN DEL SERVICIO Y DESTINO</div>
    <table>
        <tr>
            <td style="width: 30%; font-weight: bold; background: #F8FAFC;">Folio Expediente:</td>
            <td style="width: 70%; font-weight: bold; color: #090E1A;">
                {{ $servicio->folio }}
                @if(method_exists($servicio, 'trashed') && $servicio->trashed())
                    <span class="archived-tag">ARCHIVADO</span>
                @endif
            </td>
        </tr>
        <tr>
            <td style="font-weight: bold; background: #F8FAFC;">ID Único del Ataúd:</td>
            <td style="font-weight: bold; color: #090E1A;">{{ $servicio->urna?->codigo_unico ?? 'No asignado' }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold; background: #F8FAFC;">Nombre del Fallecido:</td>
            <td style="font-weight: bold;">{{ $servicio->difunto->nombre_completo ?? 'N/A' }} (RUT: {{ $servicio->difunto->rut_difunto ?? 'N/A' }})</td>
        </tr>
        <tr>
            <td style="font-weight: bold; background: #F8FAFC;">Cementerio de Destino:</td>
            <td style="font-weight: bold; color: #B45309;">{{ $servicio->difunto->cementerio_destino ?? 'Cementerio General de Temuco' }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold; background: #F8FAFC;">Fecha y Hora de Llegada:</td>
            <td>{{ \Carbon\Carbon::parse($servicio->fecha_inicio)->format('d/m/Y') }} — Cortejo estimado {{ $servicio->hora_salida ?? '15:00 hrs' }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold; background: #F8FAFC;">Conductor / Carroza:</td>
            <td>{{ $servicio->chofer->name ?? 'Carlos Muñoz' }} · {{ $servicio->vehiculo->nombre ?? 'Carroza 01 Mercedes-Benz' }} ({{ $servicio->vehiculo->patente ?? 'CR-01-24' }})</td>
        </tr>
    </table>

    <div class="section-title">2. DIMENSIONES EXTERIORES DEL ATAÚD / URNA</div>
    <table>
        <tr>
            <th>Parámetro de la Urna</th>
            <th>Medida Exacta Fabricación</th>
            <th>Especificación y Material</th>
        </tr>
        <tr>
            <td><strong>ID Único del Ataúd:</strong></td>
            <td class="id-cell">{{ $servicio->urna?->codigo_unico ?? 'No asignado' }}</td>
            <td>Identificador de trazabilidad en bodega y contrato</td>
        </tr>
        <tr>
            <td><strong>Modelo Asignado:</strong></td>
            <td style="font-weight: bold;">{{ $servicio->urna?->nombre_modelo ?? 'Tradicional Roble' }}</td>
            <td>Categoría: {{ $servicio->urna?->categoria ?? 'Adulto' }} ({{ $servicio->urna?->material ?? 'Madera Maciza Lustrada' }})</td>
        </tr>
        <tr>
            <td><strong>Largo Exterior:</strong></td>
            <td class="highlight-cell">{{ $servicio->urna?->largo_cm ?: 200 }} cm ({{ $servicio->urna?->medida ?? '2.00 m' }})</td>
            <td>Incluye esquineros tallados y herrajes exteriores</td>
        </tr>
        <tr>
            <td><strong>Ancho Exterior (Hombros):</strong></td>
            <td class="highlight-cell">{{ $servicio->urna?->ancho_cm ?: 65 }} cm</td>
            <td>Punto de mayor amplitud transversal con manillas abatibles</td>
        </tr>
        <tr>
            <td><strong>Profundidad / Altura Urna:</strong></td>
            <td class="highlight-cell">{{ $servicio->urna?->fondo_cm ?: 55 }} cm</td>
            <td>Tapa abovedada con crucifijo o detalle superior</td>
        </tr>
    </table>

    <div class="section-title">3. DIMENSIONES MÍNIMAS RECOMENDADAS PARA LA FOSA (PANTEONERO)</div>
    <table>
        <tr>
            <th style="background: #065F46;">Dimensión de Fosa Requerida</th>
            <th style="background: #065F46;">Medida Mínima Excavación</th>
            <th style="background: #065F46;">Margen de Seguridad Operativa</th>
        </tr>
        <tr>
            <td><strong>Largo Mínimo Fosa:</strong></td>
            <td class="highlight-cell" style="font-size: 16px;">{{ $fosa['largo_minimo_cm'] }} cm ({{ number_format($fosa['largo_minimo_cm'] / 100, 2) }} m)</td>
            <td>+20 cm para descenso vertical sin roces laterales</td>
        </tr>
        <tr>
            <td><strong>Ancho Mínimo Fosa:</strong></td>
            <td class="highlight-cell" style="font-size: 16px;">{{ $fosa['ancho_minimo_cm'] }} cm ({{ number_format($fosa['ancho_minimo_cm'] / 100, 2) }} m)</td>
            <td>+15 cm para paso expedito de huinchas de soporte</td>
        </tr>
        <tr>
            <td><strong>Profundidad Mínima Fosa:</strong></td>
            <td class="highlight-cell" style="font-size: 16px;">{{ $fosa['profundidad_minima_cm'] }} cm ({{ number_format($fosa['profundidad_minima_cm'] / 100, 2) }} m)</td>
            <td>Cumple norma sanitaria mínima de tapada de tierra (Reglamento Seremi)</td>
        </tr>
    </table>

    <div style="font-size: 11px; color: #475569; margin-top: 15px;">
        * Nota: En caso de requerir nicho abovedado de concreto o sepultura familiar con repisa intermedia, asegurar luz interior útil no inferior a <strong>{{ $fosa['largo_minimo_cm'] }} cm x {{ $fosa['ancho_minimo_cm'] }} cm</strong>.
    </div>

    <div class="signatures">
        <div class="sig-box">
            <div class="sig-line">
                Renato Osses / Carolina Morales<br>
                <span style="font-size: 10px; font-weight: normal; color: #64748B;">Despacho Logístico · Funeraria Cristo Rey</span>
            </div>
        </div>
        <div class="sig-box">
            <div class="sig-line">
                Firma y Timbre Panteonero / Administrador<br>
                <span style="font-size: 10px; font-weight: normal; color: #64748B;">Recepción Conforme Medidas en Cementerio</span>
            </div>
        </div>
    </div>

    <div class="footer">
        Ficha generada por el Sistema Integral Cristo Rey · https://gestion.funerariacristorey.cl (AWS RDS PostgreSQL) · Fecha: {{ now()->format('d/m/Y H:i:s') }}
    </div>

</body>
</html>