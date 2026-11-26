<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('servicios_funerarios', function (Blueprint $table) {
            if (! Schema::hasColumn('servicios_funerarios', 'duracion_minutos')) {
                $table->integer('duracion_minutos')->default(120)->after('hora_salida');
            }
        });

        Schema::table('vehiculos', function (Blueprint $table) {
            if (! Schema::hasColumn('vehiculos', 'notas_mantenimiento')) {
                $table->text('notas_mantenimiento')->nullable()->after('estado');
            }
            if (! Schema::hasColumn('vehiculos', 'historial_mantenimiento')) {
                $table->text('historial_mantenimiento')->nullable()->after('notas_mantenimiento');
            }
        });
    }

    public function down(): void
    {
        Schema::table('servicios_funerarios', function (Blueprint $table) {
            if (Schema::hasColumn('servicios_funerarios', 'duracion_minutos')) {
                $table->dropColumn('duracion_minutos');
            }
        });

        Schema::table('vehiculos', function (Blueprint $table) {
            if (Schema::hasColumn('vehiculos', 'notas_mantenimiento')) {
                $table->dropColumn('notas_mantenimiento');
            }
            if (Schema::hasColumn('vehiculos', 'historial_mantenimiento')) {
                $table->dropColumn('historial_mantenimiento');
            }
        });
    }
};
