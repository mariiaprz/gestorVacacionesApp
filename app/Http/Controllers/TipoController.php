<?php

namespace App\Http\Controllers;

use App\Models\Tipo;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TipoController extends Controller
{
    function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    // INDEX
    // Muestra todos los tipos
    function index(): View|RedirectResponse
    {
        if (Auth::user()->rol === 'user') {
            return back()->withErrors(['mensajeTexto' => 'No tienes permisos de administrador para ver categorías.']);
        }

        $tipos = Tipo::paginate(10);
        return view('tipo.index', ['tipos' => $tipos]);
    }

    // CREATE
    // Muestra el formulario para crear un nuevo tipo
    function create(): View|RedirectResponse
    {
        if (Auth::user()->rol === 'user') {
            return back()->withErrors(['mensajeTexto' => 'No tienes permisos de administrador para crear categorías.']);
        }

        return view('tipo.create');
    }

    // DESTROY
    // Elimina un tipo
    function destroy(Tipo $tipo): RedirectResponse
    {
        if (Auth::user()->rol === 'user') {
            return back()->withErrors(['mensajeTexto' => 'No tienes permisos de administrador para eliminar categorías.']);
        }

        try {
            $result = $tipo->delete();
            $textMessage = 'El tipo se ha eliminado.';
        }
        catch (\Exception $e) {
            $textMessage = 'El tipo no se ha podido eliminar.';
            $result = false;
        }

        if ($result) {
            return redirect()->route('tipo.index')->with('success', $textMessage);
        }
        else {
            return back()->withErrors(['mensajeTexto' => $textMessage]);
        }
    }

    // EDIT
    // Muestra el formulario para editar un tipo
    function edit(Tipo $tipo): View|RedirectResponse
    {
        if (Auth::user()->rol === 'user') {
            return back()->withErrors(['mensajeTexto' => 'No tienes permisos de administrador para editar categorías.']);
        }

        return view('tipo.edit', ['tipo' => $tipo]);
    }

    // STORE
    // Guarda un nuevo tipo
    function store(Request $request): RedirectResponse
    {
        if (Auth::user()->rol === 'user') {
            return back()->withErrors(['mensajeTexto' => 'No tienes permisos de administrador para crear categorías.']);
        }

        $tipo = new Tipo($request->all());
        $result = false;

        try {
            $result = $tipo->save();
            $txtmessage = 'El tipo ha sido creado.';
        }
        catch (UniqueConstraintViolationException $e) {
            $txtmessage = 'Ese nombre de tipo ya existe.';
        }
        catch (QueryException $e) {
            $txtmessage = 'El campo nombre no puede estar vacío.';
        }
        catch (\Exception $e) {
            $txtmessage = 'Error fatal al crear.';
        }

        if ($result) {
            return redirect()->route('tipo.index')->with('success', $txtmessage);
        }
        else {
            return back()->withInput()->withErrors(['mensajeTexto' => $txtmessage]);
        }
    }

    // UPDATE
    // Actualiza tipo
    function update(Request $request, Tipo $tipo): RedirectResponse
    {
        if (Auth::user()->rol === 'user') {
            return back()->withErrors(['mensajeTexto' => 'No tienes permisos de administrador para editar categorías.']);
        }

        $result = false;
        $tipo->fill($request->all());

        try {
            $result = $tipo->save();
            $txtmessage = 'El tipo ha sido editado.';
        }
        catch (UniqueConstraintViolationException $e) {
            $txtmessage = 'Ese nombre de tipo ya existe.';
        }
        catch (QueryException $e) {
            $txtmessage = 'El campo nombre no puede estar vacío.';
        }
        catch (\Exception $e) {
            $txtmessage = 'Error fatal al editar.';
        }

        if ($result) {
            return redirect()->route('tipo.index')->with('success', $txtmessage);
        }
        else {
            return back()->withInput()->withErrors(['mensajeTexto' => $txtmessage]);
        }
    }
}