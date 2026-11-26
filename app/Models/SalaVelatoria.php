<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalaVelatoria extends Model
{
    use HasFactory;

    protected $table = 'salas_velatorias';

    protected $fillable = [
        'nombre_sala',
        'capacidad',
        'estado',
    ];

    public function servicios()
    {
        return $this->hasMany(ServicioFunerario::class, 'sala_id');
    }
}
