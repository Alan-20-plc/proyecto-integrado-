<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('servicios_funerarios', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('difuntos', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('servicios_funerarios', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('difuntos', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
