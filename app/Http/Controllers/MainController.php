<?php

namespace App\Http\Controllers;

use App\Models\Vacacion;
use App\Models\Tipo;
use App\Models\Comentario;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB; // Nos permite usar, entre otras cosas, DB::raw() para hacer consultas SQL puras

class MainController extends Controller
{
    // INDEX
    // Carga la página de inicio
    public function index(): View
    {
        $tipos = Tipo::all();

        // Calculamos los 4 países con más paquetes vacacionales
        $topPaises = Vacacion::select('pais', DB::raw('count(*) as total'))
            ->groupBy('pais')
            ->orderBy('total', 'desc')
            ->take(4)
            ->get();
            
        // Sacamos 6 destinos al azar (con su tipo) para la sección "Descubre Nuestras Opciones"
        $destinosAzar = Vacacion::with(['tipo', 'fotos'])
            ->inRandomOrder()
            ->take(6) 
            ->get();

        // Cogemos los 5 comentarios más recientes con su usuario
        $ultimosComentarios = Comentario::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        return view('main.index', [
            'tipos' => $tipos,
            'topPaises' => $topPaises,
            'destinosAzar' => $destinosAzar,
            'ultimosComentarios' => $ultimosComentarios
        ]);
    }

    // CONTACT
    // Carga la página de contacto
    public function contact(): View
    {
        return view('main.contact');
    }

    // DESTINATIONS
    // Carga el catálogo de viajes con filtros
    public function destinations(Request $request)
    {
        try {
            // Cargamos las vacaciones con sus tipos y fotos
            $query = Vacacion::with(['tipo', 'fotos']);

            // Buscador por texto (título o país)
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('titulo', 'like', '%' . $search . '%')
                        ->orWhere('pais', 'like', '%' . $search . '%');
                });
            }

            // Filtro por categoría, usando el idtipo
            if ($request->filled('tipo_id')) {
                $query->where('idtipo', $request->tipo_id);
            }

            // Filtro por precio máximo
            if ($request->filled('precio_max')) {
                $query->where('precio', '<=', $request->precio_max);
            }

            // Ordenación por precio o fecha de creación, ordenando por defecto por fecha
            $sortBy = $request->get('sort_by', 'created_at');
            switch ($sortBy) {
                case 'precio_asc':
                    $query->orderBy('precio', 'asc');
                    break;
                case 'precio_desc':
                    $query->orderBy('precio', 'desc');
                    break;
                case 'created_at':
                default:
                    $query->orderBy('created_at', 'desc');
                    break;
            }

            // Paginación a 9
            $vacaciones = $query->paginate(9)->withQueryString();

            // Tipos para el desplegable del filtro
            $tipos = Tipo::all();

            return view('main.destinations', [
                'vacaciones' => $vacaciones,
                'tipos' => $tipos
            ]);

        }
        catch (\Exception $e) {
            $message = [
                'mensajeTexto' => 'Error de base de datos al cargar los destinos.'
            ];
            return redirect()->route('main.index')->withErrors($message);
        }
    }
}