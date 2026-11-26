<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Anexo de Ausencia Legal</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; color: #333; line-height: 1.6; }
        .header { text-align: center; border-bottom: 2px solid #162E4D; padding-bottom: 15px; margin-bottom: 20px; }
        .title { font-size: 16px; font-weight: bold; color: #162E4D; text-transform: uppercase; }
        .box { border: 1px solid #ccc; padding: 15px; border-radius: 5px; margin-bottom: 20px; background-color: #fafafa; }
        .table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table td { padding: 6px; border-bottom: 1px solid #eee; }
        .firmas { margin-top: 60px; width: 100%; }
        .firmas td { width: 50%; text-align: center; padding-top: 50px; }
        .linea { border-top: 1px solid #000; width: 70%; margin: 0 auto 5px auto; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Funeraria Cristo Rey - Temuco</div>
        <p style="margin: 3px 0; font-size: 11px;">Casa Central: Calle Blanco Encalada #840 • Sistema de Gestión de Personal</p>
        <h3>COMPROBANTE Y ANEXO OFICIAL DE {{ strtoupper($solicitud->tipo) }}</h3>
    </div>

    <p>En Temuco, a <strong>{{ \Carbon\Carbon::parse($solicitud->created_at)->format('d/m/Y') }}</strong>, se deja constancia de la solicitud y autorización de feriado/permiso legal:</p>

    <div class="box">
        <table class="table">
            <tr>
                <td><strong>Trabajador:</strong></td>
                <td>{{ $solicitud->trabajador_nombre }} (Cargo: {{ $solicitud->cargo ?? 'Operativo' }})</td>
            </tr>
            <tr>
                <td><strong>Tipo de Solicitud:</strong></td>
                <td><strong>{{ $solicitud->tipo }}</strong></td>
            </tr>
            <tr>
                <td><strong>Días Solicitados:</strong></td>
                <td><strong>{{ $solicitud->dias_solicitados }} día(s)</strong></td>
            </tr>
            <tr>
                <td><strong>Período Autorizado:</strong></td>
                <td>Desde el {{ \Carbon\Carbon::parse($solicitud->fecha_inicio)->format('d/m/Y') }} hasta el {{ \Carbon\Carbon::parse($solicitud->fecha_fin)->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td><strong>Fecha Reincorporación:</strong></td>
                <td><strong>{{ \Carbon\Carbon::parse($solicitud->fecha_reincorporacion)->format('d/m/Y') }}</strong></td>
            </tr>
            <tr>
                <td><strong>Saldo de Días Restantes:</strong></td>
                <td><strong>{{ $solicitud->dias_restantes }} día(s)</strong></td>
            </tr>
            <tr>
                <td><strong>Trabajador Subrogante:</strong></td>
                <td>{{ $solicitud->subrogante_nombre ?? 'Sin subrogante' }}</td>
            </tr>
        </table>
    </div>

    <p style="font-size: 11px;">El trabajador declara estar en conocimiento de las fechas acordadas y se compromete a retomar sus funciones operativas en la fecha de reincorporación señalada.</p>

    <table class="firmas">
        <tr>
            <td>
                <div class="linea"></div>
                <strong>{{ $solicitud->trabajador_nombre }}</strong><br>
                Firma Trabajador
            </td>
            <td>
                <div class="linea"></div>
                <strong>Don Renato Osses</strong><br>
                Gerencia General Funeraria Cristo Rey
            </td>
        </tr>
    </table>
</body>
</html>