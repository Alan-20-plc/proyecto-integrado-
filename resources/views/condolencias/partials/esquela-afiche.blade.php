@php
    $modoPublico = $modoPublico ?? false;
    $ajustesAfiche = array_merge([
        'foto_tamano' => 130,
        'foto_offset_x' => 0,
        'foto_offset_y' => 0,
        'foto_zoom' => 1,
        'foto_pos_x' => 50,
        'foto_pos_y' => 50,
        'foto_sin_borde' => false,
        'fechas_y' => 0,
        'fechas_size' => 11,
        'nombre_y' => 0,
        'nombre_size' => 34,
        'caja_y' => 0,
        'caja_size' => 11,
        'caja_sin_fondo' => false,
        'ocultar_encabezado' => false,
    ], $modoPublico ? ($esquelaAjustes ?? []) : []);
    $temaVisualAfiche = $modoPublico ? ($temaEsquela ?? 'floral_oficial') : 'floral_oficial';
    $esFondoPropio = $modoPublico && ! empty($fondoEsquelaUrl);
    $claseTarjetaAfiche = $esFondoPropio
        ? 'text-[#1E293B] bg-cover bg-center border-0 select-none'
        : match ($temaVisualAfiche) {
            'cielo_celestial' => 'bg-cielo-celestial text-[#162E4D] border border-[#c5a059]/80 select-none',
            'rosas_lirios' => 'bg-crema-perlado text-[#2F2A24] border border-[#c5a059]/80 select-none',
            'solemne_marino', 'solemne_dorado' => 'bg-marino-solemne text-white border-2 border-[#c5a059] select-none',
            'cruz_tradicional' => 'bg-cruz-tradicional text-[#162E4D] border-2 border-slate-400 select-none',
            'sobrio_laico' => 'bg-sobrio-laico text-stone-800 border-2 border-stone-400 select-none',
            default => 'bg-marmol-suave text-[#1E293B] border border-[#c5a059]/70 select-none',
        };
    $claseCajaAfiche = $ajustesAfiche['caja_sin_fondo']
        ? 'relative z-10 px-4 py-2 text-center space-y-1'
        : ($esFondoPropio
            ? 'relative z-10 px-4 py-3 text-center space-y-1.5 border border-[#c5a059] bg-white/95 text-[#1E293B] shadow-sm'
            : 'relative z-10 px-4 py-3 text-center space-y-1.5 border border-[#c5a059] bg-white/80 text-[#1E293B]');
    $colorAcentoAfiche = $modoPublico ? ($esquelaColorAcento ?: '#c5a059') : '#c5a059';
    $marcoFotoAfiche = $modoPublico ? ($libro->esquela_marco_foto ?: 'circular_dorado') : 'circular_dorado';
    $tamanoFotoAfiche = (int) $ajustesAfiche['foto_tamano'];
    $altoFotoAfiche = $marcoFotoAfiche === 'ovalado_clasico' ? (int) round($tamanoFotoAfiche * 1.24) : $tamanoFotoAfiche;
    $claseMarcoFotoAfiche = $marcoFotoAfiche === 'ovalado_clasico' ? 'rounded-[50%]' : 'rounded-full';
    $claseMarcoFotoAfiche .= $ajustesAfiche['foto_sin_borde'] ? ' border-0 shadow-none bg-transparent' : ' border-4 shadow-lg bg-white';
    $fotoAfiche = $modoPublico ? ($esquelaFotoUrl ?: '') : '';
    $encabezadoAfiche = $modoPublico ? $esquelaEncabezado : 'RENATO OSSES';
    $tituloAfiche = $modoPublico ? $esquelaTitulo : 'En Memoria de';
    $nombreAfiche = $modoPublico ? $difunto->nombre_completo : 'José Manuel Alarcón Paredes';
    $nacimientoAfiche = $modoPublico ? ($esquelaFechaNacimiento ?: '—') : '14 DE MAYO 1948';
    $fallecimientoAfiche = $modoPublico ? ($esquelaFechaFallecimiento ?: '—') : strtoupper(now()->translatedFormat('d \\D\\E F Y'));
    $lugarAfiche = $modoPublico ? $esquelaLugarVelacion : 'SALÓN VELATORIO CRISTO REY, TEMUCO';
    $funeralAfiche = $modoPublico ? $esquelaFechaFuneral : 'MAÑANA A LAS 15:00 HRS';
    $cementerioAfiche = $modoPublico ? $esquelaDestinoFinal : 'CEMENTERIO GENERAL DE TEMUCO';
    $temaOscuroAfiche = ! $esFondoPropio && in_array($temaVisualAfiche, ['solemne_marino', 'solemne_dorado'], true);
    $mostrarPalomasAfiche = in_array($temaVisualAfiche, ['floral_oficial', 'palomas', 'clasico_palomas'], true);
    $mostrarCruzAfiche = in_array($temaVisualAfiche, ['floral_oficial', 'palomas', 'clasico_palomas', 'cruz_tradicional'], true);
@endphp

<div id="{{ $modoPublico ? 'esquela-conmemorativa-oficial' : 'tarjeta-condolencia-preview' }}"
     class="relative overflow-hidden max-w-[460px] min-h-[615px] aspect-[3/4] mx-auto shadow-2xl flex flex-col justify-between px-7 py-8 text-center {{ $claseTarjetaAfiche }}"
     @if($esFondoPropio) style="background-image: url('{{ $fondoEsquelaUrl }}'); background-size: cover; background-position: center;" @endif>

    <div id="prev-velo-fondo" class="hidden absolute inset-0 bg-white/35 pointer-events-none"></div>

    <div id="orn-floral_oficial" class="{{ $esFondoPropio || $temaVisualAfiche !== 'floral_oficial' ? 'hidden ' : '' }}pointer-events-none">
        <svg class="absolute -top-2 -left-2 w-44 h-36 opacity-95" viewBox="0 0 180 145" fill="none">
            <path d="M10 130 C25 75, 55 38, 150 12" stroke="#4F6F52" stroke-width="2.4" stroke-linecap="round"/>
            <path d="M5 80 C30 45, 70 20, 115 10" stroke="#739072" stroke-width="1.8" stroke-linecap="round"/>
            <ellipse cx="26" cy="95" rx="13" ry="7" transform="rotate(-40 26 95)" fill="#86A789" stroke="#4F6F52" stroke-width="0.8"/>
            <ellipse cx="48" cy="70" rx="14" ry="7.5" transform="rotate(-32 48 70)" fill="#739072" stroke="#4F6F52" stroke-width="0.8"/>
            <ellipse cx="78" cy="44" rx="13" ry="6.5" transform="rotate(-22 78 44)" fill="#86A789" stroke="#4F6F52" stroke-width="0.8"/>
            <ellipse cx="110" cy="24" rx="12" ry="6" transform="rotate(-15 110 24)" fill="#A9C5A0" stroke="#4F6F52" stroke-width="0.8"/>
            <g transform="translate(36, 34)">
                <circle r="21" fill="#FFFFFF" stroke="#CBD5E1"/>
                <path d="M-14 -4 C-10 -16, 10 -16, 14 -4 C16 8, 6 16, 0 14 C-8 16, -16 8, -14 -4 Z" fill="#F8FAFC" stroke="#CBD5E1"/>
                <path d="M-9 -2 C-5 -10, 7 -10, 9 -2 C9 6, 2 9, 0 8 C-5 9, -10 5, -9 -2 Z" fill="#FFFFFF" stroke="#D4AF37"/>
                <circle r="3.5" fill="#FDE68A"/>
            </g>
            <g transform="translate(78, 18) scale(0.75)">
                <circle r="18" fill="#FFFFFF" stroke="#CBD5E1"/>
                <circle r="3" fill="#FDE68A"/>
            </g>
        </svg>
        <svg class="absolute -top-2 -right-2 w-44 h-36 scale-x-[-1] opacity-95" viewBox="0 0 180 145" fill="none">
            <path d="M10 130 C25 75, 55 38, 150 12" stroke="#4F6F52" stroke-width="2.4" stroke-linecap="round"/>
            <ellipse cx="26" cy="95" rx="13" ry="7" transform="rotate(-40 26 95)" fill="#86A789" stroke="#4F6F52" stroke-width="0.8"/>
            <ellipse cx="48" cy="70" rx="14" ry="7.5" transform="rotate(-32 48 70)" fill="#739072" stroke="#4F6F52" stroke-width="0.8"/>
            <g transform="translate(36, 34)">
                <circle r="21" fill="#FFFFFF" stroke="#CBD5E1"/>
                <path d="M-9 -2 C-5 -10, 7 -10, 9 -2 C9 6, 2 9, 0 8 C-5 9, -10 5, -9 -2 Z" fill="#FFFFFF" stroke="#D4AF37"/>
                <circle r="3.5" fill="#FDE68A"/>
            </g>
            <g transform="translate(78, 18) scale(0.75)">
                <circle r="18" fill="#FFFFFF" stroke="#CBD5E1"/>
                <circle r="3" fill="#FDE68A"/>
            </g>
        </svg>
        <svg class="absolute -bottom-2 -left-2 w-40 h-28 scale-y-[-1] opacity-95" viewBox="0 0 180 145" fill="none">
            <path d="M10 130 C25 75, 55 38, 150 12" stroke="#4F6F52" stroke-width="2.4" stroke-linecap="round"/>
            <ellipse cx="30" cy="88" rx="13" ry="7" transform="rotate(-40 30 88)" fill="#86A789" stroke="#4F6F52" stroke-width="0.8"/>
            <ellipse cx="62" cy="56" rx="13" ry="6.5" transform="rotate(-25 62 56)" fill="#739072" stroke="#4F6F52" stroke-width="0.8"/>
            <g transform="translate(32, 32) scale(0.85)">
                <circle r="20" fill="#FFFFFF" stroke="#CBD5E1"/>
                <circle r="3.5" fill="#FDE68A"/>
            </g>
        </svg>
        <svg class="absolute -bottom-2 -right-2 w-40 h-28 scale-[-1] opacity-95" viewBox="0 0 180 145" fill="none">
            <path d="M10 130 C25 75, 55 38, 150 12" stroke="#4F6F52" stroke-width="2.4" stroke-linecap="round"/>
            <ellipse cx="30" cy="88" rx="13" ry="7" transform="rotate(-40 30 88)" fill="#86A789" stroke="#4F6F52" stroke-width="0.8"/>
            <ellipse cx="62" cy="56" rx="13" ry="6.5" transform="rotate(-25 62 56)" fill="#739072" stroke="#4F6F52" stroke-width="0.8"/>
            <g transform="translate(32, 32) scale(0.85)">
                <circle r="20" fill="#FFFFFF" stroke="#CBD5E1"/>
                <circle r="3.5" fill="#FDE68A"/>
            </g>
        </svg>
    </div>

    <div id="orn-cielo_celestial" class="{{ $esFondoPropio || $temaVisualAfiche !== 'cielo_celestial' ? 'hidden ' : '' }}pointer-events-none">
        <svg class="absolute inset-0 w-full h-full opacity-75" viewBox="0 0 460 615" preserveAspectRatio="none">
            <defs>
                <radialGradient id="rayosLuz" cx="50%" cy="15%" r="60%">
                    <stop offset="0%" stop-color="#FEF3C7" stop-opacity="0.85"/>
                    <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0"/>
                </radialGradient>
            </defs>
            <rect width="460" height="615" fill="url(#rayosLuz)"/>
            <path d="M0 95 Q65 55 130 88 Q185 50 250 85 Q325 45 395 82 Q435 65 460 88 L460 0 L0 0 Z" fill="#FFFFFF" fill-opacity="0.65"/>
            <path d="M0 540 Q80 495 160 532 Q245 485 330 528 Q400 500 460 535 L460 615 L0 615 Z" fill="#FFFFFF" fill-opacity="0.8"/>
        </svg>
        <div class="absolute inset-3 border-2 border-[#c5a059]/70 pointer-events-none"></div>
    </div>

    <div id="orn-rosas_lirios" class="{{ $esFondoPropio || $temaVisualAfiche !== 'rosas_lirios' ? 'hidden ' : '' }}pointer-events-none">
        <div class="absolute inset-3 border border-[#c5a059]/75 pointer-events-none"></div>
        <svg class="absolute top-0 left-0 w-44 h-44" viewBox="0 0 160 160" fill="none">
            <path d="M8 145 C18 85, 45 40, 130 12" stroke="#2D5A3C" stroke-width="2.5"/>
            <ellipse cx="32" cy="95" rx="14" ry="7" transform="rotate(-45 32 95)" fill="#3A6B4B"/>
            <ellipse cx="62" cy="58" rx="15" ry="7" transform="rotate(-30 62 58)" fill="#4D7C5B"/>
            <ellipse cx="95" cy="28" rx="13" ry="6" transform="rotate(-15 95 28)" fill="#3A6B4B"/>
            <path d="M40 42 Q55 15 72 35 Q55 55 40 42 Z" fill="#FFFFFF" stroke="#D4AF37" stroke-width="1.2"/>
            <path d="M22 30 Q36 8 50 28 Q35 45 22 30 Z" fill="#FFFFFF" stroke="#D4AF37" stroke-width="1.2"/>
            <circle cx="44" cy="30" r="4" fill="#F59E0B"/>
            <circle cx="24" cy="58" r="14" fill="#FFFFFF" stroke="#CBD5E1"/>
            <circle cx="24" cy="58" r="3" fill="#FDE68A"/>
        </svg>
        <svg class="absolute bottom-0 right-0 w-44 h-44 scale-[-1]" viewBox="0 0 160 160" fill="none">
            <path d="M8 145 C18 85, 45 40, 130 12" stroke="#2D5A3C" stroke-width="2.5"/>
            <ellipse cx="32" cy="95" rx="14" ry="7" transform="rotate(-45 32 95)" fill="#3A6B4B"/>
            <ellipse cx="62" cy="58" rx="15" ry="7" transform="rotate(-30 62 58)" fill="#4D7C5B"/>
            <path d="M40 42 Q55 15 72 35 Q55 55 40 42 Z" fill="#FFFFFF" stroke="#D4AF37" stroke-width="1.2"/>
            <circle cx="44" cy="30" r="4" fill="#F59E0B"/>
        </svg>
    </div>

    <div id="orn-solemne_marino" class="{{ $esFondoPropio || ! in_array($temaVisualAfiche, ['solemne_marino', 'solemne_dorado'], true) ? 'hidden ' : '' }}pointer-events-none">
        <div class="absolute inset-2.5 border-2 border-[#c5a059] pointer-events-none"></div>
        <div class="absolute inset-4 border border-[#c5a059]/50 pointer-events-none"></div>
        <svg class="absolute inset-0 w-full h-full opacity-35" viewBox="0 0 460 615" fill="#FDE68A">
            <circle cx="48" cy="52" r="1.8"/><circle cx="410" cy="60" r="2"/><circle cx="70" cy="180" r="1.4"/>
            <circle cx="390" cy="210" r="1.6"/><circle cx="45" cy="490" r="1.8"/><circle cx="415" cy="520" r="1.5"/>
        </svg>
    </div>

    <div id="orn-cruz_tradicional" class="{{ $esFondoPropio || $temaVisualAfiche !== 'cruz_tradicional' ? 'hidden ' : '' }}pointer-events-none absolute inset-0 flex items-center justify-center">
        <svg class="w-44 h-64 text-[#162E4D]/[0.06]" viewBox="0 0 100 150" fill="currentColor">
            <path d="M43 8h14v43h31v14H57v77H43V65H12V51h31z"/>
        </svg>
    </div>

    <div id="orn-sobrio_laico" class="{{ $esFondoPropio || $temaVisualAfiche !== 'sobrio_laico' ? 'hidden ' : '' }}pointer-events-none absolute inset-3 border border-stone-400/70"></div>

    <div id="prev-encabezado-bloque" class="{{ $ajustesAfiche['ocultar_encabezado'] ? 'hidden ' : '' }}relative z-10 pt-2">
        <div id="prev-logo-funeraria" class="text-[10px] font-extrabold uppercase tracking-[0.34em]">FUNERARIA</div>
        <div class="relative inline-block leading-none mt-0.5">
            <svg id="prev-corona-svg" class="w-5 h-4 absolute -top-3.5 right-0.5" viewBox="0 0 32 24" fill="currentColor" style="color: {{ $temaOscuroAfiche ? '#FDE68A' : '#0F172A' }}">
                <path d="M3 20 L1 7 L9 13 L16 3 L23 13 L31 7 L29 20 Z M4 22 H28 V24 H4 Z"/>
            </svg>
            <span id="prev-logo-cristorey" class="font-caligrafia text-4xl sm:text-[42px] block">Cristo Rey</span>
        </div>
        <div id="prev-logo-subtitulo" class="text-[9px] font-bold uppercase tracking-[0.42em] mt-1 opacity-80">{{ $encabezadoAfiche }}</div>
    </div>

    <div class="relative z-10 my-auto py-2 space-y-2.5">
        <p id="prev-en-memoria" class="{{ $ajustesAfiche['ocultar_encabezado'] ? 'hidden ' : '' }}font-ceremonial text-xs font-bold uppercase tracking-[0.28em] opacity-85">
            {{ $tituloAfiche }}
        </p>

        <div id="prev-foto-wrap" class="{{ $modoPublico && $marcoFotoAfiche === 'sin_foto' ? 'hidden ' : '' }}flex items-center justify-center gap-3 my-1 transition-transform"
             style="transform: translate({{ $ajustesAfiche['foto_offset_x'] }}px, {{ $ajustesAfiche['foto_offset_y'] }}px)">
            <svg id="prev-paloma-izq" class="{{ $esFondoPropio || ! $mostrarPalomasAfiche ? 'hidden ' : '' }}w-12 h-11 drop-shadow-sm shrink-0" viewBox="0 0 64 56" fill="none">
                <path d="M52 38 C40 36, 30 30, 22 22 C16 14, 18 6, 26 8 C30 9, 32 14, 34 18 C39 10, 48 6, 56 10 C50 18, 44 24, 40 28 C46 30, 52 33, 52 38 Z" fill="#FFFFFF" stroke="#94A3B8"/>
                <path d="M22 22 C14 24, 8 28, 4 34 C12 34, 19 32, 26 28 Z" fill="#F8FAFC" stroke="#94A3B8"/>
                <path d="M18 13 L13 15 L17 17" stroke="#D4AF37" stroke-width="1.2" stroke-linecap="round"/>
            </svg>

            <div id="prev-foto-marco" class="{{ $claseMarcoFotoAfiche }} overflow-hidden flex items-center justify-center shrink-0"
                 style="width: {{ $tamanoFotoAfiche }}px; height: {{ $altoFotoAfiche }}px; border-color: {{ $colorAcentoAfiche }}">
                <img id="prev-foto-img" src="{{ $fotoAfiche }}" alt="Retrato de {{ $nombreAfiche }}"
                     class="w-full h-full object-cover {{ $fotoAfiche ? '' : 'hidden' }}"
                     style="object-position: {{ $ajustesAfiche['foto_pos_x'] }}% {{ $ajustesAfiche['foto_pos_y'] }}%; transform: scale({{ $ajustesAfiche['foto_zoom'] }})">
                <i id="prev-foto-placeholder" class="{{ $fotoAfiche ? 'hidden ' : '' }}fa-solid fa-user text-4xl text-slate-300"></i>
            </div>

            <svg id="prev-paloma-der" class="{{ $esFondoPropio || ! $mostrarPalomasAfiche ? 'hidden ' : '' }}w-12 h-11 drop-shadow-sm shrink-0 scale-x-[-1]" viewBox="0 0 64 56" fill="none">
                <path d="M52 38 C40 36, 30 30, 22 22 C16 14, 18 6, 26 8 C30 9, 32 14, 34 18 C39 10, 48 6, 56 10 C50 18, 44 24, 40 28 C46 30, 52 33, 52 38 Z" fill="#FFFFFF" stroke="#94A3B8"/>
                <path d="M22 22 C14 24, 8 28, 4 34 C12 34, 19 32, 26 28 Z" fill="#F8FAFC" stroke="#94A3B8"/>
                <path d="M18 13 L13 15 L17 17" stroke="#D4AF37" stroke-width="1.2" stroke-linecap="round"/>
            </svg>
        </div>

        <div id="prev-fechas-wrap" class="flex items-center justify-center gap-2.5 font-ceremonial font-bold tracking-wider uppercase cursor-move"
             style="font-size: {{ $ajustesAfiche['fechas_size'] }}px; transform: translateY({{ $ajustesAfiche['fechas_y'] }}px); {{ $esFondoPropio ? 'text-shadow: 0 0 8px rgba(255,255,255,0.95);' : '' }}">
            <span id="prev-nac">{{ $nacimientoAfiche }}</span>
            <svg id="prev-cruz-fechas" class="{{ $esFondoPropio || ! $mostrarCruzAfiche ? 'hidden ' : '' }}w-4 h-5 text-[#c5a059] shrink-0" viewBox="0 0 24 30" fill="currentColor">
                <path d="M10 2 H14 V10 H21 V14 H14 V28 H10 V14 H3 V10 H10 Z"/>
            </svg>
            <span id="prev-fall">{{ $fallecimientoAfiche }}</span>
        </div>

        <h2 id="prev-nombre" class="font-caligrafia text-3xl sm:text-4xl leading-tight px-2 pt-1 cursor-move"
            style="font-size: {{ $ajustesAfiche['nombre_size'] }}px; transform: translateY({{ $ajustesAfiche['nombre_y'] }}px); {{ $esFondoPropio ? 'text-shadow: 0 0 8px rgba(255,255,255,0.95), 0 0 14px rgba(255,255,255,0.85);' : '' }}">
            {{ $nombreAfiche }}
        </h2>

        <p id="prev-mensaje" class="{{ $modoPublico && $esquelaDedicatoria ? '' : 'hidden ' }}font-ceremonial italic text-xs sm:text-sm leading-snug px-4 opacity-90">
            @if($modoPublico && $esquelaDedicatoria)«{{ $esquelaDedicatoria }}»@endif
        </p>
    </div>

    <div id="prev-caja-dorada" class="{{ $claseCajaAfiche }} cursor-move"
         style="transform: translateY({{ $ajustesAfiche['caja_y'] }}px); border-color: {{ $colorAcentoAfiche }}">
        <p id="prev-texto-velorio" class="font-ceremonial text-[11px] sm:text-xs font-bold uppercase tracking-wide leading-snug"
           style="font-size: {{ $ajustesAfiche['caja_size'] }}px">
            SU VELORIO SE ESTÁ REALIZANDO EN {{ $lugarAfiche }}.
        </p>
        <p id="prev-texto-funeral" class="font-ceremonial text-[11px] sm:text-xs font-bold uppercase tracking-wide leading-snug"
           style="font-size: {{ $ajustesAfiche['caja_size'] }}px">
            SU FUNERAL SE LLEVARÁ A CABO EL DÍA {{ $funeralAfiche }} EN EL {{ $cementerioAfiche }}.
        </p>
    </div>
</div>
