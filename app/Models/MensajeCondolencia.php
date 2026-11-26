<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MensajeCondolencia extends Model
{
    use HasFactory;

    protected $table = 'mensajes_condolencias';

    protected $fillable = [
        'libro_id',
        'nombre_visitante',
        'parentesco',
        'mensaje',
        'fotografia',
    ];

    public function libro()
    {
        return $this->belongsTo(LibroCondolencias::class, 'libro_id');
    }
}
