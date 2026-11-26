<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('egresos_caja', function (Blueprint $table) {
            $table->id();
            $table->string('numero_egreso')->unique(); // EGR-2026-0001
            $table->decimal('monto', 12, 2);
            $table->string('motivo'); // 'Peaje', 'Petróleo / Combustible', 'Imprevisto Fuera de Temuco'
            $table->string('destino'); // Ej: Curacautín, Victoria, Loncoche
            $table->foreignId('autorizado_por')->constrained('users');
            $table->text('detalle')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('egresos_caja');
    }
};
