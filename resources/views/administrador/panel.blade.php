@extends('layouts.principal')

@section('titulo', 'Administrador')

@section('menu')
    <a href="{{ route('administrador.panel') }}" class="activo">Inicio</a>
@endsection

@section('contenido')
    <h1>Módulo Administrador</h1>

    <div class="cuadricula">
        <div class="tarjeta">
            <div class="numero">{{ $totalUsuarios }}</div>
            <div>Usuarios registrados</div>
        </div>
        <div class="tarjeta">
            <div class="numero">{{ $usuariosActivos }}</div>
            <div>Usuarios activos</div>
        </div>
        <div class="tarjeta">
            <div class="numero">{{ $totalRoles }}</div>
            <div>Roles del sistema</div>
        </div>
    </div>
@endsection