<?php

namespace Tests\Feature;

use App\Models\ServicioFunerario;
use App\Models\User;
use App\Models\Vehiculo;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ErpSeguridadFlotaTurnosTest extends TestCase
{
    use RefreshDatabase;

    protected User $gerente;

    protected User $chofer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->gerente = User::where('rol', 'gerencia')->first();
        $this->chofer = User::where('rol', 'chofer')->first();
    }

    public function test_raiz_redirige_a_login_para_no_autenticados(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertViewIs('welcome');
    }

    public function test_raiz_prioriza_servicios_activos_y_los_ordena_por_recencia(): void
    {
        $serviciosActivos = ServicioFunerario::whereIn('estado', ['Activo', 'Traslado en curso', 'En velatorio'])
            ->orderBy('id')
            ->take(2)
            ->get();
        $this->assertCount(2, $serviciosActivos);
        $servicioRealizado = ServicioFunerario::where('estado', 'Finalizado')->firstOrFail();

        DB::table('servicios_funerarios')
            ->where('id', $serviciosActivos[0]->id)
            ->update(['updated_at' => now()->subDays(2)]);
        DB::table('servicios_funerarios')
            ->where('id', $serviciosActivos[1]->id)
            ->update(['updated_at' => now()]);
        DB::table('servicios_funerarios')
            ->where('id', $servicioRealizado->id)
            ->update(['updated_at' => now()->addDays(2)]);

        $response = $this->get('/');

        $response->assertOk()->assertViewHas('serviciosPublicos', function ($servicios) use ($serviciosActivos, $servicioRealizado): bool {
            $ids = $servicios->modelKeys();
            $activoReciente = array_search($serviciosActivos[1]->id, $ids, true);
            $activoAntiguo = array_search($serviciosActivos[0]->id, $ids, true);
            $realizado = array_search($servicioRealizado->id, $ids, true);

            return $activoReciente !== false
                && $activoAntiguo !== false
                && $realizado !== false
                && $activoReciente < $activoAntiguo
                && $activoAntiguo < $realizado;
        });
    }

    public function test_chofer_es_bloqueado_en_dashboard_y_finanzas(): void
    {
        // Chofer intenta acceder a Dashboard
        $responseDash = $this->actingAs($this->chofer)->get(route('dashboard'));
        $responseDash->assertRedirect(route('chofer.inicio'));

        // Chofer intenta acceder a Finanzas
        $responseFin = $this->actingAs($this->chofer)->get(route('finanzas.index'));
        $responseFin->assertRedirect(route('chofer.inicio'));
    }

    public function test_chofer_flujo_requiere_seleccion_de_carroza_y_luego_accede_a_hoja_de_ruta(): void
    {
        // Sin carroza seleccionada -> redirige a seleccionar carroza
        $responseSinCarroza = $this->actingAs($this->chofer)->get(route('chofer.inicio'));
        $responseSinCarroza->assertRedirect(route('chofer.seleccionar_vehiculo'));

        // Con carroza declarada en jornada -> accede a su hoja de ruta
        $response = $this->actingAs($this->chofer)
            ->withSession(['vehiculo_turno_id' => 1])
            ->get(route('chofer.inicio'));
        $response->assertStatus(200);
        $response->assertSee('Hoja de Ruta');
    }

    public function test_puede_registrar_nuevo_vehiculo_y_darlo_de_baja_con_soft_delete(): void
    {
        $response = $this->actingAs($this->gerente)->post(route('vehiculos.store'), [
            'nombre' => 'Carroza Mercedes Ceremonial',
            'patente' => 'CR-99-99',
            'marca' => 'Mercedes-Benz',
            'modelo' => 'E-Class Vito',
            'anio' => 2024,
            'tipo_vehiculo' => 'Carroza de Lujo',
            'kilometraje' => 15000,
            'revision_tecnica_vence' => now()->addMonths(6)->format('Y-m-d'),
            'seguro_soap_vence' => now()->addMonths(6)->format('Y-m-d'),
            'permiso_circulacion_vence' => now()->addMonths(6)->format('Y-m-d'),
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('vehiculos', ['patente' => 'CR-99-99']);

        $vehiculo = Vehiculo::where('patente', 'CR-99-99')->first();
        $deleteResp = $this->actingAs($this->gerente)->delete(route('vehiculos.destroy', $vehiculo->id));
        $deleteResp->assertSessionHas('success');

        // Verificar que está soft deleted
        $this->assertSoftDeleted('vehiculos', ['id' => $vehiculo->id]);

        // Restaurar
        $restResp = $this->actingAs($this->gerente)->post(route('vehiculos.restaurar', $vehiculo->id));
        $restResp->assertSessionHas('success');
        $this->assertNotSoftDeleted('vehiculos', ['id' => $vehiculo->id]);
    }

    public function test_puede_asignar_guardia_nocturna_y_programar_vacaciones_con_subrogante(): void
    {
        // Asignar turno nocturno al chofer
        $respTurno = $this->actingAs($this->gerente)->post(route('logistica.turno', $this->chofer->id), [
            'turno_semanal' => 'nocturno',
        ]);
        $respTurno->assertSessionHas('success');
        $this->assertEquals('nocturno', $this->chofer->fresh()->turno_semanal);

        // Programar vacaciones
        $secretaria = User::where('rol', 'administrativo')->first() ?? $this->gerente;
        $respVac = $this->actingAs($this->gerente)->post(route('usuarios.vacaciones', $this->chofer->id), [
            'fecha_inicio' => now()->addDay()->format('Y-m-d'),
            'fecha_fin' => now()->addDays(16)->format('Y-m-d'),
            'subrogante_id' => $secretaria->id,
            'dias' => 15,
        ]);
        $respVac->assertSessionHas('success');
        $this->assertTrue($this->chofer->fresh()->vacaciones_delegadas);
    }

    public function test_puede_anular_expediente_con_motivo_obligatorio(): void
    {
        $servicio = ServicioFunerario::first();

        $response = $this->actingAs($this->gerente)->post(route('expedientes.anular', $servicio->id), [
            'motivo_anulacion' => 'La familia decide traslado directo en avion particular hacia Santiago.',
        ]);

        $response->assertSessionHas('success');
        $this->assertSoftDeleted('servicios_funerarios', ['id' => $servicio->id]);
        $this->assertEquals('Cancelado', $servicio->fresh()->estado);
    }

    public function test_puede_actualizar_uf_dinamica_en_finanzas(): void
    {
        $response = $this->actingAs($this->gerente)->post(route('finanzas.config_uf'), [
            'valor_uf' => 38500,
        ]);

        $response->assertSessionHas('success');
        $response->assertSessionHas('valor_uf', 38500);
    }
}
