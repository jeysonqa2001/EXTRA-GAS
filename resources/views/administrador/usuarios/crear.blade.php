@extends('layouts.principal')

@section('titulo', 'Nuevo usuario')

@section('menu')
    @include('administrador._menu', ['activo' => 'usuarios'])
@endsection

@section('contenido')
    <div class="formulario-centrado">
        <h1>Nuevo usuario</h1>

        <div class="tarjeta">
            <form method="POST" action="{{ route('administrador.usuarios.guardar') }}">
                @csrf
                @include('administrador.usuarios._formulario')
            </form>
        </div>
    </div>
@endsection