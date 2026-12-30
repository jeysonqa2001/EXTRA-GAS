@extends('layouts.principal')

@section('titulo', 'Editar usuario')

@section('menu')
    @include('administrador._menu', ['activo' => 'usuarios'])
@endsection

@section('contenido')
    <div class="formulario-centrado">
        <h1>Editar usuario</h1>

        <div class="tarjeta">
            <form method="POST" action="{{ route('administrador.usuarios.actualizar', $usuario) }}">
                @csrf
                @method('PUT')
                @include('administrador.usuarios._formulario')
            </form>
        </div>
    </div>
@endsection