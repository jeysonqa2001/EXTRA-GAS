@extends('layouts.principal')

@section('titulo', 'Editar almacén')

@section('menu')
    @include('administrador._menu', ['activo' => 'almacenes'])
@endsection

@section('contenido')
    <div class="formulario-centrado">
        <h1>Editar almacén</h1>

        <div class="tarjeta">
            <form method="POST" action="{{ route('administrador.almacenes.actualizar', $almacen) }}">
                @csrf
                @method('PUT')
                @include('administrador.almacenes._formulario')
            </form>
        </div>
    </div>
@endsection