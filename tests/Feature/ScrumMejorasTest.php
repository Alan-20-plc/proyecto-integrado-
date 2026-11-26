<?php

namespace Tests\Feature;

use App\Models\ClienteContratante;
use App\Models\Urna;
use App\Models\User;
use App\Models\Vehiculo;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ScrumMejorasSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScrumMejorasTest extends TestCase
{
    use RefreshDatabase;

    protected User $gerente;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->seed(ScrumMejorasSeeder::class);
        $this->gerente = User::where('rol', 'gerencia')->first();
    }

    /**
     * 1. Test Scrum de Urnas con Semáforo
     */
    public function test_scrum_urnas_vista_accesible_y_muestra_semaforo()
    {
        $response = $this->actingAs($this->gerente)->get(route('urnas.index'));
        $response->assertStatus(200);
        $response->assertSee('Inventario y Fabricación de Ataúdes');
        $response->assertSee('Disponibles');
        $response->assertSee('Preordenadas');
        $response->assertSee('Compradas');
        $response->assertSee('Dañadas');
    }

    /**
     * 2. Test Preorden mediante Abono
     */
    public function test_preorden_con_abono_actualiza_estado_urna_a_preordenada()
    {
        $urna = Urna::create([
            'codigo' => 'URN-TEST-01',
            'nombre_modelo' => 'Urna de Prueba Scrum',
            'categoria' => 'Adulto',
            'precio' => 850000,
            'stock' => 5,
            'estado' => 'disponible',
        ]);

        $cliente = ClienteContratante::first();

        $response = $this->actingAs($this->gerente)->post(route('urnas.preorden', $urna->id), [
            'cliente_id' => $cliente->id,
            'monto' => 100000,
            'tipo_pago' => 'abono',
            'metodo_pago' => 'tarjeta_debito',
            'observaciones' => 'Abono de 100 lucas test',
        ]);

        $response->assertSessionHas('success');
        $urna->refresh();
        $this->assertEquals('preordenada', $urna->estado);
        $this->assertEquals(4, $urna->stock);
    }

    /**
     * 3. Test Calendario de Servicios y Prevención de Solapamiento
     */
    public function test_calendario_bloquea_solapamiento_horario_de_carroza()
    {
        $vehiculo = Vehiculo::first();
        $urna = Urna::first();
        $cliente = ClienteContratante::first();

        // 1er servicio a las 11:00
        $response1 = $this->actingAs($this->gerente)->post(route('servicios.store'), [
            'fecha' => '2026-11-20',
            'hora_salida' => '11:00',
            'duracion_minutos' => 120,
            'cliente_id' => $cliente->id,
            'difunto_nombre' => 'Don Roberto Pruebas',
            'urna_id' => $urna->id,
            'vehiculo_id' => $vehiculo->id,
            'direccion' => 'Calle Blanco 1450',
        ]);
        $response1->assertRedirect(route('servicios.calendario'));

        // 2do servicio a la misma hora con la misma carroza -> debe bloquearse
        $response2 = $this->actingAs($this->gerente)->post(route('servicios.store'), [
            'fecha' => '2026-11-20',
            'hora_salida' => '11:30',
            'duracion_minutos' => 120,
            'cliente_id' => $cliente->id,
            'difunto_nombre' => 'Segundo Servicio Solapado',
            'urna_id' => $urna->id,
            'vehiculo_id' => $vehiculo->id,
            'direccion' => 'Av. Alemania 500',
        ]);

        $response2->assertSessionHasErrors('hora_salida');
    }

    /**
     * 4. Test Seguimiento en Ruta (Supervisión Operativa)
     */
    public function test_monitor_ejecutivo_4k_accesible()
    {
        $response = $this->actingAs($this->gerente)->get(route('monitor.index'));
        $response->assertStatus(200);
        $response->assertSee('Seguimiento en Ruta');
    }

    /**
     * 5. Test Exportación de Inventario a Excel/CSV
     */
    public function test_exportar_urnas_csv_excel()
    {
        $response = $this->actingAs($this->gerente)->get(route('export.urnas'));
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    /**
     * 6. Test Ficha de Carroza en PDF
     */
    public function test_descargar_ficha_carroza_pdf()
    {
        $vehiculo = Vehiculo::first();
        $response = $this->actingAs($this->gerente)->get(route('export.carroza.pdf', $vehiculo->id));
        $response->assertStatus(200);
    }

    /**
     * 7. Test Papelera de Urnas (SoftDeletes)
     */
    public function test_papelera_y_restauracion_de_urnas()
    {
        $urna = Urna::create([
            'codigo' => 'URN-BAJA-99',
            'nombre_modelo' => 'Urna Dañada en Bodega',
            'categoria' => 'Adulto',
            'precio' => 600000,
            'stock' => 1,
            'estado' => 'disponible',
        ]);

        // Enviar a papelera
        $response = $this->actingAs($this->gerente)->post(route('urnas.baja', $urna->id), [
            'accion' => 'papelera',
            'motivo_baja' => 'Astillas en base por caída de camión',
        ]);
        $response->assertRedirect(route('urnas.index'));

        $this->assertSoftDeleted('urnas', ['id' => $urna->id]);

        // Restaurar
        $responseRestaurar = $this->actingAs($this->gerente)->post(route('urnas.restaurar', $urna->id));
        $responseRestaurar->assertRedirect(route('urnas.papelera'));

        $urna->refresh();
        $this->assertFalse($urna->trashed());
    }

    public function test_calendario_normalizes_valid_rut_when_creating_a_service(): void
    {
        $urna = Urna::where('stock', '>', 0)->firstOrFail();

        $response = $this->from(route('servicios.calendario'))
            ->actingAs($this->gerente)
            ->post(route('servicios.store'), [
                'fecha' => now()->addDays(100)->toDateString(),
                'hora_salida' => '13:15',
                'duracion_minutos' => 120,
                'difunto_nombre' => 'Nuevo difunto con RUT formateado',
                'difunto_rut' => '12.345.678-5',
                'urna_id' => $urna->id,
                'direccion' => 'Calle de prueba 123',
            ]);

        $response->assertRedirect(route('servicios.calendario'));
        $this->assertDatabaseHas('difuntos', [
            'rut_difunto' => '12345678-5',
            'nombre_completo' => 'Nuevo difunto con RUT formateado',
        ]);
    }

    public function test_calendario_rejects_an_invalid_rut_with_the_shared_error(): void
    {
        $urna = Urna::where('stock', '>', 0)->firstOrFail();
        $response = $this->from(route('servicios.calendario'))
            ->actingAs($this->gerente)
            ->post(route('servicios.store'), [
                'fecha' => now()->addDays(101)->toDateString(),
                'hora_salida' => '13:15',
                'duracion_minutos' => 120,
                'difunto_nombre' => 'Servicio con RUT inválido',
                'difunto_rut' => '12.345.678-K',
                'urna_id' => $urna->id,
                'direccion' => 'Calle de prueba 123',
            ]);

        $response->assertRedirect(route('servicios.calendario'))
            ->assertSessionHasErrors('difunto_rut');
        $this->assertSame(
            'El RUT del fallecido no es válido. Revise el número y su dígito verificador.',
            session('errors')->getBag('default')->first('difunto_rut')
        );
        $this->assertDatabaseMissing('difuntos', [
            'nombre_completo' => 'Servicio con RUT inválido',
        ]);
    }

    public function test_calendario_rejects_a_duplicate_rut(): void
    {
        $urna = Urna::where('stock', '>', 0)->firstOrFail();

        $response = $this->from(route('servicios.calendario'))
            ->actingAs($this->gerente)
            ->post(route('servicios.store'), [
                'fecha' => now()->addDays(102)->toDateString(),
                'hora_salida' => '13:15',
                'duracion_minutos' => 120,
                'difunto_nombre' => 'Servicio con RUT duplicado',
                'difunto_rut' => '6.432.198-6',
                'urna_id' => $urna->id,
                'direccion' => 'Calle de prueba 123',
            ]);

        $response->assertRedirect(route('servicios.calendario'))
            ->assertSessionHasErrors('difunto_rut');
        $this->assertSame(
            'Ya existe un expediente asociado a ese RUT. No se puede crear otro servicio con el mismo fallecido.',
            session('errors')->getBag('default')->first('difunto_rut')
        );
        $this->assertDatabaseMissing('difuntos', [
            'nombre_completo' => 'Servicio con RUT duplicado',
        ]);
    }
}
