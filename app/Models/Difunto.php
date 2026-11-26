<?php

namespace App\Models;

use App\Rules\RutChileno;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Difunto extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'difuntos';

    protected $fillable = [
        'rut_difunto',
        'nombre_completo',
        'foto_difunto',
        'plantilla_esquela',
        'fecha_fallecimiento',
        'credo',
        'escolaridad',
        'ultimo_oficio',
        'lugar_fallecimiento_tipo',
        'oficio_fiscalia',
        'folio_seremi',
        'lugar_culto',
        'lider_espiritual',
        'cementerio_destino',
    ];

    protected $casts = [
        'fecha_fallecimiento' => 'date',
    ];

    public function scopeConRutEquivalente(Builder $query, string $rut): Builder
    {
        return $query->whereRaw(
            "LOWER(REPLACE(REPLACE(rut_difunto, '.', ''), ' ', '')) = ?",
            [RutChileno::normalizar($rut)]
        );
    }

    public function servicios()
    {
        return $this->hasMany(ServicioFunerario::class, 'difunto_id')->withTrashed();
    }

    public function servicio()
    {
        return $this->hasOne(ServicioFunerario::class, 'difunto_id');
    }

    /**
     * Determina si requiere Oficio de Fiscalía (ej: deceso en SML)
     */
    public function requiereFiscalia(): bool
    {
        return str_contains(strtoupper($this->lugar_fallecimiento_tipo ?? ''), 'SML')
            || str_contains(strtoupper($this->lugar_culto ?? ''), 'SML');
    }

    /**
     * Determina si requiere Folio Seremi por traslado interurbano / fuera de Temuco
     */
    public function requiereSeremi(): bool
    {
        $destino = strtoupper($this->cementerio_destino ?? '');

        return ! empty($destino) && ! str_contains($destino, 'TEMUCO');
    }

    /**
     * URL de la fotografía del difunto con fallback respetuoso
     */
    public function getFotoUrlAttribute(): string
    {
        if (! empty($this->foto_difunto)) {
            if (str_starts_with($this->foto_difunto, 'http://') || str_starts_with($this->foto_difunto, 'https://')) {
                return $this->foto_difunto;
            }

            return asset(ltrim($this->foto_difunto, '/'));
        }

        // Fallback: avatar/silueta sobria institucional en data URI SVG
        return "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200' width='200' height='200'%3E%3Crect width='200' height='200' fill='%23162E4D'/%3E%3Ccircle cx='100' cy='75' r='38' fill='%238FA3B8'/%3E%3Cpath d='M35 180 C35 130 65 125 100 125 C135 125 165 130 165 180 Z' fill='%238FA3B8'/%3E%3Cpath d='M97 18 h6 v16 h14 v6 h-14 v20 h-6 v-20 h-14 v-6 h14 Z' fill='%23F59E0B' opacity='0.7'/%3E%3C/svg%3E";
    }

    /**
     * Metadatos y diseño del boceto de esquela seleccionado
     */
    public function getPlantillaInfoAttribute(): array
    {
        $key = $this->plantilla_esquela ?: 'clasico_palomas';

        $plantillas = [
            'clasico_palomas' => [
                'clave' => 'clasico_palomas',
                'nombre' => 'Clásico con Palomas',
                'subtitulo' => 'Sereno, celestial y blanco puro con palomas de la paz',
                'estilo_borde' => 'border-slate-300 ring-2 ring-slate-200',
                'bg_gradient' => 'from-slate-50 via-white to-slate-100',
                'bg_header' => 'bg-gradient-to-r from-slate-800 via-[#162E4D] to-slate-800',
                'color_acento' => 'text-[#162E4D]',
                'icono_principal' => 'fa-dove',
                'adorno' => '🕊️',
                'marco_foto' => 'rounded-full border-4 border-slate-300 shadow-md ring-4 ring-white',
                'lema' => 'Descansa en los brazos de la eternidad y la paz',
                'cita' => '«El Señor es mi pastor, nada me faltará. En lugares de delicados pastos me hará descansar.»',
            ],
            'solemne_dorado' => [
                'clave' => 'solemne_dorado',
                'nombre' => 'Solemne Dorado',
                'subtitulo' => 'Azul medianoche profundo, orlas doradas y elegancia majestuosa',
                'estilo_borde' => 'border-amber-400 ring-4 ring-amber-400/30 shadow-2xl',
                'bg_gradient' => 'from-[#0A1626] via-[#162E4D] to-[#0A1626] text-white',
                'bg_header' => 'bg-gradient-to-r from-amber-600 via-yellow-500 to-amber-600 text-slate-950',
                'color_acento' => 'text-amber-300',
                'icono_principal' => 'fa-crown',
                'adorno' => '⚜️',
                'marco_foto' => 'rounded-full border-4 border-amber-400 shadow-lg ring-4 ring-amber-500/50',
                'lema' => 'En honra perpétua a una vida colmada de amor, rectitud y dignidad',
                'cita' => '«Bienaventurados los limpios de corazón, porque ellos verán a Dios.»',
            ],
            'cruz_tradicional' => [
                'clave' => 'cruz_tradicional',
                'nombre' => 'Cruz Tradicional',
                'subtitulo' => 'Crucifijo ceremonial, recogimiento católico y fe perenne',
                'estilo_borde' => 'border-slate-400 ring-2 ring-[#162E4D]',
                'bg_gradient' => 'from-[#F8FAFC] via-[#EEF2F6] to-[#E2E8F0]',
                'bg_header' => 'bg-[#162E4D] text-[#DCE3EA]',
                'color_acento' => 'text-[#162E4D]',
                'icono_principal' => 'fa-cross',
                'adorno' => '✝',
                'marco_foto' => 'rounded-full border-4 border-[#162E4D] shadow-md ring-4 ring-white',
                'lema' => 'Dales Señor el descanso eterno y brille para ellos la luz perpetua',
                'cita' => '«Yo soy la resurrección y la vida; el que cree en mí, aunque esté muerto, vivirá.» — Juan 11:25',
            ],
            'sobrio_laico' => [
                'clave' => 'sobrio_laico',
                'nombre' => 'Sobrio y Laico',
                'subtitulo' => 'Homenaje universal, memoria cívica, laureles y legado humano',
                'estilo_borde' => 'border-zinc-300 ring-2 ring-zinc-400 shadow-lg',
                'bg_gradient' => 'from-[#FDFBF7] via-[#F4EFEA] to-[#EBE4DC]',
                'bg_header' => 'bg-gradient-to-r from-[#292524] via-[#44403C] to-[#292524] text-amber-100',
                'color_acento' => 'text-[#292524]',
                'icono_principal' => 'fa-feather',
                'adorno' => '🌿',
                'marco_foto' => 'rounded-2xl border-4 border-stone-400 shadow-md ring-4 ring-white',
                'lema' => 'Su memoria florece en cada recuerdo, obra y corazón que tocó',
                'cita' => '«No hay mayor legado que el afecto sincero y la huella imborrable dejada a quienes amó.»',
            ],
            'floral_oficial' => [
                'clave' => 'floral_oficial',
                'nombre' => 'Floral',
                'subtitulo' => 'Homenaje de paz entre flores y palomas',
                'estilo_borde' => 'border-emerald-200 ring-2 ring-rose-100',
                'bg_gradient' => 'from-rose-50 via-white to-emerald-50',
                'bg_header' => 'bg-gradient-to-r from-emerald-800 via-emerald-700 to-emerald-800 text-white',
                'color_acento' => 'text-emerald-800',
                'icono_principal' => 'fa-dove',
                'adorno' => '🌸🕊️',
                'marco_foto' => 'rounded-full border-4 border-emerald-200 shadow-md ring-4 ring-white',
                'lema' => 'Que la paz y la belleza de su recuerdo acompañen a su familia',
                'cita' => '«El amor permanece para siempre en quienes tuvieron la dicha de compartir su vida.»',
            ],
            'cruz_dorada' => [
                'clave' => 'cruz_dorada',
                'nombre' => 'Cruz Dorada',
                'subtitulo' => 'Una despedida solemne, iluminada por la fe',
                'estilo_borde' => 'border-amber-400 ring-4 ring-amber-200/60',
                'bg_gradient' => 'from-[#0A1626] via-[#162E4D] to-[#0A1626] text-amber-100',
                'bg_header' => 'bg-gradient-to-r from-amber-600 via-yellow-500 to-amber-600 text-slate-950',
                'color_acento' => 'text-amber-300',
                'icono_principal' => 'fa-cross',
                'adorno' => '✝️',
                'marco_foto' => 'rounded-full border-4 border-amber-400 shadow-lg ring-4 ring-amber-500/40',
                'lema' => 'En la esperanza de la vida eterna y el descanso en paz',
                'cita' => '«Yo soy la resurrección y la vida; el que cree en mí, aunque esté muerto, vivirá.» — Juan 11:25',
            ],
        ];

        if (preg_match('/^custom_([1-9][0-9]*)$/', $key, $coincidencias) === 1) {
            $plantillaPersonalizada = PlantillaCondolencia::find((int) $coincidencias[1]);

            if ($plantillaPersonalizada) {
                return array_replace($plantillas['clasico_palomas'], [
                    'clave' => $key,
                    'nombre' => $plantillaPersonalizada->nombre,
                    'subtitulo' => $plantillaPersonalizada->mensaje_predeterminado ?: 'Plantilla gráfica personalizada',
                    'adorno' => match ($plantillaPersonalizada->tema_fondo) {
                        'rosas_lirios' => '🌸',
                        'cielo_celestial' => '☁️',
                        'solemne_marino' => '✝️',
                        default => '🕊️',
                    },
                ]);
            }
        }

        return $plantillas[$key] ?? $plantillas['clasico_palomas'];
    }
}
