@extends('layouts.principal')

@section('titulo', 'Ingreso de garrafas')

@section('estilos')
    select, input[type=number], textarea { width: 100%; padding: 10px; border: 1px solid #cbd5e1;
        border-radius: 8px; background: #fff; font-size: 14px; font-family: Arial, sans-serif; }
@endsection

@section('menu')
    @include('inventario._menu', ['activo' => 'ingreso'])
@endsection

@section('contenido')
    <div class="formulario-centrado">
        <h1>Ingreso de garrafas</h1>

        <div class="tarjeta">
            <form method="POST" action="{{ route('inventario.movimientos.ingreso.guardar') }}">
                @csrf

                @if ($errors->any())
                    <div class="error">
                        @foreach ($errors->all() as $mensaje)
                            <div>{{ $mensaje }}</div>
                        @endforeach
                    </div>
                @endif

                <label for="almacen_id">Almacén de destino</label>
                <select id="almacen_id" name="almacen_id" required autofocus>
                    <option value="">Selecciona un almacén</option>
                    @foreach ($almacenes as $almacen)
                        <option value="{{ $almacen->id }}" {{ (string) old('almacen_id') === (string) $almacen->id ? 'selected' : '' }}>
                            {{ $almacen->codigo }} - {{ $almacen->nombre }}
                        </option>
                    @endforeach
                </select>

                @include('inventario.movimientos._producto_cantidad')

                <label for="nro_documento_referencia">Documento de referencia (opcional)</label>
                <input type="text" id="nro_documento_referencia" name="nro_documento_referencia"
                       value="{{ old('nro_documento_referencia') }}" placeholder="Ej: guía de remisión, N.º de factura" maxlength="50">

                <label for="motivo_descripcion">Observación (opcional)</label>
                <textarea id="motivo_descripcion" name="motivo_descripcion" rows="3">{{ old('motivo_descripcion') }}</textarea>

                <div style="margin-top:20px; display:flex; gap:8px;">
                    <button type="submit" class="boton">Registrar ingreso</button>
                    <a href="{{ route('inventario.movimientos.listar') }}" class="boton boton-gris">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection