<?php

namespace App\Http\Controllers;

use App\Models\Foto;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class FotoController extends Controller
{

    // VIEW
    // Muestra la imagen
    public function view($id): BinaryFileResponse
    {
        $foto = Foto::find($id);

        // Si no existe la foto, se muestra una por defecto
        if (!$foto) {
            return response()->file(base_path('public/assets/images/destination-1.jpg'));
        }

        // Buscamos en la carpeta storage/app/private/vacaciones
        $path = storage_path('app/private/vacaciones/' . $foto->ruta);

        if (!file_exists($path)) {
            return response()->file(base_path('public/assets/images/destination-1.jpg'));
        }

        return response()->file($path);
    }

    // DESTROY
    // Borra la foto
    function destroy(Foto $foto): RedirectResponse
    {
        // Comprobamos si el usuario es un turista para bloquearle acceso
        if (Auth::check() && Auth::user()->rol === 'user') {
            return back()->withErrors(['mensajeTexto' => 'No tienes permisos para eliminar fotos.']);
        }

        try {
            // Buscamos la ruta de la foto
            $path = storage_path('app/private/vacaciones/' . $foto->ruta);

            // Si existe la foto, se borra
            if (file_exists($path)) {
                unlink($path); // Borra el archivo físico, solo con foto->delete() se nos llenaría el disco de fotos viejas
            }

            // Se borra la foto de la base de datos
            $foto->delete();
            return back()->with('success', 'Imagen eliminada.');
        }
        catch (\Exception $e) {
            return back()->withErrors(['mensajeTexto' => 'Error al eliminar.']);
        }
    }
}