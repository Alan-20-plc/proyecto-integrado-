<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('urnas', function (Blueprint $table) {
            $table->string('foto_path')->nullable()->after('estado_fabricacion');
        });
    }

    public function down(): void
    {
        Schema::table('urnas', function (Blueprint $table) {
            $table->dropColumn('foto_path');
        });
    }
};
