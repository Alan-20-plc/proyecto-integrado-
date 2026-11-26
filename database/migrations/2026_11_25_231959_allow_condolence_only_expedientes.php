<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('servicios_funerarios', function (Blueprint $table): void {
            $table->foreignId('cliente_id')->nullable()->change();
            $table->foreignId('urna_id')->nullable()->change();
        });

        Schema::table('difuntos', function (Blueprint $table): void {
            $table->string('rut_difunto')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (
            DB::table('servicios_funerarios')->whereNull('cliente_id')->orWhereNull('urna_id')->exists()
            || DB::table('difuntos')->whereNull('rut_difunto')->exists()
        ) {
            throw new RuntimeException(
                'No se puede revertir esta migración mientras existan expedientes de esquela sin contratante, urna o RUT.'
            );
        }

        Schema::table('servicios_funerarios', function (Blueprint $table): void {
            $table->foreignId('cliente_id')->nullable(false)->change();
            $table->foreignId('urna_id')->nullable(false)->change();
        });

        Schema::table('difuntos', function (Blueprint $table): void {
            $table->string('rut_difunto')->nullable(false)->change();
        });
    }
};
