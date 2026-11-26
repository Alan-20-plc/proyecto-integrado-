<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Condolencia - {{ $nombre_fallecido }}</title>
    @php
        $tema = $tema_visual ?? 'floral_oficial';
        $paletas = [
            'floral_oficial' => [
                'bg' => '#F7F5F0', 'border' => '#c5a059', 'text' => '#1E293B',
                'cajaBg' => '#FFFFFF', 'acento' => '#c5a059', 'oscuro' => false,
            ],
            'cielo_celestial' => [
                'bg' => '#E0F2FE', 'border' => '#c5a059', 'text' => '#162E4D',
                'cajaBg' => '#FFFFFF', 'acento' => '#c5a059', 'oscuro' => false,
            ],
            'rosas_lirios' => [
                'bg' => '#FCF9F2', 'border' => '#c5a059', 'text' => '#2F2A24',
                'cajaBg' => '#FFFFFF', 'acento' => '#c5a059', 'oscuro' => false,
            ],
            'solemne_marino' => [
                'bg' => '#0F2036', 'border' => '#c5a059', 'text' => '#FFFFFF',
                'cajaBg' => '#162E4D', 'acento' => '#c5a059', 'oscuro' => true,
            ],
        ];
        $p = $paletas[$tema] ?? $paletas['floral_oficial'];
        if (!empty($color_acento)) {
            $p['border'] = $color_acento;
            $p['acento'] = $color_acento;
        }
        $esFondoPropio = !empty($fondo_data_uri);
        $esOscuro      = !$esFondoPropio && $p['oscuro'];
        $tamano        = (int) ($foto_tamano ?? 130);
        $offsetX       = (int) ($foto_offset_x ?? 0);
        $offsetY       = (int) ($foto_offset_y ?? 0);
        $sinBorde      = !empty($foto_sin_borde);
        $fechasY       = (int) ($fechas_y ?? 0);
        $fechasSize    = (int) ($fechas_size ?? 11);
        $nombreY       = (int) ($nombre_y ?? 0);
        $nombreSize    = (int) ($nombre_size ?? 32);
        $cajaY         = (int) ($caja_y ?? 0);
        $cajaSize      = (int) ($caja_size ?? 11);
        $cajaSinFondo  = !empty($caja_sin_fondo);
        $altoFoto      = ($marco_foto ?? 'circular_dorado') === 'ovalado_clasico' ? (int) round($tamano * 1.24) : $tamano;
        $radioFoto     = ($marco_foto ?? 'circular_dorado') === 'ovalado_clasico' ? '50%' : '999px';
    @endphp
    <style>
        @page { margin: 22px; }
        body {
            font-family: 'DejaVu Serif', Georgia, serif;
            color: {{ $esOscuro ? '#FFFFFF' : '#1E293B' }};
            margin: 0;
            padding: 0;
            background: #ffffff;
        }
        .sans { font-family: 'DejaVu Sans', Arial, sans-serif; }
        .poster {
            width: 520px;
            margin: 0 auto;
            background-color: {{ $p['bg'] }};
            @if($esFondoPropio)
                background-image: url('{{ $fondo_data_uri }}');
                background-size: cover;
                background-position: center;
                border: none;
            @else
                border: 3px solid {{ $p['border'] }};
            @endif
            padding: 28px 30px;
            text-align: center;
        }
        .caja-dorada {
            @if($cajaSinFondo)
                border: none;
                background-color: transparent;
            @else
                border: 1.5px solid {{ $p['acento'] }};
                background-color: {{ $esOscuro ? '#162E4D' : '#FFFFFF' }};
            @endif
            padding: 12px 16px;
            margin-top: {{ 22 + $cajaY }}px;
        }
        .caja-dorada p {
            margin: 4px 0;
            font-size: {{ $cajaSize }}px;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.45;
            color: {{ $esOscuro ? '#FFFFFF' : '#1E293B' }};
        }
    </style>
</head>
<body>
    <div class="poster">
        @if(empty($ocultar_encabezado))
            <div class="sans" style="font-size: 10px; font-weight: bold; letter-spacing: 3px; text-transform: uppercase;">
                FUNERARIA
            </div>
            <div style="font-size: 32px; font-style: italic; font-weight: bold; margin: 2px 0; color: {{ $esOscuro ? '#FFFFFF' : '#0F172A' }};">
                Cristo Rey
            </div>
            <div class="sans" style="font-size: 9px; font-weight: bold; letter-spacing: 3.5px; text-transform: uppercase; opacity: 0.85;">
                {{ $encabezado ?? 'RENATO OSSES' }}
            </div>

            <p class="sans" style="font-size: 10px; font-weight: bold; letter-spacing: 2.5px; text-transform: uppercase; margin: 18px 0 10px;">
                EN MEMORIA DE
            </p>
        @else
            <div style="height: 80px;"></div>
        @endif

        <!-- Retrato centrado con offsets -->
        @if(!empty($foto_data_uri) && ($marco_foto ?? 'circular_dorado') !== 'sin_foto')
            <div style="margin: {{ 8 + $offsetY }}px auto 12px; text-align: center; position: relative; left: {{ $offsetX }}px;">
                <img src="{{ $foto_data_uri }}" alt="Retrato"
                     style="width: {{ $tamano }}px; height: {{ $altoFoto }}px; border-radius: {{ $radioFoto }}; object-fit: cover; {{ $sinBorde ? 'border: none;' : 'border: 4px solid ' . $p['acento'] . ';' }}">
            </div>
        @endif

        <!-- Fechas -->
        <div class="sans" style="font-size: {{ $fechasSize }}px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; margin-top: {{ $fechasY }}px; margin-bottom: 10px;">
            {{ $fecha_nacimiento ?: '—' }}
            @if(!$esFondoPropio)
                &nbsp;&nbsp;<span style="color: {{ $p['acento'] }}; font-size: 14px;">&#10013;</span>&nbsp;&nbsp;
            @else
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            @endif
            {{ $fecha_fallecimiento ?: '—' }}
        </div>

        <!-- Nombre del Fallecido -->
        <h1 style="font-size: {{ $nombreSize }}px; font-style: italic; font-weight: bold; margin: {{ 6 + $nombreY }}px 0 10px; color: {{ $esOscuro ? '#FFFFFF' : '#1E293B' }};">
            {{ $nombre_fallecido }}
        </h1>

        @if(!empty($mensaje))
            <p style="font-size: 12px; font-style: italic; line-height: 1.55; margin: 8px 14px;">
                &laquo;{{ $mensaje }}&raquo;
            </p>
        @endif

        <!-- Bloque inferior -->
        <div class="caja-dorada">
            @if(!empty($lugar_velorio))
                <p>SU VELORIO SE ESTÁ REALIZANDO EN {{ mb_strtoupper($lugar_velorio, 'UTF-8') }}.</p>
            @endif
            @if(!empty($fecha_hora_funeral) || !empty($cementerio))
                <p>
                    SU FUNERAL SE LLEVARÁ A CABO EL DÍA {{ mb_strtoupper($fecha_hora_funeral ?: 'POR CONFIRMAR', 'UTF-8') }}
                    @if(!empty($cementerio))
                        EN EL {{ mb_strtoupper($cementerio, 'UTF-8') }}.
                    @endif
                </p>
            @endif
        </div>
    </div>
</body>
</html>
