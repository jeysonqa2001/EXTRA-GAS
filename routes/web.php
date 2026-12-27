<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AutenticacionController;
use App\Http\Controllers\PanelController;

Route::middleware('guest')->group(function () {
    // El nombre "login" no se cambia: Laravel lo usa para redirigir a los invitados
    Route::get('/iniciar-sesion', [AutenticacionController::class, 'mostrarLogin'])->name('login');
    Route::post('/iniciar-sesion', [AutenticacionController::class, 'iniciarSesion'])
        ->middleware('throttle:5,1')
        ->name('login.enviar');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [PanelController::class, 'inicio'])->name('panel.inicio');
    Route::post('/cerrar-sesion', [AutenticacionController::class, 'cerrarSesion'])->name('cerrar-sesion');
});