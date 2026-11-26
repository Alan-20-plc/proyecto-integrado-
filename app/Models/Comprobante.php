<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comprobante extends Model
{
    use HasFactory;

    protected $table = 'comprobantes';

    protected $fillable = [
        'servicio_id',
        'abono_id',
        'numero_comprobante',
        'fecha_emision',
        'monto',
        'detalle',
    ];

    protected $casts = [
        'fecha_emision' => 'datetime',
        'monto' => 'decimal:2',
    ];

    public function servicio()
    {
        return $this->belongsTo(ServicioFunerario::class, 'servicio_id');
    }

    public function abono()
    {
        return $this->belongsTo(Abono::class, 'abono_id');
    }
}
