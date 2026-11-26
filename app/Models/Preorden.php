<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Preorden extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'preordenes';

    protected $fillable = [
        'urna_id',
        'cliente_id',
        'monto',
        'estado_pago',
        'metodo_pago',
        'referencia_transaccion',
        'observaciones',
        'fecha_preorden',
    ];

    protected $casts = [
        'monto' => 'decimal:2',
        'fecha_preorden' => 'datetime',
    ];

    public function urna()
    {
        return $this->belongsTo(Urna::class, 'urna_id');
    }

    public function cliente()
    {
        return $this->belongsTo(ClienteContratante::class, 'cliente_id');
    }
}
