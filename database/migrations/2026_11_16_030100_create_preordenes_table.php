<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('preordenes')) {
            Schema::create('preordenes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('urna_id')->constrained('urnas')->cascadeOnDelete();
                $table->foreignId('cliente_id')->constrained('clientes_contratantes')->cascadeOnDelete();
                $table->decimal('monto', 12, 2)->default(0);
                $table->enum('estado_pago', ['pendiente', 'anticipado', 'pagado'])->default('anticipado');
                $table->string('metodo_pago')->default('tarjeta_debito'); // tarjeta_credito, tarjeta_debito, efectivo, transferencia
                $table->string('referencia_transaccion')->nullable();
                $table->text('observaciones')->nullable();
                $table->timestamp('fecha_preorden')->useCurrent();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('preordenes');
    }
};
