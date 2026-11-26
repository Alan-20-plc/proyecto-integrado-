<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Campos de Cuota Mortuoria y Costos de Proveedores en servicios_funerarios
        Schema::table('servicios_funerarios', function (Blueprint $table) {
            if (! Schema::hasColumn('servicios_funerarios', 'institucion_prevision')) {
                $table->string('institucion_prevision')->nullable()->default('IPS')->after('tipo_plan');
            }
            if (! Schema::hasColumn('servicios_funerarios', 'monto_cuota_mortuoria')) {
                $table->decimal('monto_cuota_mortuoria', 12, 2)->default(0)->after('institucion_prevision');
            }
            if (! Schema::hasColumn('servicios_funerarios', 'estado_tramite_cuota')) {
                $table->string('estado_tramite_cuota')->default('Pendiente Documentos')->after('monto_cuota_mortuoria');
            }
            if (! Schema::hasColumn('servicios_funerarios', 'fecha_ingreso_tramite')) {
                $table->date('fecha_ingreso_tramite')->nullable()->after('estado_tramite_cuota');
            }
            // Costos de proveedores para cálculo de utilidad real
            if (! Schema::hasColumn('servicios_funerarios', 'costo_urna')) {
                $table->decimal('costo_urna', 12, 2)->default(0)->after('monto_total');
            }
            if (! Schema::hasColumn('servicios_funerarios', 'costo_cementerio_crematorio')) {
                $table->decimal('costo_cementerio_crematorio', 12, 2)->default(0)->after('costo_urna');
            }
            if (! Schema::hasColumn('servicios_funerarios', 'costo_flores')) {
                $table->decimal('costo_flores', 12, 2)->default(0)->after('costo_cementerio_crematorio');
            }
            if (! Schema::hasColumn('servicios_funerarios', 'costo_otros_proveedores')) {
                $table->decimal('costo_otros_proveedores', 12, 2)->default(0)->after('costo_flores');
            }
        });

        // 2. Control de Vencimiento Documental y Kilometraje en vehiculos
        Schema::table('vehiculos', function (Blueprint $table) {
            if (! Schema::hasColumn('vehiculos', 'revision_tecnica_vence')) {
                $table->date('revision_tecnica_vence')->nullable()->after('estado');
            }
            if (! Schema::hasColumn('vehiculos', 'permiso_circulacion_vence')) {
                $table->date('permiso_circulacion_vence')->nullable()->after('revision_tecnica_vence');
            }
            if (! Schema::hasColumn('vehiculos', 'seguro_soap_vence')) {
                $table->date('seguro_soap_vence')->nullable()->after('permiso_circulacion_vence');
            }
            if (! Schema::hasColumn('vehiculos', 'kilometraje')) {
                $table->integer('kilometraje')->default(120000)->after('seguro_soap_vence');
            }
            if (! Schema::hasColumn('vehiculos', 'proximo_cambio_aceite_km')) {
                $table->integer('proximo_cambio_aceite_km')->default(125000)->after('kilometraje');
            }
        });

        // 3. Portal familiar y Velas Virtuales en libros_condolencias
        Schema::table('libros_condolencias', function (Blueprint $table) {
            if (! Schema::hasColumn('libros_condolencias', 'velas_virtuales')) {
                $table->integer('velas_virtuales')->default(0)->after('activo');
            }
            if (! Schema::hasColumn('libros_condolencias', 'hora_responso')) {
                $table->string('hora_responso')->nullable()->after('velas_virtuales');
            }
            if (! Schema::hasColumn('libros_condolencias', 'mapa_url')) {
                $table->string('mapa_url')->nullable()->after('hora_responso');
            }
        });
    }

    public function down(): void
    {
        Schema::table('servicios_funerarios', function (Blueprint $table) {
            $table->dropColumn([
                'institucion_prevision',
                'monto_cuota_mortuoria',
                'estado_tramite_cuota',
                'fecha_ingreso_tramite',
                'costo_urna',
                'costo_cementerio_crematorio',
                'costo_flores',
                'costo_otros_proveedores',
            ]);
        });

        Schema::table('vehiculos', function (Blueprint $table) {
            $table->dropColumn([
                'revision_tecnica_vence',
                'permiso_circulacion_vence',
                'seguro_soap_vence',
                'kilometraje',
                'proximo_cambio_aceite_km',
            ]);
        });

        Schema::table('libros_condolencias', function (Blueprint $table) {
            $table->dropColumn([
                'velas_virtuales',
                'hora_responso',
                'mapa_url',
            ]);
        });
    }
};
