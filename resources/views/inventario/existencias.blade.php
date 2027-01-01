@extends('layouts.principal')

@section('titulo', 'Existencias')

@section('menu')
    @include('inventario._menu', ['activo' => 'existencias'])
@endsection

@section('contenido')
    <h1>Existencias</h1>

    <form method="GET" action="{{ route('inventario.existencias') }}"
          style="display:flex; gap:8px; align-items:center; margin-bottom:16px; flex-wrap:wrap;">
        <select name="almacen_id" style="padding:9px; border:1px solid #cbd5e1; border-radius:8px; background:#fff;">
            <option value="">Todos los almacenes</option>
            @foreach ($almacenes as $almacen)
                <option value="{{ $almacen->id }}" {{ (string) request('almacen_id') === (string) $almacen->id ? 'selected' : '' }}>
                    {{ $almacen->codigo }} - {{ $almacen->nombre }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="boton boton-chico">Filtrar</button>
        @if (request('almacen_id'))
            <a href="{{ route('inventario.existencias') }}" class="boton boton-chico boton-gris">Quitar filtro</a>
        @endif
    </form>

    <div class="tarjeta">
        <table>
            <thead>
                <tr>
                    <th>Almacén</th>
                    <th>Producto</th>
                    <th>Llenas</th>
                    <th>Vacías</th>
                    <th>Defectuosas</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($existencias as $fila)
                    <tr>
                        <td><strong>{{ $fila->almacen_codigo }}</strong><br>
                            <span style="font-size:12px; color:#64748b;">{{ $fila->almacen_nombre }}</span></td>
                        <td>{{ $fila->producto }} ({{ $fila->capacidad_kg }})</td>
                        <td>{{ number_format((int) $fila->llenas) }}</td>
                        <td>{{ number_format((int) $fila->vacias) }}</td>
                        <td>{{ number_format((int) $fila->defectuosas) }}</td>
                        <td><strong>{{ number_format((int) $fila->llenas + (int) $fila->vacias + (int) $fila->defectuosas) }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            Todavía no hay existencias.
                            <a href="{{ route('inventario.movimientos.ingreso') }}">Registra un ingreso</a>.
                        </td>
                    </tr>
                @endforelse
            </tbody>

            @if ($existencias->isNotEmpty())
                <tfoot>
                    <tr>
                        <th colspan="2">Totales</th>
                        <th>{{ number_format((int) $existencias->sum('llenas')) }}</th>
                        <th>{{ number_format((int) $existencias->sum('vacias')) }}</th>
                        <th>{{ number_format((int) $existencias->sum('defectuosas')) }}</th>
                        <th>{{ number_format((int) ($existencias->sum('llenas') + $existencias->sum('vacias') + $existencias->sum('defectuosas'))) }}</th>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
@endsection