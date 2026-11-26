<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ServicioFunerario extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'servicios_funerarios';

    protected static function booted(): void
    {
        static::created(function (ServicioFunerario $servicio): void {
            do {
                $token = 'CRISTO-REY-'.$servicio->id.'-'.Str::upper(Str::random(12));
            } while (LibroCondolencias::where('codigo_qr_token', $token)->exists());

            $servicio->libroCondolencias()->firstOrCreate([], [
                'codigo_qr_token' => $token,
                'activo' => true,
            ]);
        });
    }

    protected $fillable = [
        'folio',
        'cliente_id',
        'difunto_id',
        'urna_id',
        'vehiculo_id',
        'sala_id',
        'chofer_id',
        'fecha_inicio',
        'hora_salida',
        'duracion_minutos',
        'direccion_velatorio',
        'comuna',
        'etapa_traslado',
        'etapa_servicio',
        'estado',
        'monto_total',
        'saldo_pendiente',
        'fecha_vencimiento',
        'observaciones',
        'tipo_plan',
        'adicionales',
        'doc_certificado_medico',
        'doc_inscripcion_civil',
        'doc_pase_sepultacion',
        'doc_autorizacion_traslado',
        // Cuota Mortuoria y Seguros
        'institucion_prevision',
        'monto_cuota_mortuoria',
        'estado_tramite_cuota',
        'fecha_ingreso_tramite',
        // Costos de proveedores
        'costo_urna',
        'costo_cementerio_crematorio',
        'costo_flores',
        'costo_otros_proveedores',
        // Cementerios: Municipal vs Privado (Parque) y Suplidos
        'tipo_cementerio',
        'nombre_cementerio',
        'tipo_sepultura',
        'numero_orden_municipal',
        'monto_derechos_cementerio',
        'tiene_sepultura_propia',
        'sector_sepultura',
        'hora_limite_parque',
        'comprobante_cementerio',
        'estado_pago_cementerio',
        // Segundo Contacto, Checklist Civil, Guardia Nocturna y Auditoría SII
        'segundo_contacto_nombre',
        'segundo_contacto_telefono',
        'segundo_contacto_parentesco',
        'nro_inscripcion_registro_civil',
        'circunscripcion_registro_civil',
        'es_guardia_nocturna',
        'costo_apoyo_externo_perquenco',
        'motivo_anulacion',
        'numero_boleta_factura_sii',
    ];

    protected $casts = [
        'fecha_inicio' => 'datetime',
        'fecha_vencimiento' => 'date',
        'fecha_ingreso_tramite' => 'date',
        'monto_total' => 'decimal:2',
        'saldo_pendiente' => 'decimal:2',
        'monto_cuota_mortuoria' => 'decimal:2',
        'costo_urna' => 'decimal:2',
        'costo_cementerio_crematorio' => 'decimal:2',
        'costo_flores' => 'decimal:2',
        'costo_otros_proveedores' => 'decimal:2',
        'costo_apoyo_externo_perquenco' => 'decimal:2',
        'monto_derechos_cementerio' => 'decimal:2',
        'tiene_sepultura_propia' => 'boolean',
        'es_guardia_nocturna' => 'boolean',
        'adicionales' => 'array',
    ];

    public static function siguienteFolio(): string
    {
        $folioMayor = static::withTrashed()
            ->pluck('folio')
            ->map(function (string $folio): ?int {
                if (preg_match('/^#(\d+)$/', trim($folio), $coincidencias) !== 1) {
                    return null;
                }

                return (int) $coincidencias[1];
            })
            ->filter(fn (?int $folio): bool => $folio !== null)
            ->max();

        return '#'.(($folioMayor ?? 1046) + 1);
    }

    public function cliente()
    {
        return $this->belongsTo(ClienteContratante::class, 'cliente_id');
    }

    /**
     * Incluye difuntos archivados: el respaldo legal nunca debe perder
     * el dato del fallecido aunque el registro esté en borrado lógico.
     */
    public function difunto()
    {
        return $this->belongsTo(Difunto::class, 'difunto_id')->withTrashed();
    }

    public function urna()
    {
        return $this->belongsTo(Urna::class, 'urna_id');
    }

    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class, 'vehiculo_id');
    }

    public function sala()
    {
        return $this->belongsTo(SalaVelatoria::class, 'sala_id');
    }

    public function chofer()
    {
        return $this->belongsTo(User::class, 'chofer_id');
    }

    public function abonos()
    {
        return $this->hasMany(Abono::class, 'servicio_id');
    }

    public function comprobantes()
    {
        return $this->hasMany(Comprobante::class, 'servicio_id');
    }

    public function libroCondolencias()
    {
        return $this->hasOne(LibroCondolencias::class, 'servicio_id');
    }

    public function notasHistorial()
    {
        return $this->hasMany(NotaHistorial::class, 'servicio_id')->latest();
    }

    /**
     * Valida si existe solapamiento de vehículo o sala en el mismo horario.
     */
    public static function validarSolapamiento($vehiculoId, $salaId, $fechaInicio, $ignorarServicioId = null): ?string
    {
        if ($vehiculoId) {
            $solapamientoVehiculo = self::where('vehiculo_id', $vehiculoId)
                ->where('estado', '!=', 'Finalizado')
                ->where('estado', '!=', 'Cancelado')
                ->whereDate('fecha_inicio', date('Y-m-d', strtotime($fechaInicio)))
                ->when($ignorarServicioId, fn ($q) => $q->where('id', '!=', $ignorarServicioId))
                ->exists();

            if ($solapamientoVehiculo) {
                $vehiculo = Vehiculo::find($vehiculoId);

                return "Conflicto de horario: El vehículo '{$vehiculo?->nombre}' ya se encuentra programado para otro servicio en esta fecha.";
            }
        }

        if ($salaId) {
            $solapamientoSala = self::where('sala_id', $salaId)
                ->where('estado', '!=', 'Finalizado')
                ->where('estado', '!=', 'Cancelado')
                ->whereDate('fecha_inicio', date('Y-m-d', strtotime($fechaInicio)))
                ->when($ignorarServicioId, fn ($q) => $q->where('id', '!=', $ignorarServicioId))
                ->exists();

            if ($solapamientoSala) {
                $sala = SalaVelatoria::find($salaId);

                return "Conflicto de horario: La sala '{$sala?->nombre_sala}' ya se encuentra reservada para otro servicio en esta fecha.";
            }
        }

        return null;
    }

    /**
     * Recalcular saldo pendiente tras abonos.
     */
    public function recalcularSaldo(): void
    {
        $totalAbonado = $this->abonos()->sum('monto');
        $this->saldo_pendiente = max(0, $this->monto_total - $totalAbonado);
        $this->save();
    }

    /**
     * Copago Familiar calculado: Monto Total menos la Cuota Mortuoria asignada
     */
    public function getCopagoFamiliarAttribute(): float
    {
        return max(0, (float) $this->monto_total - (float) $this->monto_cuota_mortuoria);
    }

    /**
     * Monto Total con Suplidos (Servicio Funerario + Derechos/Trámites de Cementerio)
     * En contabilidad chilena, los suplidos son gastos reembolsables por cuenta de la familia.
     */
    public function getMontoTotalConSuplidosAttribute(): float
    {
        return (float) $this->monto_total + (float) $this->monto_derechos_cementerio;
    }

    /**
     * Es cementerio municipal (ej. Cementerio General de Temuco)
     */
    public function getEsMunicipalAttribute(): bool
    {
        return empty($this->tipo_cementerio) || $this->tipo_cementerio === 'Municipal';
    }

    /**
     * Es cementerio privado / parque (ej. Parque del Recuerdo, Sendero)
     */
    public function getEsParqueAttribute(): bool
    {
        return $this->tipo_cementerio === 'Privado - Parque';
    }

    /**
     * Total de Costos Operativos de Proveedores
     */
    public function getCostoTotalOperativoAttribute(): float
    {
        return (float) $this->costo_urna +
               (float) $this->costo_cementerio_crematorio +
               (float) $this->costo_flores +
               (float) $this->costo_otros_proveedores +
               (float) $this->costo_apoyo_externo_perquenco;
    }

    /**
     * Utilidad Neta Real por Servicio (Cobrado - Costos)
     */
    public function getUtilidadNetaAttribute(): float
    {
        return (float) $this->monto_total - $this->costo_total_operativo;
    }

    /**
     * Margen de Utilidad en Porcentaje
     */
    public function getMargenUtilidadPorcentajeAttribute(): float
    {
        if ($this->monto_total <= 0) {
            return 0.0;
        }

        return round(($this->utilidad_neta / (float) $this->monto_total) * 100, 1);
    }

    /**
     * Días transcurridos desde que se ingresó el trámite de Cuota Mortuoria
     */
    public function getDiasTramiteCuotaAttribute(): ?int
    {
        if (! $this->fecha_ingreso_tramite) {
            return null;
        }

        return (int) now()->diffInDays(Carbon::parse($this->fecha_ingreso_tramite));
    }

    /**
     * Alerta si el trámite lleva más de 20 días sin liquidarse
     */
    public function getAlertaCuotaRetrasadaAttribute(): bool
    {
        return $this->estado_tramite_cuota !== 'Liquidada / Pagada' &&
               $this->dias_tramite_cuota !== null &&
               $this->dias_tramite_cuota > 20;
    }

    /**
     * BLOQUEO OPERATIVO SANITARIO Y LEGAL (D.S. 357 de Cementerios y Policía Sanitaria Mortuoria):
     * Si no está subido el Pase de Sepultación, se PROHÍBE el despacho de la carroza hacia el cementerio.
     */
    public function getTieneBloqueoSanitarioAttribute(): bool
    {
        // Si ya está finalizado no bloquea
        if (in_array($this->estado, ['Finalizado', 'Cancelado'])) {
            return false;
        }

        // Si está en etapa de traslado o velatorio y falta el Pase de Sepultación
        return empty($this->doc_pase_sepultacion);
    }

    public function getDetalleBloqueoSanitarioAttribute(): ?string
    {
        if ($this->tiene_bloqueo_sanitario) {
            return 'BLOQUEO OPERATIVO: Falta registrar y adjuntar el Pase de Sepultación emitido por el Registro Civil. Prohibido salir a cortejo o cementerio (D.S. 357).';
        }

        return null;
    }

    /**
     * Fecha de vencimiento calculada de la cuota o saldo.
     */
    public function getFechaVencimientoEfectivaAttribute()
    {
        if ($this->fecha_vencimiento) {
            return Carbon::parse($this->fecha_vencimiento);
        }
        if ($this->fecha_inicio) {
            return $this->fecha_inicio->copy()->addDays(30);
        }

        return $this->created_at ? $this->created_at->copy()->addDays(30) : now()->addDays(30);
    }

    /**
     * Semáforo de Cuotas:
     * - 'al_dia' (Verde) si saldo <= 0 o falta más de 5 días para vencer
     * - 'por_vencer' (Ámbar) si faltan 5 días o menos para la fecha de vencimiento
     * - 'atrasado' (Rojo) si la fecha de vencimiento ya pasó y tiene saldo
     */
    public function getSemaforoAttribute(): array
    {
        if ($this->saldo_pendiente <= 0) {
            return [
                'clave' => 'al_dia',
                'label' => 'Al Día (Pagado)',
                'badge' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                'color' => '#10B981',
                'icono' => 'fa-circle-check',
            ];
        }

        $venc = $this->fecha_vencimiento_efectiva;
        $hoy = now()->startOfDay();
        $diasDiferencia = $hoy->diffInDays($venc->copy()->startOfDay(), false);

        if ($diasDiferencia < 0) {
            $diasAtraso = abs($diasDiferencia);

            return [
                'clave' => 'atrasado',
                'label' => "Atrasado ({$diasAtraso} d)",
                'badge' => 'bg-rose-100 text-rose-800 border-rose-300',
                'color' => '#EF4444',
                'icono' => 'fa-circle-exclamation',
            ];
        } elseif ($diasDiferencia <= 5) {
            return [
                'clave' => 'por_vencer',
                'label' => $diasDiferencia === 0 ? 'Vence Hoy' : "Vence en {$diasDiferencia} d",
                'badge' => 'bg-amber-100 text-amber-800 border-amber-300',
                'color' => '#F59E0B',
                'icono' => 'fa-triangle-exclamation',
            ];
        } else {
            return [
                'clave' => 'al_dia',
                'label' => 'Al Día',
                'badge' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                'color' => '#10B981',
                'icono' => 'fa-clock',
            ];
        }
    }

    /**
     * Enlace directo a WhatsApp con mensaje de cobro cordial, dinámico y contextual.
     */
    public function getWhatsappUrlAttribute(): string
    {
        $tel = preg_replace('/[^0-9]/', '', $this->cliente?->telefono ?? '');
        if (strlen($tel) === 9 && str_starts_with($tel, '9')) {
            $tel = '56'.$tel;
        } elseif (strlen($tel) === 8) {
            $tel = '569'.$tel;
        } elseif (empty($tel)) {
            $tel = '56967294759'; // Fallback número de guardia central
        }

        $clienteNombre = $this->cliente?->nombre_completo ?? 'Familiar Contratante';
        $folio = $this->folio;
        $saldo = number_format($this->saldo_pendiente, 0, ',', '.');
        $difunto = $this->difunto?->nombre_completo ?? 'su ser querido';
        $vencimiento = $this->fecha_vencimiento_efectiva ? $this->fecha_vencimiento_efectiva->format('d/m/Y') : 'inmediato';

        $texto = "Estimado(a) {$clienteNombre}, le saludamos con especial respeto y aprecio desde Funeraria Cristo Rey. ".
                 "Nos comunicamos cordialmente en relación al servicio funerario en memoria de Don/Doña {$difunto} (Expediente Folio: {$folio}). ".
                 "Le informamos que registra un saldo pendiente de \${$saldo} CLP, con fecha de vencimiento pactada para el {$vencimiento}. ".
                 'Quedamos atentos y a su completa disposición para coordinar opciones de pago, abono o emisión de comprobantes oficiales respondiendo a este mensaje. '.
                 'Funeraria Cristo Rey · Siempre Contigo.';

        return "https://wa.me/{$tel}?text=".urlencode($texto);
    }

    /**
     * Acceso directo a la fotografía del difunto
     */
    public function getFotoDifuntoUrlAttribute(): string
    {
        if ($fotoEsquela = $this->libroCondolencias?->esquela_foto) {
            return asset('storage/'.ltrim($fotoEsquela, '/'));
        }

        return $this->difunto?->foto_url ?? (new Difunto)->foto_url;
    }

    public function getHoraSalidaFormateadaAttribute(): string
    {
        $hora = trim((string) $this->hora_salida);
        $hora = preg_replace('/(?:\s*hrs?\.?)+$/i', '', $hora) ?? $hora;

        return (substr(trim($hora), 0, 5) ?: '15:00').' hrs';
    }

    public function getHoraEsquelaFormateadaAttribute(): string
    {
        $hora = $this->libroCondolencias?->esquela_hora_salida ?: $this->hora_salida;
        $hora = preg_replace('/(?:\s*hrs?\.?)+$/i', '', trim((string) $hora)) ?? $hora;

        return (trim((string) $hora) ?: '15:00').' hrs';
    }

    /**
     * Plantilla de esquela asociada al servicio
     */
    public function getPlantillaEsquelaAttribute(): string
    {
        return $this->libroCondolencias?->plantilla_esquela ?: ($this->difunto?->plantilla_esquela ?? 'clasico_palomas');
    }

    /**
     * Info de la plantilla visual de esquela
     */
    public function getPlantillaInfoAttribute(): array
    {
        $difunto = $this->difunto;
        if ($difunto && $this->libroCondolencias?->plantilla_esquela) {
            $difunto->setAttribute('plantilla_esquela', $this->libroCondolencias->plantilla_esquela);
        }

        return $difunto?->plantilla_info ?? (new Difunto)->plantilla_info;
    }

    /**
     * Checklist documental legal.
     */
    public function getDocumentosChecklistAttribute(): array
    {
        return [
            'doc_certificado_medico' => [
                'titulo' => 'Certificado Médico de Defunción',
                'archivo' => $this->doc_certificado_medico,
                'obligatorio' => true,
                'icono' => 'fa-file-waveform',
                'descripcion' => 'Emitido por médico cirujano o Servicio Médico Legal (SML)',
            ],
            'doc_inscripcion_civil' => [
                'titulo' => 'Inscripción Registro Civil',
                'archivo' => $this->doc_inscripcion_civil,
                'obligatorio' => true,
                'icono' => 'fa-building-columns',
                'descripcion' => 'Acta oficial de inscripción de defunción con tomo y número',
            ],
            'doc_pase_sepultacion' => [
                'titulo' => 'Pase de Sepultación (Obligatorio Despacho)',
                'archivo' => $this->doc_pase_sepultacion,
                'obligatorio' => true,
                'icono' => 'fa-cross',
                'descripcion' => 'Autorización emitida por el Oficial Civil para cementerio o crematorio',
            ],
            'doc_autorizacion_traslado' => [
                'titulo' => 'Autorización de Traslado Sanitario',
                'archivo' => $this->doc_autorizacion_traslado,
                'obligatorio' => true,
                'icono' => 'fa-truck-medical',
                'descripcion' => 'Resolución Sanitaria Seremi para traslados intercomunales o interregionales',
            ],
        ];
    }

    public function getDocumentosFaltantesCountAttribute(): int
    {
        $faltantes = 0;
        foreach ($this->documentos_checklist as $doc) {
            if (empty($doc['archivo'])) {
                $faltantes++;
            }
        }

        return $faltantes;
    }

    public function getDocumentosCompletosAttribute(): bool
    {
        return $this->documentos_faltantes_count === 0;
    }

    /**
     * Lista de etapas estándar del servicio funerario para la Línea de Tiempo.
     */
    public static function etapasServicio(): array
    {
        return [
            'Ingreso' => [
                'numero' => 1,
                'nombre' => 'Ingreso',
                'icono' => 'fa-file-circle-plus',
                'descripcion' => 'Apertura de ficha, contratación de plan y asignación de urna.',
            ],
            'Retiro/Traslado' => [
                'numero' => 2,
                'nombre' => 'Retiro/Traslado',
                'icono' => 'fa-truck-moving',
                'descripcion' => 'Retiro desde hospital, domicilio o SML con carroza fúnebre.',
            ],
            'Preparación/Urna' => [
                'numero' => 3,
                'nombre' => 'Preparación/Urna',
                'icono' => 'fa-hands-holding',
                'descripcion' => 'Tanatoestética, vestimenta y acondicionamiento en ataúd.',
            ],
            'Velatorio' => [
                'numero' => 4,
                'nombre' => 'Velatorio',
                'icono' => 'fa-church',
                'descripcion' => 'Acompañamiento en capilla, velatorio institucional o domicilio.',
            ],
            'Sepultación' => [
                'numero' => 5,
                'nombre' => 'Sepultación',
                'icono' => 'fa-monument',
                'descripcion' => 'Cortejo, misa o responso y sepultación en cementerio / parque.',
            ],
            'Cerrado' => [
                'numero' => 6,
                'nombre' => 'Cerrado',
                'icono' => 'fa-box-archive',
                'descripcion' => 'Servicio concluido, documentación y liquidación archivada.',
            ],
        ];
    }
}
