<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehiculo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'vehiculos';

    protected $fillable = [
        'patente',
        'nombre',
        'marca',
        'modelo',
        'anio',
        'tipo_vehiculo',
        'tipo',
        'estado',
        'notas_mantenimiento',
        'historial_mantenimiento',
        'revision_tecnica_vence',
        'permiso_circulacion_vence',
        'seguro_soap_vence',
        'kilometraje',
        'proximo_cambio_aceite_km',
    ];

    protected $casts = [
        'revision_tecnica_vence' => 'date',
        'permiso_circulacion_vence' => 'date',
        'seguro_soap_vence' => 'date',
        'kilometraje' => 'integer',
        'proximo_cambio_aceite_km' => 'integer',
    ];

    public function servicios()
    {
        return $this->hasMany(ServicioFunerario::class, 'vehiculo_id');
    }

    public function getSemaforoColorAttribute(): array
    {
        return match (strtolower($this->estado)) {
            'en traslado', 'en cortejo' => [
                'bg' => 'bg-amber-100',
                'text' => 'text-amber-800',
                'border' => 'border-amber-400',
                'dot' => 'bg-amber-500',
                'label' => 'En Cortejo / Traslado',
            ],
            'mantenimiento', 'en taller' => [
                'bg' => 'bg-red-100',
                'text' => 'text-red-800',
                'border' => 'border-red-400',
                'dot' => 'bg-red-500',
                'label' => 'En Mantenimiento',
            ],
            default => [
                'bg' => 'bg-emerald-100',
                'text' => 'text-emerald-800',
                'border' => 'border-emerald-400',
                'dot' => 'bg-emerald-500',
                'label' => 'Disponible en Base',
            ],
        };
    }

    /**
     * Semáforo de documentación legal del vehículo (Revisión Técnica, SOAP, Permiso)
     */
    public function getEstadoDocumentalAttribute(): array
    {
        $hoy = now()->startOfDay();
        $alertas = [];
        $estadoGeneral = 'al_dia';

        // 1. Revisión Técnica
        if ($this->revision_tecnica_vence) {
            $diff = $hoy->diffInDays($this->revision_tecnica_vence, false);
            if ($diff < 0) {
                $alertas[] = ['doc' => 'Revisión Técnica', 'estado' => 'vencido', 'texto' => 'Vencida hace '.abs($diff).' días'];
                $estadoGeneral = 'vencido';
            } elseif ($diff <= 30) {
                $alertas[] = ['doc' => 'Revisión Técnica', 'estado' => 'por_vencer', 'texto' => "Vence en {$diff} días"];
                if ($estadoGeneral !== 'vencido') {
                    $estadoGeneral = 'por_vencer';
                }
            }
        }

        // 2. SOAP
        if ($this->seguro_soap_vence) {
            $diff = $hoy->diffInDays($this->seguro_soap_vence, false);
            if ($diff < 0) {
                $alertas[] = ['doc' => 'Seguro SOAP', 'estado' => 'vencido', 'texto' => 'Vencido hace '.abs($diff).' días'];
                $estadoGeneral = 'vencido';
            } elseif ($diff <= 30) {
                $alertas[] = ['doc' => 'Seguro SOAP', 'estado' => 'por_vencer', 'texto' => "Vence en {$diff} días"];
                if ($estadoGeneral !== 'vencido') {
                    $estadoGeneral = 'por_vencer';
                }
            }
        }

        // 3. Permiso de Circulación
        if ($this->permiso_circulacion_vence) {
            $diff = $hoy->diffInDays($this->permiso_circulacion_vence, false);
            if ($diff < 0) {
                $alertas[] = ['doc' => 'Permiso de Circulación', 'estado' => 'vencido', 'texto' => 'Vencido hace '.abs($diff).' días'];
                $estadoGeneral = 'vencido';
            } elseif ($diff <= 30) {
                $alertas[] = ['doc' => 'Permiso de Circulación', 'estado' => 'por_vencer', 'texto' => "Vence en {$diff} días"];
                if ($estadoGeneral !== 'vencido') {
                    $estadoGeneral = 'por_vencer';
                }
            }
        }

        return [
            'estado_general' => $estadoGeneral,
            'alertas' => $alertas,
            'requiere_aceite' => $this->proximo_cambio_aceite_km > 0 && ($this->kilometraje >= $this->proximo_cambio_aceite_km),
        ];
    }
}
