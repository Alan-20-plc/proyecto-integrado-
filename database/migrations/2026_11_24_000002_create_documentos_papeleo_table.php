<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documentos_papeleo', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('tipo_documento')->default('Otro'); // Certificado Defunción, Pase Sepultación, Contrato, Asignación IPS/AFP, Otro
            $table->string('rut_asociado')->nullable()->index();
            $table->date('fecha_emision')->nullable()->index();
            $table->string('archivo_path');
            $table->string('nombre_original')->nullable();
            $table->string('mime_type')->nullable();
            $table->text('observaciones')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documentos_papeleo');
    }
};
