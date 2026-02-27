<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comentario extends Model
{
    protected $table = 'comentario';
    protected $fillable = ['iduser', 'idvacacion', 'texto'];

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
}