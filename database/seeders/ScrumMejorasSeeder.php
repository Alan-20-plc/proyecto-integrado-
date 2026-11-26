<?php

namespace Database\Seeders;

use App\Models\ClienteContratante;
use App\Models\Preorden;
use App\Models\ServicioFunerario;
use App\Models\Urna;
use App\Models\Vehiculo;
use Illuminate\Database\Seeder;

class ScrumMejorasSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Estados y QR de Urnas
        $urnas = Urna::all();
        $estados = ['disponible', 'disponible', 'preordenada', 'comprada', 'dañada'];
        $precios = [750000, 900000, 1350000, 1500000, 1800000];

        foreach ($urnas as $idx => $u) {
            $u->estado = $estados[$idx % 5];
            $u->precio = $precios[$idx % 5];
            $u->dimensiones = ($u->largo_cm ?: 200).' x '.($u->ancho_cm ?: 65).' x '.($u->fondo_cm ?: 55).' cm';
            $u->qr_code = 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data='.urlencode($u->codigo_unico);
            $u->save();
        }

        // 2. Preordenes
        $urnaPreordenada = Urna::where('estado', 'preordenada')->first();
        $cliente = ClienteContratante::first();
        if ($urnaPreordenada && $cliente && Preorden::count() == 0) {
            Preorden::create([
                'urna_id' => $urnaPreordenada->id,
                'cliente_id' => $cliente->id,
                'monto' => 100000,
                'estado_pago' => 'anticipado',
                'metodo_pago' => 'tarjeta_debito',
                'referencia_transaccion' => 'TX-INICIAL-001',
                'observaciones' => 'Abono de 100 lucas registrado por cliente para reserva de urna',
                'fecha_preorden' => now(),
            ]);
        }

        // 3. Documentación y mantención de vehículos
        $vehiculos = Vehiculo::all();
        foreach ($vehiculos as $idx => $v) {
            $v->update([
                'revision_tecnica_vence' => now()->addMonths(3 + $idx),
                'seguro_soap_vence' => now()->addMonths(4 + $idx),
                'permiso_circulacion_vence' => now()->addMonths(5 + $idx),
                'kilometraje' => 85000 + ($idx * 15000),
                'proximo_cambio_aceite_km' => 90000 + ($idx * 15000),
                'notas_mantenimiento' => 'Revisión periódica y sanitización ceremonial al día.',
                'historial_mantenimiento' => '['.now()->format('d/m/Y H:i').'] Revisión periódica y sanitización ceremonial al día.',
            ]);
        }

        // 4. Servicios con Cuota Mortuoria y Costos
        $servicios = ServicioFunerario::all();
        $previsiones = ['IPS', 'AFP Habitat', 'AFP Provida', 'Capredena'];
        $montosPrev = [1070000, 615000, 615000, 1250000];
        $estadosTram = ['Ingresada en Previsión', 'Liquidada / Pagada', 'Observada', 'Pendiente Documentos'];

        foreach ($servicios as $idx => $srv) {
            $pIdx = $idx % 4;
            $esParque = ($idx % 2 === 0);

            $srv->update([
                'institucion_prevision' => $srv->institucion_prevision ?: $previsiones[$pIdx],
                'monto_cuota_mortuoria' => $srv->monto_cuota_mortuoria > 0 ? $srv->monto_cuota_mortuoria : $montosPrev[$pIdx],
                'estado_tramite_cuota' => $srv->estado_tramite_cuota ?: $estadosTram[$pIdx],
                'fecha_ingreso_tramite' => $srv->fecha_ingreso_tramite ?: now()->subDays(5 + ($idx * 6)),
                'costo_urna' => $srv->costo_urna > 0 ? $srv->costo_urna : 280000,
                'costo_cementerio_crematorio' => $srv->costo_cementerio_crematorio > 0 ? $srv->costo_cementerio_crematorio : 350000,
                'costo_flores' => $srv->costo_flores > 0 ? $srv->costo_flores : 65000,
                'costo_otros_proveedores' => $srv->costo_otros_proveedores > 0 ? $srv->costo_otros_proveedores : 45000,
                // Datos de Cementerio y Suplidos (Municipal vs Privado / Parque)
                'tipo_cementerio' => $esParque ? 'Privado - Parque' : 'Municipal',
                'nombre_cementerio' => $esParque ? 'Parque del Recuerdo Temuco' : 'Cementerio General de Temuco',
                'tipo_sepultura' => $esParque ? null : 'Nicho Temporal (5 Años)',
                'numero_orden_municipal' => $esParque ? null : 'ORD-MUN-2026-8492',
                'tiene_sepultura_propia' => $esParque,
                'sector_sepultura' => $esParque ? 'Sector Los Robles - Manzana B, Sep. 14' : null,
                'hora_limite_parque' => $esParque ? '16:30 hrs' : null,
                'monto_derechos_cementerio' => $esParque ? 180000 : 210000,
                'estado_pago_cementerio' => 'Pagado por Funeraria (Suplido)',
            ]);
        }
    }
}
