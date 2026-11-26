<?php

namespace Tests\Feature;

use App\Models\DocumentoPapeleo;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PapeleoControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_store_normalizes_a_valid_formatted_rut(): void
    {
        Storage::fake('public');
        $gerente = User::where('rol', 'gerencia')->firstOrFail();

        $response = $this->actingAs($gerente)->post(route('papeleo.store'), [
            'titulo' => 'Contrato de prueba por RUT',
            'tipo_documento' => 'Contrato',
            'rut_asociado' => '12.345.678-5',
            'fecha_emision' => now()->toDateString(),
            'archivo' => UploadedFile::fake()->create('contrato.pdf', 200, 'application/pdf'),
        ]);

        $response->assertRedirect(route('papeleo.index'));
        $this->assertDatabaseHas('documentos_papeleo', [
            'titulo' => 'Contrato de prueba por RUT',
            'rut_asociado' => '12345678-5',
        ]);
        Storage::disk('public')->assertExists(
            DocumentoPapeleo::where('titulo', 'Contrato de prueba por RUT')->value('archivo_path')
        );
    }

    public function test_search_finds_a_document_using_a_formatted_rut(): void
    {
        DocumentoPapeleo::create([
            'titulo' => 'Contrato de prueba por RUT',
            'tipo_documento' => 'Contrato',
            'rut_asociado' => '12345678-5',
            'fecha_emision' => now()->toDateString(),
            'archivo_path' => 'papeleo/contrato.pdf',
        ]);
        $gerente = User::where('rol', 'gerencia')->firstOrFail();

        $this->actingAs($gerente)
            ->get(route('papeleo.index', ['buscar' => '12.345.678-5']))
            ->assertOk()
            ->assertSee('Contrato de prueba por RUT');
    }

    public function test_store_rejects_an_invalid_associated_rut(): void
    {
        Storage::fake('public');
        $gerente = User::where('rol', 'gerencia')->firstOrFail();

        $response = $this->actingAs($gerente)->post(route('papeleo.store'), [
            'titulo' => 'Contrato con RUT inválido',
            'tipo_documento' => 'Contrato',
            'rut_asociado' => '12.345.678-K',
            'fecha_emision' => now()->toDateString(),
            'archivo' => UploadedFile::fake()->create('contrato.pdf', 200, 'application/pdf'),
        ]);

        $response->assertSessionHasErrors('rut_asociado');
        $this->assertSame(
            'El RUT asociado no es válido. Revise el número y su dígito verificador.',
            session('errors')->getBag('default')->first('rut_asociado')
        );
        $this->assertDatabaseMissing('documentos_papeleo', [
            'titulo' => 'Contrato con RUT inválido',
        ]);
    }
}
