<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Ampliación de Vehículos para CRUD, Baja Lógica y Ficha Técnica
        Schema::table('vehiculos', function (Blueprint $table) {
            if (! Schema::hasColumn('vehiculos', 'deleted_at')) {
                $table->softDeletes();
            }
            if (! Schema::hasColumn('vehiculos', 'marca')) {
                $table->string('marca')->nullable()->default('Mercedes-Benz')->after('nombre');
            }
            if (! Schema::hasColumn('vehiculos', 'modelo')) {
                $table->string('modelo')->nullable()->default('Limusina Ceremonial')->after('marca');
            }
            if (! Schema::hasColumn('vehiculos', 'anio')) {
                $table->integer('anio')->nullable()->default(2022)->after('modelo');
            }
            if (! Schema::hasColumn('vehiculos', 'tipo_vehiculo')) {
                $table->string('tipo_vehiculo')->default('Carroza Oficial')->after('anio');
            }
        });

        // 2. Ampliación de Servicios Funerarios para Segundo Contacto, Checklist Civil, Guardia y SII
        Schema::table('servicios_funerarios', function (Blueprint $table) {
            if (! Schema::hasColumn('servicios_funerarios', 'segundo_contacto_nombre')) {
                $table->string('segundo_contacto_nombre')->nullable()->after('cliente_id');
            }
            if (! Schema::hasColumn('servicios_funerarios', 'segundo_contacto_telefono')) {
                $table->string('segundo_contacto_telefono')->nullable()->after('segundo_contacto_nombre');
            }
            if (! Schema::hasColumn('servicios_funerarios', 'segundo_contacto_parentesco')) {
                $table->string('segundo_contacto_parentesco')->nullable()->after('segundo_contacto_telefono');
            }
            if (! Schema::hasColumn('servicios_funerarios', 'nro_inscripcion_registro_civil')) {
                $table->string('nro_inscripcion_registro_civil')->nullable()->after('doc_inscripcion_civil');
            }
            if (! Schema::hasColumn('servicios_funerarios', 'circunscripcion_registro_civil')) {
                $table->string('circunscripcion_registro_civil')->nullable()->default('Temuco')->after('nro_inscripcion_registro_civil');
            }
            if (! Schema::hasColumn('servicios_funerarios', 'es_guardia_nocturna')) {
                $table->boolean('es_guardia_nocturna')->default(false)->after('hora_salida');
            }
            if (! Schema::hasColumn('servicios_funerarios', 'costo_apoyo_externo_perquenco')) {
                $table->decimal('costo_apoyo_externo_perquenco', 12, 2)->default(0)->after('costo_otros_proveedores');
            }
            if (! Schema::hasColumn('servicios_funerarios', 'motivo_anulacion')) {
                $table->text('motivo_anulacion')->nullable()->after('observaciones');
            }
            if (! Schema::hasColumn('servicios_funerarios', 'numero_boleta_factura_sii')) {
                $table->string('numero_boleta_factura_sii')->nullable()->after('motivo_anulacion');
            }
        });

        // 3. Ampliación de Usuarios para Vacaciones Completas y Turnos 24/7
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'dias_vacaciones_legales')) {
                $table->integer('dias_vacaciones_legales')->default(15)->after('vacaciones_delegadas');
            }
            if (! Schema::hasColumn('users', 'fecha_inicio_vacaciones')) {
                $table->date('fecha_inicio_vacaciones')->nullable()->after('dias_vacaciones_legales');
            }
            if (! Schema::hasColumn('users', 'fecha_fin_vacaciones')) {
                $table->date('fecha_fin_vacaciones')->nullable()->after('fecha_inicio_vacaciones');
            }
            if (! Schema::hasColumn('users', 'subrogante_id')) {
                $table->unsignedBigInteger('subrogante_id')->nullable()->after('fecha_fin_vacaciones');
            }
            if (! Schema::hasColumn('users', 'turno_semanal')) {
                $table->string('turno_semanal')->default('diurno')->after('subrogante_id'); // 'diurno', 'nocturno'
            }
        });
    }

    public function down(): void
    {
        Schema::table('vehiculos', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn(['marca', 'modelo', 'anio', 'tipo_vehiculo']);
        });

        Schema::table('servicios_funerarios', function (Blueprint $table) {
            $table->dropColumn([
                'segundo_contacto_nombre',
                'segundo_contacto_telefono',
                'segundo_contacto_parentesco',
                'nro_inscripcion_registro_civil',
                'circunscripcion_registro_civil',
                'es_guardia_nocturna',
                'costo_apoyo_externo_perquenco',
                'motivo_anulacion',
                'numero_boleta_factura_sii',
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'dias_vacaciones_legales',
                'fecha_inicio_vacaciones',
                'fecha_fin_vacaciones',
                'subrogante_id',
                'turno_semanal',
            ]);
        });
    }
};
