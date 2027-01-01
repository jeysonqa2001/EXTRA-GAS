@extends('layouts.principal')

@section('titulo', 'Ajuste o merma')

@section('estilos')
    select, input[type=number], textarea { width: 100%; padding: 10px; border: 1px solid #cbd5e1;
        border-radius: 8px; background: #fff; font-size: 14px; font-family: Arial, sans-serif; }
@endsection

@section('menu')
    @include('inventario._menu', ['activo' => 'ajuste'])
@endsection

@section('contenido')
    <div class="formulario-centrado">
        <h1>Ajuste o merma</h1>

        <div class="tarjeta">
            <form method="POST" action="{{ route('inventario.movimientos.ajuste.guardar') }}">
                @csrf

                @if ($errors->any())
                    <div class="error">
                        @foreach ($errors->all() as $mensaje)
                            <div>{{ $mensaje }}</div>
                        @endforeach
                    </div>
                @endif

                <label for="tipo">Tipo</label>
                <select id="tipo" name="tipo" required autofocus>
                    <option value="">Selecciona el tipo</option>
                    @foreach (\App\Servicios\InventarioServicio::TIPOS_AJUSTE as $valor => $etiqueta)
                        <option value="{{ $valor }}" {{ old('tipo') === $valor ? 'selected' : '' }}>{{ $etiqueta }}</option>
                    @endforeach
                </select>

                <label for="almacen_id">Almacén</label>
                <select id="almacen_id" name="almacen_id" required>
                    <option value="">Selecciona un almacén</option>
                    @foreach ($almacenes as $almacen)
                        <option value="{{ $almacen->id }}" {{ (string) old('almacen_id') === (string) $almacen->id ? 'selected' : '' }}>
                            {{ $almacen->codigo }} - {{ $almacen->nombre }}
                        </option>
                    @endforeach
                </select>

                @include('inventario.movimientos._producto_cantidad')

                <label for="motivo_descripcion">Motivo (obligatorio)</label>
                <textarea id="motivo_descripcion" name="motivo_descripcion" rows="3" required>{{ old('motivo_descripcion') }}</textarea>

                <div style="margin-top:20px; display:flex; gap:8px;">
                    <button type="submit" class="boton">Registrar</button>
                    <a href="{{ route('inventario.movimientos.listar') }}" class="boton boton-gris">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection