<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('libros_condolencias', function (Blueprint $table) {
            $table->string('plantilla_esquela')->nullable()->after('mapa_url');
            $table->string('esquela_titulo')->nullable()->after('plantilla_esquela');
            $table->text('esquela_dedicatoria')->nullable()->after('esquela_titulo');
            $table->string('esquela_foto')->nullable()->after('esquela_dedicatoria');
            $table->string('esquela_lugar_velacion')->nullable()->after('esquela_foto');
            $table->string('esquela_hora_salida')->nullable()->after('esquela_lugar_velacion');
            $table->string('esquela_destino_final')->nullable()->after('esquela_hora_salida');
            $table->string('esquela_fecha_nacimiento')->nullable()->after('esquela_destino_final');
            $table->string('esquela_fecha_fallecimiento')->nullable()->after('esquela_fecha_nacimiento');
            $table->json('esquela_ajustes')->nullable()->after('esquela_fecha_fallecimiento');
        });
    }

    public function down(): void
    {
        Schema::table('libros_condolencias', function (Blueprint $table) {
            $table->dropColumn([
                'plantilla_esquela',
                'esquela_titulo',
                'esquela_dedicatoria',
                'esquela_foto',
                'esquela_lugar_velacion',
                'esquela_hora_salida',
                'esquela_destino_final',
                'esquela_fecha_nacimiento',
                'esquela_fecha_fallecimiento',
                'esquela_ajustes',
            ]);
        });
    }
};
