@extends('layouts.principal')

@section('titulo', 'Kardex')

@section('estilos')
    select, input[type=date] { padding: 9px; border: 1px solid #cbd5e1; border-radius: 8px;
        background: #fff; font-size: 14px; font-family: Arial, sans-serif; }
    @media print {
        .barra, .menu, .no-imprimir { display: none !important; }
        body { background: #fff; }
    }
@endsection

@section('menu')
    @include('inventario._menu', ['activo' => 'kardex'])
@endsection

@section('contenido')
    <h1>Kardex</h1>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $mensaje)
                <div>{{ $mensaje }}</div>
            @endforeach
        </div>
    @endif

    <form method="GET" action="{{ route('inventario.kardex') }}" class="tarjeta no-imprimir"
          style="display:flex; gap:12px; align-items:flex-end; flex-wrap:wrap; margin-bottom:20px;">

        <div>
            <label for="almacen_id" style="margin-top:0;">Almacén</label>
            <select id="almacen_id" name="almacen_id" required>
                <option value="">Selecciona un almacén</option>
                @foreach ($almacenes as $almacen)
                    <option value="{{ $almacen->id }}" {{ (string) request('almacen_id') === (string) $almacen->id ? 'selected' : '' }}>
                        {{ $almacen->codigo }} - {{ $almacen->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        @if ($productos->count() === 1)
            <input type="hidden" name="producto_id" value="{{ $productos->first()->id }}">
        @else
            <div>
                <label for="producto_id" style="margin-top:0;">Producto</label>
                <select id="producto_id" name="producto_id" required>
                    <option value="">Selecciona un producto</option>
                    @foreach ($productos as $producto)
                        <option value="{{ $producto->id }}" {{ (string) request('producto_id') === (string) $producto->id ? 'selected' : '' }}>
                            {{ $producto->descripcion }} ({{ $producto->capacidad_kg }})
                        </option>
                    @endforeach
                </select>
            </div>
        @endif

        <div>
            <label for="estado_garrafa" style="margin-top:0;">Estado</label>
            <select id="estado_garrafa" name="estado_garrafa" required>
                @foreach (\App\Servicios\InventarioServicio::ESTADOS as $valor => $etiqueta)
                    <option value="{{ $valor }}" {{ request('estado_garrafa', 'LLENA') === $valor ? 'selected' : '' }}>
                        {{ $etiqueta }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="desde" style="margin-top:0;">Desde</label>
            <input type="date" id="desde" name="desde" value="{{ request('desde') }}">
        </div>

        <div>
            <label for="hasta" style="margin-top:0;">Hasta</label>
            <input type="date" id="hasta" name="hasta" value="{{ request('hasta') }}">
        </div>

        <button type="submit" class="boton">Ver kardex</button>
    </form>

    @if ($resultado)
        <p>
            Almacén: <strong>{{ $resultado['almacen']->codigo }} - {{ $resultado['almacen']->nombre }}</strong> ·
            Producto: <strong>{{ $resultado['producto']->descripcion }} ({{ $resultado['producto']->capacidad_kg }})</strong> ·
            Estado: <strong>{{ $resultado['estado'] }}</strong>
            @if ($resultado['desde'] || $resultado['hasta'])
                <br>
                Período:
                {{ $resultado['desde'] ? \Illuminate\Support\Carbon::parse($resultado['desde'])->format('d/m/Y') : 'el inicio' }}
                al
                {{ $resultado['hasta'] ? \Illuminate\Support\Carbon::parse($resultado['hasta'])->format('d/m/Y') : 'hoy' }}
            @endif
        </p>

        <div class="tarjeta" style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Movimiento</th>
                        <th>Referencia</th>
                        <th>Usuario</th>
                        <th style="text-align:right;">Entrada</th>
                        <th style="text-align:right;">Salida</th>
                        <th style="text-align:right;">Saldo</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="background:#f8fafc;">
                        <td colspan="6"><strong>Saldo inicial</strong></td>
                        <td style="text-align:right;"><strong>{{ number_format($resultado['saldoInicial']) }}</strong></td>
                    </tr>

                    @forelse ($resultado['movimientos'] as $movimiento)
                        <tr>
                            <td>{{ \Illuminate\Support\Carbon::parse($movimiento->fecha_hora)->format('d/m/Y H:i') }}</td>
                            <td>
                                {{ $movimiento->tipo }}
                                @if ($movimiento->motivo_descripcion)
                                    <br><span style="font-size:12px; color:#64748b;">{{ $movimiento->motivo_descripcion }}</span>
                                @endif
                            </td>
                            <td>{{ $movimiento->nro_documento_referencia ?? '-' }}</td>
                            <td>{{ $movimiento->usuario ?? '-' }}</td>
                            <td style="text-align:right; color:#166534;">
                                {{ $movimiento->entrada ? number_format($movimiento->entrada) : '' }}
                            </td>
                            <td style="text-align:right; color:#b91c1c;">
                                {{ $movimiento->salida ? number_format($movimiento->salida) : '' }}
                            </td>
                            <td style="text-align:right;"><strong>{{ number_format($movimiento->saldo) }}</strong></td>
                        </tr>
                    @empty
                        <tr><td colspan="7">No hay movimientos en este período.</td></tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4">Totales del período</th>
                        <th style="text-align:right;">{{ number_format($resultado['totalEntradas']) }}</th>
                        <th style="text-align:right;">{{ number_format($resultado['totalSalidas']) }}</th>
                        <th style="text-align:right;">{{ number_format($resultado['saldoFinal']) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="no-imprimir" style="margin-top:16px;">
            <button type="button" class="boton" onclick="window.print()">Imprimir</button>
        </div>
    @else
        <div class="tarjeta">Elige un almacén y presiona <strong>Ver kardex</strong>.</div>
    @endif
@endsection