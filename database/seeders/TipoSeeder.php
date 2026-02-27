<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tipo;

class TipoSeeder extends Seeder
{
    public function run(): void
    {
        $tipos = ['Playa', 'Montaña', 'Ciudad', 'Aventura', 'Romántico', 'Exótico'];

        foreach ($tipos as $nombre) {
            Tipo::create(['nombre' => $nombre]);
        }
    }
}