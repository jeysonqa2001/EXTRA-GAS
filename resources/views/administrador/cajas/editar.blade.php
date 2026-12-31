@extends('layouts.principal')

@section('titulo', 'Editar caja')

@section('menu')
    @include('administrador._menu', ['activo' => 'cajas'])
@endsection

@section('contenido')
    <div class="formulario-centrado">
        <h1>Editar caja</h1>

        <div class="tarjeta">
            <form method="POST" action="{{ route('administrador.cajas.actualizar', $caja) }}">
                @csrf
                @method('PUT')
                @include('administrador.cajas._formulario')
            </form>
        </div>
    </div>
@endsection