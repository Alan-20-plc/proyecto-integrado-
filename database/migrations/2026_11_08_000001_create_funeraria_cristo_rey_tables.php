<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Clientes contratantes
        Schema::create('clientes_contratantes', function (Blueprint $table) {
            $table->id();
            $table->string('rut')->unique();
            $table->string('nombre_completo');
            $table->string('telefono');
            $table->string('email')->nullable();
            $table->string('direccion')->nullable();
            $table->string('parentesco_habitual')->nullable();
            $table->timestamps();
        });

        // 2. Difuntos
        Schema::create('difuntos', function (Blueprint $table) {
            $table->id();
            $table->string('rut_difunto')->unique();
            $table->string('nombre_completo');
            $table->date('fecha_fallecimiento');
            $table->string('credo')->nullable()->default('Católico');
            $table->string('lugar_culto')->nullable();
            $table->string('lider_espiritual')->nullable();
            $table->string('cementerio_destino')->nullable();
            $table->timestamps();
        });

        // 3. Urnas (Inventario)
        Schema::create('urnas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->string('nombre_modelo');
            $table->string('categoria'); // Parvulo, Adulto, XL
            $table->string('medida')->nullable();
            $table->boolean('es_personalizada')->default(false);
            $table->string('descripcion_personalizada')->nullable();
            $table->integer('stock')->default(0);
            $table->integer('stock_minimo')->default(5);
            $table->decimal('precio', 12, 2)->default(0);
            $table->string('estado_fabricacion')->nullable(); // En bodega, En fabricacion, etc.
            $table->timestamps();
        });

        // 4. Vehiculos
        Schema::create('vehiculos', function (Blueprint $table) {
            $table->id();
            $table->string('patente')->unique();
            $table->string('nombre'); // ej: Carroza 01, Carroza 02
            $table->string('tipo')->default('Carroza');
            $table->string('estado')->default('Disponible'); // Disponible, En traslado, Mantenimiento
            $table->timestamps();
        });

        // 5. Salas velatorias
        Schema::create('salas_velatorias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_sala');
            $table->integer('capacidad')->default(30);
            $table->string('estado')->default('Disponible'); // Disponible, Ocupada, Mantenimiento
            $table->timestamps();
        });

        // 6. Ampliar tabla users con rol y teléfono
        Schema::table('users', function (Blueprint $table) {
            $table->string('rol')->default('administrativo')->after('email'); // gerencia, administrativo, chofer, taller
            $table->string('telefono')->nullable()->after('rol');
            $table->string('cargo')->nullable()->after('telefono');
        });

        // 7. Servicios funerarios (Expedientes)
        Schema::create('servicios_funerarios', function (Blueprint $table) {
            $table->id();
            $table->string('folio')->unique(); // Ej: #1045
            $table->foreignId('cliente_id')->constrained('clientes_contratantes')->cascadeOnDelete();
            $table->foreignId('difunto_id')->constrained('difuntos')->cascadeOnDelete();
            $table->foreignId('urna_id')->constrained('urnas');
            $table->foreignId('vehiculo_id')->nullable()->constrained('vehiculos')->nullOnDelete();
            $table->foreignId('sala_id')->nullable()->constrained('salas_velatorias')->nullOnDelete();
            $table->foreignId('chofer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('fecha_inicio');
            $table->string('hora_salida')->nullable();
            $table->string('direccion_velatorio');
            $table->enum('etapa_traslado', ['salida', 'velatorio', 'cementerio', 'completado'])->default('salida');
            $table->enum('estado', ['Activo', 'Traslado en curso', 'En velatorio', 'Finalizado', 'Cancelado'])->default('Activo');
            $table->decimal('monto_total', 12, 2)->default(0);
            $table->decimal('saldo_pendiente', 12, 2)->default(0);
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });

        // 8. Abonos y cuotas mortuorias
        Schema::create('abonos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('servicio_id')->constrained('servicios_funerarios')->cascadeOnDelete();
            $table->decimal('monto', 12, 2);
            $table->string('medio_pago'); // Efectivo, Transferencia, Cuota Mortuoria AFP, Asignación IPS
            $table->string('institucion')->nullable(); // AFP Provida, IPS, etc.
            $table->decimal('saldo_restante', 12, 2);
            $table->dateTime('fecha_abono');
            $table->foreignId('registrado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notas')->nullable();
            $table->timestamps();
        });

        // 9. Comprobantes
        Schema::create('comprobantes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('servicio_id')->constrained('servicios_funerarios')->cascadeOnDelete();
            $table->foreignId('abono_id')->nullable()->constrained('abonos')->nullOnDelete();
            $table->string('numero_comprobante')->unique();
            $table->dateTime('fecha_emision');
            $table->decimal('monto', 12, 2);
            $table->string('detalle')->nullable();
            $table->timestamps();
        });

        // 10. Libro de Condolencias Digital
        Schema::create('libros_condolencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('servicio_id')->unique()->constrained('servicios_funerarios')->cascadeOnDelete();
            $table->string('codigo_qr_token')->unique();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        // 11. Mensajes de Condolencia
        Schema::create('mensajes_condolencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('libro_id')->constrained('libros_condolencias')->cascadeOnDelete();
            $table->string('nombre_visitante');
            $table->string('parentesco')->nullable();
            $table->text('mensaje');
            $table->string('fotografia')->nullable();
            $table->timestamps();
        });

        // 12. Historial de notas y auditoría
        Schema::create('notas_historial', function (Blueprint $table) {
            $table->id();
            $table->foreignId('servicio_id')->constrained('servicios_funerarios')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('descripcion');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notas_historial');
        Schema::dropIfExists('mensajes_condolencias');
        Schema::dropIfExists('libros_condolencias');
        Schema::dropIfExists('comprobantes');
        Schema::dropIfExists('abonos');
        Schema::dropIfExists('servicios_funerarios');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['rol', 'telefono', 'cargo']);
        });
        Schema::dropIfExists('salas_velatorias');
        Schema::dropIfExists('vehiculos');
        Schema::dropIfExists('urnas');
        Schema::dropIfExists('difuntos');
        Schema::dropIfExists('clientes_contratantes');
    }
};
