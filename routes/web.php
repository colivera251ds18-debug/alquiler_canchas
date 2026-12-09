<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AlquilerController;
use App\Http\Controllers\CanchaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\SesionController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

// Sin sesión
Route::middleware('guest')->group(function () {
    Route::get('/login', [SesionController::class, 'create'])
        ->name('login');
    Route::post('/login', [SesionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

// Con sesión
Route::middleware('auth')->group(function () {
    Route::view('/', 'inicio')->name('inicio');
    Route::post('/logout', [SesionController::class, 'destroy'])
        ->name('logout');

    // Etapa 4: clientes
    Route::resource('clientes', ClienteController::class)
        ->middlewareFor('destroy', 'rol:administrador');

    // Etapa 5: canchas
    Route::resource('canchas', CanchaController::class)
        ->except(['destroy'])
        ->middlewareFor(['create', 'store', 'edit', 'update'],
            'rol:administrador');
    Route::patch('canchas/{cancha}/estado',
        [CanchaController::class, 'cambiarEstado'])
        ->middleware('rol:administrador')
        ->name('canchas.estado');

    // Etapa 6: usuarios
    Route::resource('usuarios', UsuarioController::class)
        ->except(['show'])
        ->middleware('rol:administrador');

    // Etapa 7: alquileres
    Route::resource('alquileres', AlquilerController::class)
        ->parameters(['alquileres' => 'alquiler'])
        ->except(['destroy']);
    Route::patch('alquileres/{alquiler}/pagar',
        [AlquilerController::class, 'pagar'])->name('alquileres.pagar');
    Route::patch('alquileres/{alquiler}/cancelar',
        [AlquilerController::class, 'cancelar'])->name('alquileres.cancelar');

    // Guía 06: agenda del día por cancha
    Route::get('agenda', [AgendaController::class, 'index'])->name('agenda');
});
