<?php

namespace Database\Seeders;

use App\Models\Abono;
use App\Models\ClienteContratante;
use App\Models\Comprobante;
use App\Models\Difunto;
use App\Models\LibroCondolencias;
use App\Models\MensajeCondolencia;
use App\Models\NotaHistorial;
use App\Models\SalaVelatoria;
use App\Models\ServicioFunerario;
use App\Models\Urna;
use App\Models\User;
use App\Models\Vehiculo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Usuarios con roles (RBAC) - Dotación Real de Personal de Don Renato
        $renato = User::create([
            'name' => 'Renato Osses',
            'email' => 'renato@cristorey.cl',
            'password' => Hash::make('admin123'),
            'rol' => 'gerencia',
            'cargo' => 'Gerente General / Fundador',
            'telefono' => '+56 9 9123 4567',
            'estado_disponibilidad' => 'Activo',
            'vacaciones_delegadas' => false,
        ]);

        $secretaria = User::create([
            'name' => 'Carolina Morales',
            'email' => 'secretaria@cristorey.cl',
            'password' => Hash::make('admin123'),
            'rol' => 'administrativo',
            'cargo' => 'Asistente Administrativa en Calle Blanco',
            'telefono' => '+56 9 8234 5678',
            'estado_disponibilidad' => 'En Calle Blanco',
            'vacaciones_delegadas' => false,
        ]);

        $chofer = User::create([
            'name' => 'Carlos Muñoz',
            'email' => 'chofer@cristorey.cl',
            'password' => Hash::make('admin123'),
            'rol' => 'chofer',
            'cargo' => 'Conductor e Instalador de Planta (Pareja #1)',
            'telefono' => '+56 9 7345 6789',
            'estado_disponibilidad' => 'Disponible',
            'turno_semanal' => 'nocturno',
            'permiso_bitacora_nocturna' => true,
        ]);

        $chofer2 = User::create([
            'name' => 'Pedro Sandoval',
            'email' => 'chofer2@cristorey.cl',
            'password' => Hash::make('admin123'),
            'rol' => 'chofer',
            'cargo' => 'Conductor e Instalador de Planta (Pareja #1)',
            'telefono' => '+56 9 6456 7890',
            'estado_disponibilidad' => 'Disponible',
            'turno_semanal' => 'diurno',
            'permiso_bitacora_nocturna' => false,
        ]);

        $chofer3 = User::create([
            'name' => 'Luis Morales',
            'email' => 'bodega@cristorey.cl',
            'password' => Hash::make('admin123'),
            'rol' => 'chofer',
            'cargo' => 'Conductor / Bodega (Permiso Temporal)',
            'telefono' => '+56 9 4455 6677',
            'estado_disponibilidad' => 'Permiso Dentista', // Bloqueado en asignaciones
            'turno_semanal' => 'diurno',
            'permiso_bitacora_nocturna' => false,
        ]);

        $taller = User::create([
            'name' => 'Matías Riquelme',
            'email' => 'taller@cristorey.cl',
            'password' => Hash::make('admin123'),
            'rol' => 'taller',
            'cargo' => 'Apoyo Nocturno e Instalaciones (Part-Time)',
            'telefono' => '+56 9 5567 8901',
            'estado_disponibilidad' => 'Disponible',
            'turno_semanal' => 'diurno',
            'permiso_bitacora_nocturna' => false,
        ]);

        // 2. Vehículos
        $v1 = Vehiculo::create(['patente' => 'CR-01-24', 'nombre' => 'Carroza 01 (Mercedes-Benz)', 'tipo' => 'Carroza', 'estado' => 'En traslado', 'notas_mantenimiento' => 'Operativa al 100% · Última mantención 15/11']);
        $v2 = Vehiculo::create(['patente' => 'CR-02-25', 'nombre' => 'Carroza 02 (Lincoln Imperial)', 'tipo' => 'Carroza', 'estado' => 'Disponible', 'notas_mantenimiento' => 'Reporte Taller: Neumático trasero derecho con baja presión (24 PSI). Programada recarga y revisión de válvula']);
        $v3 = Vehiculo::create(['patente' => 'FA-33-19', 'nombre' => 'Furgón Acompañamiento Familiar', 'tipo' => 'Acompañamiento', 'estado' => 'Disponible', 'notas_mantenimiento' => 'Operativo · Documentación al día']);
        $v4 = Vehiculo::create(['patente' => 'TR-44-88', 'nombre' => 'Móvil de Traslado Regional', 'tipo' => 'Traslado', 'estado' => 'Disponible', 'notas_mantenimiento' => 'Operativo para retiros fuera de Temuco']);

        // 3. Salas Velatorias
        $s1 = SalaVelatoria::create(['nombre_sala' => 'Capilla Mayor Sagrada Familia', 'capacidad' => 60, 'estado' => 'Disponible']);
        $s2 = SalaVelatoria::create(['nombre_sala' => 'Sala Velatoria Los Olivos', 'capacidad' => 35, 'estado' => 'Disponible']);
        $s3 = SalaVelatoria::create(['nombre_sala' => 'Sala Velatoria La Paz', 'capacidad' => 30, 'estado' => 'Disponible']);

        // 4. Urnas e Inventario (incluyendo caso crítico < 5 y personalizada Deportes Temuco)
        $u1 = Urna::create([
            'codigo' => 'URN-PAR-01',
            'nombre_modelo' => 'Urna Blanca Angelitos Párvulo',
            'categoria' => 'Párvulo',
            'medida' => '1.00 m',
            'es_personalizada' => false,
            'stock' => 3, // CRÍTICO: menor a 5! Dispara alerta
            'stock_minimo' => 5,
            'precio' => 650000,
            'estado_fabricacion' => 'En bodega',
        ]);

        $u2 = Urna::create([
            'codigo' => 'URN-ADU-02',
            'nombre_modelo' => 'Adulto - Modelo Madera Tradicional Roble',
            'categoria' => 'Adulto',
            'medida' => '1.95 m',
            'es_personalizada' => false,
            'stock' => 14,
            'stock_minimo' => 5,
            'precio' => 1450000,
            'estado_fabricacion' => 'En bodega',
        ]);

        $u3 = Urna::create([
            'codigo' => 'URN-ADU-03',
            'nombre_modelo' => 'Adulto Imperial Caoba Lustrada',
            'categoria' => 'Adulto',
            'medida' => '2.00 m',
            'es_personalizada' => false,
            'stock' => 8,
            'stock_minimo' => 5,
            'precio' => 1950000,
            'estado_fabricacion' => 'En bodega',
        ]);

        $u4 = Urna::create([
            'codigo' => 'URN-XL-04',
            'nombre_modelo' => 'Especial Medida XL Pino Oregón',
            'categoria' => 'XL',
            'medida' => '2.15 m',
            'es_personalizada' => false,
            'stock' => 6,
            'stock_minimo' => 5,
            'precio' => 1800000,
            'estado_fabricacion' => 'En bodega',
        ]);

        $u5 = Urna::create([
            'codigo' => 'URN-ESP-05',
            'nombre_modelo' => 'Ataúd Personalizado Deportes Temuco',
            'categoria' => 'Adulto',
            'medida' => '2.00 m',
            'es_personalizada' => true,
            'descripcion_personalizada' => 'Tallado artesanal con insignia de Club Deportes Temuco y detalles en verde esperanza',
            'stock' => 1,
            'stock_minimo' => 1,
            'precio' => 2200000,
            'estado_fabricacion' => 'En fabricación',
        ]);

        // 5. Cliente Contratante (Familiar de Don José María González Soto)
        $cliente1 = ClienteContratante::create([
            'rut' => '14.892.451-3',
            'nombre_completo' => 'María González Morales',
            'telefono' => '+56 9 8765 4321',
            'email' => 'maria.gonzalez@gmail.com',
            'direccion' => 'Calle Las Araucarias 1284, Temuco',
            'parentesco_habitual' => 'Hija',
        ]);

        $cliente2 = ClienteContratante::create([
            'rut' => '12.435.678-K',
            'nombre_completo' => 'Carlos Fuentes Alarcón',
            'telefono' => '+56 9 9876 1234',
            'email' => 'carlos.fuentes@hotmail.com',
            'direccion' => 'Av. Alemania 450, Temuco',
            'parentesco_habitual' => 'Cónyuge',
        ]);

        $cliente3 = ClienteContratante::create([
            'rut' => '10.554.890-2',
            'nombre_completo' => 'Rosa Valenzuela Tapia',
            'telefono' => '+56 9 7654 3210',
            'email' => 'rosa.valenzuela@gmail.com',
            'direccion' => 'Calle Manuel Montt 890, Padre Las Casas',
            'parentesco_habitual' => 'Hermana',
        ]);

        // 6. Difunto principal (idéntico al prototipo)
        $difunto1 = Difunto::create([
            'rut_difunto' => '6.432.198-6',
            'nombre_completo' => 'Don José María González Soto',
            'fecha_fallecimiento' => now()->subDays(1),
            'credo' => 'Evangélico',
            'lugar_culto' => 'Parroquia San Juan',
            'lider_espiritual' => 'Pastor Evangélico',
            'cementerio_destino' => 'Parque del Recuerdo',
        ]);

        $difunto2 = Difunto::create([
            'rut_difunto' => '7.892.110-4',
            'nombre_completo' => 'Sra. Elena Morales Garrido',
            'fecha_fallecimiento' => now()->subDays(3),
            'credo' => 'Católico',
            'lugar_culto' => 'Iglesia Sagrado Corazón',
            'lider_espiritual' => 'Párroco Francisco Muñoz',
            'cementerio_destino' => 'Cementerio General de Temuco',
        ]);

        $difunto3 = Difunto::create([
            'rut_difunto' => '5.671.234-8',
            'nombre_completo' => 'Don Hernán Sepúlveda Castro',
            'fecha_fallecimiento' => now()->subDays(5),
            'credo' => 'Laico / Sin credo',
            'lugar_culto' => 'Capilla Funeraria Cristo Rey',
            'lider_espiritual' => 'Maestro de Ceremonias Familiar',
            'cementerio_destino' => 'Crematorio Valle del Sur',
        ]);

        // 7. Servicio Principal (Folio #1045)
        $serv1 = ServicioFunerario::create([
            'folio' => '#1045',
            'cliente_id' => $cliente1->id,
            'difunto_id' => $difunto1->id,
            'urna_id' => $u2->id,
            'vehiculo_id' => $v3->id,
            'sala_id' => null,
            'chofer_id' => $chofer->id,
            'fecha_inicio' => now(),
            'hora_salida' => '12:30',
            'direccion_velatorio' => 'Parroquia San Juan',
            'etapa_traslado' => 'velatorio', // En ruta hacia el velatorio
            'estado' => 'En velatorio',
            'monto_total' => 1450000,
            'saldo_pendiente' => 835000, // Cobertura 15 UF AFP ($615.000)
            'doc_inscripcion_civil' => true,
            'doc_pase_sepultacion' => true,
            'nro_inscripcion_registro_civil' => 'TEM-2026-5380',
            'circunscripcion_registro_civil' => 'Temuco',
            'observaciones' => 'Ruta especial autorizada. Traslado con flores blancas y música solemne.',
        ]);

        // Abono para servicio #1045
        $abono1 = Abono::create([
            'servicio_id' => $serv1->id,
            'monto' => 615000,
            'medio_pago' => 'Cuota Mortuoria AFP',
            'institucion' => 'AFP ProVida (15 UF - $615.000 aprox.)',
            'saldo_restante' => 835000,
            'fecha_abono' => now()->subHours(6),
            'registrado_por' => $secretaria->id,
            'notas' => 'Tramitación de cuota mortuoria AFP con poder simple firmado. Copago familiar restante: $835.000.',
        ]);

        Comprobante::create([
            'servicio_id' => $serv1->id,
            'abono_id' => $abono1->id,
            'numero_comprobante' => 'REC-2026-01045',
            'fecha_emision' => now()->subHours(6),
            'monto' => 615000,
            'detalle' => 'Abono Cuota Mortuoria AFP ProVida (15 UF) para Servicio Folio #1045',
        ]);

        NotaHistorial::create([
            'servicio_id' => $serv1->id,
            'user_id' => $secretaria->id,
            'descripcion' => 'Apertura de expediente y validación previsional AFP aprobada.',
        ]);

        NotaHistorial::create([
            'servicio_id' => $serv1->id,
            'user_id' => $chofer->id,
            'descripcion' => 'Salida iniciada desde la casa central con Carroza 01.',
        ]);

        // Libro de condolencias para Don José María Osses Soto
        $libro1 = LibroCondolencias::updateOrCreate(
            ['servicio_id' => $serv1->id],
            [
                'codigo_qr_token' => 'CRISTO-REY-1045-OSSES',
                'activo' => true,
            ]
        );

        $mensajesMock = [
            ['vis' => 'Familia Osses Troncoso', 'vin' => 'Familiares', 'msg' => 'Tío José siempre recordaremos su bondad, generosidad y alegría en cada reunión familiar. Un fuerte abrazo a María y toda la familia.'],
            ['vis' => 'Pastor Manuel Espinoza', 'vin' => 'Guía Espiritual', 'msg' => 'Don José peleó la buena batalla, guardó la fe y descansa en la presencia del Señor. Consuelo y paz para sus seres queridos.'],
            ['vis' => 'Hugo Valdebenito', 'vin' => 'Amigo de juventud', 'msg' => 'Descansa en paz gran amigo de toda la vida. Gracias por tantos años de amistad incondicional en Temuco.'],
            ['vis' => 'Sonia y Rodrigo', 'vin' => 'Vecinos de calle Araucarias', 'msg' => 'Una gran pérdida para nuestro barrio. Siempre lo recordaremos con cariño y respeto. Mucha fuerza a la familia.'],
            ['vis' => 'Compañeros de Trabajo Obras Civiles', 'vin' => 'Colegas', 'msg' => 'Nuestras sentidas condolencias a su hija María y a toda la familia de don José. Dejó una huella imborrable.'],
        ];

        foreach ($mensajesMock as $m) {
            MensajeCondolencia::create([
                'libro_id' => $libro1->id,
                'nombre_visitante' => $m['vis'],
                'parentesco' => $m['vin'],
                'mensaje' => $m['msg'],
            ]);
        }

        // Otros servicios para reflejar las métricas exactas del Dashboard:
        // Métricas de la imagen:
        // Ingresos mes: $8.950.000
        // Saldos morosidad: $1.450.000
        // Cuotas por cobrar AFP/IPS: $3.210.000
        // Servicios del mes: 18 Totales (12 Activos / 6 Concluidos)

        $serv2 = ServicioFunerario::create([
            'folio' => '#1044',
            'cliente_id' => $cliente2->id,
            'difunto_id' => $difunto2->id,
            'urna_id' => $u3->id,
            'vehiculo_id' => $v2->id,
            'sala_id' => $s1->id,
            'chofer_id' => $chofer2->id,
            'fecha_inicio' => now()->subDays(2),
            'hora_salida' => '11:00 hrs',
            'direccion_velatorio' => 'Capilla Mayor Sagrada Familia',
            'etapa_traslado' => 'completado',
            'estado' => 'Finalizado',
            'monto_total' => 1950000,
            'saldo_pendiente' => 0,
            'doc_inscripcion_civil' => true,
            'doc_pase_sepultacion' => true,
            'nro_inscripcion_registro_civil' => 'TEM-2026-5350',
            'circunscripcion_registro_civil' => 'Temuco',
            'observaciones' => 'Servicio concluido con sepultura en Cementerio General.',
        ]);

        Abono::create([
            'servicio_id' => $serv2->id,
            'monto' => 1070000,
            'medio_pago' => 'Asignación IPS',
            'institucion' => 'IPS Asignación por Muerte',
            'saldo_restante' => 880000,
            'fecha_abono' => now()->subDays(2),
            'registrado_por' => $secretaria->id,
            'notas' => 'Asignación estatal por fallecimiento IPS aplicada.',
        ]);

        Abono::create([
            'servicio_id' => $serv2->id,
            'monto' => 880000,
            'medio_pago' => 'Transferencia',
            'institucion' => 'Banco Estado',
            'saldo_restante' => 0,
            'fecha_abono' => now()->subDays(1),
            'registrado_por' => $secretaria->id,
            'notas' => 'Copago total cancelado por cónyuge.',
        ]);

        $serv3 = ServicioFunerario::create([
            'folio' => '#1046',
            'cliente_id' => $cliente3->id,
            'difunto_id' => $difunto3->id,
            'urna_id' => $u4->id,
            'vehiculo_id' => $v3->id,
            'sala_id' => $s2->id,
            'chofer_id' => null,
            'fecha_inicio' => now()->addDay(),
            'hora_salida' => '10:30 hrs',
            'direccion_velatorio' => 'Sala Velatoria Los Olivos',
            'etapa_traslado' => 'salida',
            'estado' => 'Activo',
            'monto_total' => 1800000,
            'saldo_pendiente' => 1000000,
            'observaciones' => 'Servicio programado para mañana. Pendiente confirmación de carroza final.',
        ]);

        Abono::create([
            'servicio_id' => $serv3->id,
            'monto' => 800000,
            'medio_pago' => 'Efectivo',
            'institucion' => 'Caja Central',
            'saldo_restante' => 1000000,
            'fecha_abono' => now(),
            'registrado_por' => $secretaria->id,
            'notas' => 'Pie inicial en efectivo recibido.',
        ]);
        // ----------------------------------------------------
        // 1. AUSPICIOS DEPORTIVOS Y CONVENIOS REALES
        // ----------------------------------------------------
        $alianzasReales = [
            [
                'nombre_entidad' => 'Asociación de Fútbol Temuco',
                'tipo' => 'Auspicio Deportivo',
                'categoria_detalle' => 'Campeonatos Locales, Serie Senior y Torneos Femeninos',
                'porcentaje_descuento' => 10,
                'beneficio_entregado' => 'Auspicio oficial de torneos, balones y descuento preferencial a socios',
                'dirigente_contacto' => 'Directiva Asociación Temuco',
                'telefono_contacto' => '+56 9 6729 4759',
                'fecha_vigencia' => now()->addYear()->toDateString(),
                'activo' => true,
            ],
            [
                'nombre_entidad' => 'Liga Fútbol Urbano y Rural Padre Las Casas',
                'tipo' => 'Auspicio Deportivo',
                'categoria_detalle' => 'Competencias Urbanas y Rurales PLC',
                'porcentaje_descuento' => 10,
                'beneficio_entregado' => 'Patrocinio de campeonatos comunales y beneficios a jugadores/socios',
                'dirigente_contacto' => 'Coordinación Deportiva PLC',
                'telefono_contacto' => '+56 9 6729 4759',
                'fecha_vigencia' => now()->addYear()->toDateString(),
                'activo' => true,
            ],
            [
                'nombre_entidad' => 'Club Deportivo Unión Amanecer / Atlético Amanecer',
                'tipo' => 'Auspicio Deportivo',
                'categoria_detalle' => 'Fútbol Amateur y Serie Súper Senior',
                'porcentaje_descuento' => 10,
                'beneficio_entregado' => 'Indumentaria deportiva, balones y 10% dcto. a socios y familiares directos',
                'dirigente_contacto' => 'Presidencia Club Amanecer',
                'telefono_contacto' => '+56 9 8411 2233',
                'fecha_vigencia' => now()->addYear()->toDateString(),
                'activo' => true,
            ],
            [
                'nombre_entidad' => 'Club Deportivo Alameda',
                'tipo' => 'Auspicio Deportivo',
                'categoria_detalle' => 'Fútbol Amateur Temuco / Regional Senior',
                'porcentaje_descuento' => 10,
                'beneficio_entregado' => 'Auspicio de camiseta e implementación deportiva + descuento socios',
                'dirigente_contacto' => 'Directiva CD Alameda',
                'telefono_contacto' => '+56 9 7522 3344',
                'fecha_vigencia' => now()->addYear()->toDateString(),
                'activo' => true,
            ],
            [
                'nombre_entidad' => 'Club Deportivo Progreso',
                'tipo' => 'Auspicio Deportivo',
                'categoria_detalle' => 'Fútbol Amateur / Regional Senior',
                'porcentaje_descuento' => 10,
                'beneficio_entregado' => 'Colaboración en torneos, implementación y tarifa preferencial socios',
                'dirigente_contacto' => 'Directiva CD Progreso',
                'telefono_contacto' => '+56 9 6633 4455',
                'fecha_vigencia' => now()->addYear()->toDateString(),
                'activo' => true,
            ],
            [
                'nombre_entidad' => 'Club Deportivo Villa Florencia',
                'tipo' => 'Auspicio Deportivo',
                'categoria_detalle' => 'Fútbol Amateur / Regional Senior',
                'porcentaje_descuento' => 10,
                'beneficio_entregado' => 'Apoyo deportivo y descuento preferencial en servicios funerarios',
                'dirigente_contacto' => 'Directiva Villa Florencia',
                'telefono_contacto' => '+56 9 9144 5566',
                'fecha_vigencia' => now()->addYear()->toDateString(),
                'activo' => true,
            ],
            [
                'nombre_entidad' => 'Club Deportivo Ranger Sur (Fútbol Femenino)',
                'tipo' => 'Auspicio Deportivo',
                'categoria_detalle' => 'Fútbol Femenino Temuco',
                'porcentaje_descuento' => 10,
                'beneficio_entregado' => 'Auspicio rama femenina y descuento preferencial a jugadoras/familias',
                'dirigente_contacto' => 'Coordinación Rama Femenina',
                'telefono_contacto' => '+56 9 8255 6677',
                'fecha_vigencia' => now()->addYear()->toDateString(),
                'activo' => true,
            ],
            [
                'nombre_entidad' => 'Club Deportivo Dreves (Fútbol Femenino)',
                'tipo' => 'Auspicio Deportivo',
                'categoria_detalle' => 'Fútbol Femenino Temuco',
                'porcentaje_descuento' => 10,
                'beneficio_entregado' => 'Auspicio rama femenina y convenio de atención preferencial',
                'dirigente_contacto' => 'Directiva CD Dreves',
                'telefono_contacto' => '+56 9 7366 7788',
                'fecha_vigencia' => now()->addYear()->toDateString(),
                'activo' => true,
            ],
            [
                'nombre_entidad' => 'Sindicato San Francisco de Asís (Magisterio Araucanía)',
                'tipo' => 'Convenio Sindical',
                'categoria_detalle' => 'Fundación del Magisterio de La Araucanía',
                'porcentaje_descuento' => 10,
                'beneficio_entregado' => 'Convenio colaborativo formal: 10% de descuento en planes y servicios',
                'dirigente_contacto' => 'Directiva Sindical',
                'telefono_contacto' => '+56 9 6477 8899',
                'fecha_vigencia' => now()->addYear()->toDateString(),
                'activo' => true,
            ],
            [
                'nombre_entidad' => 'Juntas de Vecinos y Agrupaciones Comunitarias (Temuco / PLC)',
                'tipo' => 'Alianza Vecinal',
                'categoria_detalle' => 'Apoyo Social, Bingos y Eventos Barriales',
                'porcentaje_descuento' => 10,
                'beneficio_entregado' => 'Aportes solidarios, premios comunitarios y atención preferencial vecinos',
                'dirigente_contacto' => 'Unión Comunal / Dirigentes Vecinales',
                'telefono_contacto' => '+56 9 6729 4759',
                'fecha_vigencia' => now()->addYear()->toDateString(),
                'activo' => true,
            ],
        ];

        foreach ($alianzasReales as $alianza) {
            DB::table('convenios_auspicios')->updateOrInsert(
                ['nombre_entidad' => $alianza['nombre_entidad']],
                array_merge($alianza, ['created_at' => now(), 'updated_at' => now()])
            );
        }

        // ----------------------------------------------------
        // 2. 10 CLIENTES CONTRATANTES Y EXPEDIENTES (DATOS REALES IPS / AFP)
        // ----------------------------------------------------
        $urnasLista = [$u2, $u3, $u4, $u1, $u5];
        $vehiculosLista = [$v1, $v2, $v3, $v1, $v2];
        $choferesLista = [$chofer, $chofer2, $chofer, $chofer2, $chofer];
        $salaBase = SalaVelatoria::first();

        $clientesNuevos = [
            [
                'cliente_rut' => '14.235.678-9',
                'cliente_nombre' => 'María Elena Contreras Vidal',
                'cliente_telefono' => '+56 9 8412 3390',
                'cliente_email' => 'mcontreras@gmail.com',
                'cliente_direccion' => 'Av. Alemania #1240, Temuco',
                'difunto_rut' => '6.412.890-1',
                'difunto_nombre' => 'José Manuel Contreras Soto',
                'fecha_fallecimiento' => now()->subDays(12)->toDateString(),
                'credo' => 'Católico',
                'lugar_culto' => 'Parroquia San Francisco, Temuco',
                'lider_espiritual' => 'Padre Rodrigo Muñoz',
                'cementerio_destino' => 'Cementerio General de Temuco',
                'monto_total' => 1450000,
                'saldo_pendiente' => 0,
                'estado' => 'Finalizado',
                'etapa_traslado' => 'completado',
                'hora_salida' => '11:00',
                'prevision' => 'IPS',
                'monto_cuota' => 1070000,
                'estado_cuota' => 'Liquidada / Pagada',
                'pase_ok' => true,
            ],
            [
                'cliente_rut' => '15.890.234-2',
                'cliente_nombre' => 'Patricio Andrés Huenchullán Melinao',
                'cliente_telefono' => '+56 9 7654 1120',
                'cliente_email' => 'phuenchullan@gmail.com',
                'cliente_direccion' => 'Camino a Cholchol Km 4, Temuco',
                'difunto_rut' => '7.890.123-4',
                'difunto_nombre' => 'Rosa Amelia Melinao Curinao',
                'fecha_fallecimiento' => now()->subDays(9)->toDateString(),
                'credo' => 'Evangélico',
                'lugar_culto' => 'Iglesia Metodista Pentecostal, Padre Las Casas',
                'lider_espiritual' => 'Pastor Samuel Antinao',
                'cementerio_destino' => 'Cementerio Parque del Sendero, Temuco',
                'monto_total' => 1070000,
                'saldo_pendiente' => 0,
                'estado' => 'Finalizado',
                'etapa_traslado' => 'completado',
                'hora_salida' => '14:30',
                'prevision' => 'AFP Provida',
                'monto_cuota' => 592500,
                'estado_cuota' => 'Liquidada / Pagada',
                'pase_ok' => true,
            ],
            [
                'cliente_rut' => '16.432.198-5',
                'cliente_nombre' => 'Claudia Andrea Sepúlveda Rivas',
                'cliente_telefono' => '+56 9 9123 4455',
                'cliente_email' => 'csepulveda.r@outlook.cl',
                'cliente_direccion' => 'Calle Maipú #455, Padre Las Casas',
                'difunto_rut' => '5.987.654-3',
                'difunto_nombre' => 'Héctor Enrique Sepúlveda Mora',
                'fecha_fallecimiento' => now()->subDays(7)->toDateString(),
                'credo' => 'Católico',
                'lugar_culto' => 'Capilla Nuestra Señora del Carmen',
                'lider_espiritual' => 'Diácono Luis Paredes',
                'cementerio_destino' => 'Cementerio Monte Verde, Temuco',
                'monto_total' => 1650000,
                'saldo_pendiente' => 0,
                'estado' => 'Finalizado',
                'etapa_traslado' => 'completado',
                'hora_salida' => '12:00',
                'prevision' => 'AFP Habitat',
                'monto_cuota' => 592500,
                'estado_cuota' => 'Liquidada / Pagada',
                'pase_ok' => true,
            ],
            [
                'cliente_rut' => '13.765.432-K',
                'cliente_nombre' => 'Roberto Carlos Zambrano Lagos',
                'cliente_telefono' => '+56 9 6234 8877',
                'cliente_email' => 'rzambrano@gmail.com',
                'cliente_direccion' => 'Villa Los Ríos, Pasaje Tolten #89, Temuco',
                'difunto_rut' => '4.321.987-6',
                'difunto_nombre' => 'Marta Inés Lagos Fuentes',
                'fecha_fallecimiento' => now()->subDays(5)->toDateString(),
                'credo' => 'Evangélico',
                'lugar_culto' => 'Iglesia Ejército Evangélico de Chile, Temuco',
                'lider_espiritual' => 'Pastor Marcos Valenzuela',
                'cementerio_destino' => 'Cementerio General de Temuco',
                'monto_total' => 1280000,
                'saldo_pendiente' => 0,
                'estado' => 'Finalizado',
                'etapa_traslado' => 'completado',
                'hora_salida' => '16:00',
                'prevision' => 'IPS',
                'monto_cuota' => 1070000,
                'estado_cuota' => 'Liquidada / Pagada',
                'pase_ok' => true,
            ],
            [
                'cliente_rut' => '17.123.456-8',
                'cliente_nombre' => 'Fernanda Paz Montecinos Araya',
                'cliente_telefono' => '+56 9 5432 9901',
                'cliente_email' => 'fmontecinos@gmail.com',
                'cliente_direccion' => 'Av. Pablo Neruda #01850, Temuco',
                'difunto_rut' => '8.111.222-3',
                'difunto_nombre' => 'Guillermo Arturo Montecinos Díaz',
                'fecha_fallecimiento' => now()->subDays(4)->toDateString(),
                'credo' => 'Laico / Civil',
                'lugar_culto' => 'Sala Velatoria Casa Central Funeraria Cristo Rey',
                'lider_espiritual' => 'Ceremonia Familiar',
                'cementerio_destino' => 'Crematorio Parque del Sendero',
                'monto_total' => 1890000,
                'saldo_pendiente' => 0,
                'estado' => 'Finalizado',
                'etapa_traslado' => 'completado',
                'hora_salida' => '15:30',
                'prevision' => 'AFP PlanVital',
                'monto_cuota' => 592500,
                'estado_cuota' => 'Liquidada / Pagada',
                'pase_ok' => true,
            ],
            [
                'cliente_rut' => '12.987.654-1',
                'cliente_nombre' => 'Jorge Luis Calfuqueo Painequeo',
                'cliente_telefono' => '+56 9 8876 5543',
                'cliente_email' => 'jcalfuqueo@gmail.com',
                'cliente_direccion' => 'Sector Metrenco s/n, Padre Las Casas',
                'difunto_rut' => '6.555.444-2',
                'difunto_nombre' => 'Segundo Manuel Calfuqueo Llancao',
                'fecha_fallecimiento' => now()->subDays(3)->toDateString(),
                'credo' => 'Evangélico',
                'lugar_culto' => 'Templo Evangélico Metrenco',
                'lider_espiritual' => 'Pastor David Huenumán',
                'cementerio_destino' => 'Cementerio Indígena Metrenco',
                'monto_total' => 1070000,
                'saldo_pendiente' => 0,
                'estado' => 'Finalizado',
                'etapa_traslado' => 'completado',
                'hora_salida' => '11:00',
                'prevision' => 'IPS',
                'monto_cuota' => 1070000,
                'estado_cuota' => 'Liquidada / Pagada',
                'pase_ok' => true,
            ],
            [
                'cliente_rut' => '18.345.678-0',
                'cliente_nombre' => 'Camila Belén Orellana Bustos',
                'cliente_telefono' => '+56 9 7123 6678',
                'cliente_email' => 'corellana.b@gmail.com',
                'cliente_direccion' => 'Calle Las Heras #720, Temuco',
                'difunto_rut' => '9.222.333-4',
                'difunto_nombre' => 'Elena del Carmen Bustos Riquelme',
                'fecha_fallecimiento' => now()->subDays(2)->toDateString(),
                'credo' => 'Católico',
                'lugar_culto' => 'Parroquia Perpetuo Socorro, Temuco',
                'lider_espiritual' => 'Padre Esteban Alarcón',
                'cementerio_destino' => 'Cementerio General de Temuco',
                'monto_total' => 1520000,
                'saldo_pendiente' => 0,
                'estado' => 'Finalizado',
                'etapa_traslado' => 'completado',
                'hora_salida' => '16:30',
                'prevision' => 'AFP Cuprum',
                'monto_cuota' => 592500,
                'estado_cuota' => 'Liquidada / Pagada',
                'pase_ok' => true,
            ],
            [
                'cliente_rut' => '11.654.321-7',
                'cliente_nombre' => 'Sergio Antonio Garrido Pincheira',
                'cliente_telefono' => '+56 9 9876 1234',
                'cliente_email' => 'sgarrido@yahoo.es',
                'cliente_direccion' => 'Población San Antonio, Calle Valdivia #310, Temuco',
                'difunto_rut' => '5.444.333-1',
                'difunto_nombre' => 'Osvaldo Antonio Garrido Vera',
                'fecha_fallecimiento' => now()->subDay()->toDateString(),
                'credo' => 'Católico',
                'lugar_culto' => 'Domicilio Particular Familiar',
                'lider_espiritual' => 'Padre Francisco Molina',
                'cementerio_destino' => 'Cementerio Parque del Sendero, Temuco',
                'monto_total' => 1390000,
                'saldo_pendiente' => 0,
                'estado' => 'Finalizado',
                'etapa_traslado' => 'completado',
                'hora_salida' => '14:00',
                'prevision' => 'AFP Provida',
                'monto_cuota' => 592500,
                'estado_cuota' => 'En Trámite',
                'pase_ok' => true,
            ],
            [
                'cliente_rut' => '19.012.345-6',
                'cliente_nombre' => 'Valentina Sofía Muñoz Salgado',
                'cliente_telefono' => '+56 9 6543 2109',
                'cliente_email' => 'vmunoz.salgado@gmail.com',
                'cliente_direccion' => 'Fundo El Carmen, Los Avellanos #512, Temuco',
                'difunto_rut' => '7.111.888-9',
                'difunto_nombre' => 'Carlos Alberto Salgado Méndez',
                'fecha_fallecimiento' => now()->toDateString(),
                'credo' => 'Evangélico',
                'lugar_culto' => 'Iglesia Alianza Cristiana y Misionera, Temuco',
                'lider_espiritual' => 'Pastor Andrés Castillo',
                'cementerio_destino' => 'Cementerio Monte Verde, Temuco',
                'monto_total' => 1450000,
                'saldo_pendiente' => 380000,
                'estado' => 'Activo',
                'etapa_traslado' => 'salida',
                'hora_salida' => '10:30', // MAÑANA: CARROZA 02 CON PEDRO SANDOVAL
                'prevision' => 'IPS',
                'monto_cuota' => 1070000,
                'estado_cuota' => 'Ingresada en Previsión',
                'pase_ok' => true,
            ],
            [
                'cliente_rut' => '14.998.776-3',
                'cliente_nombre' => 'Cristian Eduardo Navarrete Ortiz',
                'cliente_telefono' => '+56 9 8234 5671',
                'cliente_email' => 'cnavarrete@gmail.com',
                'cliente_direccion' => 'Calle Lautaro #980, Temuco',
                'difunto_rut' => '6.777.888-5',
                'difunto_nombre' => 'Teresa de Jesús Ortiz Sandoval',
                'fecha_fallecimiento' => now()->toDateString(),
                'credo' => 'Católico',
                'lugar_culto' => 'Catedral de Temuco',
                'lider_espiritual' => 'Padre Juan Carlos Rojas',
                'cementerio_destino' => 'Cementerio General de Temuco',
                'monto_total' => 1750000,
                'saldo_pendiente' => 1157500,
                'estado' => 'Activo',
                'etapa_traslado' => 'salida',
                'hora_salida' => '15:00', // TARDE: CARROZA 01 CON CARLOS MUÑOZ
                'prevision' => 'AFP Habitat',
                'monto_cuota' => 592500,
                'estado_cuota' => 'Pendiente Documentos',
                'pase_ok' => false,
            ],
        ];

        foreach ($clientesNuevos as $index => $item) {
            $cliente = ClienteContratante::firstOrCreate(
                ['rut' => $item['cliente_rut']],
                [
                    'nombre_completo' => $item['cliente_nombre'],
                    'telefono' => $item['cliente_telefono'],
                    'email' => $item['cliente_email'],
                    'direccion' => $item['cliente_direccion'],
                ]
            );

            $difunto = Difunto::firstOrCreate(
                ['rut_difunto' => $item['difunto_rut']],
                [
                    'nombre_completo' => $item['difunto_nombre'],
                    'fecha_fallecimiento' => $item['fecha_fallecimiento'],
                    'credo' => $item['credo'],
                    'escolaridad' => 'Media Completa',
                    'ultimo_oficio' => 'Pensionado / Jubilado',
                    'lugar_fallecimiento_tipo' => 'Hospital Dr. Hernán Henríquez Aravena',
                    'lugar_culto' => $item['lugar_culto'],
                    'lider_espiritual' => $item['lider_espiritual'],
                    'cementerio_destino' => $item['cementerio_destino'],
                ]
            );

            if (! ServicioFunerario::where('difunto_id', $difunto->id)->exists()) {
                $folioNumero = 1050 + $index;
                $urnaAsignada = $urnasLista[$index % count($urnasLista)];
                $vehiculoAsignado = $vehiculosLista[$index % count($vehiculosLista)];
                $choferAsignado = $choferesLista[$index % count($choferesLista)];

                $servicio = ServicioFunerario::create([
                    'folio' => '#'.$folioNumero,
                    'cliente_id' => $cliente->id,
                    'difunto_id' => $difunto->id,
                    'urna_id' => $urnaAsignada->id,
                    'vehiculo_id' => $vehiculoAsignado->id,
                    'sala_id' => $salaBase?->id,
                    'chofer_id' => $choferAsignado->id,
                    'fecha_inicio' => $item['fecha_fallecimiento'],
                    'hora_salida' => $item['hora_salida'],
                    'direccion_velatorio' => $item['lugar_culto'],
                    'etapa_traslado' => $item['etapa_traslado'],
                    'estado' => $item['estado'],
                    'monto_total' => $item['monto_total'],
                    'saldo_pendiente' => $item['saldo_pendiente'],
                    'institucion_prevision' => $item['prevision'],
                    'monto_cuota_mortuoria' => $item['monto_cuota'],
                    'estado_tramite_cuota' => $item['estado_cuota'],
                    'fecha_ingreso_tramite' => now()->subDays(max(0, 12 - $index)),
                    'doc_inscripcion_civil' => $item['pase_ok'],
                    'doc_pase_sepultacion' => $item['pase_ok'],
                    'nro_inscripcion_registro_civil' => $item['pase_ok'] ? 'TEM-2026-'.(5400 + $index) : null,
                    'circunscripcion_registro_civil' => 'Temuco',
                    'observaciones' => "Expediente con convenio previsional {$item['prevision']} registrado en Casa Central.",
                ]);

                LibroCondolencias::firstOrCreate(
                    ['servicio_id' => $servicio->id],
                    [
                        'codigo_qr_token' => 'CRISTO-REY-'.$servicio->id.'-'.strtoupper(Str::random(6)),
                        'activo' => true,
                    ]
                );
            }
        }
    }
}
