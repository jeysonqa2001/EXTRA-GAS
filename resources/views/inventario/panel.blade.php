@extends('layouts.principal')

@section('titulo', 'Inventario')

@section('menu')
    @include('inventario._menu', ['activo' => 'inicio'])
@endsection

@section('contenido')
    <h1>Módulo Inventario</h1>

    <div class="cuadricula" style="margin-bottom:24px;">
        <div class="tarjeta">
            <div class="numero">{{ $totalAlmacenes }}</div>
            <div>Almacenes habilitados</div>
        </div>
        <div class="tarjeta">
            <div class="numero">{{ $totalAlmacenesEmpresa }}</div>
            <div>Almacenes de la empresa</div>
        </div>
        <div class="tarjeta">
            <div class="numero">{{ $totalCamiones }}</div>
            <div>Camiones</div>
        </div>
    </div>

    <div class="cuadricula">
        <a href="{{ route('inventario.existencias') }}" class="tarjeta" style="text-decoration:none; color:inherit;">
            <h3 style="margin-top:0; color:#ea580c;">Existencias</h3>
            <p>Garrafas llenas, vacías y defectuosas por almacén.</p>
        </a>
        <a href="{{ route('inventario.movimientos.listar') }}" class="tarjeta" style="text-decoration:none; color:inherit;">
            <h3 style="margin-top:0; color:#ea580c;">Movimientos</h3>
            <p>Historial de ingresos, traspasos, ajustes y mermas.</p>
        </a>
        <a href="{{ route('inventario.movimientos.ingreso') }}" class="tarjeta" style="text-decoration:none; color:inherit;">
            <h3 style="margin-top:0; color:#ea580c;">Ingreso</h3>
            <p>Registrar garrafas que entran a un almacén.</p>
        </a>
        <a href="{{ route('inventario.movimientos.traspaso') }}" class="tarjeta" style="text-decoration:none; color:inherit;">
            <h3 style="margin-top:0; color:#ea580c;">Traspaso</h3>
            <p>Pasar garrafas de un almacén o camión a otro.</p>
        </a>
        <a href="{{ route('inventario.movimientos.ajuste') }}" class="tarjeta" style="text-decoration:none; color:inherit;">
            <h3 style="margin-top:0; color:#ea580c;">Ajuste / Merma</h3>
            <p>Corregir el stock o registrar pérdidas.</p>
        </a>
    </div>
@endsection