@extends('layouts.principal')

@section('titulo', 'Nuevo precio de rendición')

@section('menu')
    @include('administrador._menu', ['activo' => 'precios'])
@endsection

@section('contenido')
    <div class="formulario-centrado">
        <h1>Nuevo precio de rendición</h1>

        <div class="tarjeta">
            <form method="POST" action="{{ route('administrador.precios.guardar') }}">
                @csrf
                @include('administrador.precios_rendicion._formulario')
            </form>
        </div>
    </div>
@endsection