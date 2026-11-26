<?php

namespace Tests\Unit;

use App\Models\ServicioFunerario;
use App\Models\Urna;
use App\Models\User;
use App\Models\Vehiculo;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FunerariaCristoReyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * ID Prueba: UNIT-FIN-01
     * Objetivo: Validar que el recálculo reste correctamente los abonos
     * y liquidación de cuota mortuoria AFP / IPS sin saldos negativos.
     */
    public function test_calculo_saldo_deudor_cuota_mortuoria_afp(): void
    {
        $servicio = ServicioFunerario::first();
        $this->assertNotNull($servicio, 'Debe existir al menos un servicio sembrado.');

        $montoInicialTotal = $servicio->monto_total;
        $totalAbonos = $servicio->abonos()->sum('monto');
        $saldoEsperado = max(0, $montoInicialTotal - $totalAbonos);

        $this->assertEquals($saldoEsperado, $servicio->saldo_pendiente);
    }

    /**
     * ID Prueba: UNIT-LOG-02
     * Objetivo: Validar que el sistema impida asignar una Carroza si ya
     * existe un traslado agendado en ese mismo horario.
     */
    public function test_prevencion_solapamiento_carroza_y_sala(): void
    {
        $vehiculo = Vehiculo::where('patente', 'CR-01-24')->first();
        $this->assertNotNull($vehiculo);

        // Validar que intentar agendar el mismo vehículo en la misma fecha arroje conflicto
        $conflicto = ServicioFunerario::validarSolapamiento(
            $vehiculo->id,
            null,
            date('Y-m-d')
        );

        $this->assertNotNull($conflicto, 'El sistema debe detectar el solapamiento del vehículo agendado.');
        $this->assertStringContainsString('ya se encuentra programado', $conflicto);
    }

    /**
     * Prueba: Control de Stock Crítico de Urnas (< 5 unidades)
     */
    public function test_alerta_stock_critico_urnas_menor_a_cinco(): void
    {
        $urnaCritica = Urna::where('categoria', 'Párvulo')->first();
        $this->assertNotNull($urnaCritica);
        $this->assertTrue($urnaCritica->esCritico(), 'La urna con stock menor a 5 debe reportar esCritico = true.');
    }

    /**
     * Prueba: Hoja de Medidas para Fosa del Cementerio (Panteonero)
     */
    public function test_calculo_medidas_fosa_panteonero(): void
    {
        $urna = Urna::first();
        $this->assertNotNull($urna);

        $fosa = $urna->fosa_recomendada;
        $this->assertIsArray($fosa);
        $this->assertGreaterThan($urna->largo_cm ?: 200, $fosa['largo_minimo_cm']);
        $this->assertGreaterThan($urna->ancho_cm ?: 65, $fosa['ancho_minimo_cm']);
        $this->assertGreaterThan(120, $fosa['profundidad_minima_cm']);
    }

    /**
     * Prueba: Control de Ausencias del Personal (Chofer con permiso/licencia)
     */
    public function test_control_ausencias_chofer_permiso_dental(): void
    {
        $choferPermiso = User::where('estado_disponibilidad', 'Permiso Dentista')->first();
        $this->assertNotNull($choferPermiso);
        $this->assertFalse($choferPermiso->estaDisponible(), 'Un chofer con permiso dentista no debe estar disponible para asignación.');
    }
}
