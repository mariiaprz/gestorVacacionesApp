<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vacacion extends Model
{
    protected $table = 'vacacion';

    protected $fillable = ['titulo', 'descripcion', 'precio', 'idtipo', 'pais'];

    // Helper para las vistas
    public function getPath()
    {
        // Buscamos la primera foto de este destino
        $foto = $this->fotos->first();

        if ($foto) {
            // Retornamos la URL que apunta al método view del FotoController
            return route('foto.view', $foto->id);
        }

        // Si no tiene fotos, imagen por defecto
        return asset('assets/images/destination-1.jpg');
    }

    // Relación con Tipo
    function tipo(): BelongsTo
    {
        return $this->belongsTo('App\Models\Tipo', 'idtipo');
    }

    // Relación con Foto
    function fotos(): HasMany
    {
        return $this->hasMany('App\Models\Foto', 'idvacacion');
    }

    // Relación con Reserva
    function reservas(): HasMany
    {
        return $this->hasMany('App\Models\Reserva', 'idvacacion');
    }

    // Relación con Comentario
    function comentarios(): HasMany
    {
        return $this->hasMany('App\Models\Comentario', 'idvacacion');
    }
}