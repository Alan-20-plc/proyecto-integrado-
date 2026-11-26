<?php

namespace App\Observers;

use App\Models\Preorden;

class PreordenObserver
{
    /**
     * Handle the Preorden "saved" event.
     */
    public function saved(Preorden $preorden): void
    {
        $urna = $preorden->urna;
        if (! $urna) {
            return;
        }

        if ($preorden->estado_pago === 'pagado') {
            $urna->estado = 'comprada';
            $urna->descontarStock();
            $urna->saveQuietly();
        } elseif ($preorden->estado_pago === 'anticipado') {
            $urna->estado = 'preordenada';
            $urna->descontarStock();
            $urna->saveQuietly();
        }
    }

    /**
     * Handle the Preorden "deleted" event.
     */
    public function deleted(Preorden $preorden): void
    {
        $urna = $preorden->urna;
        if ($urna) {
            $urna->estado = 'disponible';
            $urna->increment('stock', 1);
            $urna->saveQuietly();
        }
    }
}
