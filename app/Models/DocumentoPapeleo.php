<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentoPapeleo extends Model
{
    use HasFactory;

    protected $table = 'documentos_papeleo';

    public const TIPOS_DOCUMENTO = [
        'Certificado Defunción',
        'Pase Sepultación',
        'Contrato',
        'Asignación IPS/AFP',
        'Otro',
    ];

    protected $fillable = [
        'titulo',
        'tipo_documento',
        'rut_asociado',
        'fecha_emision',
        'archivo_path',
        'nombre_original',
        'mime_type',
        'observaciones',
        'user_id',
    ];

    protected $casts = [
        'fecha_emision' => 'date',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getArchivoUrlAttribute(): string
    {
        return asset('storage/'.ltrim($this->archivo_path, '/'));
    }

    public function getEsPdfAttribute(): bool
    {
        if ($this->mime_type && str_contains(strtolower($this->mime_type), 'pdf')) {
            return true;
        }

        return str_ends_with(strtolower($this->archivo_path), '.pdf');
    }

    public function getEsImagenAttribute(): bool
    {
        if ($this->mime_type && str_starts_with(strtolower($this->mime_type), 'image/')) {
            return true;
        }

        return (bool) preg_match('/\.(jpe?g|png|webp|gif)$/i', $this->archivo_path);
    }

    public function getBadgeClaseAttribute(): string
    {
        return match ($this->tipo_documento) {
            'Certificado Defunción' => 'bg-slate-100 text-slate-800 border-slate-300',
            'Pase Sepultación' => 'bg-amber-50 text-amber-800 border-amber-300',
            'Contrato' => 'bg-blue-50 text-blue-800 border-blue-300',
            'Asignación IPS/AFP' => 'bg-emerald-50 text-emerald-800 border-emerald-300',
            default => 'bg-gray-100 text-gray-700 border-gray-300',
        };
    }
}
