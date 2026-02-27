<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Comentario;
use App\Models\Reserva;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;

class UserController extends Controller
{
    function __construct()
    {
        $this->middleware('auth');
    }

    // INDEX
    // Muestra todos los usuarios
    public function index(): View|RedirectResponse
    {
        // Comprobamos si el usuario es un turista para bloquearle acceso
        if (Auth::user()->rol === 'user') {
            return back()->withErrors(['mensajeTexto' => 'No tienes permisos de administrador para ver esta página.']);
        }

        $users = User::orderBy('id', 'desc')->paginate(10);
        return view('user.index', ['users' => $users]);
    }

    // CREATE
    // Muestra el formulario para crear un nuevo usuario
    public function create(): View|RedirectResponse
    {
        // Comprobamos si el usuario es un turista para bloquearle acceso
        if (Auth::user()->rol === 'user') {
            return back()->withErrors(['mensajeTexto' => 'No tienes permisos de administrador para crear usuarios.']);
        }

        if (Auth::user()->rol === 'admin') {
            $roles = ['user', 'advanced', 'admin'];
        }
        else {
            $roles = ['user'];
        }

        return view('user.create', ['roles' => $roles]);
    }

    // STORE
    // Guarda un nuevo usuario
    public function store(Request $request): RedirectResponse
    {
        // Comprobamos si el usuario es un turista para bloquearle acceso
        if (Auth::user()->rol === 'user') {
            return back()->withErrors(['mensajeTexto' => 'No tienes permisos de administrador para crear usuarios.']);
        }

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:8',
            'rol' => 'required|in:user,advanced,admin'
        ]);

        // Comprobamos si el usuario es un advanced para bloquearle acceso a crear usuarios advanced o admin
        if (Auth::user()->rol === 'advanced' && $request->rol !== 'user') {
            return back()->withInput()->withErrors(['mensajeTexto' => 'No tienes permisos para crear usuarios de este nivel.']);
        }

        $user = new User($request->all());
        $user->password = Hash::make($request->password);

        $result = false;

        try {
            $result = $user->save();
            $txtmessage = 'El usuario ha sido creado con éxito.';
        }
        catch (UniqueConstraintViolationException $e) {
            $txtmessage = 'Ese correo electrónico ya está registrado.';
        }
        catch (QueryException $e) {
            $txtmessage = 'Error en la base de datos al guardar.';
        }
        catch (\Exception $e) {
            $txtmessage = 'Error fatal al crear el usuario.';
        }

        $message = ['mensajeTexto' => $txtmessage];

        if ($result) {
            return redirect()->route('user.index')->with('success', $txtmessage);
        }
        else {
            return back()->withInput()->withErrors($message);
        }
    }

    // SHOW
    // Muestra un usuario
    public function show(User $user): View|RedirectResponse
    {
        // Comprobamos si el usuario es un turista para bloquearle acceso
        if (Auth::user()->rol === 'user') {
            return back()->withErrors(['mensajeTexto' => 'No tienes permisos de administrador para ver perfiles de otros usuarios.']);
        }
        return view('user.show', ['user' => $user]);
    }

    // EDIT
    // Muestra el formulario para editar un usuario
    public function edit(User $user): View|RedirectResponse
    {
        // Comprobamos si el usuario es un turista para bloquearle acceso
        if (Auth::user()->rol === 'user') {
            return back()->withErrors(['mensajeTexto' => 'No tienes permisos de administrador para editar usuarios.']);
        }

        if (Auth::user()->rol === 'admin') {
            $roles = ['user', 'advanced', 'admin'];
        }
        else {
            $roles = ['user'];
        }

        return view('user.edit', ['user' => $user, 'roles' => $roles]);
    }

    // UPDATE
    // Actualiza un usuario
    public function update(Request $request, User $user): RedirectResponse
    {
        // Comprobamos si el usuario es un turista para bloquearle acceso
        if (Auth::user()->rol === 'user') {
            return back()->withErrors(['mensajeTexto' => 'No tienes permisos de administrador para editar usuarios.']);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'rol' => 'required|in:user,advanced,admin'
        ]);

        // Comprobamos si el usuario es un advanced para limitar acciones
        if (Auth::user()->rol === 'advanced') {
            if ($user->rol === 'admin' || $user->rol === 'advanced') {
                return back()->withErrors(['mensajeTexto' => 'No puedes editar a un administrador o a otro gestor.']);
            }
            if ($request->rol !== 'user') {
                return back()->withInput()->withErrors(['mensajeTexto' => 'No puedes otorgar roles superiores a User.']);
            }
        }

        $user->fill($request->except('password'));

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $result = false;

        // Se comprueba si el usuario ha sido ascendido a advanced o admin
        $roleUpgraded = $user->getOriginal('rol') === 'user' && in_array($request->rol, ['advanced', 'admin']);

        try {
            $result = $user->save();
            $txtmessage = 'El usuario ha sido actualizado.';

            // Si el rol ha sido cambiado a advanced o admin, se eliminan sus comentarios y reservas
            if ($result && $roleUpgraded) {
                $reservasCount = Reserva::where('iduser', $user->id)->count();
                $comentariosCount = Comentario::where('iduser', $user->id)->count();

                if ($reservasCount > 0 || $comentariosCount > 0) {
                    Reserva::where('iduser', $user->id)->delete();
                    Comentario::where('iduser', $user->id)->delete();
                    $txtmessage .= ' Se han eliminado sus reservas y comentarios anteriores al ser ascendido.';
                }
            }
        }
        catch (UniqueConstraintViolationException $e) {
            $txtmessage = 'Ese correo electrónico ya está en uso por otro usuario.';
        }
        catch (\Exception $e) {
            $txtmessage = 'No se pudo actualizar el usuario.';
        }

        $message = ['mensajeTexto' => $txtmessage];

        if ($result) {
            return redirect()->route('user.index')->with('success', $txtmessage);
        }
        else {
            return back()->withInput()->withErrors($message);
        }
    }

    // DESTROY
    // Elimina un usuario
    public function destroy(User $user): RedirectResponse
    {
        // Comprobamos si el usuario es un turista para bloquearle acceso
        if (Auth::user()->rol === 'user') {
            return back()->withErrors(['mensajeTexto' => 'No tienes permisos de administrador para eliminar usuarios.']);
        }

        // Comprobamos si el usuario es un advanced para bloquearle acceso a eliminar usuarios advanced o admin
        if (Auth::user()->rol === 'advanced' && in_array($user->rol, ['admin', 'advanced'])) {
            return back()->withErrors(['mensajeTexto' => 'No tienes permiso para eliminar a este usuario.']);
        }

        $result = false;

        try {
            $result = $user->delete();
            $txtmessage = 'El usuario ha sido eliminado correctamente.';
        }
        catch (\Exception $e) {
            $txtmessage = 'El usuario no se ha podido eliminar. Es posible que tenga reservas o comentarios asociados.';
        }

        $message = ['mensajeTexto' => $txtmessage];

        if ($result) {
            return redirect()->route('user.index')->with('success', $txtmessage);
        }
        else {
            return back()->withErrors($message);
        }
    }
}