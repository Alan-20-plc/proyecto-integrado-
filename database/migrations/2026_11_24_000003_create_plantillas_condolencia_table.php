<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plantillas_condolencia', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('tema_fondo')->default('dorado'); // nubes, flores, dorado, nocturno, naturaleza
            $table->string('encabezado')->nullable();
            $table->text('mensaje_predeterminado')->nullable();
            $table->string('color_acento', 20)->default('#162E4D');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plantillas_condolencia');
    }
};
