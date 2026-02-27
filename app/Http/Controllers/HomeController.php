<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // INDEX
    // Muestra el panel principal, el perfil del usuario
    public function index()
    {
        return view('home');
    }

    // EDIT
    // Muestra el formulario para editar el perfil del usuario
    public function editProfile()
    {
        $user = auth()->user();

        return view('home.edit', ['user' => $user]);
    }

    // UPDATE
    // Recibe los datos del formulario y actualiza la base de datos
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Actualizamos los datos
        $user->name = $request->name;

        // Comprobamos si el email ha cambiado
        $emailCambiado = false;
        if ($request->email !== $user->email) {
            $user->email = $request->email;

            $user->email_verified_at = null;
            $emailCambiado = true;
        }

        // Comprobamos si la contraseña ha cambiado
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // Guardamos todos los cambios en la base de datos
        $user->save();

        // Si el email cambió, le enviamos correo para que lo verifique de nuevo
        if ($emailCambiado) {
            $user->sendEmailVerificationNotification();
            return redirect()->route('home')->with('success', 'Perfil actualizado. Por seguridad, hemos enviado un enlace a tu nuevo correo para verificarlo.');
        }

        return redirect()->route('home')->with('success', '¡Tus datos se han actualizado correctamente!');
    }
}