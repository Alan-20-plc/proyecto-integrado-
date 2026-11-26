<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('urnas', function (Blueprint $table) {
            if (! Schema::hasColumn('urnas', 'estado')) {
                $table->string('estado')->default('disponible')->after('precio'); // disponible, preordenada, comprada, dañada
            }
            if (! Schema::hasColumn('urnas', 'dimensiones')) {
                $table->string('dimensiones')->nullable()->after('estado');
            }
            if (! Schema::hasColumn('urnas', 'qr_code')) {
                $table->string('qr_code')->nullable()->after('dimensiones');
            }
            if (! Schema::hasColumn('urnas', 'foto_front')) {
                $table->string('foto_front')->nullable()->after('qr_code');
            }
            if (! Schema::hasColumn('urnas', 'foto_side')) {
                $table->string('foto_side')->nullable()->after('foto_front');
            }
            if (! Schema::hasColumn('urnas', 'foto_open')) {
                $table->string('foto_open')->nullable()->after('foto_side');
            }
            if (! Schema::hasColumn('urnas', 'motivo_baja')) {
                $table->text('motivo_baja')->nullable()->after('foto_open');
            }
            if (! Schema::hasColumn('urnas', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        Schema::table('urnas', function (Blueprint $table) {
            $cols = ['estado', 'dimensiones', 'qr_code', 'foto_front', 'foto_side', 'foto_open', 'motivo_baja'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('urnas', $col)) {
                    $table->dropColumn($col);
                }
            }
            if (Schema::hasColumn('urnas', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};
