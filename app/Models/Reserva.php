<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reserva extends Model
{
    protected $table = 'reserva';
    protected $fillable = ['iduser', 'idvacacion'];

    // Relación con User
    function user(): BelongsTo
    {
        return $this->belongsTo('App\Models\User', 'iduser');
    }

    // Relación con Vacacion
    function vacacion(): BelongsTo
    {
        return $this->belongsTo('App\Models\Vacacion', 'idvacacion');
    }

    // Comprueba si la reserva está "finalizada" (si el updated_at es posterior al created_at)
    public function isFinalizada(): bool
    {
        // Si no existen las fechas, devolvemos false por precaución
        if (!$this->created_at || !$this->updated_at) {
            return false;
        }

        // Si la marca de modificación es más de 1 segundo posterior a la de creación, se da por finalizada.
        return $this->updated_at->timestamp > ($this->created_at->timestamp + 1);
    }
}