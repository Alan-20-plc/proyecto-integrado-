<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('servicios_funerarios', function (Blueprint $table) {
            $table->string('tipo_plan')->nullable();
            $table->json('adicionales')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('servicios_funerarios', function (Blueprint $table) {
            $table->dropColumn(['tipo_plan', 'adicionales']);
        });
    }
};
