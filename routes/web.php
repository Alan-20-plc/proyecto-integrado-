<?php

use App\Http\Controllers\AsistenteInternoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChoferController;
use App\Http\Controllers\CondolenciasController;
use App\Http\Controllers\ConvenioAuspicioController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpedienteController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\FinanzasController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\LogisticaController;
use App\Http\Controllers\MonitorController;
use App\Http\Controllers\PapeleoController;
use App\Http\Controllers\PublicAsistenteController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\UrnaController;
use App\Http\Controllers\UsuarioController;
use App\Models\ServicioFunerario;
use App\Models\Urna;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Punto de Entrada RaÃ­z (100% Software Interno ERP)
|--------------------------------------------------------------------------
| Se elimina la landing pÃºblica. La raÃ­z redirige directamente al Login corporativo
| o al panel correspondiente segÃºn el rol del usuario autenticado.
*/
Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();
        if ($user->esChofer()) {
            return redirect()->route('chofer.inicio');
        }
        if ($user->esTaller()) {
            return redirect()->route('inventario.index');
        }

        return redirect()->route('dashboard');
    }

    $serviciosPublicos = ServicioFunerario::with(['difunto', 'sala', 'vehiculo', 'libroCondolencias'])
        ->whereIn('estado', ['Activo', 'Traslado en curso', 'En velatorio', 'Finalizado'])
        ->orderByRaw("CASE WHEN estado = 'Finalizado' THEN 1 ELSE 0 END")
        ->orderByDesc('updated_at')
        ->orderByDesc('id')
        ->get();

    $urnasPublicas = Urna::where('estado', '!=', 'daÃ±ada')
        ->orderBy('precio', 'asc')
        ->get();

    return view('welcome', compact('serviciosPublicos', 'urnasPublicas'));
})->name('home');

// AutenticaciÃ³n Corporativa
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/switch-role/{userId}', [AuthController::class, 'switchRole'])->name('switch.role');
Route::get('/convenios-auspicios', [ConvenioAuspicioController::class, 'index'])->name('convenios.index');
Route::post('/convenios-auspicios', [ConvenioAuspicioController::class, 'store'])->name('convenios.store');
Route::post('/convenios-auspicios/{id}/toggle', [ConvenioAuspicioController::class, 'toggle'])->name('convenios.toggle');

// Libro de Condolencias y Homenaje (Acceso por Token QR Interno / Familiar)
Route::get('/condolencias/{token}', [CondolenciasController::class, 'show'])->name('condolencias.show');
Route::post('/condolencias/{token}/mensaje', [CondolenciasController::class, 'store'])->name('condolencias.store');
Route::post('/condolencias/{token}/vela', [CondolenciasController::class, 'encenderVela'])->name('condolencias.vela');

// Asistente Virtual Público 24/7
Route::post('/asistente-publico/consultar', [PublicAsistenteController::class, 'consultar'])->name('asistente.publico.consultar');

/*
|--------------------------------------------------------------------------
| Sistema Interno de GestiÃ³n (Funeraria Cristo Rey - RBAC Protegido)
|--------------------------------------------------------------------------
*/
Route::prefix('sistema')->middleware(['auth'])->group(function () {

    // Asistente Operativo Interno (Chatbot para usuarios autenticados en /sistema/*)
    Route::post('/asistente/consultar', [AsistenteInternoController::class, 'consultar'])->name('asistente.consultar');

    // Seguimiento en Ruta (SupervisiÃ³n en Vivo para todo el personal operativo)
    Route::get('/monitor', [MonitorController::class, 'index'])->name('monitor.index');

    /*
    |----------------------------------------------------------------------
    | 1. Zona MÃ³vil y Operativa del Chofer (Blindada con Jaula Estricta)
    |----------------------------------------------------------------------
    */
    Route::middleware(['role:chofer,gerencia'])->group(function () {
        Route::get('/chofer/inicio', [ChoferController::class, 'inicio'])->name('chofer.inicio');
        Route::get('/chofer/seleccionar-vehiculo', [ChoferController::class, 'seleccionarVehiculo'])->name('chofer.seleccionar_vehiculo');
        Route::post('/chofer/asignar-vehiculo', [ChoferController::class, 'asignarVehiculo'])->name('chofer.asignar_vehiculo');
        Route::get('/chofer/movil', [ChoferController::class, 'index'])->name('chofer.movil');
        Route::post('/chofer/iniciar/{id}', [ChoferController::class, 'iniciarRecorrido'])->name('chofer.iniciar');
        Route::post('/chofer/movil/{id}/etapa', [ChoferController::class, 'avanzarEtapa'])->name('chofer.etapa');
        Route::get('/chofer/finalizado/{id}', [ChoferController::class, 'finalizado'])->name('chofer.finalizado');
        Route::post('/chofer/cerrar/{id}', [ChoferController::class, 'cerrarServicio'])->name('chofer.cerrar');
        Route::post('/chofer/alerta/{id}', [ChoferController::class, 'alertaCambio'])->name('chofer.alerta');
        Route::post('/chofer/retiro-nocturno', [ChoferController::class, 'guardarRetiroNocturno'])->name('chofer.retiro_nocturno');
    });

    /*
    |----------------------------------------------------------------------
    | 2. Zona Administrativa y Gerencial (Bloqueada para Choferes)
    |----------------------------------------------------------------------
    */
    Route::middleware(['role:gerencia,administrativo'])->group(function () {
        // Dashboard Operativo y Gerencial
        Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('role:gerencia,administrativo,taller')->name('dashboard');
        Route::get('/dashboard/exportar-excel', [DashboardController::class, 'exportarExcel'])->middleware('role:gerencia,administrativo,taller')->name('dashboard.exportar');

        // Expedientes y Contratos Funerarios
        Route::get('/expedientes', [ExpedienteController::class, 'index'])->name('expedientes.index');
        Route::get('/expedientes/crear', [ExpedienteController::class, 'create'])->name('expedientes.create');
        Route::post('/expedientes', [ExpedienteController::class, 'store'])->name('expedientes.store');
        Route::get('/expedientes/{id}', [ExpedienteController::class, 'show'])->name('expedientes.show');
        Route::post('/expedientes/{id}/etapa', [ExpedienteController::class, 'actualizarEtapaServicio'])->name('expedientes.etapa');
        Route::post('/expedientes/{id}/documento', [ExpedienteController::class, 'subirDocumento'])->name('expedientes.subir_documento');
        Route::post('/expedientes/{id}/costos', [ExpedienteController::class, 'actualizarCostos'])->name('expedientes.costos');
        Route::post('/expedientes/{id}/cementerio', [ExpedienteController::class, 'actualizarCementerio'])->name('expedientes.cementerio');
        Route::post('/expedientes/{id}/esquela', [ExpedienteController::class, 'actualizarEsquela'])->name('expedientes.esquela');
        Route::post('/expedientes/{id}/anular', [ExpedienteController::class, 'anularExpediente'])->name('expedientes.anular');
        Route::delete('/expedientes/{id}', [ExpedienteController::class, 'destroy'])->name('expedientes.destroy');
        Route::get('/api/consultar-rut', [ExpedienteController::class, 'consultarRut'])->name('api.consultar.rut');
        Route::get('/expedientes/{id}/pdf', [ExpedienteController::class, 'generarContratoPDF'])->name('expedientes.pdf');
        Route::get('/expedientes/{id}/medidas-pdf', [ExpedienteController::class, 'generarHojaMedidasPDF'])->name('expedientes.medidas.pdf');

        // Control LogÃ­stico, Flota y Turnos 24/7
        Route::get('/logistica', [LogisticaController::class, 'index'])->name('logistica.index');
        Route::post('/logistica/{id}/asignar', [LogisticaController::class, 'asignarRecursos'])->name('logistica.asignar');
        Route::post('/logistica/vehiculo/{id}/estado', [LogisticaController::class, 'actualizarEstadoVehiculo'])->name('logistica.vehiculo.estado');
        Route::post('/logistica/sala/{id}/estado', [LogisticaController::class, 'actualizarEstadoSala'])->name('logistica.sala.estado');
        Route::post('/logistica/perquenco', [LogisticaController::class, 'activarPerquenco'])->name('logistica.perquenco');
        Route::post('/logistica/turno/{id}', [LogisticaController::class, 'asignarTurnoSemanal'])->name('logistica.turno');

        // CRUD VehÃ­culos de Flota
        Route::post('/vehiculos', [LogisticaController::class, 'storeVehiculo'])->name('vehiculos.store');
        Route::delete('/vehiculos/{id}', [LogisticaController::class, 'destroyVehiculo'])->name('vehiculos.destroy');
        Route::post('/vehiculos/{id}/restaurar', [LogisticaController::class, 'restaurarVehiculo'])->name('vehiculos.restaurar');
        Route::post('/vehiculos/{id}/mantenimiento', [ExportController::class, 'guardarMantenimiento'])->name('vehiculos.mantenimiento');
        Route::post('/vehiculos/{id}/documentos', [ExportController::class, 'guardarDocumentosVehiculo'])->name('vehiculos.documentos');
        Route::get('/export/carroza/{id}/pdf', [ExportController::class, 'carrozaPdf'])->name('export.carroza.pdf');

        // Finanzas, Cierre de Caja Diario y Cuotas Mortuorias
        Route::get('/finanzas', [FinanzasController::class, 'index'])->name('finanzas.index');
        Route::post('/finanzas/abono', [FinanzasController::class, 'registrarAbono'])->name('finanzas.abono');
        Route::post('/finanzas/cuota/{id}', [FinanzasController::class, 'actualizarCuota'])->name('finanzas.cuota');
        Route::get('/finanzas/comprobante/{id}', [FinanzasController::class, 'comprobante'])->name('finanzas.comprobante');
        Route::get('/finanzas/comprobante/{id}/pdf', [FinanzasController::class, 'descargarPdf'])->name('finanzas.comprobante.pdf');
        Route::post('/finanzas/config-uf', [FinanzasController::class, 'actualizarUF'])->name('finanzas.config_uf');

        // Calendario Operativo de Servicios
        Route::get('/servicios/calendario', [ServicioController::class, 'calendario'])->name('servicios.calendario');
        Route::get('/servicios/calendario/json', [ServicioController::class, 'calendarioJson'])->name('servicios.calendario.json');
        Route::post('/servicios', [ServicioController::class, 'store'])->name('servicios.store');

        // CÃ³digo QR Interno y Formatos de Condolencias
        Route::get('/condolencias', [CondolenciasController::class, 'index'])->name('condolencias.index');
        Route::post('/condolencias/esquela', [CondolenciasController::class, 'guardarEsquela'])->name('condolencias.esquela');
        Route::post('/condolencias/pdf', [CondolenciasController::class, 'descargarPdf'])->name('condolencias.pdf');
        Route::post('/condolencias/plantillas', [CondolenciasController::class, 'storePlantilla'])->name('condolencias.plantillas.store');
        Route::post('/condolencias/plantillas/{id}/ajustes', [CondolenciasController::class, 'guardarAjustes'])->name('condolencias.plantillas.ajustes');
        Route::delete('/condolencias/plantillas/{id}', [CondolenciasController::class, 'destroyPlantilla'])->name('condolencias.plantillas.destroy');
        Route::get('/condolencias/qr/{id}', [CondolenciasController::class, 'qr'])->name('condolencias.qr');

        // Historial de Papeleo / Documentos
        Route::get('/papeleo', [PapeleoController::class, 'index'])->name('papeleo.index');
        Route::post('/papeleo', [PapeleoController::class, 'store'])->name('papeleo.store');
        Route::get('/papeleo/{id}/ver', [PapeleoController::class, 'ver'])->name('papeleo.ver');
        Route::get('/papeleo/{id}/descargar', [PapeleoController::class, 'descargar'])->name('papeleo.descargar');
        Route::delete('/papeleo/{id}', [PapeleoController::class, 'destroy'])->name('papeleo.destroy');
    });

    /*
    |----------------------------------------------------------------------
    | 3. Bodega de Urnas y FabricaciÃ³n FÃ­sica (Acceso Gerencia, Admin y Taller)
    |----------------------------------------------------------------------
    */
    Route::middleware(['role:gerencia,administrativo,taller'])->group(function () {
        Route::get('/inventario', [InventarioController::class, 'index'])->name('inventario.index');
        Route::post('/inventario', [InventarioController::class, 'store'])->name('inventario.store');
        Route::post('/inventario/{id}/reponer', [InventarioController::class, 'reponerStock'])->name('inventario.reponer');
        Route::post('/inventario/{id}/ajustar', [InventarioController::class, 'ajustarStock'])->name('inventario.ajustar');
        Route::post('/inventario/{id}/estado', [InventarioController::class, 'actualizarEstadoFabricacion'])->name('inventario.estado');
        Route::post('/inventario/{id}/foto', [InventarioController::class, 'actualizarFoto'])->name('inventario.foto');
        Route::delete('/inventario/{id}/foto', [InventarioController::class, 'eliminarFoto'])->name('inventario.foto.eliminar');
    });

    /*
    |----------------------------------------------------------------------
    | 3.1 CatÃ¡logo Comercial de Urnas y PreÃ³rdenes (Solo Gerencia y Admin - Taller bloqueado)
    |----------------------------------------------------------------------
    */
    Route::middleware(['role:gerencia,administrativo'])->group(function () {
        Route::get('/urnas', [UrnaController::class, 'index'])->name('urnas.index');
        Route::post('/urnas', [UrnaController::class, 'store'])->name('urnas.store');
        Route::get('/urnas/papelera', [UrnaController::class, 'papelera'])->name('urnas.papelera');
        Route::post('/urnas/{id}/restaurar', [UrnaController::class, 'restaurar'])->name('urnas.restaurar');
        Route::post('/urnas/{id}/baja', [UrnaController::class, 'darDeBaja'])->name('urnas.baja');
        Route::get('/urnas/{urna}', [UrnaController::class, 'show'])->name('urnas.show');
        Route::post('/urnas/{urna}/preorden', [UrnaController::class, 'preorden'])->name('urnas.preorden');
        Route::post('/urnas/{urna}/editar', [UrnaController::class, 'update'])->name('urnas.update');
        Route::get('/export/urnas', [ExportController::class, 'urnasExcel'])->name('export.urnas');
    });

    /*
    |----------------------------------------------------------------------
    | 4. Personal, Vacaciones y Seguridad (Solo Gerencia)
    |----------------------------------------------------------------------
    */
    Route::middleware(['role:gerencia'])->group(function () {
        Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
        Route::post('/usuarios/delegar-vacaciones', [UsuarioController::class, 'delegarVacaciones'])->name('usuarios.delegar');
        Route::post('/usuarios/{id}/vacaciones', [UsuarioController::class, 'programarVacaciones'])->name('usuarios.vacaciones');
        Route::post('/usuarios/{id}/vacaciones/finalizar', [UsuarioController::class, 'finalizarVacaciones'])->name('usuarios.vacaciones.finalizar');
        Route::post('/usuarios/{id}/ausencia', [UsuarioController::class, 'registrarAusencia'])->name('usuarios.ausencia');
        Route::get('/usuarios/anexo/{id}', [UsuarioController::class, 'descargarAnexo'])->name('usuarios.anexo');
        Route::post('/usuarios/{id}/permiso-nocturno', [UsuarioController::class, 'togglePermisoNocturno'])->name('usuarios.permiso_nocturno');
        Route::post('/finanzas/egreso-caja', [FinanzasController::class, 'registrarEgresoCaja'])->name('finanzas.egreso_caja');
    });
});
