<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use App\Models\Reserva;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ComentarioController extends Controller
{
    function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    // INDEX
    // Gestión de comentarios por parte de gestores y administradores
    function index(): View|RedirectResponse
    {
        if (Auth::user()->rol === 'user') {
            return back()->withErrors(['mensajeTexto' => 'No tienes permisos de administrador para moderar comentarios.']);
        }

        // Cargamos comentarios ordenados por fecha descendente, paginación a 10
        $comentarios = Comentario::with(['user', 'vacacion'])->orderBy('created_at', 'desc')->paginate(10);
        return view('comentario.index', ['comentarios' => $comentarios]);
    }

    // STORE
    // Comentarios por parte de usuarios
    function store(Request $request): RedirectResponse
    {
        // Solo usuarios pueden comentar
        if (Auth::user()->rol !== 'user') {
            return back()->withErrors(['mensajeTexto' => 'Los gestores no pueden dejar comentarios.']);
        }

        $request->validate([
            'id_vacacion' => 'required|exists:vacacion,id',
            'texto' => 'required|string|max:1000'
        ]);

        $comentario = new Comentario($request->only('texto'));
        $comentario->iduser = Auth::user()->id;
        $comentario->idvacacion = $request->id_vacacion;

        $result = false;

        try {
            // Se comprueba si el usuario ha reservado y finalizado el viaje
            $reserva = Reserva::where('iduser', $comentario->iduser)
                ->where('idvacacion', $comentario->idvacacion)
                ->first();

            if (!$reserva) {
                return back()->withErrors(['mensajeTexto' => 'Debes reservar el viaje para comentar.']);
            }

            if (!$reserva->isFinalizada()) {
                return back()->withErrors(['mensajeTexto' => 'Debes finalizar el viaje antes de comentar.']);
            }

            $result = $comentario->save();
            $txtmessage = 'Comentario publicado.';

        }
        catch (QueryException $e) {
            $txtmessage = 'Error al guardar comentario.';
        }
        catch (\Exception $e) {
            $txtmessage = 'Error fatal.';
        }

        $message = ['mensajeTexto' => $txtmessage];

        if ($result) {
            return back()->with('success', $txtmessage);
        }
        else {
            return back()->withInput()->withErrors($message);
        }
    }

    // UPDATE
    // Actualización de comentarios por parte de usuarios
    function update(Request $request, Comentario $comentario): RedirectResponse
    {
        $request->validate(['texto' => 'required|string|max:1000']);
        $result = false;

        try {
            // Solo el autor puede editar su comentario
            if ($comentario->iduser !== Auth::user()->id) {
                return back()->withErrors(['mensajeTexto' => 'Solo puedes editar tus comentarios.']);
            }

            // El comentario solo se puede editar en los primeros 15 minutos desde la fecha de creación
            if ($comentario->created_at->diffInMinutes(Carbon::now()) > 15) {
                return back()->withErrors(['mensajeTexto' => 'El tiempo de edición (15 min) ha expirado.']);
            }

            $comentario->texto = $request->texto;
            $result = $comentario->save();
            $txtmessage = 'Comentario editado correctamente.';

        }
        catch (QueryException $e) {
            $txtmessage = 'Error en base de datos al editar.';
        }
        catch (\Exception $e) {
            $txtmessage = 'Error fatal al editar.';
        }

        $message = ['mensajeTexto' => $txtmessage];

        if ($result) {
            return back()->with('success', $txtmessage);
        }
        else {
            return back()->withErrors($message);
        }
    }

    // DESTROY
    // Gestión de comentarios por parte de usuarios (propios) y gestores/administradores
    function destroy(Comentario $comentario): RedirectResponse
    {
        // Un usuario turista solo puede borrar sus propios comentarios
        if (Auth::user()->rol === 'user' && Auth::user()->id !== $comentario->iduser) {
            return back()->withErrors(['mensajeTexto' => 'No tienes permisos para borrar este comentario.']);
        }

        $result = false;

        try {
            $result = $comentario->delete();
            $txtmessage = 'Comentario eliminado.';
        }
        catch (\Exception $e) {
            $txtmessage = 'No se pudo eliminar el comentario.';
        }

        $message = ['mensajeTexto' => $txtmessage];

        if ($result) {
            return back()->with('success', $txtmessage);
        }
        else {
            return back()->withErrors($message);
        }
    }
}