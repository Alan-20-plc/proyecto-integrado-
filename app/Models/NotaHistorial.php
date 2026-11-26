<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotaHistorial extends Model
{
    use HasFactory;

    protected $table = 'notas_historial';

    protected $fillable = [
        'servicio_id',
        'user_id',
        'descripcion',
    ];

    public function servicio()
    {
        return $this->belongsTo(ServicioFunerario::class, 'servicio_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
