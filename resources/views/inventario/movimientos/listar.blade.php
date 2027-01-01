@extends('layouts.principal')

@section('titulo', 'Movimientos')

@section('menu')
    @include('inventario._menu', ['activo' => 'movimientos'])
@endsection

@section('contenido')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; flex-wrap:wrap; gap:8px;">
        <h1 style="margin:0;">Movimientos</h1>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <a href="{{ route('inventario.movimientos.ingreso') }}" class="boton boton-chico">+ Ingreso</a>
            <a href="{{ route('inventario.movimientos.traspaso') }}" class="boton boton-chico">+ Traspaso</a>
            <a href="{{ route('inventario.movimientos.ajuste') }}" class="boton boton-chico">+ Ajuste / Merma</a>
        </div>
    </div>

    <form method="GET" action="{{ route('inventario.movimientos.listar') }}"
          style="display:flex; gap:8px; align-items:center; margin-bottom:16px; flex-wrap:wrap;">
        <select name="almacen_id" style="padding:9px; border:1px solid #cbd5e1; border-radius:8px; background:#fff;">
            <option value="">Todos los almacenes</option>
            @foreach ($almacenes as $almacen)
                <option value="{{ $almacen->id }}" {{ (string) request('almacen_id') === (string) $almacen->id ? 'selected' : '' }}>
                    {{ $almacen->codigo }} - {{ $almacen->nombre }}
                </option>
            @endforeach
        </select>

        <select name="producto_id" style="padding:9px; border:1px solid #cbd5e1; border-radius:8px; background:#fff;">
            <option value="">Todos los productos</option>
            @foreach ($productos as $producto)
                <option value="{{ $producto->id }}" {{ (string) request('producto_id') === (string) $producto->id ? 'selected' : '' }}>
                    {{ $producto->descripcion }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="boton boton-chico">Filtrar</button>
        @if (request('almacen_id') || request('producto_id'))
            <a href="{{ route('inventario.movimientos.listar') }}" class="boton boton-chico boton-gris">Quitar filtros</a>
        @endif
    </form>

    <div class="tarjeta" style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Almacén</th>
                    <th>Producto</th>
                    <th>Movimiento</th>
                    <th>Estado</th>
                    <th>Cantidad</th>
                    <th>Referencia</th>
                    <th>Usuario</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($movimientos as $movimiento)
                    <tr>
                        <td>{{ \Illuminate\Support\Carbon::parse($movimiento->fecha_hora)->format('d/m/Y H:i') }}</td>
                        <td><strong>{{ $movimiento->almacen_codigo }}</strong><br>
                            <span style="font-size:12px; color:#64748b;">{{ $movimiento->almacen_nombre }}</span></td>
                        <td>{{ $movimiento->producto }} ({{ $movimiento->capacidad_kg }})</td>
                        <td>
                            {{ $movimiento->tipo }}
                            @if ($movimiento->motivo_descripcion)
                                <br><span style="font-size:12px; color:#64748b;">{{ $movimiento->motivo_descripcion }}</span>
                            @endif
                        </td>
                        <td>{{ \App\Servicios\InventarioServicio::ESTADOS[$movimiento->estado_garrafa] ?? $movimiento->estado_garrafa }}</td>
                        <td>
                            @if ($movimiento->signo > 0)
                                <strong style="color:#166534;">+{{ $movimiento->cantidad }}</strong>
                            @elseif ($movimiento->signo < 0)
                                <strong style="color:#b91c1c;">-{{ $movimiento->cantidad }}</strong>
                            @else
                                {{ $movimiento->cantidad }}
                            @endif
                        </td>
                        <td>{{ $movimiento->nro_documento_referencia ?? '-' }}</td>
                        <td>{{ $movimiento->usuario ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8">No hay movimientos registrados.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:16px;">{{ $movimientos->links() }}</div>
    </div>
@endsection