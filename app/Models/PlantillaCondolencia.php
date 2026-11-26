<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlantillaCondolencia extends Model
{
    use HasFactory;

    protected $table = 'plantillas_condolencia';

    public const TEMAS_FONDO = [
        'floral_oficial' => 'Floral Palomas y Eucalipto (Oficial)',
        'cielo_celestial' => 'Cielo Celestial y Nubes Doradas',
        'rosas_lirios' => 'Rosas Blancas y Lirios de Paz',
        'solemne_marino' => 'Solemne Azul Marino y Oro',
    ];

    protected $fillable = [
        'nombre',
        'tema_fondo',
        'encabezado',
        'mensaje_predeterminado',
        'color_acento',
        'imagen_fondo',
        'ajustes_layout',
    ];

    protected $casts = [
        'ajustes_layout' => 'array',
    ];

    public function getImagenFondoUrlAttribute(): ?string
    {
        if (! $this->imagen_fondo) {
            return null;
        }

        return asset('storage/'.ltrim($this->imagen_fondo, '/'));
    }
}
