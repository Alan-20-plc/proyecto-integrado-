<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('convenios_auspicios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_entidad');
            $table->string('tipo'); // 'Auspicio Deportivo', 'Convenio Sindical', 'Alianza Vecinal'
            $table->string('categoria_detalle')->nullable();
            $table->integer('porcentaje_descuento')->default(10);
            $table->string('beneficio_entregado')->nullable();
            $table->string('dirigente_contacto')->nullable();
            $table->string('telefono_contacto')->nullable();
            $table->date('fecha_vigencia')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('convenios_auspicios');
    }
};
