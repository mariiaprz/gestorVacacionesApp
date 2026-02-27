<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReservaController extends Controller
{
    function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    // INDEX
    // Gestión de las reservas por parte de los administradores
    function index(): View|RedirectResponse
    {
        // Bloqueo a usuarios
        if (Auth::user()->rol === 'user') {
            return back()->withErrors(['mensajeTexto' => 'No tienes permisos de administrador para ver esta página.']);
        }

        $reservas = Reserva::with(['user', 'vacacion'])->orderBy('created_at', 'desc')->paginate(10);
        return view('reserva.index', ['reservas' => $reservas]);
    }

    // MIS RESERVAS
    // Gestión de las reservas por parte de los usuarios
    function misReservas(): View|RedirectResponse
    {
        // Bloqueo a gestores
        if (in_array(Auth::user()->rol, ['admin', 'advanced'])) {
            return redirect()->route('main.index')->withErrors(['mensajeTexto' => 'Los gestores no tienen área de reservas personales.']);
        }

        $reservas = Reserva::with('vacacion.fotos')
            ->where('iduser', Auth::user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('reserva.mis-reservas', ['reservas' => $reservas]);
    }

    // STORE
    function store(Request $request): RedirectResponse
    {
        // Administradores y gestores no tienen opción de reserva
        if (Auth::user()->rol !== 'user') {
            return back()->withErrors(['mensajeTexto' => 'Solo los clientes pueden hacer reservas.']);
        }

        $request->validate(['idvacacion' => 'required|exists:vacacion,id']);

        $reserva = new Reserva($request->all());
        $reserva->iduser = Auth::user()->id;
        $result = false;

        try {
            // Comprobar si el usuario ya ha reservado esta vacación
            $yaReservado = Reserva::where('iduser', $reserva->iduser)
                ->where('idvacacion', $reserva->idvacacion)
                ->exists();

            // Si ya ha reservado esta vacación, no puede volver a reservarla
            if ($yaReservado) {
                return back()->withErrors(['mensajeTexto' => 'Ya has reservado este paquete.']);
            }

            $result = $reserva->save();
            $txtmessage = 'Viaje reservado con éxito.';

        }
        catch (QueryException $e) {
            $txtmessage = 'Error en base de datos.';
        }
        catch (\Exception $e) {
            $txtmessage = 'Error fatal al reservar.';
        }

        $message = ['mensajeTexto' => $txtmessage];

        if ($result) {
            return redirect()->route('reserva.mis-reservas')->with('success', $txtmessage);
        }
        else {
            return back()->withInput()->withErrors($message);
        }
    }

    // DESTROY
    // Eliminar reserva
    function destroy(Reserva $reserva): RedirectResponse
    {
        // El usuario solo borra las suyas y los admin pueden borrar todas
        if (Auth::user()->rol === 'user' && $reserva->iduser !== Auth::user()->id) {
            return back()->withErrors(['mensajeTexto' => 'Acción no autorizada.']);
        }

        $result = false;

        try {
            $result = $reserva->delete();
            $txtmessage = 'Reserva cancelada correctamente.';
        }
        catch (\Exception $e) {
            $txtmessage = 'No se pudo cancelar la reserva.';
        }

        $message = ['mensajeTexto' => $txtmessage];

        if ($result) {
            return back()->with('success', $txtmessage);
        }
        else {
            return back()->withErrors($message);
        }
    }

    // FINALIZAR
    // El usuario indica que ya se fue de viaje
    function finalizar(Reserva $reserva): RedirectResponse
    {
        // Solo el usuario dueño de la reserva puede completarla
        if (Auth::user()->rol !== 'user' || $reserva->iduser !== Auth::user()->id) {
            return back()->withErrors(['mensajeTexto' => 'No tienes permisos para marcar esta reserva como terminada.']);
        }

        // Si ya estaba finalizada, no hacemos nada
        if ($reserva->isFinalizada()) {
            return back()->with('info', 'La reserva ya estaba finalizada.');
        }

        try {
            // touch() actualiza el campo updated_at al timestamp actual y guarda en BD
            $reserva->touch();
            return back()->with('success', '¡Esperamos que lo hayas pasado muy bien! Reserva marcada como finalizada. Ya puedes dejar un comentario en la página del destino.');
        }
        catch (\Exception $e) {
            return back()->withErrors(['mensajeTexto' => 'Hubo un error al intentar finalizar la reserva.']);
        }
    }
}