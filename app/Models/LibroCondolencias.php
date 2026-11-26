<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LibroCondolencias extends Model
{
    use HasFactory;

    protected $table = 'libros_condolencias';

    protected $fillable = [
        'servicio_id',
        'codigo_qr_token',
        'activo',
        'velas_virtuales',
        'hora_responso',
        'mapa_url',
        'plantilla_esquela',
        'esquela_titulo',
        'esquela_dedicatoria',
        'esquela_foto',
        'esquela_lugar_velacion',
        'esquela_hora_salida',
        'esquela_destino_final',
        'esquela_fecha_nacimiento',
        'esquela_fecha_fallecimiento',
        'esquela_ajustes',
        'plantilla_condolencia_id',
        'esquela_fondo',
        'esquela_tema_fondo',
        'esquela_marco_foto',
        'esquela_color_acento',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'velas_virtuales' => 'integer',
        'esquela_ajustes' => 'array',
    ];

    public function servicio()
    {
        return $this->belongsTo(ServicioFunerario::class, 'servicio_id');
    }

    public function plantillaCondolencia()
    {
        return $this->belongsTo(PlantillaCondolencia::class, 'plantilla_condolencia_id');
    }

    public function mensajes()
    {
        return $this->hasMany(MensajeCondolencia::class, 'libro_id')->latest();
    }
}
