<?php

namespace Tests\Feature;

use App\Models\LibroCondolencias;
use App\Models\ServicioFunerario;
use App\Models\User;
use App\Models\Vehiculo;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ScrumMejorasSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MejorasGeminiTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->seed(ScrumMejorasSeeder::class);
        $this->admin = User::where('rol', 'gerencia')->first() ?? User::factory()->create(['rol' => 'gerencia']);
    }

    public function test_calcula_copago_familiar_y_utilidad_neta_correctamente()
    {
        $servicio = ServicioFunerario::first();
        $servicio->update([
            'monto_total' => 1500000,
            'monto_cuota_mortuoria' => 1070000,
            'costo_urna' => 300000,
            'costo_cementerio_crematorio' => 400000,
            'costo_flores' => 50000,
            'costo_otros_proveedores' => 50000,
        ]);

        // Copago = 1.500.000 - 1.070.000 = 430.000
        $this->assertEquals(430000, $servicio->copago_familiar);

        // Costo total = 300.000 + 400.000 + 50.000 + 50.000 = 800.000
        $this->assertEquals(800000, $servicio->costo_total_operativo);

        // Utilidad neta = 1.500.000 - 800.000 = 700.000
        $this->assertEquals(700000, $servicio->utilidad_neta);

        // Margen = 700.000 / 1.500.000 = 46.7%
        $this->assertEquals(46.7, $servicio->margen_utilidad_porcentaje);
    }

    public function test_puede_actualizar_tramite_de_cuota_mortuoria()
    {
        $servicio = ServicioFunerario::first();

        $response = $this->actingAs($this->admin)
            ->post(route('finanzas.cuota', $servicio->id), [
                'institucion_prevision' => 'AFP Habitat',
                'monto_cuota_mortuoria' => 615000,
                'estado_tramite_cuota' => 'Ingresada en Previsión',
                'fecha_ingreso_tramite' => now()->toDateString(),
            ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('servicios_funerarios', [
            'id' => $servicio->id,
            'institucion_prevision' => 'AFP Habitat',
            'monto_cuota_mortuoria' => 615000,
            'estado_tramite_cuota' => 'Ingresada en Previsión',
        ]);
    }

    public function test_detecta_bloqueo_sanitario_si_falta_pase_sepultacion()
    {
        $servicio = ServicioFunerario::first();
        $servicio->update([
            'estado' => 'Activo',
            'doc_pase_sepultacion' => null,
        ]);

        $this->assertTrue($servicio->tiene_bloqueo_sanitario);
        $this->assertNotNull($servicio->detalle_bloqueo_sanitario);

        // Si se adjunta el pase de sepultación, se desbloquea
        $servicio->update([
            'doc_pase_sepultacion' => 'documentos/1/pase_test.pdf',
        ]);
        $this->assertFalse($servicio->tiene_bloqueo_sanitario);
    }

    public function test_puede_encender_vela_virtual_en_portal_familiar()
    {
        $libro = LibroCondolencias::first();
        $velasIniciales = $libro->velas_virtuales;

        $response = $this->post(route('condolencias.vela', $libro->codigo_qr_token));
        $response->assertSessionHas('success');

        $this->assertEquals($velasIniciales + 1, $libro->fresh()->velas_virtuales);
    }

    public function test_puede_actualizar_costos_de_proveedores_en_expediente()
    {
        $servicio = ServicioFunerario::first();

        $response = $this->actingAs($this->admin)
            ->post(route('expedientes.costos', $servicio->id), [
                'costo_urna' => 320000,
                'costo_cementerio_crematorio' => 450000,
                'costo_flores' => 80000,
                'costo_otros_proveedores' => 30000,
            ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('servicios_funerarios', [
            'id' => $servicio->id,
            'costo_urna' => 320000,
            'costo_cementerio_crematorio' => 450000,
        ]);
    }

    public function test_puede_actualizar_documentos_y_kilometraje_de_carroza()
    {
        $vehiculo = Vehiculo::first();

        $response = $this->actingAs($this->admin)
            ->post(route('vehiculos.documentos', $vehiculo->id), [
                'revision_tecnica_vence' => now()->addMonths(6)->toDateString(),
                'seguro_soap_vence' => now()->addMonths(8)->toDateString(),
                'permiso_circulacion_vence' => now()->addMonths(10)->toDateString(),
                'kilometraje' => 135000,
                'proximo_cambio_aceite_km' => 140000,
            ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('vehiculos', [
            'id' => $vehiculo->id,
            'kilometraje' => 135000,
            'proximo_cambio_aceite_km' => 140000,
        ]);
    }

    public function test_calcula_monto_total_con_suplidos_de_cementerio()
    {
        $servicio = ServicioFunerario::first();
        $servicio->update([
            'monto_total' => 1450000,
            'monto_derechos_cementerio' => 180000,
            'tipo_cementerio' => 'Privado - Parque',
            'estado_pago_cementerio' => 'Pagado por Funeraria (Suplido)',
        ]);

        $this->assertEquals(1630000, $servicio->monto_total_con_suplidos);
        $this->assertTrue($servicio->es_parque);
        $this->assertFalse($servicio->es_municipal);
    }

    public function test_puede_actualizar_tramite_de_cementerio_municipal_y_privado()
    {
        $servicio = ServicioFunerario::first();

        // 1. Probar actualización a Municipal
        $response = $this->actingAs($this->admin)
            ->post(route('expedientes.cementerio', $servicio->id), [
                'tipo_cementerio' => 'Municipal',
                'nombre_cementerio' => 'Cementerio General de Temuco',
                'tipo_sepultura' => 'Nicho Temporal (5 Años)',
                'numero_orden_municipal' => 'ORD-MUN-2026-999',
                'monto_derechos_cementerio' => 210000,
                'estado_pago_cementerio' => 'Pagado por Funeraria (Suplido)',
            ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('servicios_funerarios', [
            'id' => $servicio->id,
            'tipo_cementerio' => 'Municipal',
            'nombre_cementerio' => 'Cementerio General de Temuco',
            'numero_orden_municipal' => 'ORD-MUN-2026-999',
            'monto_derechos_cementerio' => 210000,
        ]);

        // 2. Probar actualización a Privado / Parque
        $response2 = $this->actingAs($this->admin)
            ->post(route('expedientes.cementerio', $servicio->id), [
                'tipo_cementerio' => 'Privado - Parque',
                'nombre_cementerio' => 'Parque del Recuerdo Temuco',
                'tiene_sepultura_propia' => '1',
                'sector_sepultura' => 'Sector Los Robles - B12',
                'hora_limite_parque' => '16:30 hrs',
                'monto_derechos_cementerio' => 180000,
                'estado_pago_cementerio' => 'Pagado por Funeraria (Suplido)',
            ]);

        $response2->assertSessionHas('success');
        $this->assertDatabaseHas('servicios_funerarios', [
            'id' => $servicio->id,
            'tipo_cementerio' => 'Privado - Parque',
            'tiene_sepultura_propia' => 1,
            'hora_limite_parque' => '16:30 hrs',
        ]);
    }
}
