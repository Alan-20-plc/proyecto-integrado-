<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('servicios_funerarios', function (Blueprint $table) {
            if (! Schema::hasColumn('servicios_funerarios', 'tipo_cementerio')) {
                $table->string('tipo_cementerio')->default('Municipal')->after('direccion_velatorio');
            }
            if (! Schema::hasColumn('servicios_funerarios', 'nombre_cementerio')) {
                $table->string('nombre_cementerio')->nullable()->after('tipo_cementerio');
            }
            if (! Schema::hasColumn('servicios_funerarios', 'tipo_sepultura')) {
                $table->string('tipo_sepultura')->nullable()->after('nombre_cementerio');
            }
            if (! Schema::hasColumn('servicios_funerarios', 'numero_orden_municipal')) {
                $table->string('numero_orden_municipal')->nullable()->after('tipo_sepultura');
            }
            if (! Schema::hasColumn('servicios_funerarios', 'monto_derechos_cementerio')) {
                $table->decimal('monto_derechos_cementerio', 12, 2)->default(0)->after('numero_orden_municipal');
            }
            if (! Schema::hasColumn('servicios_funerarios', 'tiene_sepultura_propia')) {
                $table->boolean('tiene_sepultura_propia')->default(false)->after('monto_derechos_cementerio');
            }
            if (! Schema::hasColumn('servicios_funerarios', 'sector_sepultura')) {
                $table->string('sector_sepultura')->nullable()->after('tiene_sepultura_propia');
            }
            if (! Schema::hasColumn('servicios_funerarios', 'hora_limite_parque')) {
                $table->string('hora_limite_parque')->nullable()->after('sector_sepultura');
            }
            if (! Schema::hasColumn('servicios_funerarios', 'comprobante_cementerio')) {
                $table->string('comprobante_cementerio')->nullable()->after('hora_limite_parque');
            }
            if (! Schema::hasColumn('servicios_funerarios', 'estado_pago_cementerio')) {
                $table->string('estado_pago_cementerio')->default('Pendiente')->after('comprobante_cementerio');
            }
        });
    }

    public function down(): void
    {
        Schema::table('servicios_funerarios', function (Blueprint $table) {
            $table->dropColumn([
                'tipo_cementerio',
                'nombre_cementerio',
                'tipo_sepultura',
                'numero_orden_municipal',
                'monto_derechos_cementerio',
                'tiene_sepultura_propia',
                'sector_sepultura',
                'hora_limite_parque',
                'comprobante_cementerio',
                'estado_pago_cementerio',
            ]);
        });
    }
};
