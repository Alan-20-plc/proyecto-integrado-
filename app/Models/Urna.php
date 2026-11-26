<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Urna extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'urnas';

    protected $fillable = [
        'codigo',
        'nombre_modelo',
        'categoria',
        'medida',
        'material',
        'largo_cm',
        'ancho_cm',
        'fondo_cm',
        'es_personalizada',
        'descripcion_personalizada',
        'stock',
        'stock_minimo',
        'precio',
        'estado_fabricacion',
        'foto_path',
        'foto_exterior',
        'foto_interior',
        'galeria_fotos',
        'estado',         // disponible, preordenada, comprada, dañada
        'dimensiones',
        'qr_code',
        'foto_front',
        'foto_side',
        'foto_open',
        'motivo_baja',
    ];

    protected $casts = [
        'es_personalizada' => 'boolean',
        'stock' => 'integer',
        'stock_minimo' => 'integer',
        'precio' => 'decimal:2',
        'largo_cm' => 'integer',
        'ancho_cm' => 'integer',
        'fondo_cm' => 'integer',
        'galeria_fotos' => 'array',
    ];

    public function servicios()
    {
        return $this->hasMany(ServicioFunerario::class, 'urna_id');
    }

    public function preordenes()
    {
        return $this->hasMany(Preorden::class, 'urna_id');
    }

    public function esCritico(): bool
    {
        return $this->stock < $this->stock_minimo;
    }

    public function getPrecioBaseAttribute()
    {
        return $this->precio;
    }

    /**
     * ID único estandarizado de cada ataúd (Ej: URN-0001).
     */
    public function getCodigoUnicoAttribute(): string
    {
        if ($this->codigo) {
            return $this->codigo;
        }

        return 'URN-'.str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Dimensiones formateadas
     */
    public function getMedidasCompletasAttribute(): string
    {
        if ($this->dimensiones) {
            return $this->dimensiones;
        }
        $largo = $this->largo_cm ?: 200;
        $ancho = $this->ancho_cm ?: 65;
        $fondo = $this->fondo_cm ?: 55;

        return "{$largo} x {$ancho} x {$fondo} cm";
    }

    /**
     * Clases de color para Semáforo de Estado:
     * - disponible: Verde (#10B981)
     * - preordenada: Ámbar (#F59E0B)
     * - comprada: Azul (#2563EB)
     * - dañada: Rojo (#EF4444)
     */
    public function getSemaforoColorAttribute(): array
    {
        return match ($this->estado) {
            'preordenada' => [
                'bg' => 'bg-amber-100',
                'text' => 'text-amber-800',
                'border' => 'border-amber-400',
                'dot' => 'bg-amber-500',
                'label' => 'Preordenada / Reservada',
            ],
            'comprada' => [
                'bg' => 'bg-blue-100',
                'text' => 'text-blue-800',
                'border' => 'border-blue-400',
                'dot' => 'bg-blue-500',
                'label' => 'Comprada / En Servicio',
            ],
            'dañada' => [
                'bg' => 'bg-red-100',
                'text' => 'text-red-800',
                'border' => 'border-red-400',
                'dot' => 'bg-red-500',
                'label' => 'Dañada / Fuera de Stock',
            ],
            default => [
                'bg' => 'bg-emerald-100',
                'text' => 'text-emerald-800',
                'border' => 'border-emerald-400',
                'dot' => 'bg-emerald-500',
                'label' => 'Disponible',
            ],
        };
    }

    /**
     * Medidas mínimas recomendadas para la fosa del cementerio (panteonero)
     */
    public function getFosaRecomendadaAttribute(): array
    {
        $largo = $this->largo_cm ?: 200;
        $ancho = $this->ancho_cm ?: 65;
        $fondo = $this->fondo_cm ?: 55;

        return [
            'largo_minimo_cm' => $largo + 20,
            'ancho_minimo_cm' => $ancho + 15,
            'profundidad_minima_cm' => $fondo + 85,
        ];
    }

    // Descuento automático de stock
    public function descontarStock()
    {
        if ($this->stock > 0) {
            $this->decrement('stock', 1);

            return true;
        }

        return false;
    }

    /**
     * Resuelve una ruta relativa (images/urnas/..., urnas/... en storage public, o URL absoluta).
     */
    private function resolveFotoUrl(?string $raw): ?string
    {
        if (! $raw) {
            return null;
        }
        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
            return $raw;
        }
        $clean = ltrim($raw, '/');
        if (str_starts_with($clean, 'urnas/')) {
            return asset('storage/'.$clean);
        }

        return asset($clean);
    }

    /**
     * URL Foto Exterior (con fallback a foto_path / foto_front; null si no hay).
     */
    public function getFotoExteriorUrlAttribute(): string
    {
        $raw = $this->foto_exterior ?: ($this->foto_front ?: $this->foto_path);

        return $this->resolveFotoUrl($raw) ?? '';
    }

    /**
     * URL Foto Interior (tapizado / terminaciones / abierta; null si no hay).
     */
    public function getFotoInteriorUrlAttribute(): string
    {
        $raw = $this->foto_interior ?: $this->foto_open;

        return $this->resolveFotoUrl($raw) ?? '';
    }

    /**
     * URL principal de la urna (primera foto real disponible).
     */
    public function getFotoUrlAttribute(): string
    {
        $urls = $this->galeria_urls;

        return $urls[0] ?? '';
    }

    /**
     * Galería completa para el carrusel/modal (Exterior, Interior y Adicionales)
     */
    public function getGaleriaCompletaAttribute(): array
    {
        $galeria = [];

        if ($this->foto_exterior_url) {
            $galeria[] = [
                'titulo' => 'Vista Exterior',
                'subtitulo' => 'Estructura en madera, manillas y barniz',
                'url' => $this->foto_exterior_url,
                'tipo' => 'exterior',
            ];
        }

        if ($this->foto_interior_url) {
            $galeria[] = [
                'titulo' => 'Vista Interior y Tapizado',
                'subtitulo' => 'Acolchado satinado, almohadilla y terminaciones',
                'url' => $this->foto_interior_url,
                'tipo' => 'interior',
            ];
        }

        if (! empty($this->galeria_fotos) && is_array($this->galeria_fotos)) {
            foreach ($this->galeria_fotos as $idx => $item) {
                $raw = is_array($item) ? ($item['url'] ?? '') : $item;
                $tit = is_array($item) ? ($item['titulo'] ?? ('Detalle #'.($idx + 1))) : ('Detalle #'.($idx + 1));
                $url = $this->resolveFotoUrl($raw);
                if ($url && ! collect($galeria)->contains(fn ($g) => $g['url'] === $url)) {
                    $galeria[] = [
                        'titulo' => $tit,
                        'subtitulo' => 'Detalle fotográfico adicional',
                        'url' => $url,
                        'tipo' => 'adicional',
                    ];
                }
            }
        }

        return $galeria;
    }

    /**
     * Información de cobertura previsional estimada (IPS / AFP)
     */
    public function getCoberturaIpsAfpAttribute(): array
    {
        $precio = (float) $this->precio;
        $montoIps = 1070000; // Asignación por Muerte IPS 2026 (~$1.070.000)
        $montoAfp = 592500;  // Cuota Mortuoria AFP 15 UF (~$592.500)

        if ($precio <= $montoAfp) {
            return [
                'cubre_total' => true,
                'badge' => '100% Cubierto IPS / AFP',
                'clase_badge' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                'detalle' => 'Sin costo adicional ni copago familiar con Cuota Mortuoria AFP o Asignación IPS.',
                'copago_estimado' => 0,
            ];
        } elseif ($precio <= $montoIps) {
            return [
                'cubre_total' => true,
                'badge' => '100% Cubierto con Asignación IPS',
                'clase_badge' => 'bg-blue-100 text-blue-800 border-blue-300',
                'detalle' => 'Cubierto 100% por asignación IPS ($1.070.000). En caso de AFP requiere copago menor.',
                'copago_estimado' => max(0, $precio - $montoAfp),
            ];
        } else {
            return [
                'cubre_total' => false,
                'badge' => 'Gama Alta · Copago Preferencial',
                'clase_badge' => 'bg-amber-100 text-amber-900 border-amber-300',
                'detalle' => 'Se descuenta automáticamente el beneficio estatal de IPS o AFP del saldo final.',
                'copago_estimado' => max(0, $precio - $montoIps),
            ];
        }
    }

    /**
     * Arreglo de items {url, raw} de TODAS las fotos reales de la urna
     * (sin duplicados; útil para mostrar y eliminar en Bodega).
     */
    public function getGaleriaItemsAttribute(): array
    {
        $items = [];
        $vistos = [];

        $agregar = function (?string $raw) use (&$items, &$vistos) {
            if (! $raw) {
                return;
            }
            $url = $this->resolveFotoUrl($raw);
            if ($url && ! in_array($url, $vistos, true)) {
                $vistos[] = $url;
                $items[] = [
                    'url' => $url,
                    'raw' => $raw,
                ];
            }
        };

        $agregar($this->foto_exterior ?: ($this->foto_front ?: $this->foto_path));
        $agregar($this->foto_interior ?: $this->foto_open);

        if (! empty($this->galeria_fotos) && is_array($this->galeria_fotos)) {
            foreach ($this->galeria_fotos as $item) {
                $raw = is_array($item) ? ($item['url'] ?? '') : $item;
                $agregar($raw);
            }
        }

        return $items;
    }

    /**
     * Arreglo plano de URLs de TODAS las fotos reales de la urna
     * (para JSON-encode en Blade y pasarlo a JS sin parámetros extra).
     * Nunca incluye duplicados ni URLs vacías.
     */
    public function getGaleriaUrlsAttribute(): array
    {
        return array_values(array_filter(array_column($this->galeria_items, 'url')));
    }

    /**
     * Fotos de la urna (Frontal, Lateral, Abierta)
     */
    public function getFotosAttribute(): array
    {
        $fallback = asset('images/urnas/urn.jpg');

        return [
            'front' => $this->foto_exterior ? $this->foto_exterior_url : ($this->foto_front ? asset($this->foto_front) : ($this->foto_path ? asset($this->foto_path) : $fallback)),
            'side' => $this->foto_side ? asset($this->foto_side) : $fallback,
            'open' => $this->foto_interior ? $this->foto_interior_url : ($this->foto_open ? asset($this->foto_open) : $this->foto_interior_url),
        ];
    }
}
