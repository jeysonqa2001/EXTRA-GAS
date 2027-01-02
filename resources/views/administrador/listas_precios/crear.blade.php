@extends('layouts.principal')

@section('titulo', 'Nueva lista de precios')

@section('menu')
    @include('administrador._menu', ['activo' => 'listas'])
@endsection

@section('contenido')
    <div class="formulario-centrado">
        <h1>Nueva lista de precios</h1>

        <div class="tarjeta">
            <form method="POST" action="{{ route('administrador.listas.guardar') }}">
                @csrf
                @include('administrador.listas_precios._formulario')
            </form>
        </div>
    </div>
@endsection