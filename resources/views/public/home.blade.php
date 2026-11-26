<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funeraria Cristo Rey - Acompañamiento, Serenidad y Dignidad</title>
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
    <!-- Google Fonts: Playfair Display + Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F4F7FA;
            color: #162E4D;
        }
        .font-serif-title {
            font-family: 'Playfair Display', serif;
        }
        .hero-bg {
            background: linear-gradient(180deg, rgba(22, 46, 77, 0.84) 0%, rgba(22, 46, 77, 0.72) 50%, rgba(22, 46, 77, 0.90) 100%),
                        url('{{ asset('images/portada-cristo-rey.png') }}');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <!-- BARRA DE EMERGENCIA SUPERIOR (AZUL MARINO #162E4D Y GRIS NUBE #DCE3EA) -->
    <div class="bg-[#162E4D] text-[#DCE3EA] text-xs px-6 py-2.5 border-b border-[#8FA3B8]/30 flex flex-wrap items-center justify-between gap-2 shadow-sm">
        <div class="flex items-center space-x-4">
            <span class="flex items-center text-[#DCE3EA] font-bold">
                <i class="fa-solid fa-phone-volume mr-1.5 text-white animate-pulse"></i> Atención de Emergencia 24 Horas:
            </span>
            <a href="tel:+56991234567" class="text-white hover:text-[#DCE3EA] font-mono font-bold transition">+56 9 9123 4567</a>
            <span class="text-[#8FA3B8] hidden sm:inline">| Calle Blanco Encalada #840, Temuco (Frente al Hospital Regional)</span>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('login') }}" class="bg-[#DCE3EA] hover:bg-white text-[#162E4D] font-black px-3.5 py-1 rounded-lg text-[11px] transition flex items-center gap-1.5 shadow-sm">
                <i class="fa-solid fa-lock"></i>
                <span>Portal Interno</span>
            </a>
        </div>
    </div>

    <!-- ENCABEZADO DE NAVEGACIÓN -->
    <header class="bg-white/95 backdrop-blur-md border-b border-[#DCE3EA] sticky top-0 z-40 shadow-xs">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center space-x-3">
                <div class="w-11 h-11 rounded-2xl bg-[#162E4D] text-[#DCE3EA] border border-[#8FA3B8]/40 flex items-center justify-center text-xl shadow-sm">
                    <i class="fa-solid fa-cross"></i>
                </div>
                <div>
                    <h1 class="font-serif-title text-xl font-bold text-[#162E4D] leading-tight">
                        Funeraria Cristo Rey
                    </h1>
                    <p class="text-[10px] text-[#8FA3B8] tracking-wider font-extrabold uppercase">
                        Temuco · Fundada en 1998
                    </p>
                </div>
            </a>

            <nav class="hidden md:flex items-center space-x-6 text-xs font-bold text-slate-700">
                <a href="#servicios" class="hover:text-[#162E4D] transition">Nuestros Servicios</a>
                <a href="{{ route('catalogo') }}" class="hover:text-[#162E4D] transition">Catálogo de Urnas</a>
                <a href="#convenios" class="hover:text-[#162E4D] transition">Convenios IPS / AFP</a>
                <a href="#contacto" class="hover:text-[#162E4D] transition">Ubicación Calle Blanco</a>
            </nav>

            <div class="flex items-center gap-3">
                <a href="https://wa.me/56991234567?text=Hola%20Don%20Renato,%20necesito%20asistencia%20funeraria%20urgente%20en%20Temuco" target="_blank" class="bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs px-4 py-2.5 rounded-xl shadow-sm transition flex items-center gap-2">
                    <i class="fa-brands fa-whatsapp text-sm"></i>
                    <span class="hidden sm:inline">WhatsApp Don Renato</span>
                </a>
            </div>
        </div>
    </header>

    <!-- PORTADA SOLEMNE HERO CON FONDO portada-cristo-rey.png Y DEGRADADO SUAVE -->
    <section class="hero-bg text-white py-20 md:py-28 px-6 text-center relative overflow-hidden flex flex-col items-center justify-center">
        <!-- Badge Lirios de Esperanza -->
        <div class="inline-flex items-center gap-2 bg-white/15 border border-[#8FA3B8]/40 text-[#DCE3EA] text-xs font-bold px-4 py-1.5 rounded-full mb-6 backdrop-blur-md">
            <i class="fa-solid fa-leaf text-[#DCE3EA] text-xs"></i>
            <span>Siempre contigo · Vocación de Servicio Humano</span>
            <i class="fa-solid fa-leaf text-[#DCE3EA] text-xs"></i>
        </div>

        <h2 class="font-serif-title text-3xl sm:text-5xl lg:text-6xl font-bold max-w-4xl mx-auto leading-tight text-white drop-shadow-md">
            “Acompañamiento, Serenidad y Dignidad en los Momentos Más Difíciles”
        </h2>

        <p class="text-sm sm:text-base text-[#DCE3EA] max-w-2xl mx-auto mt-5 font-normal leading-relaxed drop-shadow-sm">
            Desde 1998 en calle Blanco de Temuco, Don Renato Osses y su equipo humano brindan contención integral, asesoría previsional y un homenaje solemne a la memoria de sus seres queridos.
        </p>

        <div class="flex flex-wrap items-center justify-center gap-4 mt-8">
            <a href="tel:+56991234567" class="bg-[#162E4D] hover:bg-[#1E3E66] text-white border border-[#8FA3B8]/40 font-black text-xs sm:text-sm px-6 py-3.5 rounded-xl shadow-xl transition flex items-center gap-2">
                <i class="fa-solid fa-phone text-[#DCE3EA]"></i>
                <span>Llamar Ahora 24/7 (+56 9 9123 4567)</span>
            </a>
            <a href="{{ route('catalogo') }}" class="bg-white/15 hover:bg-white/25 text-[#DCE3EA] border border-[#DCE3EA]/40 font-bold text-xs sm:text-sm px-6 py-3.5 rounded-xl backdrop-blur-md transition flex items-center gap-2">
                <i class="fa-solid fa-box-open text-white"></i>
                <span>Ver Modelos de Ataúdes</span>
            </a>
        </div>
    </section>

    <!-- LAS 4 TARJETAS FLOTANTES DE CONFIANZA -->
    <section class="max-w-6xl mx-auto px-6 -mt-10 relative z-20 w-full">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl p-5 border border-[#DCE3EA] shadow-md text-center hover:shadow-lg transition">
                <span class="text-2xl md:text-3xl font-black text-[#162E4D] block font-serif-title">+500</span>
                <span class="text-xs font-bold text-[#8FA3B8] uppercase tracking-wide mt-1 block">Familias Atendidas</span>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-[#DCE3EA] shadow-md text-center hover:shadow-lg transition">
                <span class="text-2xl md:text-3xl font-black text-[#162E4D] block font-serif-title">+25 Años</span>
                <span class="text-xs font-bold text-[#8FA3B8] uppercase tracking-wide mt-1 block">De Servicio</span>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-[#DCE3EA] shadow-md text-center hover:shadow-lg transition">
                <span class="text-2xl md:text-3xl font-black text-emerald-700 block font-serif-title">100%</span>
                <span class="text-xs font-bold text-[#8FA3B8] uppercase tracking-wide mt-1 block">Compromiso</span>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-[#DCE3EA] shadow-md text-center hover:shadow-lg transition">
                <span class="text-2xl md:text-3xl font-black text-[#162E4D] block font-serif-title">24/7</span>
                <span class="text-xs font-bold text-[#8FA3B8] uppercase tracking-wide mt-1 block">Atención Telefónica</span>
            </div>
        </div>
    </section>

    <!-- CUADRÍCULA DE 4 SERVICIOS CON TARJETAS BLANCAS -->
    <section id="servicios" class="max-w-7xl mx-auto px-6 py-16 space-y-10 w-full">
        <div class="text-center max-w-2xl mx-auto">
            <span class="text-xs font-extrabold uppercase tracking-widest text-[#8FA3B8]">Cobertura Regional La Araucanía</span>
            <h3 class="font-serif-title text-3xl font-bold text-[#162E4D] mt-1">
                Servicios Funerarios Integrales y Cercanos
            </h3>
            <p class="text-xs text-slate-500 mt-2">
                Atención humana personalizada en Temuco, Padre Las Casas, Cunco, Galvarino, Nueva Imperial y zonas cordilleranas
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- SERVICIO 1: TRASLACIÓN Y VELATORIOS -->
            <div class="bg-white rounded-2xl p-6 border border-[#DCE3EA] shadow-xs hover:border-[#8FA3B8] transition flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="w-12 h-12 rounded-xl bg-[#162E4D] text-[#DCE3EA] flex items-center justify-center text-xl shadow-xs">
                        <i class="fa-solid fa-car-side"></i>
                    </div>
                    <h4 class="font-serif-title text-lg font-bold text-[#162E4D]">Traslación y Velatorios</h4>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Flota con carrozas ceremoniales Mercedes-Benz y Lincoln Imperial, más furgones adaptados con protección de polietileno para caminos rurales y lluvia.
                    </p>
                </div>
                <div class="pt-3 border-t border-slate-100 text-xs font-bold text-[#162E4D]">
                    Cobertura Regional →
                </div>
            </div>

            <!-- SERVICIO 2: SALAS DE VELATORIO PRIVADAS -->
            <div class="bg-white rounded-2xl p-6 border border-[#DCE3EA] shadow-xs hover:border-[#8FA3B8] transition flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="w-12 h-12 rounded-xl bg-[#162E4D] text-[#DCE3EA] flex items-center justify-center text-xl shadow-xs">
                        <i class="fa-solid fa-church"></i>
                    </div>
                    <h4 class="font-serif-title text-lg font-bold text-[#162E4D]">Salas de Velatorio Privadas</h4>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Capilla Mayor Sagrada Familia, Sala Los Olivos y La Paz en nuestra sede central de calle Blanco, con climatización, cafetería y ambiente solemne.
                    </p>
                </div>
                <div class="pt-3 border-t border-slate-100 text-xs font-bold text-[#162E4D]">
                    Capacidades 30 a 60 pers. →
                </div>
            </div>

            <!-- SERVICIO 3: FICHAS DE CEREMONIAS Y LIBRO DIGITAL -->
            <div class="bg-white rounded-2xl p-6 border border-[#DCE3EA] shadow-xs hover:border-[#8FA3B8] transition flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="w-12 h-12 rounded-xl bg-[#162E4D] text-[#DCE3EA] flex items-center justify-center text-xl shadow-xs">
                        <i class="fa-solid fa-qrcode"></i>
                    </div>
                    <h4 class="font-serif-title text-lg font-bold text-[#162E4D]">Libro de Condolencias Digital</h4>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Generación de Código QR dinámico para el atril del velatorio. Familiares y amigos que están lejos pueden enviar pésames y fotografías online.
                    </p>
                </div>
                <div class="pt-3 border-t border-slate-100 text-xs font-bold text-[#162E4D]">
                    Acceso Móvil QR →
                </div>
            </div>

            <!-- SERVICIO 4: CONVENIOS ESTATALES (IPS / AFP) -->
            <div class="bg-white rounded-2xl p-6 border border-[#DCE3EA] shadow-xs hover:border-[#8FA3B8] transition flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="w-12 h-12 rounded-xl bg-[#162E4D] text-[#DCE3EA] flex items-center justify-center text-xl shadow-xs">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>
                    <h4 class="font-serif-title text-lg font-bold text-[#162E4D]">Convenios IPS & AFP</h4>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Tramitación directa de la Asignación por Muerte IPS ($1.070.000) y Cuota Mortuoria AFP (15 UF), sin exigencia de pagos anticipados para aliviar a la familia.
                    </p>
                </div>
                <div class="pt-3 border-t border-slate-100 text-xs font-bold text-[#162E4D]">
                    Trámite 100% Incluido →
                </div>
            </div>
        </div>
    </section>

    <!-- SECCIÓN DE UBICACIÓN Y CONTACTO -->
    <section id="contacto" class="bg-white py-14 px-6 border-t border-[#DCE3EA]">
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <div class="space-y-4">
                <span class="text-xs font-bold uppercase tracking-widest text-[#8FA3B8]">Casa Matriz Temuco</span>
                <h3 class="font-serif-title text-3xl font-bold text-[#162E4D]">
                    Calle Blanco Encalada #840
                </h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Estamos ubicados en un punto estratégico frente al Hospital Regional de Temuco, con fácil acceso para trámites rápidos en Registro Civil, SML e IPS.
                </p>
                <div class="space-y-2 text-xs font-semibold text-slate-800">
                    <p><i class="fa-solid fa-location-dot text-[#162E4D] mr-2"></i>Calle Blanco Encalada #840, Temuco, La Araucanía</p>
                    <p><i class="fa-solid fa-phone text-[#162E4D] mr-2"></i>Teléfono Gerencia (Don Renato): +56 9 9123 4567</p>
                    <p><i class="fa-solid fa-envelope text-[#162E4D] mr-2"></i>contacto@gestion.funerariacristorey.cl</p>
                </div>
            </div>
            
            <div class="bg-white p-6 rounded-2xl border border-[#DCE3EA] shadow-md text-center space-y-4">
                <div class="w-16 h-16 mx-auto rounded-full bg-[#162E4D] text-[#DCE3EA] border border-[#8FA3B8]/50 flex items-center justify-center text-2xl shadow-sm">
                    <i class="fa-solid fa-cross"></i>
                </div>
                <h4 class="font-serif-title text-lg font-bold text-[#162E4D]">¿Necesita Orientación Inmediata?</h4>
                <p class="text-xs text-slate-600">
                    Don Renato Osses y Carolina Morales responderán su llamado a cualquier hora del día o de la noche.
                </p>
                <a href="tel:+56991234567" class="inline-flex items-center gap-2 bg-[#162E4D] hover:bg-[#1E3E66] text-white border border-[#8FA3B8]/40 font-bold text-xs px-6 py-3 rounded-xl transition shadow-sm">
                    <i class="fa-solid fa-phone text-[#DCE3EA]"></i>
                    <span>Contactar con Don Renato</span>
                </a>
            </div>
        </div>
    </section>

    <!-- BOTÓN FLOTANTE DE WHATSAPP CON DON RENATO -->
    <a href="https://wa.me/56991234567?text=Hola%20Don%20Renato,%20necesito%20asistencia%20funeraria%20urgente%20en%20Temuco" target="_blank" class="fixed bottom-6 right-6 bg-emerald-600 hover:bg-emerald-700 text-white p-4 rounded-full shadow-2xl z-50 flex items-center justify-center text-2xl transition hover:scale-110" title="Emergencias 24/7 WhatsApp con Don Renato">
        <i class="fa-brands fa-whatsapp"></i>
    </a>

    <!-- PIE DE PÁGINA PÚBLICO -->
    <footer class="bg-[#162E4D] text-[#DCE3EA] py-8 px-6 text-center text-xs border-t border-[#8FA3B8]/30 space-y-2">
        <p class="text-white font-bold">Funeraria Cristo Rey · Fundador y Gerente General: Don Renato Osses</p>
        <p class="text-[#DCE3EA]">Calle Blanco Encalada #840, Temuco, Región de La Araucanía · Fono 24 Horas: +56 9 9123 4567</p>
        <p class="text-[11px] text-[#8FA3B8] font-mono">Infraestructura AWS EC2 + RDS PostgreSQL · <a href="https://gestion.funerariacristorey.cl" class="text-white underline">https://gestion.funerariacristorey.cl</a></p>
    </footer>

</body>
</html>
