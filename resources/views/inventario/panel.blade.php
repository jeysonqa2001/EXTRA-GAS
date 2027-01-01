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
        <div class="tarjeta">
            <h3 style="margin-top:0;">Existencias</h3>
            <p>Garrafas llenas y vacías por almacén y por producto.</p>
            <span class="etiqueta">Próximamente</span>
        </div>
        <div class="tarjeta">
            <h3 style="margin-top:0;">Movimientos</h3>
            <p>Ingresos, traspasos entre almacenes, ajustes y mermas.</p>
            <span class="etiqueta">Próximamente</span>
        </div>
        <div class="tarjeta">
            <h3 style="margin-top:0;">Kardex</h3>
            <p>Historial de entradas y salidas de cada producto.</p>
            <span class="etiqueta">Próximamente</span>
        </div>
    </div>
@endsection