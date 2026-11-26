<?php

namespace Tests\Feature;

use App\Models\ClienteContratante;
use App\Models\Difunto;
use App\Models\DocumentoPapeleo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class NormalizarRutsCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_dry_run_and_execution_normalize_supported_columns_without_deleting_rows(): void
    {
        ClienteContratante::create([
            'rut' => '6.432.198-6',
            'nombre_completo' => 'Contratante de prueba',
            'telefono' => '999999999',
        ]);
        Difunto::create([
            'rut_difunto' => '32.345.678-K',
            'nombre_completo' => 'Difunto de prueba',
            'fecha_fallecimiento' => now()->toDateString(),
        ]);
        Difunto::create([
            'rut_difunto' => 'S/R-123456',
            'nombre_completo' => 'Registro sin RUT',
            'fecha_fallecimiento' => now()->toDateString(),
        ]);
        DocumentoPapeleo::create([
            'titulo' => 'Documento de prueba',
            'tipo_documento' => 'Contrato',
            'rut_asociado' => '12.345.678-K',
            'archivo_path' => 'papeleo/documento.pdf',
        ]);

        $conteosOriginales = [
            'clientes_contratantes' => ClienteContratante::count(),
            'difuntos' => Difunto::count(),
            'documentos_papeleo' => DocumentoPapeleo::count(),
        ];
        $codigoVistaPrevia = Artisan::call('ruts:normalizar', ['--dry-run' => true]);

        $this->assertSame(0, $codigoVistaPrevia);
        $this->assertDatabaseHas('clientes_contratantes', ['rut' => '6.432.198-6']);
        $this->assertDatabaseHas('difuntos', ['rut_difunto' => '32.345.678-K']);
        $this->assertDatabaseHas('documentos_papeleo', ['rut_asociado' => '12.345.678-K']);

        $codigoEjecucion = Artisan::call('ruts:normalizar');

        $this->assertSame(0, $codigoEjecucion);
        $this->assertDatabaseHas('clientes_contratantes', ['rut' => '6432198-6']);
        $this->assertDatabaseHas('difuntos', ['rut_difunto' => '32345678-k']);
        $this->assertDatabaseHas('difuntos', ['rut_difunto' => 'S/R-123456']);
        $this->assertDatabaseHas('documentos_papeleo', ['rut_asociado' => '12345678-k']);
        $this->assertSame($conteosOriginales['clientes_contratantes'], ClienteContratante::count());
        $this->assertSame($conteosOriginales['difuntos'], Difunto::count());
        $this->assertSame($conteosOriginales['documentos_papeleo'], DocumentoPapeleo::count());
    }

    public function test_command_aborts_without_changes_when_normalization_would_create_a_duplicate(): void
    {
        Difunto::create([
            'rut_difunto' => '32.345.678-K',
            'nombre_completo' => 'Primer difunto',
            'fecha_fallecimiento' => now()->toDateString(),
        ]);
        Difunto::create([
            'rut_difunto' => '32345678-k',
            'nombre_completo' => 'Segundo difunto',
            'fecha_fallecimiento' => now()->toDateString(),
        ]);

        $codigoEjecucion = Artisan::call('ruts:normalizar');

        $this->assertSame(1, $codigoEjecucion);
        $this->assertDatabaseHas('difuntos', ['rut_difunto' => '32.345.678-K']);
        $this->assertDatabaseHas('difuntos', ['rut_difunto' => '32345678-k']);
        $this->assertSame(2, Difunto::count());
    }
}
