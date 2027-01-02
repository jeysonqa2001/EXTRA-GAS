@extends('layouts.principal')

@section('titulo', 'Editar lista de precios')

@section('menu')
    @include('administrador._menu', ['activo' => 'listas'])
@endsection

@section('contenido')
    <div class="formulario-centrado">
        <h1>Editar lista de precios</h1>

        <div class="tarjeta">
            <form method="POST" action="{{ route('administrador.listas.actualizar', $lista) }}">
                @csrf
                @method('PUT')
                @include('administrador.listas_precios._formulario')
            </form>
        </div>
    </div>
@endsection