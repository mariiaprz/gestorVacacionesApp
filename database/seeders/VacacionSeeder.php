<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vacacion;
use App\Models\Foto;
use App\Models\Tipo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class VacacionSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiamos y creamos el directorio privado
        Storage::disk('local')->deleteDirectory('vacaciones');
        Storage::disk('local')->makeDirectory('vacaciones');

        // Aseguramos que los directorios tengan los permisos correctos
        // Sin ellos, las fotos no se mostrarán correctamente y se pondrá la imagen por defecto
        $path = storage_path('app/private/vacaciones');
        if (File::exists($path)) {
            File::chmod($path, 0755);
        }
        $privatePath = storage_path('app/private');
        if (File::exists($privatePath)) {
            File::chmod($privatePath, 0755);
        }

        // Obtenemos los IDs de los tipos
        $idPlaya = Tipo::where('nombre', 'Playa')->value('id');
        $idMontana = Tipo::where('nombre', 'Montaña')->value('id');
        $idCiudad = Tipo::where('nombre', 'Ciudad')->value('id');
        $idAventura = Tipo::where('nombre', 'Aventura')->value('id');
        $idRomantico = Tipo::where('nombre', 'Romántico')->value('id');
        $idExotico = Tipo::where('nombre', 'Exótico')->value('id');

        $tours = [
            [
                'titulo' => 'Gran Tour de Portugal: De Oporto al Algarve',
                'descripcion' => 'Recorre el país de norte a sur. Desde los tejados de Oporto y los palacios de Sintra hasta los acantilados dorados del Algarve.',
                'pais' => 'Portugal',
                'precio' => 1450.00,
                'idtipo' => $idCiudad,
                'origen' => ['destination-1.jpg', 'destination-2.jpg', 'destination-3.jpg', 'destination-4.jpg']
            ],
            [
                'titulo' => 'Tailandia Mística: Ruta de Templos y Dragones',
                'descripcion' => 'Sumérgete en la cultura budista profunda visitando el espectacular Wat Plai Laem y el Gran Buda dorado.',
                'pais' => 'Tailandia',
                'precio' => 1290.00,
                'idtipo' => $idExotico,
                'origen' => ['destination-5.jpg', 'destination-6.jpg', 'place-3.jpg', 'destination-7.jpg']
            ],
            [
                'titulo' => 'Paraíso Turquesa en las Playas de Islas Phi Phi',
                'descripcion' => 'Navega en una barca tradicional por las aguas turquesas del mar de Andamán. Relax puro en arena blanca.',
                'pais' => 'Tailandia',
                'precio' => 1100.00,
                'idtipo' => $idPlaya,
                'origen' => 'destination-8.jpg'
            ],
            [
                'titulo' => 'Escapada Romántica a la Torre Eiffel en París',
                'descripcion' => 'La vista más icónica del mundo. Disfruta de un picnic inolvidable en el Campo de Marte con la Dama de Hierro.',
                'pais' => 'Francia',
                'precio' => 850.00,
                'idtipo' => $idRomantico,
                'origen' => 'destination-9.jpg'
            ],
            [
                'titulo' => 'Relax Absoluto en las Villas Privadas de Ubud',
                'descripcion' => 'Villas de lujo con piscina infinita rodeadas de la densa jungla de Bali. Paz y desconexión total.',
                'pais' => 'Indonesia',
                'precio' => 1600.00,
                'idtipo' => $idRomantico,
                'origen' => 'destination-10.jpg'
            ],
            [
                'titulo' => 'Aventura Extrema en la Playa Kelingking de Nusa',
                'descripcion' => 'Descubre la famosa playa con forma de T-Rex. Un paisaje salvaje y acantilados de infarto para fotos únicas.',
                'pais' => 'Indonesia',
                'precio' => 1250.00,
                'idtipo' => $idAventura,
                'origen' => 'destination-11.jpg'
            ],
            [
                'titulo' => 'Senderismo entre los Arrozales Verdes de Tegalalang',
                'descripcion' => 'Caminatas al amanecer entre las terrazas de arroz más famosas de Bali. Conexión total con la naturaleza.',
                'pais' => 'Indonesia',
                'precio' => 950.00,
                'idtipo' => $idExotico,
                'origen' => 'destination-12.jpg'
            ],
            [
                'titulo' => 'Lagos Esmeralda en las Rocosas de Canadá',
                'descripcion' => 'El impresionante Lago Moraine y las Montañas Rocosas. Un espectáculo visual de aguas turquesas y picos nevados.',
                'pais' => 'Canadá',
                'precio' => 2200.00,
                'idtipo' => $idMontana,
                'origen' => 'place-2.jpg'
            ],
            [
                'titulo' => 'Sídney al Completo y la Famosa Ópera House',
                'descripcion' => 'Visita la ciudad más vibrante de Australia, navega por su bahía y descubre el icónico edificio de la Ópera.',
                'pais' => 'Australia',
                'precio' => 2400.00,
                'idtipo' => $idCiudad,
                'origen' => 'place-4.jpg'
            ],
            [
                'titulo' => 'Lujo y Playas Vírgenes en las Islas Seychelles',
                'descripcion' => 'Arena blanca, rocas de granito y aguas cristalinas en un entorno de lujo exclusivo y privacidad absoluta.',
                'pais' => 'Seychelles',
                'precio' => 2500.00,
                'idtipo' => $idPlaya,
                'origen' => 'place-1.jpg'
            ]
        ];

        foreach ($tours as $dato) {
            $vacacion = Vacacion::create([
                'titulo' => $dato['titulo'],
                'descripcion' => $dato['descripcion'],
                'pais' => $dato['pais'],
                'precio' => $dato['precio'],
                'idtipo' => $dato['idtipo']
            ]);

            $listaImagenes = is_array($dato['origen']) ? $dato['origen'] : [$dato['origen']];

            foreach ($listaImagenes as $nombreArchivo) {
                $rutaOrigen = public_path('assets/images/' . $nombreArchivo);

                if (File::exists($rutaOrigen)) {
                    $ext = File::extension($rutaOrigen);
                    $nombreNuevo = 'v_' . $vacacion->id . '_' . uniqid() . '.' . $ext;

                    // Guardamos en la carpeta vacaciones (que mapea a app/private/vacaciones con el local disk)
                    Storage::disk('local')->put('vacaciones/' . $nombreNuevo, File::get($rutaOrigen));

                    Foto::create([
                        'idvacacion' => $vacacion->id,
                        'ruta' => $nombreNuevo
                    ]);
                }
            }
        }
    }
}