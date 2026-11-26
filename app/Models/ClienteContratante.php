<?php

namespace App\Models;

use App\Rules\RutChileno;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClienteContratante extends Model
{
    use HasFactory;

    protected $table = 'clientes_contratantes';

    protected $fillable = [
        'rut',
        'nombre_completo',
        'telefono',
        'email',
        'direccion',
        'parentesco_habitual',
    ];

    public function scopeConRutEquivalente(Builder $query, string $rut): Builder
    {
        return $query->whereRaw(
            "LOWER(REPLACE(REPLACE(rut, '.', ''), ' ', '')) = ?",
            [RutChileno::normalizar($rut)]
        );
    }

    public function servicios()
    {
        return $this->hasMany(ServicioFunerario::class, 'cliente_id');
    }
}
