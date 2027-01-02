<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AutenticacionController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\Administrador\AlmacenController;
use App\Http\Controllers\Administrador\CajaController;
use App\Http\Controllers\Administrador\ListaPrecioController;
use App\Http\Controllers\Administrador\PanelAdministradorController;
use App\Http\Controllers\Administrador\UsuarioController;
use App\Http\Controllers\Caja\PanelCajaController;
use App\Http\Controllers\Caja\TurnoCajaController;
use App\Http\Controllers\Inventario\ExistenciaController;
use App\Http\Controllers\Inventario\KardexController;
use App\Http\Controllers\Inventario\MovimientoController;
use App\Http\Controllers\Inventario\PanelInventarioController;
use App\Http\Controllers\Administrador\PrecioRendicionController;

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

        // Cajas
        Route::get('/cajas', [CajaController::class, 'listar'])->name('cajas.listar');
        Route::get('/cajas/crear', [CajaController::class, 'crear'])->name('cajas.crear');
        Route::post('/cajas', [CajaController::class, 'guardar'])->name('cajas.guardar');
        Route::get('/cajas/{caja}/editar', [CajaController::class, 'editar'])->name('cajas.editar');
        Route::put('/cajas/{caja}', [CajaController::class, 'actualizar'])->name('cajas.actualizar');
        Route::patch('/cajas/{caja}/estado', [CajaController::class, 'cambiarEstado'])->name('cajas.estado');

        // Almacenes
        Route::get('/almacenes', [AlmacenController::class, 'listar'])->name('almacenes.listar');
        Route::get('/almacenes/crear', [AlmacenController::class, 'crear'])->name('almacenes.crear');
        Route::post('/almacenes', [AlmacenController::class, 'guardar'])->name('almacenes.guardar');
        Route::get('/almacenes/{almacen}/editar', [AlmacenController::class, 'editar'])->name('almacenes.editar');
        Route::put('/almacenes/{almacen}', [AlmacenController::class, 'actualizar'])->name('almacenes.actualizar');
        Route::patch('/almacenes/{almacen}/estado', [AlmacenController::class, 'cambiarEstado'])->name('almacenes.estado');

        // Listas de precios
        Route::get('/listas-precios', [ListaPrecioController::class, 'listar'])->name('listas.listar');
        Route::get('/listas-precios/crear', [ListaPrecioController::class, 'crear'])->name('listas.crear');
        Route::post('/listas-precios', [ListaPrecioController::class, 'guardar'])->name('listas.guardar');
        Route::get('/listas-precios/{lista}/editar', [ListaPrecioController::class, 'editar'])->name('listas.editar');
        Route::put('/listas-precios/{lista}', [ListaPrecioController::class, 'actualizar'])->name('listas.actualizar');
        Route::patch('/listas-precios/{lista}/estado', [ListaPrecioController::class, 'cambiarEstado'])->name('listas.estado');

        // Precios de rendición (tercerizados)
        Route::get('/precios-rendicion', [PrecioRendicionController::class, 'listar'])->name('precios.listar');
        Route::get('/precios-rendicion/crear', [PrecioRendicionController::class, 'crear'])->name('precios.crear');
        Route::post('/precios-rendicion', [PrecioRendicionController::class, 'guardar'])->name('precios.guardar');
        Route::get('/precios-rendicion/{precio}/editar', [PrecioRendicionController::class, 'editar'])->name('precios.editar');
        Route::put('/precios-rendicion/{precio}', [PrecioRendicionController::class, 'actualizar'])->name('precios.actualizar');
        Route::patch('/precios-rendicion/{precio}/estado', [PrecioRendicionController::class, 'cambiarEstado'])->name('precios.estado');
    });

// MÓDULO CAJA DE RECIBOS (administrador y cajero)
Route::middleware(['auth', 'rol:ADMINISTRADOR,CAJERO'])
    ->prefix('caja')
    ->name('caja.')
    ->group(function () {
        Route::get('/', [PanelCajaController::class, 'inicio'])->name('panel');

        // Turnos de caja
        Route::get('/turnos', [TurnoCajaController::class, 'listar'])->name('turnos.listar');
        Route::get('/turnos/abrir', [TurnoCajaController::class, 'abrir'])->name('turnos.abrir');
        Route::post('/turnos', [TurnoCajaController::class, 'guardar'])->name('turnos.guardar');
        Route::get('/turnos/{turno}/cerrar', [TurnoCajaController::class, 'formularioCerrar'])->name('turnos.cerrar');
        Route::put('/turnos/{turno}/cerrar', [TurnoCajaController::class, 'cerrar'])->name('turnos.cerrar.guardar');
        Route::get('/turnos/{turno}/arqueo', [TurnoCajaController::class, 'arqueo'])->name('turnos.arqueo');
        Route::patch('/turnos/{turno}/arqueo', [TurnoCajaController::class, 'confirmarArqueo'])->name('turnos.arqueo.confirmar');
    });

// MÓDULO INVENTARIO (administrador y plataformero)
Route::middleware(['auth', 'rol:ADMINISTRADOR,PLATAFORMERO'])
    ->prefix('inventario')
    ->name('inventario.')
    ->group(function () {
        Route::get('/', [PanelInventarioController::class, 'inicio'])->name('panel');

        // Existencias y kardex
        Route::get('/existencias', [ExistenciaController::class, 'listar'])->name('existencias');
        Route::get('/kardex', [KardexController::class, 'ver'])->name('kardex');

        // Movimientos
        Route::get('/movimientos', [MovimientoController::class, 'listar'])->name('movimientos.listar');

        Route::get('/movimientos/ingreso', [MovimientoController::class, 'formularioIngreso'])->name('movimientos.ingreso');
        Route::post('/movimientos/ingreso', [MovimientoController::class, 'guardarIngreso'])->name('movimientos.ingreso.guardar');

        Route::get('/movimientos/traspaso', [MovimientoController::class, 'formularioTraspaso'])->name('movimientos.traspaso');
        Route::post('/movimientos/traspaso', [MovimientoController::class, 'guardarTraspaso'])->name('movimientos.traspaso.guardar');

        Route::get('/movimientos/ajuste', [MovimientoController::class, 'formularioAjuste'])->name('movimientos.ajuste');
        Route::post('/movimientos/ajuste', [MovimientoController::class, 'guardarAjuste'])->name('movimientos.ajuste.guardar');
    });