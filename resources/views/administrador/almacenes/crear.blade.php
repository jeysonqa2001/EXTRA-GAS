@extends('layouts.principal')

@section('titulo', 'Nuevo almacén')

@section('menu')
    @include('administrador._menu', ['activo' => 'almacenes'])
@endsection

@section('contenido')
    <div class="formulario-centrado">
        <h1>Nuevo almacén</h1>

        <div class="tarjeta">
            <form method="POST" action="{{ route('administrador.almacenes.guardar') }}">
                @csrf
                @include('administrador.almacenes._formulario')
            </form>
        </div>
    </div>
@endsection