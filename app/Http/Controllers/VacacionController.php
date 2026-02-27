<?php

namespace App\Http\Controllers;

use App\Models\Vacacion;
use App\Models\Tipo;
use App\Models\Reserva;
use App\Models\Foto;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class VacacionController extends Controller
{
    function __construct()
    {
        $this->middleware('auth')->except(['show']);
    }

    // INDEX
    // Muestra las vacaciones
    public function index(Request $request): View|RedirectResponse
    {
        // Comprobamos si el usuario es un turista para bloquearle acceso
        if (Auth::user()->rol === 'user') {
            return back()->withErrors(['mensajeTexto' => 'No tienes permisos de administrador para ver todos los destinos.']);
        }

        $vacaciones = Vacacion::with('tipo')->orderBy('id', 'desc')->paginate(10);
        return view('vacacion.index', ['vacaciones' => $vacaciones]);
    }

    // SHOW
    // Muestra los detalles de una vacación
    function show($id): View
    {
        // Buscamos la vacación con sus relaciones, si no la encuentra lanza una excepción
        $vacacion = Vacacion::with(['fotos', 'tipo', 'comentarios.user'])->findOrFail($id);
        $haReservado = false;
        $haFinalizado = false;

        // Comprueba si el usuario autentificado ha reservado la vacación
        if (Auth::check() && Auth::user()->rol === 'user') {
            $reserva = Reserva::where('iduser', Auth::user()->id)
                ->where('idvacacion', $id)
                ->first();

            // Comprobamos que la reserva existe y si el viaje ha finalizado
            if ($reserva) {
                $haReservado = true;
                $haFinalizado = $reserva->isFinalizada();
            }
        }

        return view('vacacion.show', ['vacacion' => $vacacion, 'haReservado' => $haReservado, 'haFinalizado' => $haFinalizado]);
    }

    // CREATE
    // Muestra el formulario para crear una vacación
    function create(): View|RedirectResponse
    {
        // Comprobamos si el usuario es un turista para bloquearle acceso
        if (Auth::user()->rol === 'user') {
            return back()->withErrors(['mensajeTexto' => 'No tienes permisos para crear destinos.']);
        }

        $tipos = Tipo::all();
        return view('vacacion.create', ['tipos' => $tipos]);
    }

    // STORE
    // Guarda una vacación
    function store(Request $request): RedirectResponse
    {
        // Comprobamos si el usuario es un turista para bloquearle acceso
        if (Auth::user()->rol === 'user') {
            return back()->withErrors(['mensajeTexto' => 'No tienes permisos para crear destinos.']);
        }

        $request->validate([
            'titulo' => 'required|string|unique:vacacion,titulo|max:255',
            'descripcion' => 'required|string',
            'precio' => 'required|numeric|min:0',
            'pais' => 'required|string|max:100',
            'idtipo' => 'required|exists:tipo,id',
            'fotos' => 'nullable|array',
            'fotos.*' => 'image|max:2048'
        ]);

        // Creamos la vacación sin fotos, ya que se guardan en otra tabla
        $vacacion = new Vacacion($request->except('fotos'));
        $result = false;

        try {
            $result = $vacacion->save();
            $txtmessage = 'Paquete vacacional creado con éxito.';

            // Guardamos las fotos si existen
            if ($request->hasFile('fotos')) {
                foreach ($request->file('fotos') as $file) {
                    $ruta = $this->uploadMultiple($file, $vacacion);
                    $foto = new Foto();
                    $foto->idvacacion = $vacacion->id;
                    $foto->ruta = $ruta;
                    $foto->save();
                }
            }

        }
        catch (UniqueConstraintViolationException $e) {
            $txtmessage = 'Ya existe un viaje con ese título.';
        }
        catch (QueryException $e) {
            $txtmessage = 'Error en base de datos al crear.';
        }
        catch (\Exception $e) {
            $txtmessage = 'Error fatal al crear.';
        }

        $message = ['mensajeTexto' => $txtmessage];

        if ($result) {
            return redirect()->route('vacacion.index')->with('success', $txtmessage);
        }
        else {
            return back()->withInput()->withErrors($message);
        }
    }

    // EDIT
    // Muestra el formulario para editar una vacación
    function edit(Vacacion $vacacion): View|RedirectResponse
    {
        // Comprobamos si el usuario es un turista para bloquearle acceso
        if (Auth::user()->rol === 'user') {
            return back()->withErrors(['mensajeTexto' => 'No tienes permisos para editar destinos.']);
        }

        $tipos = Tipo::all();
        return view('vacacion.edit', ['vacacion' => $vacacion, 'tipos' => $tipos]);
    }

    // UPDATE
    // Actualiza una vacación
    function update(Request $request, Vacacion $vacacion): RedirectResponse
    {
        // Comprobamos si el usuario es un turista para bloquearle acceso
        if (Auth::user()->rol === 'user') {
            return back()->withErrors(['mensajeTexto' => 'No tienes permisos para editar destinos.']);
        }

        $request->validate([
            'titulo' => 'required|string|max:255|unique:vacacion,titulo,' . $vacacion->id,
            'descripcion' => 'required|string',
            'precio' => 'required|numeric|min:0',
            'pais' => 'required|string|max:100',
            'idtipo' => 'required|exists:tipo,id',
            'fotos' => 'nullable|array',
            'fotos.*' => 'image|max:2048',
            'eliminar_fotos' => 'nullable|array',
            'eliminar_fotos.*' => 'exists:foto,id'
        ]);

        $vacacion->fill($request->except(['fotos', 'eliminar_fotos']));
        $result = false;

        try {
            $result = $vacacion->save();
            $txtmessage = 'Paquete vacacional actualizado.';

            // Borrar fotos marcadas
            if ($request->has('eliminar_fotos')) {
                foreach ($request->input('eliminar_fotos') as $fotoId) {
                    $foto = Foto::where('id', $fotoId)
                        ->where('idvacacion', $vacacion->id) // Sólo fotos de esta vacación
                        ->first();

                    if ($foto) {
                        $path = storage_path('app/private/vacaciones/' . $foto->ruta);
                        if (file_exists($path)) {
                            unlink($path); // Elimina el archivo físico
                        }
                        $foto->delete();
                    }
                }
            }

            // Subir nuevas fotos
            if ($request->hasFile('fotos')) {
                foreach ($request->file('fotos') as $file) {
                    $ruta = $this->uploadMultiple($file, $vacacion);
                    $foto = new Foto();
                    $foto->idvacacion = $vacacion->id;
                    $foto->ruta = $ruta;
                    $foto->save();
                }
            }

        }
        catch (UniqueConstraintViolationException $e) {
            $txtmessage = 'Ya existe un viaje con ese título.';
        }
        catch (QueryException $e) {
            $txtmessage = 'Error en base de datos al actualizar.';
        }
        catch (\Exception $e) {
            $txtmessage = 'Error fatal al actualizar.';
        }

        $message = ['mensajeTexto' => $txtmessage];

        if ($result) {
            return redirect()->route('vacacion.index')->with('success', $txtmessage);
        }
        else {
            return back()->withInput()->withErrors($message);
        }
    }

    // DESTROY
    // Elimina una vacación
    function destroy(Vacacion $vacacion): RedirectResponse
    {
        // Comprobamos si el usuario es un turista para bloquearle acceso
        if (Auth::user()->rol === 'user') {
            return back()->withErrors(['mensajeTexto' => 'No tienes permisos para eliminar destinos.']);
        }

        try {
            $result = $vacacion->delete();
            $txtmessage = 'Paquete vacacional eliminado.';
        }
        catch (\Exception $e) {
            $txtmessage = 'No se ha podido eliminar el paquete (puede tener reservas asociadas).';
            $result = false;
        }

        if ($result) {
            return redirect()->route('vacacion.index')->with('success', $txtmessage);
        }
        else {
            return back()->withErrors(['mensajeTexto' => $txtmessage]);
        }
    }

    // UPLOAD MULTIPLE
    // Sube varias fotos
    private function uploadMultiple($file, Vacacion $vacacion): string
    {
        // Generamos un nombre único con uniqid()
        $name = 'vacacion_' . $vacacion->id . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

        $file->storeAs('vacaciones', $name);

        // Guardamos solo el nombre del archivo en la BD
        return $name;
    }
}