<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AutenticacionController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\Administrador\PanelAdministradorController;
use App\Http\Controllers\Administrador\UsuarioController;

Route::middleware('guest')->group(function () {
    Route::get('/iniciar-sesion', [AutenticacionController::class, 'mostrarLogin'])->name('login');
    Route::post('/iniciar-sesion', [AutenticacionController::class, 'iniciarSesion'])
        ->middleware('throttle:5,1')
        ->name('login.enviar');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [PanelController::class, 'inicio'])->name('panel.inicio');
    Route::post('/cerrar-sesion', [AutenticacionController::class, 'cerrarSesion'])->name('cerrar-sesion');
});

// MÓDULO ADMINISTRADOR
Route::middleware(['auth', 'rol:ADMINISTRADOR'])
    ->prefix('administrador')
    ->name('administrador.')
    ->group(function () {
        Route::get('/', [PanelAdministradorController::class, 'inicio'])->name('panel');

        // Usuarios
        Route::get('/usuarios', [UsuarioController::class, 'listar'])->name('usuarios.listar');
        Route::get('/usuarios/crear', [UsuarioController::class, 'crear'])->name('usuarios.crear');
        Route::post('/usuarios', [UsuarioController::class, 'guardar'])->name('usuarios.guardar');
        Route::get('/usuarios/{usuario}/editar', [UsuarioController::class, 'editar'])->name('usuarios.editar');
        Route::put('/usuarios/{usuario}', [UsuarioController::class, 'actualizar'])->name('usuarios.actualizar');
        Route::patch('/usuarios/{usuario}/estado', [UsuarioController::class, 'cambiarEstado'])->name('usuarios.estado');
        Route::get('/usuarios/{usuario}/restablecer-contrasena', [UsuarioController::class, 'formularioRestablecer'])->name('usuarios.restablecer');
        Route::put('/usuarios/{usuario}/restablecer-contrasena', [UsuarioController::class, 'restablecerContrasena'])->name('usuarios.restablecer.guardar');
    });