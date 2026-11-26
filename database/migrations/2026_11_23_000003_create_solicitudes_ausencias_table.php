<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Agregamos días administrativos y permiso nocturno a users si no existen
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'dias_administrativos')) {
                $table->integer('dias_administrativos')->default(6)->after('dias_vacaciones_legales');
            }
            if (! Schema::hasColumn('users', 'permiso_bitacora_nocturna')) {
                $table->boolean('permiso_bitacora_nocturna')->default(false)->after('turno_semanal');
            }
        });

        // Tabla de historial de solicitudes y anexos
        Schema::create('solicitudes_ausencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('tipo'); // 'Vacaciones' o 'Día Administrativo'
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->date('fecha_reincorporacion');
            $table->integer('dias_solicitados');
            $table->integer('dias_restantes');
            $table->foreignId('subrogante_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('estado')->default('Aprobada');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitudes_ausencias');
    }
};
