<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('servicios_funerarios', function (Blueprint $table) {
            $table->date('fecha_vencimiento')->nullable()->after('saldo_pendiente');
            $table->string('etapa_servicio')->default('Ingreso')->after('etapa_traslado');
            $table->string('comuna')->default('Temuco')->after('direccion_velatorio');
            $table->string('doc_certificado_medico')->nullable()->after('observaciones');
            $table->string('doc_inscripcion_civil')->nullable()->after('doc_certificado_medico');
            $table->string('doc_pase_sepultacion')->nullable()->after('doc_inscripcion_civil');
            $table->string('doc_autorizacion_traslado')->nullable()->after('doc_pase_sepultacion');
        });
    }

    public function down(): void
    {
        Schema::table('servicios_funerarios', function (Blueprint $table) {
            $table->dropColumn([
                'fecha_vencimiento',
                'etapa_servicio',
                'comuna',
                'doc_certificado_medico',
                'doc_inscripcion_civil',
                'doc_pase_sepultacion',
                'doc_autorizacion_traslado',
            ]);
        });
    }
};
