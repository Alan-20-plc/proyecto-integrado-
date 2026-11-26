<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Abono extends Model
{
    use HasFactory;

    protected $table = 'abonos';

    protected $fillable = [
        'servicio_id',
        'monto',
        'medio_pago',
        'institucion',
        'saldo_restante',
        'fecha_abono',
        'registrado_por',
        'notas',
    ];

    protected $casts = [
        'monto' => 'decimal:2',
        'saldo_restante' => 'decimal:2',
        'fecha_abono' => 'datetime',
    ];

    public function servicio()
    {
        return $this->belongsTo(ServicioFunerario::class, 'servicio_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }

    public function comprobante()
    {
        return $this->hasOne(Comprobante::class, 'abono_id');
    }
}
