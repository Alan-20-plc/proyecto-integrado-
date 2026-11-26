<?php

namespace Tests\Feature;

use App\Models\ClienteContratante;
use App\Models\Difunto;
use App\Models\LibroCondolencias;
use App\Models\PlantillaCondolencia;
use App\Models\ServicioFunerario;
use App\Models\Urna;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RoutesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_main_views_load_without_errors(): void
    {
        // 1. Raíz pública (portal de clientes para visitantes sin sesión)
        $this->get('/')->assertStatus(200);

        // 2. Login corporativo (sin sesión)
        $this->get('/login')->assertStatus(200);

        // 4. Iniciar sesión como Gerencia (Don Renato) para probar vistas internas
        $admin = User::where('rol', 'gerencia')->first();
        $this->actingAs($admin);

        // 5. Dashboard Gerencial
        $this->get('/sistema/dashboard')->assertStatus(200);

        // 6. Expedientes Index
        $this->get('/sistema/expedientes')->assertStatus(200);

        // 7. Expedientes Crear
        $this->get('/sistema/expedientes/crear')->assertStatus(200);

        // 8. Expediente Detalle
        $this->get('/sistema/expedientes/1')->assertStatus(200);

        // 9. Inventario
        $this->get('/sistema/inventario')->assertStatus(200);

        // 10. Logística y Tablero Scrum
        $this->get('/sistema/logistica')->assertStatus(200);

        // 11. Usuarios y Control de Roles (RBAC 6 trabajadores)
        $this->get('/sistema/usuarios')->assertStatus(200);

        // 12. Seguimiento en Ruta (Supervisión Operativa)
        $this->get('/sistema/monitor')->assertStatus(200);

        // 13. Vista Móvil Chofer
        $this->get('/sistema/chofer/movil')->assertStatus(200);

        // 14. Finanzas Index
        $this->get('/sistema/finanzas')->assertStatus(200);

        // 15. Formatos internos de condolencias y esquela
        $this->get('/sistema/condolencias')
            ->assertOk()
            ->assertSee('RUT del fallecido')
            ->assertSee('name="rut_fallecido"', false)
            ->assertSee('name="plantilla" value="palomas"', false)
            ->assertSee('data-imagen-fondo="'.asset('images/esquelas/palomas.svg').'"', false)
            ->assertSee('name="esquela_titulo"', false)
            ->assertSee('name="esquela_dedicatoria"', false)
            ->assertSee('name="esquela_foto"', false)
            ->assertSee('name="marco_foto"', false)
            ->assertDontSee('name="plantilla_esquela"', false);

        // 16. Comprobante Oficial de Ingreso
        $this->get('/sistema/finanzas/comprobante/1')->assertStatus(200);

        // 17. Libro de Condolencias Digital
        $this->get('/condolencias/CRISTO-REY-1045-OSSES')->assertStatus(200);

        // 18. Código QR para Velatorio
        $this->get('/sistema/condolencias/qr/1')->assertStatus(200);

        // 18. Ficha Técnica de Medidas para Fosa (Panteonero)
        $this->get('/sistema/expedientes/1/medidas-pdf')->assertStatus(200);

        // 19. Scrum de Urnas con Semáforo
        $this->get('/sistema/urnas')->assertStatus(200);

        // 20. Papelera de Urnas
        $this->get('/sistema/urnas/papelera')->assertStatus(200);

        // 21. Calendario de Servicios
        $this->get('/sistema/servicios/calendario')->assertStatus(200);
        $this->get('/sistema/servicios/calendario/json')->assertStatus(200);

        // 22. Monitor Ejecutivo 4K Don Renato
        $this->get('/sistema/monitor')->assertStatus(200);

        // 23. Exportar Urnas a Excel
        $this->get('/sistema/export/urnas')->assertStatus(200);
    }

    public function test_chofer_cannot_access_finanzas_rbac(): void
    {
        $chofer = User::where('rol', 'chofer')->first();
        $this->actingAs($chofer);

        // Un chofer debe ser bloqueado y redirigido fuera de finanzas
        $response = $this->get('/sistema/finanzas');
        $response->assertStatus(302);
    }

    public function test_ajuste_rapido_stock_inventario(): void
    {
        $admin = User::where('rol', 'gerencia')->first();
        $this->actingAs($admin);

        $urna = Urna::first();
        $stockOriginal = $urna->stock;

        // Sumar 1 unidad
        $this->post("/sistema/inventario/{$urna->id}/ajustar", ['delta' => 1])
            ->assertRedirect();

        $this->assertEquals($stockOriginal + 1, $urna->fresh()->stock);

        // Restar 1 unidad
        $this->post("/sistema/inventario/{$urna->id}/ajustar", ['delta' => -1])
            ->assertRedirect();

        $this->assertEquals($stockOriginal, $urna->fresh()->stock);
    }

    public function test_delegar_vacaciones_segura(): void
    {
        $admin = User::where('rol', 'gerencia')->first();
        $this->actingAs($admin);

        $response = $this->post('/sistema/usuarios/delegar-vacaciones', ['dias' => 14]);
        $response->assertRedirect();
        $response->assertSessionHas('success');
    }

    public function test_internal_esquela_is_saved_and_rendered_on_public_portal(): void
    {
        Storage::fake('public');

        $admin = User::where('rol', 'gerencia')->first();
        $servicio = ServicioFunerario::where('folio', '#1046')->firstOrFail();
        $fondoOriginal = UploadedFile::fake()->image('fondo-palomas.jpg');
        $plantillaGrafica = PlantillaCondolencia::create([
            'nombre' => 'Palomas de paz',
            'tema_fondo' => 'rosas_lirios',
            'encabezado' => 'En memoria',
            'mensaje_predeterminado' => 'Siempre en nuestros corazones.',
            'color_acento' => '#ab7832',
            'imagen_fondo' => $fondoOriginal->store('plantillas_condolencia', 'public'),
        ]);

        $this->actingAs($admin)
            ->post(route('condolencias.esquela'), [
                'servicio_id' => $servicio->id,
                'nombre_fallecido' => $servicio->difunto->nombre_completo,
                'plantilla' => 'custom_'.$plantillaGrafica->id,
                'marco_foto' => 'ovalado_clasico',
                'esquela_titulo' => 'Invitación a despedir',
                'esquela_dedicatoria' => '«Su recuerdo vivirá siempre.»',
                'esquela_foto' => UploadedFile::fake()->image('hernan.jpg'),
                'esquela_lugar_velacion' => 'Velatorio Los Olivos',
                'esquela_hora_salida' => '10:30 hrs hrs',
                'esquela_destino_final' => 'Cementerio de Temuco',
                'esquela_fecha_nacimiento' => '1 DE ENERO DE 1940',
                'esquela_fecha_fallecimiento' => '20 DE NOVIEMBRE DE 2026',
                'foto_tamano' => 175,
                'foto_offset_x' => 13,
                'foto_offset_y' => -8,
                'foto_zoom' => 1.4,
                'foto_pos_x' => 30,
                'foto_pos_y' => 70,
                'fechas_y' => 9,
                'fechas_size' => 14,
                'nombre_y' => -6,
                'nombre_size' => 38,
                'caja_y' => 12,
                'caja_size' => 13,
            ])
            ->assertRedirect(route('condolencias.index'))
            ->assertSessionHas('success', 'Persona y esquela publicadas correctamente en el portal familiar');

        $libro = LibroCondolencias::where('servicio_id', $servicio->id)->firstOrFail();
        $this->assertSame('custom_'.$plantillaGrafica->id, $libro->plantilla_esquela);
        $this->assertSame('Invitación a despedir', $libro->esquela_titulo);
        $this->assertSame('Velatorio Los Olivos', $libro->esquela_lugar_velacion);
        $this->assertSame($plantillaGrafica->id, $libro->plantilla_condolencia_id);
        $this->assertSame('ovalado_clasico', $libro->esquela_marco_foto);
        $this->assertSame('#ab7832', $libro->esquela_color_acento);
        $this->assertSame('rosas_lirios', $libro->esquela_tema_fondo);
        $this->assertSame(175, $libro->esquela_ajustes['foto_tamano']);
        $this->assertSame(13, $libro->esquela_ajustes['foto_offset_x']);
        $this->assertSame(-8, $libro->esquela_ajustes['foto_offset_y']);
        $this->assertSame(1.4, $libro->esquela_ajustes['foto_zoom']);
        $this->assertSame(30, $libro->esquela_ajustes['foto_pos_x']);
        $this->assertSame(70, $libro->esquela_ajustes['foto_pos_y']);
        Storage::disk('public')->assertExists($libro->esquela_fondo);
        Storage::disk('public')->assertExists($libro->esquela_foto);

        $this->get(route('condolencias.index'))
            ->assertOk()
            ->assertViewHas('expedientesJson', fn ($expedientes): bool => $expedientes
                ->firstWhere('id', $servicio->id)['esquela_ajustes']['foto_tamano'] === 175);

        $this->get(route('condolencias.show', $libro->codigo_qr_token))
            ->assertOk()
            ->assertSee('Invitación a despedir')
            ->assertSee('Su recuerdo vivirá siempre.')
            ->assertSee('«Su recuerdo vivirá siempre.»')
            ->assertDontSee('««Su recuerdo vivirá siempre.»»')
            ->assertSee('aspect-[3/4]', false)
            ->assertSee('Funeraria')
            ->assertSee('Cristo Rey')
            ->assertSee(Storage::disk('public')->url($libro->esquela_fondo), false)
            ->assertSee('background-image: url(', false)
            ->assertSee('background-size: cover', false)
            ->assertSee('rounded-[50%]')
            ->assertSee('En memoria')
            ->assertSee('Velatorio Los Olivos')
            ->assertSee('10:30 hrs')
            ->assertDontSee('10:30 hrs hrs')
            ->assertSee(Storage::disk('public')->url($libro->esquela_foto), false)
            ->assertSee('width: 175px', false)
            ->assertSee('height: 217px', false)
            ->assertSee('object-position: 30% 70%', false)
            ->assertSee('transform: scale(1.4)', false)
            ->assertSee('translate(13px, -8px)', false)
            ->assertSee('id="libro-condolencias"', false)
            ->assertSee('id="form-palabras-consuelo"', false);

        $this->post(route('logout'));
        $home = $this->get('/')
            ->assertOk()
            ->assertSee(route('condolencias.show', $libro->codigo_qr_token).'#esquela-conmemorativa-oficial', false)
            ->assertSee(route('condolencias.show', $libro->codigo_qr_token).'#libro-condolencias', false)
            ->assertSee('10:30 hrs')
            ->assertDontSee('10:30 hrs hrs');

        $serviciosPublicos = ServicioFunerario::with('libroCondolencias')
            ->whereIn('estado', ['Activo', 'Traslado en curso', 'En velatorio', 'Finalizado'])
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();

        $this->assertGreaterThan(6, $serviciosPublicos->count());

        foreach ($serviciosPublicos as $servicioPublico) {
            $this->assertNotNull($servicioPublico->libroCondolencias);
            $home->assertSee(route('condolencias.show', $servicioPublico->libroCondolencias->codigo_qr_token), false);
            $home->assertSee(route('condolencias.show', $servicioPublico->libroCondolencias->codigo_qr_token).'#libro-condolencias', false);
        }
    }

    public function test_condolence_form_creates_an_expediente_and_publishes_its_esquela(): void
    {
        Storage::fake('public');

        $admin = User::where('rol', 'gerencia')->first();

        $this->actingAs($admin)
            ->post(route('condolencias.esquela'), [
                'nombre_fallecido' => 'Elena del Carmen Morales',
                'rut_fallecido' => '32.345.678-K',
                'fecha_fallecimiento_expediente' => now()->toDateString(),
                'plantilla' => 'palomas',
                'marco_foto' => 'circular_dorado',
                'esquela_titulo' => 'En memoria de Elena',
                'esquela_dedicatoria' => 'Su amor permanece con nosotros.',
                'esquela_foto' => UploadedFile::fake()->image('elena.jpg'),
                'esquela_lugar_velacion' => 'Capilla Los Olivos',
                'esquela_hora_salida' => '10:30 hrs',
                'esquela_destino_final' => 'Cementerio de Temuco',
            ])
            ->assertRedirect(route('condolencias.index'))
            ->assertSessionHas('success', 'Persona y esquela publicadas correctamente en el portal familiar');

        $index = $this->get(route('condolencias.index'))
            ->assertOk()
            ->assertSee('Persona y esquela publicadas correctamente en el portal familiar');
        $this->assertSame(
            1,
            substr_count($index->getContent(), 'Persona y esquela publicadas correctamente en el portal familiar')
        );

        $difunto = Difunto::where('nombre_completo', 'Elena del Carmen Morales')->firstOrFail();
        $servicio = ServicioFunerario::where('difunto_id', $difunto->id)->firstOrFail();
        $libro = LibroCondolencias::where('servicio_id', $servicio->id)->firstOrFail();

        $this->assertSame('#1060', $servicio->folio);
        $this->assertNull($servicio->cliente_id);
        $this->assertNull($servicio->urna_id);
        $this->assertSame('32345678-k', $difunto->rut_difunto);
        $this->assertSame('Activo', $servicio->estado);
        $this->assertSame('10:30', $servicio->hora_salida);
        $this->assertSame('En memoria de Elena', $libro->esquela_titulo);
        $this->assertSame('Capilla Los Olivos', $libro->esquela_lugar_velacion);
        $this->assertSame('Cementerio de Temuco', $libro->esquela_destino_final);
        Storage::disk('public')->assertExists($libro->esquela_foto);

        $this->actingAs($admin)
            ->get('/sistema/expedientes')
            ->assertOk()
            ->assertSee('Elena del Carmen Morales')
            ->assertSee('#1060');

        $this->get(route('condolencias.show', $libro->codigo_qr_token))
            ->assertOk()
            ->assertSee('En memoria de Elena')
            ->assertSee('Su amor permanece con nosotros.')
            ->assertSee(Storage::disk('public')->url($libro->esquela_foto), false);

        $this->post(route('logout'));
        $this->get('/')
            ->assertOk()
            ->assertSee('Elena del Carmen Morales')
            ->assertSee(route('condolencias.show', $libro->codigo_qr_token).'#esquela-conmemorativa-oficial', false)
            ->assertSee(route('condolencias.show', $libro->codigo_qr_token).'#libro-condolencias', false);
    }

    public function test_publishing_guillermo_with_palomas_places_him_first_and_renders_his_esquela(): void
    {
        Storage::fake('public');

        $admin = User::where('rol', 'gerencia')->first();
        $this->travelTo(now()->addMinute());
        $publicacion = now();

        $this->actingAs($admin)
            ->post(route('condolencias.esquela'), [
                'nombre_fallecido' => 'Guillermo Soto Contreras',
                'rut_fallecido' => '32.345.678-K',
                'fecha_fallecimiento_expediente' => now()->toDateString(),
                'plantilla' => 'palomas',
                'marco_foto' => 'circular_dorado',
                'esquela_titulo' => 'En memoria de Guillermo',
                'esquela_dedicatoria' => 'Su recuerdo vive en su familia.',
                'esquela_foto' => UploadedFile::fake()->image('guillermo.jpg'),
                'esquela_lugar_velacion' => 'Velatorio de Guillermo',
                'esquela_hora_salida' => '10:30',
                'esquela_destino_final' => 'Cementerio Parque',
            ])
            ->assertRedirect(route('condolencias.index'))
            ->assertSessionHas('success', 'Persona y esquela publicadas correctamente en el portal familiar');

        $difunto = Difunto::where('nombre_completo', 'Guillermo Soto Contreras')->firstOrFail();
        $servicio = ServicioFunerario::where('difunto_id', $difunto->id)->firstOrFail();
        $libro = LibroCondolencias::where('servicio_id', $servicio->id)->firstOrFail();

        $this->assertSame('Activo', $servicio->estado);
        $this->assertSame('Velatorio', $servicio->etapa_servicio);
        $this->assertSame('velatorio', $servicio->etapa_traslado);
        $this->assertSame($publicacion->format('Y-m-d H:i:s'), $servicio->updated_at->format('Y-m-d H:i:s'));
        $this->assertSame('palomas', $libro->esquela_tema_fondo);
        $this->assertSame('palomas', $libro->plantilla_esquela);
        $this->assertSame('En memoria de Guillermo', $libro->esquela_titulo);
        Storage::disk('public')->assertExists($libro->esquela_fondo);
        Storage::disk('public')->assertExists($libro->esquela_foto);

        $this->post(route('logout'));

        $this->get('/')
            ->assertOk()
            ->assertViewHas('serviciosPublicos', fn ($servicios): bool => $servicios->first()?->id === $servicio->id)
            ->assertSeeInOrder([
                $servicio->folio,
                'En Velatorio / Activo',
                'Guillermo Soto Contreras',
                'Velatorio de Guillermo',
                '10:30 hrs',
                'Cementerio Parque',
            ])
            ->assertSee(route('condolencias.show', $libro->codigo_qr_token).'#esquela-conmemorativa-oficial', false);

        $this->get(route('condolencias.show', $libro->codigo_qr_token))
            ->assertOk()
            ->assertSee('aspect-[3/4]', false)
            ->assertSee(Storage::disk('public')->url($libro->esquela_fondo), false)
            ->assertSee('background-image: url(', false)
            ->assertSee('background-size: cover', false)
            ->assertSee('Renato Osses')
            ->assertSee('En memoria de Guillermo')
            ->assertSee('Su recuerdo vive en su familia.')
            ->assertDontSee('Ha partido a la presencia del Señor')
            ->assertDontSee('El Señor es mi pastor')
            ->assertSee('Velatorio de Guillermo')
            ->assertSee('10:30 hrs')
            ->assertSee('Cementerio Parque')
            ->assertSee(Storage::disk('public')->url($libro->esquela_foto), false);
    }

    public function test_legacy_palomas_esquela_renders_its_graphic_background_without_generic_copy(): void
    {
        $servicio = ServicioFunerario::where('folio', '#1054')->firstOrFail();
        $libro = LibroCondolencias::where('servicio_id', $servicio->id)->firstOrFail();
        $libro->update([
            'plantilla_esquela' => 'clasico_palomas',
            'esquela_tema_fondo' => 'palomas',
            'esquela_fondo' => null,
            'esquela_titulo' => 'Ha partido a la presencia del Señor',
            'esquela_dedicatoria' => null,
        ]);

        $this->get(route('condolencias.show', $libro->codigo_qr_token))
            ->assertOk()
            ->assertSee(asset('images/esquelas/palomas.svg'), false)
            ->assertSee('background-image: url(', false)
            ->assertSee('En Memoria de')
            ->assertDontSee('Ha partido a la presencia del Señor')
            ->assertDontSee('El Señor es mi pastor')
            ->assertSee('aspect-[3/4]', false);
    }

    public function test_unconfigured_esquela_keeps_the_generic_fallback(): void
    {
        $libro = LibroCondolencias::where('codigo_qr_token', 'CRISTO-REY-1045-OSSES')->firstOrFail();
        $libro->update([
            'plantilla_condolencia_id' => null,
            'plantilla_esquela' => null,
            'esquela_tema_fondo' => null,
            'esquela_fondo' => null,
            'esquela_titulo' => null,
            'esquela_dedicatoria' => null,
            'esquela_foto' => null,
            'esquela_marco_foto' => null,
            'esquela_color_acento' => null,
            'esquela_lugar_velacion' => null,
            'esquela_hora_salida' => null,
            'esquela_destino_final' => null,
            'esquela_fecha_nacimiento' => null,
            'esquela_fecha_fallecimiento' => null,
        ]);
        $libro->servicio->difunto?->update(['plantilla_esquela' => '']);

        $this->get(route('condolencias.show', $libro->codigo_qr_token))
            ->assertOk()
            ->assertSee('Ha partido a la presencia del Señor')
            ->assertSee('El Señor es mi pastor')
            ->assertSee('bg-marmol-suave', false);
    }

    public function test_publishing_an_existing_expediente_reactivates_it_and_updates_its_timestamp(): void
    {
        $admin = User::where('rol', 'gerencia')->first();
        $servicio = ServicioFunerario::where('estado', 'Finalizado')->firstOrFail();
        $this->travelTo(now()->addMinute());
        $publicacion = now();

        $this->actingAs($admin)
            ->post(route('condolencias.esquela'), [
                'servicio_id' => $servicio->id,
                'nombre_fallecido' => $servicio->difunto->nombre_completo,
                'plantilla' => 'palomas',
                'marco_foto' => 'circular_dorado',
                'esquela_titulo' => 'Esquela actualizada',
            ])
            ->assertRedirect(route('condolencias.index'));

        $servicioActualizado = $servicio->fresh();
        $this->assertSame('Activo', $servicioActualizado->estado);
        $this->assertSame('Velatorio', $servicioActualizado->etapa_servicio);
        $this->assertSame('velatorio', $servicioActualizado->etapa_traslado);
        $this->assertSame($publicacion->format('Y-m-d H:i:s'), $servicioActualizado->updated_at->format('Y-m-d H:i:s'));

        $this->post(route('logout'));

        $this->get('/')
            ->assertOk()
            ->assertViewHas('serviciosPublicos', fn ($servicios): bool => $servicios->first()?->id === $servicio->id);
    }

    public function test_editing_a_published_esquela_updates_the_same_public_record(): void
    {
        Storage::fake('public');

        $admin = User::where('rol', 'gerencia')->first();
        $servicio = ServicioFunerario::where('folio', '#1046')->firstOrFail();
        $fondoPlantilla = UploadedFile::fake()->image('fondo-esquela.jpg');
        $plantillaGrafica = PlantillaCondolencia::create([
            'nombre' => 'Fondo de despedida',
            'tema_fondo' => 'rosas_lirios',
            'encabezado' => 'En memoria',
            'mensaje_predeterminado' => 'Con cariño.',
            'color_acento' => '#ab7832',
            'imagen_fondo' => $fondoPlantilla->store('plantillas_condolencia', 'public'),
        ]);

        $this->actingAs($admin);

        $this->post(route('condolencias.esquela'), [
            'servicio_id' => $servicio->id,
            'nombre_fallecido' => $servicio->difunto->nombre_completo,
            'plantilla' => 'custom_'.$plantillaGrafica->id,
            'marco_foto' => 'circular_dorado',
            'esquela_titulo' => 'Título anterior',
            'esquela_dedicatoria' => 'Mensaje anterior.',
            'esquela_foto' => UploadedFile::fake()->image('foto-anterior.jpg'),
            'esquela_lugar_velacion' => 'Velatorio anterior',
            'esquela_hora_salida' => '10:00',
            'esquela_destino_final' => 'Cementerio anterior',
        ])->assertRedirect(route('condolencias.index'));

        $libroInicial = LibroCondolencias::where('servicio_id', $servicio->id)->firstOrFail();
        $libroInicialId = $libroInicial->id;
        $codigoQrToken = $libroInicial->codigo_qr_token;

        $this->post(route('condolencias.esquela'), [
            'servicio_id' => $servicio->id,
            'nombre_fallecido' => $servicio->difunto->nombre_completo,
            'plantilla' => 'custom_'.$plantillaGrafica->id,
            'marco_foto' => 'ovalado_clasico',
            'esquela_titulo' => 'Título actualizado',
            'esquela_dedicatoria' => 'Mensaje actualizado.',
            'esquela_foto' => UploadedFile::fake()->image('foto-actualizada.jpg'),
            'esquela_lugar_velacion' => 'Velatorio actualizado',
            'esquela_hora_salida' => '11:30',
            'esquela_destino_final' => 'Cementerio actualizado',
        ])->assertRedirect(route('condolencias.index'));

        $libroActualizado = LibroCondolencias::where('servicio_id', $servicio->id)->firstOrFail();

        $this->assertSame(1, LibroCondolencias::where('servicio_id', $servicio->id)->count());
        $this->assertSame($libroInicialId, $libroActualizado->id);
        $this->assertSame($codigoQrToken, $libroActualizado->codigo_qr_token);
        $this->assertSame('Título actualizado', $libroActualizado->esquela_titulo);
        $this->assertSame('Mensaje actualizado.', $libroActualizado->esquela_dedicatoria);
        $this->assertSame('Velatorio actualizado', $libroActualizado->esquela_lugar_velacion);
        $this->assertSame('11:30', $libroActualizado->esquela_hora_salida);
        $this->assertSame('Cementerio actualizado', $libroActualizado->esquela_destino_final);
        $this->assertSame('ovalado_clasico', $libroActualizado->esquela_marco_foto);

        $this->get(route('condolencias.show', $codigoQrToken))
            ->assertOk()
            ->assertSee('Título actualizado')
            ->assertDontSee('Título anterior')
            ->assertSee('Mensaje actualizado.')
            ->assertSee('Velatorio actualizado')
            ->assertSee('11:30 hrs')
            ->assertSee('Cementerio actualizado')
            ->assertSee(Storage::disk('public')->url($libroActualizado->esquela_fondo), false)
            ->assertSee(Storage::disk('public')->url($libroActualizado->esquela_foto), false)
            ->assertSee('rounded-[50%]');
    }

    public function test_condolence_form_requires_a_death_date_when_creating_an_expediente(): void
    {
        $admin = User::where('rol', 'gerencia')->first();

        $this->actingAs($admin)
            ->from(route('condolencias.index'))
            ->post(route('condolencias.esquela'), [
                'nombre_fallecido' => 'Persona sin fecha',
                'plantilla' => 'palomas',
                'marco_foto' => 'circular_dorado',
            ])
            ->assertRedirect(route('condolencias.index'))
            ->assertSessionHasErrors('fecha_fallecimiento_expediente');

        $this->assertDatabaseMissing('difuntos', [
            'nombre_completo' => 'Persona sin fecha',
        ]);
    }

    public function test_condolence_form_rejects_an_invalid_rut_with_a_spanish_error(): void
    {
        $admin = User::where('rol', 'gerencia')->first();

        $response = $this->actingAs($admin)
            ->from(route('condolencias.index'))
            ->post(route('condolencias.esquela'), [
                'nombre_fallecido' => 'Persona con RUT inválido',
                'rut_fallecido' => '12.345.678-K',
                'fecha_fallecimiento_expediente' => now()->toDateString(),
                'plantilla' => 'palomas',
                'marco_foto' => 'circular_dorado',
            ]);

        $response->assertRedirect(route('condolencias.index'))
            ->assertSessionHasErrors('rut_fallecido');
        $this->assertSame(
            'El RUT del fallecido no es válido. Revise el número y su dígito verificador.',
            session('errors')->getBag('default')->first('rut_fallecido')
        );
        $this->assertDatabaseMissing('difuntos', [
            'nombre_completo' => 'Persona con RUT inválido',
        ]);
    }

    public function test_condolence_form_rejects_a_rut_that_belongs_to_an_archived_expediente(): void
    {
        $admin = User::where('rol', 'gerencia')->first();
        $difunto = Difunto::create([
            'rut_difunto' => '32.345.678-K',
            'nombre_completo' => 'Registro archivado',
            'fecha_fallecimiento' => now()->toDateString(),
        ]);
        $difunto->delete();

        $response = $this->actingAs($admin)
            ->from(route('condolencias.index'))
            ->post(route('condolencias.esquela'), [
                'nombre_fallecido' => 'Intento duplicado',
                'rut_fallecido' => '32345678-k',
                'fecha_fallecimiento_expediente' => now()->toDateString(),
                'plantilla' => 'palomas',
                'marco_foto' => 'circular_dorado',
            ]);

        $response->assertRedirect(route('condolencias.index'))
            ->assertSessionHasErrors('rut_fallecido');
        $this->assertSame(
            'Ya existe un expediente asociado a ese RUT. Seleccione el expediente existente en el paso 3.',
            session('errors')->getBag('default')->first('rut_fallecido')
        );
        $this->assertDatabaseMissing('difuntos', [
            'nombre_completo' => 'Intento duplicado',
        ]);
    }

    public function test_expediente_form_normalizes_a_valid_formatted_rut_before_saving(): void
    {
        $admin = User::where('rol', 'gerencia')->first();
        $urna = Urna::where('stock', '>', 0)->firstOrFail();
        ClienteContratante::create([
            'rut' => '6432198-6',
            'nombre_completo' => 'Cliente previo con RUT canónico',
            'telefono' => '988888888',
        ]);
        $conteoClientes = ClienteContratante::count();

        $response = $this->actingAs($admin)
            ->post(route('expedientes.store'), [
                'cliente_rut' => '6.432.198-6',
                'cliente_nombre' => 'Cliente de prueba',
                'cliente_telefono' => '999999999',
                'cliente_parentesco' => 'Hija',
                'difunto_rut' => '32.345.678-K',
                'difunto_nombre' => 'Persona expediente normalizado',
                'fecha_fallecimiento' => now()->toDateString(),
                'credo' => 'Católico',
                'cementerio_destino' => 'Cementerio de Temuco',
                'urna_id' => $urna->id,
                'fecha_inicio' => now()->addDays(30)->toDateString(),
                'hora_salida' => '15:00',
                'direccion_velatorio' => 'Velatorio Cristo Rey',
                'tipo_plan' => 'Servicio Completo AFP',
                'monto_total' => 1450000,
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('difuntos', [
            'rut_difunto' => '32345678-k',
            'nombre_completo' => 'Persona expediente normalizado',
        ]);
        $this->assertDatabaseHas('clientes_contratantes', [
            'rut' => '6432198-6',
            'nombre_completo' => 'Cliente de prueba',
        ]);
        $this->assertSame($conteoClientes, ClienteContratante::count());
    }

    public function test_expediente_form_rejects_an_invalid_rut_with_the_shared_error(): void
    {
        $admin = User::where('rol', 'gerencia')->first();

        $response = $this->actingAs($admin)
            ->from('/sistema/expedientes/crear')
            ->post(route('expedientes.store'), [
                'difunto_rut' => '12.345.678-K',
            ]);

        $response->assertRedirect('/sistema/expedientes/crear')
            ->assertSessionHasErrors('difunto_rut');
        $this->assertSame(
            'El RUT del fallecido no es válido. Revise el número y su dígito verificador.',
            session('errors')->getBag('default')->first('difunto_rut')
        );
    }

    public function test_expediente_form_rejects_an_invalid_contratante_rut(): void
    {
        $admin = User::where('rol', 'gerencia')->first();

        $response = $this->actingAs($admin)
            ->from('/sistema/expedientes/crear')
            ->post(route('expedientes.store'), [
                'cliente_rut' => '12.345.678-K',
            ]);

        $response->assertRedirect('/sistema/expedientes/crear')
            ->assertSessionHasErrors('cliente_rut');
        $this->assertSame(
            'El RUT del contratante no es válido. Revise el número y su dígito verificador.',
            session('errors')->getBag('default')->first('cliente_rut')
        );
    }

    public function test_expediente_search_finds_a_record_when_rut_is_formatted(): void
    {
        $admin = User::where('rol', 'gerencia')->first();
        Difunto::where('rut_difunto', '6.432.198-6')
            ->firstOrFail()
            ->update(['rut_difunto' => '6432198-6']);

        $this->actingAs($admin)
            ->get(route('expedientes.index', ['buscar' => '6.432.198-6']))
            ->assertOk()
            ->assertSee('Don José María González Soto');
    }

    public function test_cliente_rut_lookup_finds_a_canonical_rut_from_formatted_input(): void
    {
        ClienteContratante::create([
            'rut' => '12345678-5',
            'nombre_completo' => 'Cliente de consulta RUT',
            'telefono' => '977777777',
        ]);
        $admin = User::where('rol', 'gerencia')->first();

        $this->actingAs($admin)
            ->get(route('api.consultar.rut', ['rut' => '12.345.678-5']))
            ->assertOk()
            ->assertJsonPath('encontrado', true)
            ->assertJsonPath('cliente.rut', '12345678-5');
    }

    public function test_expediente_form_lists_graphic_templates_with_previews_and_dynamic_count(): void
    {
        Storage::fake('public');
        $fondo = UploadedFile::fake()->image('fondo-personalizado.jpg');
        $plantilla = PlantillaCondolencia::create([
            'nombre' => 'Palomas de paz',
            'tema_fondo' => 'floral_oficial',
            'encabezado' => 'En memoria',
            'mensaje_predeterminado' => 'Un homenaje de paz.',
            'color_acento' => '#ab7832',
            'imagen_fondo' => $fondo->store('plantillas_condolencia', 'public'),
        ]);
        $admin = User::where('rol', 'gerencia')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('expedientes.create'))
            ->assertOk()
            ->assertSee('5 Bocetos Disponibles')
            ->assertSee('Clásico con Palomas')
            ->assertSee('Solemne Dorado')
            ->assertSee('Cruz Tradicional')
            ->assertSee('Sobrio y Laico')
            ->assertSee('Palomas de paz')
            ->assertSee('value="custom_'.$plantilla->id.'"', false)
            ->assertSee($plantilla->imagen_fondo_url, false);
    }

    public function test_creating_expediente_persists_its_institutional_template_and_photo_publicly(): void
    {
        Storage::fake('public');
        $admin = User::where('rol', 'gerencia')->firstOrFail();
        $urna = Urna::where('stock', '>', 0)->firstOrFail();

        $response = $this->actingAs($admin)
            ->post(route('expedientes.store'), [
                'cliente_rut' => '6.432.198-6',
                'cliente_nombre' => 'Cliente para plantilla',
                'cliente_telefono' => '999999999',
                'cliente_parentesco' => 'Hija',
                'difunto_rut' => '32.345.678-K',
                'difunto_nombre' => 'Difunto con plantilla solemne',
                'fecha_fallecimiento' => now()->toDateString(),
                'credo' => 'Católico',
                'cementerio_destino' => 'Cementerio de Temuco',
                'foto_difunto' => UploadedFile::fake()->image('retrato.jpg'),
                'plantilla_esquela' => 'solemne_dorado',
                'urna_id' => $urna->id,
                'fecha_inicio' => now()->addDays(30)->toDateString(),
                'hora_salida' => '15:00',
                'direccion_velatorio' => 'Velatorio Cristo Rey',
                'tipo_plan' => 'Servicio Completo AFP',
                'monto_total' => 1450000,
            ]);

        $response->assertRedirect();
        $difunto = Difunto::where('rut_difunto', '32345678-k')->firstOrFail();
        $servicio = ServicioFunerario::where('difunto_id', $difunto->id)->firstOrFail();
        $libro = LibroCondolencias::where('servicio_id', $servicio->id)->firstOrFail();

        $this->assertSame('solemne_dorado', $difunto->plantilla_esquela);
        $this->assertSame('solemne_dorado', $libro->plantilla_esquela);
        $this->assertSame('solemne_dorado', $libro->esquela_tema_fondo);
        $this->assertSame('#D4AF37', $libro->esquela_color_acento);
        Storage::disk('public')->assertExists(substr($difunto->foto_difunto, strlen('storage/')));

        $this->get(route('condolencias.show', $libro->codigo_qr_token))
            ->assertOk()
            ->assertSee('Difunto con plantilla solemne')
            ->assertSee('bg-marino-solemne text-white border-2 border-[#c5a059]', false)
            ->assertSee('border-color: #D4AF37', false)
            ->assertSee($difunto->foto_url, false);
    }

    public function test_editing_expediente_applies_a_custom_template_and_new_photo_to_public_esquela(): void
    {
        Storage::fake('public');
        $admin = User::where('rol', 'gerencia')->firstOrFail();
        $servicio = ServicioFunerario::where('folio', '#1046')->firstOrFail();
        $fondo = UploadedFile::fake()->image('fondo-personalizado.jpg');
        $plantilla = PlantillaCondolencia::create([
            'nombre' => 'Amanecer sereno',
            'tema_fondo' => 'rosas_lirios',
            'encabezado' => 'En memoria',
            'mensaje_predeterminado' => 'El recuerdo permanece.',
            'color_acento' => '#ab7832',
            'imagen_fondo' => $fondo->store('plantillas_condolencia', 'public'),
        ]);

        $this->actingAs($admin)
            ->post(route('expedientes.esquela', $servicio->id), [
                'plantilla_esquela' => 'custom_'.$plantilla->id,
                'foto_difunto' => UploadedFile::fake()->image('retrato-actualizado.jpg'),
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Boceto conmemorativo y fotografía del difunto actualizados exitosamente.');

        $difunto = $servicio->difunto->fresh();
        $libro = LibroCondolencias::where('servicio_id', $servicio->id)->firstOrFail();
        $fondoGuardado = $plantilla->imagen_fondo;

        $this->assertSame('custom_'.$plantilla->id, $difunto->plantilla_esquela);
        $this->assertSame('custom_'.$plantilla->id, $libro->plantilla_esquela);
        $this->assertSame($plantilla->id, $libro->plantilla_condolencia_id);
        $this->assertSame($fondoGuardado, $libro->esquela_fondo);
        $this->assertSame('rosas_lirios', $libro->esquela_tema_fondo);
        $this->assertNull($libro->esquela_foto);
        Storage::disk('public')->assertExists($fondoGuardado);
        Storage::disk('public')->assertExists(substr($difunto->foto_difunto, strlen('storage/')));

        $this->get(route('condolencias.show', $libro->codigo_qr_token))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($fondoGuardado), false)
            ->assertSee($difunto->foto_url, false)
            ->assertSee('En memoria');
    }
}
