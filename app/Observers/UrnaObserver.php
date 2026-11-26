<?php

namespace App\Observers;

use App\Models\Urna;

class UrnaObserver
{
    /**
     * Handle the Urna "creating" event.
     */
    public function creating(Urna $urna): void
    {
        if (empty($urna->codigo)) {
            $nextId = (Urna::max('id') ?? 0) + 1;
            $urna->codigo = 'URN-'.str_pad((string) $nextId, 4, '0', STR_PAD_LEFT);
        }

        if (empty($urna->estado)) {
            $urna->estado = 'disponible';
        }

        if (empty($urna->qr_code)) {
            $urna->qr_code = 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data='.urlencode($urna->codigo);
        }
    }

    /**
     * Handle the Urna "saved" event.
     */
    public function saved(Urna $urna): void
    {
        // Si el stock llega a 0 y estaba disponible, podemos ajustar estado si aplica
    }
}
