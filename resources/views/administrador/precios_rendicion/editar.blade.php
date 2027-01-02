@extends('layouts.principal')

@section('titulo', 'Editar precio de rendición')

@section('menu')
    @include('administrador._menu', ['activo' => 'precios'])
@endsection

@section('contenido')
    <div class="formulario-centrado">
        <h1>Editar precio de rendición</h1>

        <div class="tarjeta">
            <form method="POST" action="{{ route('administrador.precios.actualizar', $precio) }}">
                @csrf
                @method('PUT')
                @include('administrador.precios_rendicion._formulario')
            </form>
        </div>
    </div>
@endsection