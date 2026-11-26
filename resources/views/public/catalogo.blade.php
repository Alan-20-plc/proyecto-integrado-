<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo Oficial de Urnas y Ataúdes - Funeraria Cristo Rey</title>
    <!-- Tailwind CSS v3 via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cristo: {
                            marino: '#162E4D',
                            marinoDark: '#0F2036',
                            nube: '#8FA3B8',
                            nubeLight: '#DCE3EA',
                            bgSoft: '#F4F7FA',
                        }
                    }
                }
            }
        }
    </script>
    <!-- FontAwesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F4F7FA; color: #162E4D; }
        .font-serif-title { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between">

    <!-- BARRA SUPERIOR INSTITUCIONAL (AZUL MARINO #162E4D) -->
    <header class="bg-[#162E4D] text-white border-b border-[#8FA3B8]/30 sticky top-0 z-40 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-3.5 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full border border-[#8FA3B8]/40 flex items-center justify-center bg-white/10 text-[#DCE3EA]">
                    <i class="fa-solid fa-cross"></i>
                </div>
                <div>
                    <h1 class="text-base font-bold font-serif-title text-white leading-tight">Funeraria Cristo Rey</h1>
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#DCE3EA]">Catálogo de Dignidad y Acompañamiento</span>
                </div>
            </a>

            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="px-3.5 py-2 text-xs font-bold text-[#DCE3EA] hover:text-white transition">
                    <i class="fa-solid fa-arrow-left mr-1.5"></i> Volver al Inicio
                </a>
                <a href="https://wa.me/56967294759?text={{ urlencode('Hola Funeraria Cristo Rey, quisiera consultar disponibilidad y cobertura IPS/AFP para ataúdes del catálogo.') }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-black flex items-center gap-2 shadow-xs transition">
                    <i class="fa-brands fa-whatsapp text-sm"></i>
                    <span>Consultar por WhatsApp</span>
                </a>
            </div>
        </div>
    </header>

    <!-- ENCABEZADO DE CATÁLOGO -->
    <section class="bg-[#0F2036] text-white py-12 px-6 text-center space-y-3 border-b border-[#8FA3B8]/30">
        <span class="text-xs font-extrabold uppercase tracking-widest text-[#DCE3EA]">
            Maderas Nobles Certificadas · Cumplimiento Sanitario Seremi
        </span>
        <h2 class="text-3xl sm:text-4xl font-serif-title font-bold text-white">
            Catálogo Oficial de Ataúdes y Urnas de Ceremonia
        </h2>
        <p class="text-xs sm:text-sm text-[#DCE3EA] max-w-2xl mx-auto leading-relaxed">
            Cada modelo cuenta con código oficial de fabricación y cobertura total o copago mínimo mediante las asignaciones de cuota mortuoria <strong>IPS ($1.070.000)</strong> y <strong>AFP (15 UF)</strong>.
        </p>
    </section>

    <!-- GRILLA DE URNAS CON TARJETAS BLANCAS -->
    <main class="max-w-7xl mx-auto px-6 py-12 flex-1 w-full space-y-8">

        <!-- BARRA DE ORDENAMIENTO -->
        <div class="bg-white rounded-2xl border border-[#DCE3EA] shadow-xs p-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-bold text-[#162E4D]">
                    <i class="fa-solid fa-sliders mr-2 text-[#8FA3B8]"></i>Ordenar por:
                </h3>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('catalogo') }}?orden=mas_vendidos"
                   class="px-4 py-2 rounded-xl text-xs font-bold border transition flex items-center gap-1.5 {{ ($orden ?? 'mas_vendidos') === 'mas_vendidos' ? 'bg-[#162E4D] text-white border-[#162E4D]' : 'bg-white text-[#162E4D] border-[#DCE3EA] hover:bg-[#F4F7FA]' }}">
                    <i class="fa-solid fa-trophy text-amber-400"></i> Más Vendidos
                </a>
                <a href="{{ route('catalogo') }}?orden=precio_asc"
                   class="px-4 py-2 rounded-xl text-xs font-bold border transition flex items-center gap-1.5 {{ ($orden ?? '') === 'precio_asc' ? 'bg-[#162E4D] text-white border-[#162E4D]' : 'bg-white text-[#162E4D] border-[#DCE3EA] hover:bg-[#F4F7FA]' }}">
                    <i class="fa-solid fa-arrow-up-wide-short"></i> Precio: Menor → Mayor
                </a>
                <a href="{{ route('catalogo') }}?orden=precio_desc"
                   class="px-4 py-2 rounded-xl text-xs font-bold border transition flex items-center gap-1.5 {{ ($orden ?? '') === 'precio_desc' ? 'bg-[#162E4D] text-white border-[#162E4D]' : 'bg-white text-[#162E4D] border-[#DCE3EA] hover:bg-[#F4F7FA]' }}">
                    <i class="fa-solid fa-arrow-down-wide-short"></i> Precio: Mayor → Menor
                </a>
            </div>
        </div>
        
        @php
            $detallesUrnas = [
                'URN-PAR-01' => [
                    'color_nombre' => 'Blanco Nácar Satinado con detalles dorados',
                    'color_hex'    => '#F8F9FA',
                    'material'     => 'Madera de Pino Párvulo seleccionado, tratado y secado en cámara',
                    'terminacion'  => 'Laca blanca satinada con sellado impermeable, forro interior en raso capitoné blanco y manillas angélicas.',
                ],
                'URN-ADU-02' => [
                    'color_nombre' => 'Roble Dorado Tradicional (Miel Cálido)',
                    'color_hex'    => '#C48B47',
                    'material'     => '100% Roble Macizo de tala sustentable, estructura reforzada',
                    'terminacion'  => 'Barniz poliuretano brillante de alta protección, vetas naturales a la vista, forro en seda marfil capitoné y esquineros labrados.',
                ],
                'URN-ADU-03' => [
                    'color_nombre' => 'Caoba Imperial Lustrada (Rojizo Profundo)',
                    'color_hex'    => '#6A2A1E',
                    'material'     => 'Madera noble de Caoba de exportación con molduras talladas a mano',
                    'terminacion'  => 'Lustre de piano con brillo profundo, interior acolchado en terciopelo fino color crema y crucifijo de bronce desmontable.',
                ],
                'URN-XL-04' => [
                    'color_nombre' => 'Nogal Oscuro Señorial (Castaño Sobrio)',
                    'color_hex'    => '#3E2723',
                    'material'     => 'Estructura reforzada en Pino Oregón y enchapado en Nogal de 25 mm',
                    'terminacion'  => 'Acabado mate satinado de alta durabilidad, fondo reforzado para fosa ancha (80 cm) y 6 manillas de acero templado.',
                ],
                'URN-ESP-05' => [
                    'color_nombre' => 'Cedro Natural Personalizado (Artesanía Regional)',
                    'color_hex'    => '#A0522D',
                    'material'     => 'Madera de Cedro nativo con tallado especial a solicitud familiar',
                    'terminacion'  => 'Cera natural de abejas y aceites orgánicos, con opción de grabado de Kultrún mapuche, insignia o alegoría religiosa.',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($urnas as $urna)
                @php
                    $d = $detallesUrnas[$urna->codigo] ?? [
                        'color_nombre' => 'Madera Tradicional Lustrada',
                        'color_hex'    => '#8B5A2B',
                        'material'     => $urna->material ?? 'Roble seleccionado',
                        'terminacion'  => 'Barniz protector y forro interior completo.',
                    ];
                    $esMasVendido = isset($maxVentas) && ($urna->ventas_count ?? 0) > 0 && ($urna->ventas_count ?? 0) === $maxVentas;
                @endphp

                <!-- TARJETA DE URNA (FONDO BLANCO PURO) -->
                @php
                    $galeriaUrls = $urna->galeria_urls;
                    $totalFotos = count($galeriaUrls);
                    $fotoPrincipal = $galeriaUrls[0] ?? null;
                @endphp
                <div class="bg-white rounded-2xl border border-[#DCE3EA] shadow-xs hover:border-[#8FA3B8] transition-all overflow-hidden flex flex-col justify-between group">
                    <div>
                        <!-- GALERÍA REAL DE LA URNA -->
                        <div class="relative h-56 bg-slate-100 overflow-hidden {{ $totalFotos > 0 ? 'cursor-pointer' : '' }}"
                             @if($totalFotos > 0)
                                onclick="abrirGaleriaCatalogo(@js($urna->nombre_modelo), @js($urna->codigo_unico ?? $urna->codigo), @js($galeriaUrls), @js($urna->medidas_completas), @js(number_format($urna->precio, 0, ',', '.')))"
                                title="Ver galería de fotos"
                             @endif>
                            @if($fotoPrincipal)
                                <img src="{{ $fotoPrincipal }}"
                                     alt="{{ $urna->nombre_modelo }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center text-slate-400 gap-2">
                                    <i class="fa-solid fa-image text-3xl"></i>
                                    <span class="text-xs font-semibold">Sin fotografías disponibles</span>
                                </div>
                            @endif

                            <!-- BADGE CATEGORÍA -->
                            <div class="absolute top-3 left-3 flex flex-col gap-1.5">
                                <span class="bg-[#162E4D] text-[#DCE3EA] border border-[#8FA3B8]/40 text-[10px] font-black uppercase px-2.5 py-1 rounded-lg shadow-sm">
                                    {{ $urna->categoria }}
                                </span>
                                @if($esMasVendido)
                                    <span class="bg-amber-400 text-amber-900 text-[10px] font-black uppercase px-2.5 py-1 rounded-lg shadow-sm flex items-center gap-1">
                                        ⭐ Más Vendido
                                    </span>
                                @endif
                            </div>

                            @if($totalFotos > 0)
                                <div class="absolute top-3 right-3">
                                    <span class="bg-white/90 text-[#162E4D] border border-[#DCE3EA] text-[10px] font-black px-2.5 py-1 rounded-lg shadow-sm flex items-center gap-1.5">
                                        <i class="fa-solid fa-images text-[#8FA3B8]"></i>
                                        {{ $totalFotos }} {{ $totalFotos === 1 ? 'foto' : 'fotos' }}
                                    </span>
                                </div>
                            @endif

                            <!-- CÓDIGO Y MEDIDAS SOBRE LA FOTO -->
                            <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-white">
                                <span class="text-xs font-mono font-extrabold bg-[#162E4D]/80 backdrop-blur-xs px-2.5 py-1 rounded-md border border-white/20 text-[#DCE3EA]">
                                    {{ $urna->codigo }}
                                </span>
                                <span class="text-[11px] font-bold bg-[#162E4D]/80 backdrop-blur-xs px-2.5 py-1 rounded-md border border-white/20 text-white">
                                    {{ $urna->largo_cm ?: 200 }} × {{ $urna->ancho_cm ?: 65 }} × {{ $urna->fondo_cm ?: 55 }} cm
                                </span>
                            </div>
                        </div>

                        <!-- DESCRIPCIÓN TÉCNICA DETALLADA -->
                        <div class="p-5 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-[11px] text-emerald-800 font-bold bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full">
                                    <i class="fa-solid fa-circle-check text-[9px] mr-1"></i> Cobertura IPS / AFP
                                </span>
                                <span class="text-[11px] text-slate-500 font-medium">Temuco Central</span>
                            </div>

                            <h3 class="text-lg font-serif-title font-bold text-[#162E4D] leading-snug">
                                {{ $urna->nombre_modelo }}
                            </h3>

                            <!-- PRECIO EN CLP -->
                            <div class="bg-[#162E4D]/5 rounded-xl px-4 py-2.5 border border-[#162E4D]/10 flex items-center justify-between">
                                <span class="text-[11px] font-bold text-[#162E4D] uppercase tracking-wide">Precio referencial</span>
                                <span class="text-xl font-black text-[#162E4D]">
                                    ${{ number_format($urna->precio, 0, ',', '.') }}
                                </span>
                            </div>

                            <!-- MADERA Y MEDIDAS -->
                            <div class="bg-[#F4F7FA] rounded-xl p-3 border border-[#DCE3EA] space-y-1.5 text-xs">
                                <div class="flex items-center gap-2">
                                    <span class="w-3.5 h-3.5 rounded-full border border-slate-400 shadow-xs flex-shrink-0" style="background-color: {{ $d['color_hex'] }};"></span>
                                    <p class="text-slate-800">
                                        <strong class="text-slate-900">Color:</strong> {{ $d['color_nombre'] }}
                                    </p>
                                </div>
                                <p class="text-slate-700">
                                    <strong class="text-slate-900">Madera:</strong> {{ $urna->material ?? $d['material'] }}
                                </p>
                                <p class="text-slate-700 font-mono">
                                    <strong class="text-slate-900">Medidas:</strong>
                                    {{ $urna->largo_cm ?: 200 }} × {{ $urna->ancho_cm ?: 65 }} × {{ $urna->fondo_cm ?: 55 }} cm
                                </p>
                                <p class="text-slate-600 text-[11px] leading-relaxed">
                                    <strong class="text-slate-800">Terminación:</strong> {{ $d['terminacion'] }}
                                </p>
                            </div>

                            @if($urna->descripcion_personalizada)
                                <p class="text-xs text-[#162E4D] bg-[#DCE3EA]/50 p-2.5 rounded-xl border border-[#8FA3B8]/30 font-medium">
                                    <i class="fa-solid fa-info-circle mr-1 text-[#162E4D]"></i> {{ $urna->descripcion_personalizada }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <!-- BOTÓN WHATSAPP DIRECTO CON DON RENATO -->
                    <div class="p-5 pt-0">
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-3">
                            <div>
                                <span class="text-[10px] text-slate-500 font-semibold block uppercase">Disponibilidad en Sala:</span>
                                <span class="text-xs font-bold text-emerald-800">Inmediata (Calle Blanco)</span>
                            </div>
                            <a href="https://wa.me/56991234567?text=Hola%20Don%20Renato,%20deseo%20consultar%20por%20la%20urna%20c%C3%B3digo%20{{ $urna->codigo }}%20({{ urlencode($urna->nombre_modelo) }})"
                               target="_blank"
                               class="px-4 py-2.5 rounded-xl bg-[#162E4D] hover:bg-[#1E3E66] text-[#DCE3EA] text-xs font-bold flex items-center gap-2 transition shadow-xs">
                                <i class="fa-brands fa-whatsapp text-emerald-400 text-sm"></i>
                                <span>Consultar con Don Renato</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </main>

    <!-- FOOTER PÚBLICO -->
    <footer class="bg-[#162E4D] text-[#DCE3EA] py-8 px-6 text-center text-xs border-t border-[#8FA3B8]/30 space-y-2">
        <p class="text-white font-bold font-serif-title text-sm">Funeraria Cristo Rey · Fundador y Gerente General: Don Renato Osses</p>
        <p class="text-[#DCE3EA]">Calle Blanco Encalada #840 (Frente al Hospital Regional), Temuco, Región de La Araucanía</p>
        <p class="text-white font-semibold">Atención Telefónica de Urgencias 24 Horas: +56 9 9123 4567</p>
        <p class="text-[11px] text-[#8FA3B8] font-mono pt-1">Infraestructura Cloud AWS EC2 + RDS PostgreSQL · <a href="https://gestion.funerariacristorey.cl" class="text-white hover:underline">https://gestion.funerariacristorey.cl</a></p>
    </footer>

    <!-- MODAL GALERÍA DE FOTOS (CATÁLOGO PÚBLICO) -->
    <div id="modal-galeria-catalogo" style="display:none;" class="fixed inset-0 z-50 bg-slate-950/85 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-3xl w-full shadow-2xl border border-slate-200 overflow-hidden flex flex-col max-h-[92vh]">
            <div class="p-5 bg-gradient-to-r from-[#162E4D] to-[#0F2036] text-white flex items-center justify-between border-b border-white/10">
                <div>
                    <span id="cat-gal-codigo" class="bg-white/20 text-[#DCE3EA] px-2 py-0.5 rounded font-mono text-xs font-bold">URN-0000</span>
                    <h3 id="cat-gal-nombre" class="text-lg font-bold font-serif-title mt-1">Modelo Urna</h3>
                    <p id="cat-gal-meta" class="text-[11px] text-[#DCE3EA] mt-0.5"></p>
                </div>
                <button type="button" onclick="cerrarGaleriaCatalogo()" class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-lg" title="Cerrar">&times;</button>
            </div>

            <div class="px-5 py-2.5 bg-slate-100 border-b border-slate-200 flex items-center justify-between gap-2">
                <span class="text-xs font-bold text-slate-600 uppercase tracking-wider">Galería de Fotos</span>
                <span id="cat-gal-contador" class="text-[11px] font-mono text-slate-500 bg-slate-200 px-2 py-0.5 rounded">1 / 1</span>
            </div>

            <div class="relative bg-slate-950 flex items-center justify-center p-4 min-h-[320px] max-h-[440px] overflow-hidden select-none flex-shrink-0">
                <img id="cat-gal-img" src="" alt="Fotografía de urna" class="max-h-[400px] max-w-full object-contain rounded-xl shadow-2xl transition-all duration-300">
                <button type="button" onclick="navGaleriaCatalogo(-1)" id="cat-gal-prev" class="absolute left-4 w-10 h-10 rounded-full bg-slate-900/80 hover:bg-slate-800 text-white flex items-center justify-center transition text-sm shadow-lg border border-white/20" title="Foto anterior">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <button type="button" onclick="navGaleriaCatalogo(1)" id="cat-gal-next" class="absolute right-4 w-10 h-10 rounded-full bg-slate-900/80 hover:bg-slate-800 text-white flex items-center justify-center transition text-sm shadow-lg border border-white/20" title="Foto siguiente">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>

            <div id="cat-gal-thumbs" class="flex gap-2 px-5 py-3 bg-slate-50 border-t border-slate-200 overflow-x-auto" style="scrollbar-width: thin;"></div>

            <div class="p-4 bg-white border-t border-slate-200 flex justify-end">
                <button type="button" onclick="cerrarGaleriaCatalogo()" class="bg-[#162E4D] hover:bg-[#0F2036] text-white font-bold px-4 py-2 rounded-xl text-xs transition">Cerrar galería</button>
            </div>
        </div>
    </div>

    <script>
        let catGaleria = [];
        let catIdx = 0;

        function abrirGaleriaCatalogo(nombre, codigo, urls, medidas, precio) {
            catGaleria = Array.isArray(urls) ? urls.filter(Boolean) : [];
            catIdx = 0;
            document.getElementById('cat-gal-nombre').textContent = nombre || 'Modelo de Urna';
            document.getElementById('cat-gal-codigo').textContent = codigo || '';
            document.getElementById('cat-gal-meta').textContent = (medidas || '') + (precio ? ' · $' + precio : '');
            renderGaleriaCatalogo();
            document.getElementById('modal-galeria-catalogo').style.display = 'flex';
        }

        function renderGaleriaCatalogo() {
            const total = catGaleria.length;
            const img = document.getElementById('cat-gal-img');
            const ctr = document.getElementById('cat-gal-contador');
            const prev = document.getElementById('cat-gal-prev');
            const next = document.getElementById('cat-gal-next');
            const thumbs = document.getElementById('cat-gal-thumbs');

            if (total === 0) {
                if (img) { img.removeAttribute('src'); img.alt = 'Sin fotografías disponibles'; }
                if (ctr) ctr.textContent = '0 / 0';
                if (prev) prev.style.display = 'none';
                if (next) next.style.display = 'none';
                if (thumbs) thumbs.innerHTML = '';
                return;
            }

            if (img) img.src = catGaleria[catIdx];
            if (ctr) ctr.textContent = (catIdx + 1) + ' / ' + total;
            if (prev) prev.style.display = total > 1 ? 'flex' : 'none';
            if (next) next.style.display = total > 1 ? 'flex' : 'none';

            if (thumbs) {
                thumbs.innerHTML = '';
                if (total > 1) {
                    catGaleria.forEach(function(url, i) {
                        const b = document.createElement('button');
                        b.type = 'button';
                        b.className = 'shrink-0 w-14 h-14 rounded-xl overflow-hidden border-2 transition ' + (i === catIdx ? 'border-[#162E4D] shadow-md' : 'border-slate-200 hover:border-slate-400');
                        b.onclick = function() { catIdx = i; renderGaleriaCatalogo(); };
                        const im = document.createElement('img');
                        im.src = url;
                        im.className = 'w-full h-full object-cover';
                        b.appendChild(im);
                        thumbs.appendChild(b);
                    });
                }
            }
        }

        function navGaleriaCatalogo(dir) {
            if (catGaleria.length === 0) return;
            catIdx = (catIdx + dir + catGaleria.length) % catGaleria.length;
            renderGaleriaCatalogo();
        }

        function cerrarGaleriaCatalogo() {
            document.getElementById('modal-galeria-catalogo').style.display = 'none';
        }

        document.addEventListener('keydown', function(e) {
            const modal = document.getElementById('modal-galeria-catalogo');
            if (!modal || modal.style.display !== 'flex') return;
            if (e.key === 'Escape') cerrarGaleriaCatalogo();
            if (e.key === 'ArrowRight') navGaleriaCatalogo(1);
            if (e.key === 'ArrowLeft') navGaleriaCatalogo(-1);
        });
    </script>

</body>
</html>
