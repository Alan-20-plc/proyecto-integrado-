@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- CABECERA (TARJETA BLANCO PURO) -->
    <div class="bg-white rounded-2xl p-6 border border-[#DCE3EA] shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div class="flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-[#162E4D] text-[#DCE3EA] flex items-center justify-center text-xl shadow-sm border border-[#8FA3B8]/40">
                <i class="fa-solid fa-file-signature"></i>
            </div>
            <div>
                <h1 class="font-serif-title text-2xl font-bold text-[#162E4D]">
                    Apertura de Expediente Funerario (Por RUT)
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Integración con datos del Registro Civil de Chile, Seremi de Salud y asignación logística sin solapamientos
                </p>
            </div>
        </div>
        <a href="{{ route('expedientes.index') }}" class="bg-[#F4F7FA] hover:bg-[#DCE3EA] text-[#162E4D] text-xs font-bold px-4 py-2.5 rounded-xl border border-[#DCE3EA] transition flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Volver al Listado</span>
        </a>
    </div>

    <!-- ERRORES DE VALIDACIÓN -->
    @if($errors->any())
        <div class="bg-rose-50 border border-rose-300 rounded-2xl p-4 text-xs text-rose-900 shadow-xs">
            <h4 class="font-bold flex items-center gap-2 mb-1.5">
                <i class="fa-solid fa-triangle-exclamation"></i> No se pudo crear el expediente. Revise lo siguiente:
            </h4>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- AVISO PREVISIONAL HORARIO CALL CENTER AFP -->
    <div class="bg-[#F4F7FA] border border-[#DCE3EA] rounded-2xl p-4 flex items-center gap-3.5 text-xs text-[#162E4D] shadow-xs">
        <div class="w-10 h-10 rounded-xl bg-[#162E4D] text-[#DCE3EA] flex items-center justify-center flex-shrink-0 font-bold">
            <i class="fa-solid fa-clock text-lg"></i>
        </div>
        <div>
            <h4 class="font-bold text-[#162E4D]">Aviso Operativo AFP (Regla Don Renato):</h4>
            <p class="text-slate-600 mt-0.5">
                Los call centers de las AFP cierran a las 17:00 hrs y fines de semana. Si el deceso ocurrió en horario no hábil, el sistema registrará la cuota mortuoria tentativa de 15 UF y generará la alerta para validación formal el día hábil siguiente a las 08:30 hrs.
            </p>
        </div>
    </div>

    <form action="{{ route('expedientes.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- PASO 1: CONTRATANTE Y SEGUNDO CONTACTO DE EMERGENCIA -->
        <div class="bg-white rounded-2xl p-6 border border-[#DCE3EA] shadow-xs space-y-4">
            <div class="flex items-center space-x-3 pb-3 border-b border-[#DCE3EA]">
                <div class="w-8 h-8 rounded-lg bg-[#162E4D] text-[#DCE3EA] flex items-center justify-center text-xs font-extrabold">1</div>
                <div>
                    <h3 class="font-serif-title text-base font-bold text-[#162E4D]">Familiar Contratante & Segundo Contacto de Emergencia</h3>
                    <p class="text-[11px] text-slate-500">Datos del titular legal y un segundo contacto en caso de contingencia o fallecimiento del titular</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-1">RUT Contratante Titular *</label>
                    <div class="flex gap-2">
                        <input type="text" name="cliente_rut" id="cliente_rut" value="{{ old('cliente_rut') }}" required placeholder="Ej: 14.892.451-3" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs font-mono focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] focus:outline-none">
                        <button type="button" onclick="consultarRutCliente()" class="bg-[#162E4D] hover:bg-[#1E3E66] text-[#DCE3EA] px-3.5 py-2 rounded-xl text-xs font-bold transition" title="Consultar base de datos CRM">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>
                    <div id="rut-feedback" class="text-[10.5px] text-slate-500 mt-1">Ingrese RUT y presione buscar para autocompletar.</div>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-1">Nombre Completo del Contratante *</label>
                    <input type="text" name="cliente_nombre" id="cliente_nombre" value="{{ old('cliente_nombre') }}" required placeholder="Ej: María Osses Troncoso" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-1">Teléfono Celular *</label>
                    <input type="text" name="cliente_telefono" id="cliente_telefono" value="{{ old('cliente_telefono') }}" required placeholder="Ej: +56 9 8765 4321" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-1">Parentesco con el Difunto *</label>
                    <select name="cliente_parentesco" id="cliente_parentesco" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] focus:outline-none bg-white">
                        <option value="Hijo/a">Hijo/a</option>
                        <option value="Cónyuge">Cónyuge / Pareja</option>
                        <option value="Hermano/a">Hermano/a</option>
                        <option value="Padre/Madre">Padre/Madre</option>
                        <option value="Sobrino/a">Sobrino/a</option>
                        <option value="Familiar">Familiar Cercano o Apoderado</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-1">Dirección de Residencia</label>
                    <input type="text" name="cliente_direccion" id="cliente_direccion" value="{{ old('cliente_direccion') }}" placeholder="Ej: Calle Las Araucarias 1284, Temuco" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] focus:outline-none">
                </div>
            </div>

            <!-- SEGUNDO CONTACTO DE EMERGENCIA (REQUERIMIENTO INFORME / PROFESOR) -->
            <div class="mt-4 pt-3 border-t border-slate-100 bg-[#F4F7FA] p-3.5 rounded-xl border border-[#DCE3EA]">
                <div class="flex items-center gap-2 mb-2">
                    <i class="fa-solid fa-user-plus text-[#162E4D] text-xs"></i>
                    <span class="text-xs font-extrabold text-[#162E4D] uppercase tracking-wide">
                        Segundo Contacto de Emergencia para el Contrato
                    </span>
                    <span class="text-[10px] text-slate-500 font-normal">(Requerido en caso de inubicabilidad o contingencia)</span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[10.5px] font-bold text-slate-700 mb-1">Nombre Completo 2° Contacto</label>
                        <input type="text" name="segundo_contacto_nombre" value="{{ old('segundo_contacto_nombre') }}" placeholder="Ej: Pedro Osses Troncoso" class="w-full px-3 py-1.5 rounded-lg border border-[#DCE3EA] text-xs bg-white">
                    </div>
                    <div>
                        <label class="block text-[10.5px] font-bold text-slate-700 mb-1">Teléfono Móvil 2° Contacto</label>
                        <input type="tel" name="segundo_contacto_telefono" value="{{ old('segundo_contacto_telefono') }}" placeholder="Ej: +56 9 7654 3210" class="w-full px-3 py-1.5 rounded-lg border border-[#DCE3EA] text-xs bg-white font-mono">
                    </div>
                    <div>
                        <label class="block text-[10.5px] font-bold text-slate-700 mb-1">Parentesco</label>
                        <input type="text" name="segundo_contacto_parentesco" value="{{ old('segundo_contacto_parentesco') }}" placeholder="Ej: Hermano / Sobrino / Vecino" class="w-full px-3 py-1.5 rounded-lg border border-[#DCE3EA] text-xs bg-white">
                    </div>
                </div>
            </div>
        </div>

        <!-- PASO 2: DATOS DEL FALLECIDO, REGISTRO CIVIL Y CEMENTERIO -->
        <div class="bg-white rounded-2xl p-6 border border-[#DCE3EA] shadow-xs space-y-4">
            <div class="flex items-center space-x-3 pb-3 border-b border-[#DCE3EA]">
                <div class="w-8 h-8 rounded-lg bg-[#162E4D] text-[#DCE3EA] flex items-center justify-center text-xs font-extrabold">2</div>
                <div>
                    <h3 class="font-serif-title text-base font-bold text-[#162E4D]">Datos del Fallecido, Inscripción Registro Civil y Cementerio</h3>
                    <p class="text-[11px] text-slate-500">Campos oficiales exigidos por el Registro Civil de Chile y Policía Sanitaria Mortuoria (D.S. 357)</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-1">RUT del Fallecido *</label>
                    <input type="text" name="difunto_rut" value="{{ old('difunto_rut') }}" required placeholder="Ej: 6.432.198-6" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs font-mono focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] focus:outline-none">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-1">Nombre Completo del Fallecido *</label>
                    <input type="text" name="difunto_nombre" value="{{ old('difunto_nombre') }}" required placeholder="Ej: Don José María Osses Soto" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-1">Fecha de Fallecimiento *</label>
                    <input type="date" name="fecha_fallecimiento" value="{{ old('fecha_fallecimiento', date('Y-m-d')) }}" required class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] focus:outline-none">
                </div>

                <!-- DATOS REGISTRO CIVIL DE CHILE -->
                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-1">
                        <i class="fa-solid fa-stamp text-[#8FA3B8] mr-1"></i> N° Inscripción Reg. Civil
                    </label>
                    <input type="text" name="nro_inscripcion_registro_civil" value="{{ old('nro_inscripcion_registro_civil') }}" placeholder="Ej: 1482-E" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs font-mono focus:border-[#162E4D] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-1">
                        <i class="fa-solid fa-building-columns text-[#8FA3B8] mr-1"></i> Circunscripción Reg. Civil
                    </label>
                    <input type="text" name="circunscripcion_registro_civil" value="{{ old('circunscripcion_registro_civil', 'Temuco') }}" placeholder="Ej: Temuco Centro / Padre Las Casas" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-1">Escolaridad (Registro Civil) *</label>
                    <select name="escolaridad" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] focus:outline-none bg-white">
                        <option value="Básica Incompleta">Básica Incompleta</option>
                        <option value="Básica Completa">Básica Completa</option>
                        <option value="Media Incompleta">Media Incompleta</option>
                        <option value="Media Completa" selected>Media Completa</option>
                        <option value="Técnico Profesional">Técnico Profesional</option>
                        <option value="Universitaria">Universitaria / Superior</option>
                        <option value="Sin Instrucción">Sin Instrucción Formal</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-1">Último Oficio / Profesión *</label>
                    <input type="text" name="ultimo_oficio" value="{{ old('ultimo_oficio', 'Jubilado') }}" required placeholder="Ej: Agricultor, Profesor, Comerciante" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-1">Credo Religioso *</label>
                    <select name="credo" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] focus:outline-none bg-white">
                        <option value="Católico">Católico</option>
                        <option value="Evangélico" selected>Evangélico</option>
                        <option value="Mapuche / Ceremonial">Cosmovisión Mapuche</option>
                        <option value="Testigo de Jehová">Testigo de Jehová</option>
                        <option value="Laico / Sin credo">Laico / Sin credo</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-1">Lugar del Deceso *</label>
                    <select name="lugar_fallecimiento_tipo" id="lugar_fallecimiento_tipo" onchange="toggleFiscaliaSML()" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] focus:outline-none bg-white">
                        <option value="Hospital">Hospital Regional de Temuco</option>
                        <option value="Domicilio">Domicilio Particular</option>
                        <option value="Clínica">Clínica Privada</option>
                        <option value="SML">Servicio Médico Legal (SML Temuco)</option>
                    </select>
                </div>

                <!-- CAMPO CONDICIONAL: OFICIO DE FISCALÍA -->
                <div id="caja_oficio_fiscalia" class="hidden">
                    <label class="block text-[11px] font-extrabold uppercase text-rose-700 mb-1">
                        <i class="fa-solid fa-scale-balanced mr-1"></i> N° Oficio Fiscalía (SML) *
                    </label>
                    <input type="text" name="oficio_fiscalia" id="oficio_fiscalia" placeholder="Ej: FISC-TMX-2026" class="w-full px-3 py-2 rounded-xl border-2 border-rose-300 text-xs font-mono focus:border-rose-500 focus:outline-none bg-rose-50/50">
                </div>

                <!-- BLOQUE LOGÍSTICA DE CEMENTERIO (MUNICIPAL VS PRIVADO) -->
                <div class="md:col-span-3 bg-[#F4F7FA] p-4 rounded-2xl border border-[#DCE3EA] space-y-3">
                    <div class="flex items-center justify-between pb-2 border-b border-[#DCE3EA]">
                        <span class="text-[11px] font-extrabold uppercase text-[#162E4D]">
                            <i class="fa-solid fa-monument mr-1 text-[#8FA3B8]"></i> Destino de Sepultación (Municipal vs. Privado / Parque)
                        </span>
                        <span class="text-[10px] text-slate-500">Gestión de trámites, derechos municipales o aranceles de parque (Suplidos)</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-[#162E4D] mb-1">Tipo de Cementerio *</label>
                            <select name="tipo_cementerio" id="tipo_cementerio" onchange="toggleTipoCementerio(this.value)" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs font-bold bg-white text-[#162E4D]">
                                <option value="Municipal" {{ old('tipo_cementerio') == 'Municipal' ? 'selected' : '' }}>🏛️ Cementerio Municipal</option>
                                <option value="Privado - Parque" {{ old('tipo_cementerio', 'Privado - Parque') == 'Privado - Parque' ? 'selected' : '' }}>🌳 Privado / Parque del Recuerdo</option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-bold uppercase text-[#162E4D] mb-1">Nombre Cementerio de Destino *</label>
                            <input type="text" name="cementerio_destino" id="cementerio_destino" oninput="toggleSeremiDestino()" value="{{ old('cementerio_destino', 'Parque del Recuerdo Temuco') }}" required placeholder="Ej: Cementerio General / Parque del Recuerdo" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs bg-white focus:border-[#162E4D] focus:outline-none">
                        </div>
                    </div>

                    <!-- CAMPOS CONDICIONALES MUNICIPALES -->
                    <div id="caja_municipal" class="hidden grid grid-cols-1 md:grid-cols-2 gap-3 pt-2 border-t border-slate-200">
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-[#162E4D] mb-1">Tipo de Sepultura Municipal</label>
                            <select name="tipo_sepultura" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs bg-white">
                                <option value="Nicho Temporal (5 Años)">Nicho Temporal (5 Años)</option>
                                <option value="Nicho Temporal (10 Años)">Nicho Temporal (10 Años)</option>
                                <option value="Nicho Perpetuo">Nicho Perpetuo</option>
                                <option value="Tierra / Fosa Común">Tierra / Fosa Común</option>
                                <option value="Mausoleo Familiar Antiguo">Mausoleo Familiar Antiguo</option>
                                <option value="Reducción de Restos">Reducción de Restos</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-[#162E4D] mb-1">N° Orden Ingreso Municipal / Tesorería</label>
                            <input type="text" name="numero_orden_municipal" value="{{ old('numero_orden_municipal') }}" placeholder="Ej: ORD-2026-9812" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs font-mono bg-white">
                        </div>
                    </div>

                    <!-- CAMPOS CONDICIONALES PRIVADO / PARQUE -->
                    <div id="caja_parque" class="grid grid-cols-1 md:grid-cols-3 gap-3 pt-2 border-t border-slate-200">
                        <div class="flex items-center gap-2 pt-5">
                            <input type="checkbox" name="tiene_sepultura_propia" id="create_sepultura_propia" value="1" {{ old('tiene_sepultura_propia') ? 'checked' : '' }} class="rounded text-[#162E4D]">
                            <label for="create_sepultura_propia" class="text-xs font-bold text-[#162E4D] cursor-pointer">
                                ¿Cuenta con sepultura propia?
                            </label>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-[#162E4D] mb-1">Sector / Manzana / Sepultura</label>
                            <input type="text" name="sector_sepultura" value="{{ old('sector_sepultura', 'Los Robles - Manzana B, Sep. 14') }}" placeholder="Ej: Los Robles B-14" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs bg-white">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-[#162E4D] mb-1">Hora Límite Ingreso Parque</label>
                            <input type="text" name="hora_limite_parque" value="{{ old('hora_limite_parque', '16:30 hrs') }}" placeholder="Ej: 16:30 hrs" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs font-mono bg-white">
                        </div>
                    </div>

                    <!-- DERECHOS Y SUPLIDOS -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-2 border-t border-slate-200">
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-[#162E4D] mb-1">Derechos de Cementerio / Inhumación ($ CLP)</label>
                            <input type="number" name="monto_derechos_cementerio" value="{{ old('monto_derechos_cementerio', 180000) }}" min="0" step="any" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] font-mono font-bold text-xs bg-white">
                            <span class="text-[9.5px] text-slate-500">Suplido: gasto por cuenta del cliente (reembolso directo).</span>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-[#162E4D] mb-1">Estado de Pago del Arancel</label>
                            <select name="estado_pago_cementerio" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs bg-white font-bold">
                                <option value="Pagado por Funeraria (Suplido)">Pagado por Funeraria (Suplido Reembolsable)</option>
                                <option value="Pagado Directo por Familia">Pagado Directo por Familia</option>
                                <option value="Pendiente">Pendiente de Pago</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- CAMPO CONDICIONAL: FOLIO SEREMI -->
                <div id="caja_folio_seremi" class="hidden">
                    <label class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-1">
                        <i class="fa-solid fa-file-shield mr-1 text-[#8FA3B8]"></i> Folio Resol. Seremi 08/10
                    </label>
                    <input type="text" name="folio_seremi" id="folio_seremi" placeholder="Ej: RES-SEREMI-IX" class="w-full px-3 py-2 rounded-xl border border-[#8FA3B8] text-xs font-mono focus:border-[#162E4D] focus:outline-none bg-[#F4F7FA]">
                </div>

                <div class="md:col-span-3">
                    <label class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-1">Lugar o Parroquia de Velatorio *</label>
                    <input type="text" name="direccion_velatorio" value="{{ old('direccion_velatorio', 'Parroquia San Juan Bautista') }}" required placeholder="Ej: Parroquia San Juan" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] focus:outline-none">
                </div>

                <!-- SUBSECCIÓN: FOTOGRAFÍA DEL FALLECIDO Y SELECTOR DE BOCETOS DE ESQUELA (MEJORA 5) -->
                <div class="md:col-span-3 bg-gradient-to-br from-slate-50 to-[#F4F7FA] p-5 rounded-2xl border-2 border-[#DCE3EA] space-y-4">
                    <div class="flex items-center justify-between pb-2 border-b border-[#DCE3EA]">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-[#162E4D] text-amber-300 flex items-center justify-center text-sm font-bold">
                                <i class="fa-solid fa-scroll"></i>
                            </div>
                            <div>
                                <h4 class="font-serif-title text-sm font-bold text-[#162E4D]">Fotografía del Fallecido y Selector de Boceto de Esquela</h4>
                                <p class="text-[10.5px] text-slate-500">Se usará para la esquela conmemorativa del obituario y el libro de condolencias público.</p>
                            </div>
                        </div>
                        <span class="bg-amber-100 text-amber-900 border border-amber-300 px-2.5 py-0.5 rounded-full text-[10px] font-bold">
                            {{ count($plantillasEsquela) }} Bocetos Disponibles
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-center">
                        <!-- Subir Fotografía del Fallecido con Preview Ovalado/Circular -->
                        <div class="md:col-span-4 flex flex-col items-center p-4 bg-white rounded-2xl border border-slate-200 text-center space-y-2">
                            <span class="text-[11px] font-extrabold uppercase text-[#162E4D]">Retrato Oficial del Difunto</span>
                            
                            <div class="relative w-28 h-28 rounded-full overflow-hidden border-4 border-slate-300 shadow-md bg-slate-100 flex items-center justify-center">
                                <img id="preview-foto-difunto" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200' width='200' height='200'%3E%3Crect width='200' height='200' fill='%23162E4D'/%3E%3Ccircle cx='100' cy='75' r='38' fill='%238FA3B8'/%3E%3Cpath d='M35 180 C35 130 65 125 100 125 C135 125 165 130 165 180 Z' fill='%238FA3B8'/%3E%3Cpath d='M97 18 h6 v16 h14 v6 h-14 v20 h-6 v-20 h-14 v-6 h14 Z' fill='%23F59E0B' opacity='0.7'/%3E%3C/svg%3E" alt="Retrato difunto" class="w-full h-full object-cover">
                            </div>

                            <label class="cursor-pointer bg-[#162E4D] hover:bg-[#1E3E66] text-white text-[11px] font-bold px-3 py-1.5 rounded-xl transition flex items-center gap-1.5 shadow-2xs mt-1">
                                <i class="fa-solid fa-camera"></i>
                                <span>Subir Foto del Fallecido</span>
                                <input type="file" name="foto_difunto" id="input_foto_difunto" accept="image/*" class="hidden" onchange="previsualizarFotoDifunto(this)">
                            </label>
                            <span class="text-[9.5px] text-slate-400">JPG, PNG o WebP (máx. 5 MB)</span>
                        </div>

                        <!-- Selector de plantillas visuales de esquela -->
                        <div class="md:col-span-8 space-y-2">
                            <label class="block text-[11px] font-extrabold uppercase text-[#162E4D]">
                                Seleccionar Boceto / Plantilla Visual de Esquela:
                            </label>
                            @include('expedientes.partials.plantillas-esquela', [
                                'plantillasEsquela' => $plantillasEsquela,
                                'plantillaActual' => 'clasico_palomas',
                            ])
                        </div>
                    </div>
                </div>
            </div>

            <!-- CHECKLIST DE 4 DOCUMENTOS LEGALES OBLIGATORIOS -->
            <div class="mt-4 pt-3 border-t border-slate-100 bg-[#F4F7FA] p-3.5 rounded-xl border border-[#DCE3EA]">
                <div class="flex items-center gap-2 mb-2">
                    <i class="fa-solid fa-list-check text-[#162E4D] text-xs"></i>
                    <span class="text-xs font-extrabold text-[#162E4D] uppercase tracking-wide">
                        Checklist Legal Obligatorio (Decreto Supremo 357 / Policía Mortuoria)
                    </span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-2 text-[11px] text-slate-700">
                    <label class="flex items-center gap-1.5 p-2 bg-white rounded-lg border border-slate-200 cursor-pointer">
                        <input type="checkbox" checked class="rounded accent-[#162E4D]">
                        <span>1. Certificado Médico Defunción</span>
                    </label>
                    <label class="flex items-center gap-1.5 p-2 bg-white rounded-lg border border-slate-200 cursor-pointer">
                        <input type="checkbox" checked class="rounded accent-[#162E4D]">
                        <span>2. Inscripción Registro Civil</span>
                    </label>
                    <label class="flex items-center gap-1.5 p-2 bg-white rounded-lg border border-slate-200 cursor-pointer">
                        <input type="checkbox" class="rounded accent-[#162E4D]">
                        <span class="font-bold text-[#162E4D]">3. Pase Físico Sepultación</span>
                    </label>
                    <label class="flex items-center gap-1.5 p-2 bg-white rounded-lg border border-slate-200 cursor-pointer">
                        <input type="checkbox" class="rounded accent-[#162E4D]">
                        <span>4. Autoriz. Seremi (Si aplica)</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- PASO 3: SELECCIÓN DE URNA (TARJETA BLANCO PURO) -->
        <div class="bg-white rounded-2xl p-6 border border-[#DCE3EA] shadow-xs space-y-4">
            <div class="flex items-center space-x-3 pb-3 border-b border-[#DCE3EA]">
                <div class="w-8 h-8 rounded-lg bg-[#162E4D] text-[#DCE3EA] flex items-center justify-center text-xs font-extrabold">3</div>
                <div>
                    <h3 class="font-serif-title text-base font-bold text-[#162E4D]">Selección de Urna y Medidas de Fosa (Cementerio)</h3>
                    <p class="text-[11px] text-slate-500">Transacción ACID que descuenta 1 unidad física y calcula medidas para el panteonero</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($urnas as $urna)
                    <label class="radio-card-urna relative border-2 border-[#DCE3EA] rounded-2xl p-4 bg-white cursor-pointer hover:border-[#162E4D] transition flex flex-col justify-between {{ $loop->first ? 'border-[#162E4D] bg-[#F4F7FA]' : '' }}">
                        <input type="radio" name="urna_id" value="{{ $urna->id }}" data-precio="{{ $urna->precio }}" {{ $loop->first ? 'checked' : '' }} onchange="actualizarUrnaSeleccionada(this)" class="sr-only">

                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded bg-[#DCE3EA] text-[#162E4D]">{{ $urna->codigo_unico }}</span>
                                @if($urna->esCritico())
                                    <span class="text-[9px] font-black bg-rose-100 text-rose-700 px-2 py-0.5 rounded uppercase">Stock Crítico: {{ $urna->stock }}</span>
                                @else
                                    <span class="text-[9px] font-bold bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded">Stock: {{ $urna->stock }}</span>
                                @endif
                            </div>

                            <h4 class="font-bold text-sm text-[#162E4D] leading-tight">{{ $urna->nombre_modelo }}</h4>
                            <p class="text-[11px] text-slate-500 mt-1">{{ $urna->categoria }}</p>

                            <div class="bg-[#F4F7FA] rounded-lg p-2 border border-[#DCE3EA] mt-2.5 text-[10.5px] space-y-0.5">
                                <p><span class="text-slate-500">Dimensiones:</span> <strong>{{ $urna->largo_cm ?: 200 }}x{{ $urna->ancho_cm ?: 65 }} cm</strong></p>
                                <p><span class="text-slate-500">Fosa Mínima:</span> <strong class="text-[#162E4D]">{{ ($urna->largo_cm ?: 200) + 20 }}x{{ ($urna->ancho_cm ?: 65) + 15 }} cm</strong></p>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-[#DCE3EA] flex items-center justify-between">
                            <span class="text-[11px] text-slate-500">Arancel:</span>
                            <span class="text-sm font-black text-[#162E4D]">${{ number_format($urna->precio, 0, ',', '.') }}</span>
                        </div>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- PASO 4: LOGÍSTICA DE CARROZAS (TARJETA BLANCO PURO) -->
        <div class="bg-white rounded-2xl p-6 border border-[#DCE3EA] shadow-xs space-y-4">
            <div class="flex items-center space-x-3 pb-3 border-b border-[#DCE3EA]">
                <div class="w-8 h-8 rounded-lg bg-[#162E4D] text-[#DCE3EA] flex items-center justify-center text-xs font-extrabold">4</div>
                <div>
                    <h3 class="font-serif-title text-base font-bold text-[#162E4D]">Asignación de Carroza y Conductor de Planta</h3>
                    <p class="text-[11px] text-slate-500">Control estricto de disponibilidad de trabajadores</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-1">Fecha del Servicio *</label>
                    <input type="date" name="fecha_inicio" id="fecha_inicio" value="{{ old('fecha_inicio', date('Y-m-d')) }}" required class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-1">Hora de Salida *</label>
                    <input type="text" name="hora_salida" value="{{ old('hora_salida', '15:00 hrs') }}" required class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-1">Carroza o Móvil *</label>
                    <select name="vehiculo_id" required class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] focus:outline-none bg-white">
                        @foreach($vehiculos as $v)
                            <option value="{{ $v->id }}" {{ old('vehiculo_id') == $v->id ? 'selected' : '' }}>{{ $v->nombre }} ({{ $v->patente }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-1">Conductor Titular *</label>
                    <select name="chofer_id" required class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] focus:outline-none bg-white">
                        @foreach($choferes as $chf)
                            @php $disponible = $chf->estaDisponible(); @endphp
                            <option value="{{ $chf->id }}" {{ !$disponible ? 'disabled' : '' }} {{ old('chofer_id') == $chf->id ? 'selected' : '' }}>
                                {{ $chf->name }} {{ !$disponible ? ' [BLOQUEADO: ' . $chf->estado_disponibilidad . ']' : ' (Disponible)' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- PASO 5: PLAN COMERCIAL Y ADICIONALES (TARJETA BLANCO PURO) -->
        <div class="bg-white rounded-2xl p-6 border border-[#DCE3EA] shadow-xs space-y-4">
            <div class="flex items-center space-x-3 pb-3 border-b border-[#DCE3EA]">
                <div class="w-8 h-8 rounded-lg bg-[#162E4D] text-[#DCE3EA] flex items-center justify-center text-xs font-extrabold">5</div>
                <div>
                    <h3 class="font-serif-title text-base font-bold text-[#162E4D]">Plan Comercial y Adicionales</h3>
                    <p class="text-[11px] text-slate-500">Lo que se marque aquí alimenta los rankings del panel de Don Renato</p>
                </div>
            </div>

            <div>
                <label for="tipo_plan" class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-1">Plan Funerario Contratado *</label>
                <select name="tipo_plan" id="tipo_plan" required onchange="actualizarPlanSeleccionado(this)" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs font-semibold focus:border-[#162E4D] focus:ring-1 focus:ring-[#162E4D] focus:outline-none bg-white">
                    <option value="" disabled {{ old('tipo_plan') ? '' : 'selected' }}>Seleccione un plan...</option>
                    @foreach(config('funeraria.planes') as $plan => $precio)
                        <option value="{{ $plan }}" data-precio="{{ $precio ?? 0 }}" {{ old('tipo_plan') === $plan ? 'selected' : '' }}>
                            {{ $plan }} {{ $precio ? '($' . number_format($precio, 0, ',', '.') . ')' : '(monto según urna elegida)' }}
                        </option>
                    @endforeach
                </select>
                @error('tipo_plan') <p class="text-[11px] text-rose-700 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-2">Adicionales del servicio (marque solo los contratados)</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5">
                    @foreach(config('funeraria.adicionales') as $clave => $nombre)
                        <label class="flex items-center gap-2.5 bg-white px-3 py-2.5 rounded-xl border border-[#DCE3EA] cursor-pointer text-xs font-semibold text-[#162E4D] hover:border-[#162E4D] transition">
                            <input type="checkbox" name="adicionales[]" value="{{ $clave }}"
                                   class="w-4 h-4 accent-[#162E4D]"
                                   {{ in_array($clave, old('adicionales', [])) ? 'checked' : '' }}>
                            <span>{{ $nombre }}</span>
                        </label>
                    @endforeach
                </div>
                @error('adicionales.*') <p class="text-[11px] text-rose-700 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- PASO 6: FINANZAS Y CONVENIOS ESTATALES (TARJETA BLANCO PURO) -->
        <div class="bg-white rounded-2xl p-6 border border-[#DCE3EA] shadow-xs space-y-4">
            <div class="flex items-center space-x-3 pb-3 border-b border-[#DCE3EA]">
                <div class="w-8 h-8 rounded-lg bg-[#162E4D] text-[#DCE3EA] flex items-center justify-center text-xs font-extrabold">6</div>
                <div>
                    <h3 class="font-serif-title text-base font-bold text-[#162E4D]">Finanzas y Aplicación Rápida de Convenios</h3>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 bg-[#F4F7FA] p-3 rounded-xl border border-[#DCE3EA]">
                <button type="button" onclick="aplicarBeneficio('IPS', 1070000)" class="bg-[#162E4D] hover:bg-[#1E3E66] text-white px-3 py-1.5 rounded-lg text-xs font-bold transition">Asignación IPS ($1.070.000)</button>
                <button type="button" onclick="aplicarBeneficio('AFP', 615000)" class="bg-[#162E4D] hover:bg-[#1E3E66] text-white px-3 py-1.5 rounded-lg text-xs font-bold transition">Cuota AFP (15 UF)</button>
                <button type="button" onclick="aplicarBeneficio('Limpiar', 0)" class="bg-white text-slate-700 border border-[#DCE3EA] px-3 py-1.5 rounded-lg text-xs font-bold transition">Restablecer</button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-1">Monto Total ($) *</label>
                    <input type="number" name="monto_total" id="monto_total" value="{{ old('monto_total', 1450000) }}" required class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-sm font-black text-[#162E4D] focus:border-[#162E4D] focus:outline-none" oninput="calcularSaldo()">
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-1">Abono Inicial o Convenio ($)</label>
                    <input type="number" name="abono_inicial" id="abono_inicial" value="{{ old('abono_inicial', 0) }}" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-sm font-black text-emerald-700 focus:border-[#162E4D] focus:outline-none" oninput="calcularSaldo()">
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-1">Saldo Pendiente a Cobrar ($)</label>
                    <input type="text" id="saldo_display" readonly value="$1.450.000" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-sm font-black text-rose-700 bg-[#F4F7FA]">
                </div>

                <div class="md:col-span-1">
                    <label class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-1">Medio de Pago</label>
                    <select name="medio_pago" id="medio_pago" class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:outline-none bg-white">
                        <option value="Efectivo">Efectivo</option>
                        <option value="Transferencia">Transferencia</option>
                        <option value="Tarjeta">Tarjeta</option>
                        <option value="Asignación IPS">Asignación IPS</option>
                        <option value="Cuota Mortuoria AFP">Cuota Mortuoria AFP</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[11px] font-extrabold uppercase text-[#162E4D] mb-1">Institución (solo si es convenio)</label>
                    <input type="text" name="institucion" id="institucion" value="{{ old('institucion') }}" placeholder="Ej: IPS Asignación Muerte / AFP Habitat. Déjelo vacío si paga la familia." class="w-full px-3 py-2 rounded-xl border border-[#DCE3EA] text-xs focus:border-[#162E4D] focus:outline-none">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-[#DCE3EA] shadow-xs flex justify-end gap-3">
            <button type="submit" class="bg-[#162E4D] hover:bg-[#1E3E66] text-white text-xs font-black px-6 py-2.5 rounded-xl transition shadow-md flex items-center justify-center gap-2 border border-[#8FA3B8]/30">
                <i class="fa-solid fa-file-circle-check text-[#DCE3EA]"></i>
                <span>Crear Expediente Oficial</span>
            </button>
        </div>
    </form>
</div>

<script>
    function precioUrnaActual() {
        const r = document.querySelector('input[name="urna_id"]:checked');
        return r ? parseInt(r.dataset.precio || 0) : 0;
    }

    function precioPlanActual() {
        const sel = document.getElementById('tipo_plan');
        const opt = sel.options[sel.selectedIndex];
        return opt ? parseInt(opt.dataset.precio || 0) : 0;
    }

    function actualizarUrnaSeleccionada(radio) {
        document.querySelectorAll('.radio-card-urna').forEach(card => card.classList.remove('border-[#162E4D]', 'bg-[#F4F7FA]'));
        radio.closest('.radio-card-urna').classList.add('border-[#162E4D]', 'bg-[#F4F7FA]');

        if (precioPlanActual() === 0) {
            document.getElementById('monto_total').value = radio.dataset.precio;
        }
        calcularSaldo();
    }

    function actualizarPlanSeleccionado(select) {
        const precio = parseInt(select.options[select.selectedIndex].dataset.precio || 0);
        document.getElementById('monto_total').value = precio > 0 ? precio : precioUrnaActual();
        calcularSaldo();
    }

    function aplicarBeneficio(tipo, monto) {
        document.getElementById('abono_inicial').value = monto;
        document.getElementById('institucion').value = tipo === 'IPS' ? 'IPS Asignación Muerte' : (tipo === 'AFP' ? 'Cuota Mortuoria AFP' : '');
        document.getElementById('medio_pago').value = tipo === 'IPS' ? 'Asignación IPS' : (tipo === 'AFP' ? 'Cuota Mortuoria AFP' : 'Efectivo');
        calcularSaldo();
    }

    function calcularSaldo() {
        const total = parseFloat(document.getElementById('monto_total').value) || 0;
        const abono = parseFloat(document.getElementById('abono_inicial').value) || 0;
        document.getElementById('saldo_display').value = '$' + Math.max(0, total - abono).toLocaleString('es-CL');
    }

    function toggleFiscaliaSML() {
        const lugar = document.getElementById('lugar_fallecimiento_tipo').value;
        const caja = document.getElementById('caja_oficio_fiscalia');
        lugar === 'SML' ? caja.classList.remove('hidden') : caja.classList.add('hidden');
    }

    function toggleSeremiDestino() {
        const dest = (document.getElementById('cementerio_destino').value || '').toUpperCase();
        const caja = document.getElementById('caja_folio_seremi');
        dest && !dest.includes('TEMUCO') ? caja.classList.remove('hidden') : caja.classList.add('hidden');
    }

    function consultarRutCliente() {
        const rut = document.getElementById('cliente_rut').value;
        const fb = document.getElementById('rut-feedback');
        if (!rut) return fb.innerHTML = '<span class="text-rose-600 font-bold">Ingrese RUT.</span>';
        fb.innerHTML = '<span class="text-[#162E4D] font-medium">Buscando CRM...</span>';
        fetch(`{{ route('api.consultar.rut') }}?rut=${encodeURIComponent(rut)}`)
            .then(res => res.json())
            .then(data => {
                if (data.encontrado) {
                    document.getElementById('cliente_nombre').value = data.cliente.nombre_completo;
                    document.getElementById('cliente_telefono').value = data.cliente.telefono;
                    fb.innerHTML = `<span class="text-emerald-700 font-bold">Cliente recurrente: ${data.cliente.nombre_completo}</span>`;
                } else {
                    fb.innerHTML = '<span class="text-blue-700 font-medium">RUT nuevo. Complete la ficha.</span>';
                }
            });
    }

    function toggleTipoCementerio(tipo) {
        const cajaMun = document.getElementById('caja_municipal');
        const cajaPar = document.getElementById('caja_parque');
        if (tipo === 'Municipal') {
            cajaMun.classList.remove('hidden');
            cajaPar.classList.add('hidden');
        } else {
            cajaMun.classList.add('hidden');
            cajaPar.classList.remove('hidden');
        }
    }

    function previsualizarFotoDifunto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview-foto-difunto').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    document.addEventListener('DOMContentLoaded', () => { 
        calcularSaldo(); 
        toggleFiscaliaSML(); 
        toggleSeremiDestino();
        const selCem = document.getElementById('tipo_cementerio');
        if (selCem) toggleTipoCementerio(selCem.value);
    });
</script>
@endsection
