@extends('layouts.principal')

@section('titulo', 'Traspaso entre almacenes')

@section('estilos')
    select, input[type=number], textarea { width: 100%; padding: 10px; border: 1px solid #cbd5e1;
        border-radius: 8px; background: #fff; font-size: 14px; font-family: Arial, sans-serif; }
@endsection

@section('menu')
    @include('inventario._menu', ['activo' => 'traspaso'])
@endsection

@section('contenido')
    <div class="formulario-centrado">
        <h1>Traspaso entre almacenes</h1>

        <div class="tarjeta">
            <form method="POST" action="{{ route('inventario.movimientos.traspaso.guardar') }}">
                @csrf

                @if ($errors->any())
                    <div class="error">
                        @foreach ($errors->all() as $mensaje)
                            <div>{{ $mensaje }}</div>
                        @endforeach
                    </div>
                @endif

                <label for="origen_id">Almacén de origen</label>
                <select id="origen_id" name="origen_id" required autofocus>
                    <option value="">Selecciona el origen</option>
                    @foreach ($almacenes as $almacen)
                        <option value="{{ $almacen->id }}" {{ (string) old('origen_id') === (string) $almacen->id ? 'selected' : '' }}>
                            {{ $almacen->codigo }} - {{ $almacen->nombre }} ({{ $almacen->nombreTipo() }})
                        </option>
                    @endforeach
                </select>

                <label for="destino_id">Almacén de destino</label>
                <select id="destino_id" name="destino_id" required>
                    <option value="">Selecciona el destino</option>
                    @foreach ($almacenes as $almacen)
                        <option value="{{ $almacen->id }}" {{ (string) old('destino_id') === (string) $almacen->id ? 'selected' : '' }}>
                            {{ $almacen->codigo }} - {{ $almacen->nombre }} ({{ $almacen->nombreTipo() }})
                        </option>
                    @endforeach
                </select>

                @include('inventario.movimientos._producto_cantidad')

                <label for="motivo_descripcion">Observación (opcional)</label>
                <textarea id="motivo_descripcion" name="motivo_descripcion" rows="3">{{ old('motivo_descripcion') }}</textarea>

                <div style="margin-top:20px; display:flex; gap:8px;">
                    <button type="submit" class="boton">Registrar traspaso</button>
                    <a href="{{ route('inventario.movimientos.listar') }}" class="boton boton-gris">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection