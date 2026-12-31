@extends('layouts.principal')

@section('titulo', 'Caja de recibos')

@section('menu')
    @include('caja._menu', ['activo' => 'inicio'])
@endsection

@section('contenido')
    <h1>Módulo Caja de recibos</h1>

    <div class="cuadricula">
        <a href="{{ route('caja.turnos.listar') }}" class="tarjeta" style="text-decoration:none; color:inherit;">
            <h3 style="margin-top:0; color:#ea580c;">Turnos de caja</h3>
            <p>Abrir caja, cerrar caja y sacar el arqueo.</p>
        </a>
        <div class="tarjeta">
            <h3 style="margin-top:0;">Cajas</h3>
            <p>Registro de las cajas, con su código y estado.</p>
            <span class="etiqueta">Próximamente</span>
        </div>
    </div>
@endsection