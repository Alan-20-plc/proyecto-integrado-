<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('difuntos', function (Blueprint $table) {
            $table->string('escolaridad')->nullable()->after('credo');
            $table->string('ultimo_oficio')->nullable()->after('escolaridad');
            $table->string('lugar_fallecimiento_tipo')->nullable()->default('Hospital')->after('ultimo_oficio');
            $table->string('oficio_fiscalia')->nullable()->after('lugar_fallecimiento_tipo');
            $table->string('folio_seremi')->nullable()->after('oficio_fiscalia');
        });

        Schema::table('urnas', function (Blueprint $table) {
            $table->string('material')->nullable()->default('Madera Roble')->after('medida');
            $table->integer('largo_cm')->nullable()->default(200)->after('material');
            $table->integer('ancho_cm')->nullable()->default(65)->after('largo_cm');
            $table->integer('fondo_cm')->nullable()->default(55)->after('ancho_cm');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('estado_disponibilidad')->nullable()->default('Disponible')->after('cargo');
            $table->boolean('vacaciones_delegadas')->default(false)->after('estado_disponibilidad');
        });
    }

    public function down(): void
    {
        Schema::table('difuntos', function (Blueprint $table) {
            $table->dropColumn(['escolaridad', 'ultimo_oficio', 'lugar_fallecimiento_tipo', 'oficio_fiscalia', 'folio_seremi']);
        });

        Schema::table('urnas', function (Blueprint $table) {
            $table->dropColumn(['material', 'largo_cm', 'ancho_cm', 'fondo_cm']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['estado_disponibilidad', 'vacaciones_delegadas']);
        });
    }
};
