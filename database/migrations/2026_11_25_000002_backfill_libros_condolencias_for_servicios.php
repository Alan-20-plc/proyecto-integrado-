<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('servicios_funerarios')
            ->select('servicios_funerarios.id')
            ->leftJoin('libros_condolencias', 'libros_condolencias.servicio_id', '=', 'servicios_funerarios.id')
            ->whereNull('libros_condolencias.id')
            ->orderBy('servicios_funerarios.id')
            ->get()
            ->each(function ($servicio): void {
                do {
                    $token = 'CRISTO-REY-'.$servicio->id.'-'.Str::upper(Str::random(12));
                } while (DB::table('libros_condolencias')->where('codigo_qr_token', $token)->exists());

                DB::table('libros_condolencias')->insert([
                    'servicio_id' => $servicio->id,
                    'codigo_qr_token' => $token,
                    'activo' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });
    }

    public function down(): void
    {
        // Existing service books are intentionally preserved on rollback.
    }
};
