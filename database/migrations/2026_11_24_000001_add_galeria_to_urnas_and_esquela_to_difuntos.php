<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Ampliación tabla urnas: soporte galería exterior e interior
        Schema::table('urnas', function (Blueprint $table) {
            if (! Schema::hasColumn('urnas', 'foto_exterior')) {
                $table->string('foto_exterior')->nullable()->after('foto_path');
            }
            if (! Schema::hasColumn('urnas', 'foto_interior')) {
                $table->string('foto_interior')->nullable()->after('foto_exterior');
            }
            if (! Schema::hasColumn('urnas', 'galeria_fotos')) {
                $table->text('galeria_fotos')->nullable()->after('foto_interior');
            }
        });

        // 2. Ampliación tabla difuntos: foto del fallecido y plantilla de esquela
        Schema::table('difuntos', function (Blueprint $table) {
            if (! Schema::hasColumn('difuntos', 'foto_difunto')) {
                $table->string('foto_difunto')->nullable()->after('nombre_completo');
            }
            if (! Schema::hasColumn('difuntos', 'plantilla_esquela')) {
                $table->string('plantilla_esquela')->default('clasico_palomas')->after('foto_difunto');
            }
        });
    }

    public function down(): void
    {
        Schema::table('urnas', function (Blueprint $table) {
            $cols = ['foto_exterior', 'foto_interior', 'galeria_fotos'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('urnas', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('difuntos', function (Blueprint $table) {
            $cols = ['foto_difunto', 'plantilla_esquela'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('difuntos', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
