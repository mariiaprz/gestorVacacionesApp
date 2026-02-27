<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tipo extends Model
{
    protected $table = 'tipo';
    protected $fillable = ['nombre'];

    // Relación con Vacacion
    function vacaciones(): HasMany
    {
        return $this->hasMany('App\Models\Vacacion', 'idtipo');
    }
}