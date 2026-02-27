<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Foto extends Model
{
    protected $table = 'foto';
    protected $fillable = ['idvacacion', 'ruta'];

    // Relación con Vacacion
    function vacacion(): BelongsTo
    {
        return $this->belongsTo('App\Models\Vacacion', 'idvacacion');
    }
}