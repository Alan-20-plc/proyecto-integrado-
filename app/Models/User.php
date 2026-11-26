<?php

// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'rol', 'telefono', 'cargo',
        'estado_disponibilidad', 'vacaciones_delegadas',
        'dias_vacaciones_legales', 'fecha_inicio_vacaciones', 'fecha_fin_vacaciones',
        'subrogante_id', 'turno_semanal',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'vacaciones_delegadas' => 'boolean',
            'fecha_inicio_vacaciones' => 'date',
            'fecha_fin_vacaciones' => 'date',
            'dias_vacaciones_legales' => 'integer',
        ];
    }

    public function subrogante()
    {
        return $this->belongsTo(User::class, 'subrogante_id');
    }

    public function esGerencia(): bool
    {
        return in_array($this->rol, ['gerencia', 'admin', 'administrador']);
    }

    public function esChofer(): bool
    {
        return $this->rol === 'chofer';
    }

    public function esTaller(): bool
    {
        return $this->rol === 'taller';
    }

    public function esAdministrativo(): bool
    {
        return in_array($this->rol, ['administrativo', 'secretaria', 'gerencia', 'admin']);
    }

    public function estaDeVacaciones(): bool
    {
        if ($this->vacaciones_delegadas) {
            return true;
        }
        if ($this->fecha_inicio_vacaciones && $this->fecha_fin_vacaciones) {
            $hoy = now()->startOfDay();

            return $hoy->between($this->fecha_inicio_vacaciones->startOfDay(), $this->fecha_fin_vacaciones->endOfDay());
        }

        return false;
    }

    public function estaDisponible(): bool
    {
        if ($this->estaDeVacaciones()) {
            return false;
        }
        $estado = strtolower($this->estado_disponibilidad ?? 'disponible');

        return ! str_contains($estado, 'permiso') && ! str_contains($estado, 'licencia') && ! str_contains($estado, 'bloqueado');
    }

    public function tieneTurnoNocturno(): bool
    {
        return $this->turno_semanal === 'nocturno';
    }
}
