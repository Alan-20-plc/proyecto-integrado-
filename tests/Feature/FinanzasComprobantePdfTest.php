<?php

namespace Tests\Feature;

use App\Models\Comprobante;
use App\Models\ServicioFunerario;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinanzasComprobantePdfTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_finanzas_index_loads_successfully(): void
    {
        $user = User::where('rol', 'gerencia')->first();
        $response = $this->actingAs($user)->get(route('finanzas.index'));
        $response->assertStatus(200);
        $response->assertSee('Control Financiero y Convenios');
        $response->assertSee('Monitor de Cobranzas y Semáforo de Cuotas');
    }

    public function test_comprobante_pdf_generates_successfully(): void
    {
        $user = User::where('rol', 'gerencia')->first();
        $comprobante = Comprobante::first();

        $this->assertNotNull($comprobante, 'Debe existir un comprobante');

        $response = $this->actingAs($user)->get(route('finanzas.comprobante.pdf', $comprobante->id));
        $response->assertStatus(200);
        $this->assertTrue(
            str_contains($response->headers->get('content-type'), 'application/pdf'),
            'El encabezado Content-Type debe ser application/pdf'
        );
    }

    public function test_registrar_abono_genera_comprobante_con_folio_correlativo(): void
    {
        $user = User::where('rol', 'gerencia')->first();
        $servicio = ServicioFunerario::where('saldo_pendiente', '>', 0)->first();

        $saldoAnterior = $servicio->saldo_pendiente;
        $montoAbono = 50000;

        $response = $this->actingAs($user)->post(route('finanzas.abono'), [
            'servicio_id' => $servicio->id,
            'monto' => $montoAbono,
            'medio_pago' => 'Transferencia Bancaria',
            'institucion' => 'Banco Estado',
            'notas' => 'Prueba de correlativo',
        ]);

        $servicio->refresh();
        $this->assertEquals($saldoAnterior - $montoAbono, $servicio->saldo_pendiente);

        $ultimoComprobante = Comprobante::latest('id')->first();
        $this->assertNotNull($ultimoComprobante);
        $this->assertMatchesRegularExpression('/^REC-\d{4}-\d{4}$/', $ultimoComprobante->numero_comprobante);

        // Comprobante recién generado también produce PDF correctamente
        $pdfResponse = $this->actingAs($user)->get(route('finanzas.comprobante.pdf', $ultimoComprobante->id));
        $pdfResponse->assertStatus(200);
    }
}
