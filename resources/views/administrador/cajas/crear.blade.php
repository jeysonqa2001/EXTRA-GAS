@extends('layouts.principal')

@section('titulo', 'Nueva caja')

@section('menu')
    @include('administrador._menu', ['activo' => 'cajas'])
@endsection

@section('contenido')
    <div class="formulario-centrado">
        <h1>Nueva caja</h1>

        <div class="tarjeta">
            <form method="POST" action="{{ route('administrador.cajas.guardar') }}">
                @csrf
                @include('administrador.cajas._formulario')
            </form>
        </div>
    </div>
@endsection