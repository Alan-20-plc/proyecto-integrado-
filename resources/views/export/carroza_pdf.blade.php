<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ficha Técnica y Término de Servicio - {{ $vehiculo->patente }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1a202c;
            line-height: 1.5;
            margin: 20px;
            font-size: 12px;
        }
        .header {
            border-bottom: 2px solid #162E4D;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            color: #162E4D;
            margin: 0;
            text-transform: uppercase;
        }
        .subtitle {
            font-size: 11px;
            color: #718096;
            margin-top: 4px;
        }
        .badge {
            background-color: #F7FAFC;
            border: 1px solid #E2E8F0;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 8px 10px;
            border: 1px solid #CBD5E0;
            text-align: left;
        }
        th {
            background-color: #EDF2F7;
            color: #2D3748;
            font-size: 11px;
            text-transform: uppercase;
        }
        .signatures {
            margin-top: 60px;
            width: 100%;
        }
        .sig-box {
            width: 45%;
            float: left;
            text-align: center;
            border-top: 1px solid #718096;
            padding-top: 10px;
            font-size: 11px;
        }
        .sig-right {
            float: right;
        }
        .clear {
            clear: both;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1 class="title">Funeraria Cristo Rey · Temuco</h1>
        <div class="subtitle">Comprobante de Cierre de Cortejo y Ficha de Carroza Ceremonial</div>
        <div style="font-size: 10px; color: #4A5568; margin-top: 4px;">Fecha de Emisión: {{ $fecha_emision }} · Calle Blanco (Frente Hospital Regional)</div>
    </div>

    <div class="badge">
        <strong>Vehículo Ceremonial:</strong> {{ $vehiculo->nombre }} &nbsp;|&nbsp;
        <strong>Patente:</strong> {{ $vehiculo->patente }} &nbsp;|&nbsp;
        <strong>Tipo:</strong> {{ $vehiculo->tipo }} &nbsp;|&nbsp;
        <strong>Estado Operativo:</strong> {{ $vehiculo->estado }}
    </div>

    <h3 style="color: #162E4D; font-size: 14px; margin-bottom: 8px;">1. Datos del Último Servicio Realizado</h3>
    <table>
        <tr>
            <th width="30%">Folio del Servicio</th>
            <td>{{ $servicio ? $servicio->folio : 'Sin servicio registrado hoy' }}</td>
        </tr>
        <tr>
            <th>Fecha y Hora del Cortejo</th>
            <td>
                @if($servicio)
                    {{ \Carbon\Carbon::parse($servicio->fecha_inicio)->format('d/m/Y') }} a las {{ $servicio->hora_salida ?: \Carbon\Carbon::parse($servicio->fecha_inicio)->format('H:i') }} hrs
                @else
                    -
                @endif
            </td>
        </tr>
        <tr>
            <th>Fallecido / Homenajeado</th>
            <td>{{ $servicio && $servicio->difunto ? $servicio->difunto->nombre_completo : '-' }}</td>
        </tr>
        <tr>
            <th>Chofer Conductor</th>
            <td>{{ $servicio && $servicio->chofer ? $servicio->chofer->name : 'Carlos Muñoz / Pedro Sandoval' }}</td>
        </tr>
        <tr>
            <th>Ruta y Destino</th>
            <td>{{ $servicio ? $servicio->direccion_velatorio : '-' }}</td>
        </tr>
    </table>

    <h3 style="color: #162E4D; font-size: 14px; margin-bottom: 8px;">2. Checklist y Observaciones Técnicas del Chofer</h3>
    <table>
        <tr>
            <th width="30%">Notas de Retorno</th>
            <td>{{ $vehiculo->notas_mantenimiento ?: 'Vehículo sin novedades. Limpieza ceremonial ejecutada y niveles correctos.' }}</td>
        </tr>
        <tr>
            <th>Protocolo de Sanitización</th>
            <td>Conforme a normativa Seremi de Salud (Desinfección de habitáculo y carrocería).</td>
        </tr>
    </table>

    <div class="signatures">
        <div class="sig-box">
            <strong>Firma del Chofer Conductor</strong><br>
            <span>{{ $servicio && $servicio->chofer ? $servicio->chofer->name : 'Chofer de Turno' }}</span>
        </div>

        <div class="sig-box sig-right">
            <strong>Don Renato Osses</strong><br>
            <span>Gerente General · Funeraria Cristo Rey</span>
        </div>
        <div class="clear"></div>
    </div>

</body>
</html>
