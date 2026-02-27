<?php

use App\Http\Controllers\ComentarioController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\TipoController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VacacionController;
use App\Http\Controllers\FotoController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Vistas públicas
Route::get('/', [MainController::class , 'index'])->name('main.index');
Route::get('destinations', [MainController::class , 'destinations'])->name('main.destinations');
Route::get('contact', [MainController::class , 'contact'])->name('main.contact');

// Autenticación generada por Laravel (con verificación de email)
Auth::routes(['verify' => true]);

// Perfil del usuario
Route::get('home', [HomeController::class , 'index'])->name('home');
Route::get('home/edit', [HomeController::class , 'editProfile'])->name('home.edit');
Route::put('home/update', [HomeController::class , 'updateProfile'])->name('home.update');

// User
Route::resource('user', UserController::class);

// Tipo
Route::resource('tipo', TipoController::class);

// Vacacion
Route::resource('vacacion', VacacionController::class);

// Reserva
Route::resource('reserva', ReservaController::class)->only(['index', 'destroy', 'store']);
Route::get('reserva/mis-reservas', [ReservaController::class , 'misReservas'])->name('reserva.mis-reservas');
Route::put('reserva/{reserva}/finalizar', [ReservaController::class , 'finalizar'])->name('reserva.finalizar');

// Comentario
Route::post('comentario', [ComentarioController::class , 'store'])->name('comentario.store');
Route::get('comentario', [ComentarioController::class , 'index'])->name('comentario.index');
Route::put('comentario/{comentario}', [ComentarioController::class , 'update'])->name('comentario.update');
Route::delete('comentario/{comentario}', [ComentarioController::class , 'destroy'])->name('comentario.destroy');

// Foto
Route::get('foto/view/{id}', [FotoController::class , 'view'])->name('foto.view');
Route::delete('foto/{foto}', [FotoController::class , 'destroy'])->name('foto.destroy');