<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('libros_condolencias', function (Blueprint $table) {
            $table->foreignId('plantilla_condolencia_id')
                ->nullable()
                ->after('esquela_ajustes')
                ->constrained('plantillas_condolencia')
                ->nullOnDelete();
            $table->string('esquela_fondo')->nullable()->after('plantilla_condolencia_id');
            $table->string('esquela_tema_fondo')->nullable()->after('esquela_fondo');
            $table->string('esquela_marco_foto', 30)->nullable()->after('esquela_tema_fondo');
            $table->string('esquela_color_acento', 20)->nullable()->after('esquela_marco_foto');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('libros_condolencias', function (Blueprint $table) {
            $table->dropConstrainedForeignId('plantilla_condolencia_id');
            $table->dropColumn([
                'esquela_fondo',
                'esquela_tema_fondo',
                'esquela_marco_foto',
                'esquela_color_acento',
            ]);
        });
    }
};
