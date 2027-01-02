@extends('layouts.principal')

@section('titulo', 'Arqueo de caja')

@section('menu')
    @include('caja._menu', ['activo' => 'turnos'])
@endsection

@section('estilos')
    @media print {
        .barra, .menu, .no-imprimir { display: none !important; }
        body { background: #fff; }
    }
@endsection

@section('contenido')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
        <h1 style="margin:0;">Arqueo de caja N.º {{ $turno->id }}</h1>
        <span class="etiqueta {{ $turno->estado === 'ABIERTO' ? 'etiqueta-verde' : '' }}">{{ $turno->estado }}</span>
    </div>

    <p>
        Caja: <strong>{{ $turno->caja?->codigo ?? '-' }} - {{ $turno->caja?->nombre ?? 'Sin caja' }}</strong> ·
        Chofer: <strong>{{ $turno->caja?->chofer?->nombre ?? '-' }}</strong>
    </p>

    @if ($turno->estado === 'ABIERTO')
        <div class="error" style="background:#fef9c3; color:#854d0e;">
            La caja sigue abierta: este arqueo es parcial y cambiará con las nuevas ventas.
        </div>
    @endif

    @foreach ($avisos as $aviso)
    <div class="error" style="background:#fef9c3; color:#854d0e;">{{ $aviso }}</div>
    @endforeach

    <div class="cuadricula" style="margin-bottom:20px;">
        <div class="tarjeta">
            <div class="numero" style="font-size:26px;">Bs {{ number_format($turno->monto_apertura ?? 0, 2) }}</div>
            <div>Monto de apertura</div>
        </div>
        <div class="tarjeta">
            <div class="numero" style="font-size:26px;">Bs {{ number_format($totalContado, 2) }}</div>
            <div>Ventas al contado</div>
        </div>
        <div class="tarjeta">
            <div class="numero" style="font-size:26px;">Bs {{ number_format($totalCredito, 2) }}</div>
            <div>Ventas a crédito (no entra a caja)</div>
        </div>
        <div class="tarjeta">
            <div class="numero" style="font-size:26px;">Bs {{ number_format($efectivoEsperado, 2) }}</div>
            <div>{{ $esTercerizado && $rendicion ? 'Efectivo esperado (rendición tercerizado)' : 'Efectivo esperado' }}</div>
        </div>
        <div class="tarjeta">
            <div class="numero" style="font-size:26px;">
                {{ $turno->monto_cierre_declarado !== null ? 'Bs '.number_format($turno->monto_cierre_declarado, 2) : '-' }}
            </div>
            <div>Efectivo declarado</div>
        </div>
        <div class="tarjeta">
            @if ($diferencia === null)
                <div class="numero" style="font-size:26px;">-</div>
                <div>Diferencia</div>
            @else
                <div class="numero" style="font-size:26px; color: {{ abs($diferencia) < 0.005 ? '#166534' : '#b91c1c' }};">
                    Bs {{ number_format($diferencia, 2) }}
                </div>
                <div>
                    @if (abs($diferencia) < 0.005)
                        Caja cuadra
                    @elseif ($diferencia > 0)
                        Sobrante
                    @else
                        Faltante
                    @endif
                </div>
            @endif
        </div>
    </div>

    @if ($esTercerizado && $rendicion)
    <h2>Rendición del tercerizado</h2>
    <div class="tarjeta" style="margin-bottom:20px;">
        <p style="margin-top:0; color:#64748b; font-size:13px;">
            Precio de rendición vigente al {{ \Illuminate\Support\Carbon::parse($rendicion['fecha'])->format('d/m/Y') }}.
            Solo cuentan las ventas al contado.
        </p>

        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th style="text-align:right;">Garrafas</th>
                    <th style="text-align:right;">Precio de venta</th>
                    <th style="text-align:right;">Precio de rendición</th>
                    <th style="text-align:right;">Debe rendir</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rendicion['detalle'] as $fila)
                    <tr>
                        <td>{{ $fila['producto'] }}</td>
                        <td style="text-align:right;">{{ number_format($fila['cantidad']) }}</td>
                        <td style="text-align:right;">Bs {{ number_format($fila['precio_venta'], 2) }}</td>
                        <td style="text-align:right;">Bs {{ number_format($fila['precio_rendicion'], 2) }}</td>
                        <td style="text-align:right;"><strong>Bs {{ number_format($fila['subtotal'], 2) }}</strong></td>
                    </tr>
                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>Total</th>
                                    <th style="text-align:right;">{{ number_format($rendicion['garrafas']) }}</th>
                                    <th></th>
                                    <th></th>
                                    <th style="text-align:right;">Bs {{ number_format($rendicion['total'], 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>

                        <p style="margin-bottom:0;">
                            Vendido al cliente: <strong>Bs {{ number_format($totalContado, 2) }}</strong> ·
                            Ganancia del tercerizado: <strong>Bs {{ number_format($rendicion['ganancia'], 2) }}</strong>
                        </p>
                    </div>
                @endif

    <h2>Por chofer</h2>
    <div class="tarjeta" style="margin-bottom:20px;">
        <table>
            <thead>
                <tr>
                    <th>Chofer</th>
                    <th>Recibos</th>
                    <th>Contado</th>
                    <th>Crédito</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($porChofer as $chofer => $fila)
                    <tr>
                        <td>{{ $chofer }}</td>
                        <td>{{ $fila['cantidad'] }}</td>
                        <td>Bs {{ number_format($fila['contado'], 2) }}</td>
                        <td>Bs {{ number_format($fila['credito'], 2) }}</td>
                        <td><strong>Bs {{ number_format($fila['contado'] + $fila['credito'], 2) }}</strong></td>
                    </tr>
                @empty
                    <tr><td colspan="5">No hay recibos emitidos en este turno.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <h2>Detalle de recibos</h2>
    <div class="tarjeta" style="margin-bottom:20px;">
        <table>
            <thead>
                <tr>
                    <th>N.º recibo</th>
                    <th>Fecha</th>
                    <th>Chofer</th>
                    <th>Cliente</th>
                    <th>Tipo</th>
                    <th>Estado</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recibos as $recibo)
                    <tr>
                        <td>{{ $recibo->nro_recibo }}</td>
                        <td>{{ \Illuminate\Support\Carbon::parse($recibo->fecha_hora)->format('d/m/Y H:i') }}</td>
                        <td>{{ $recibo->chofer ?? 'Venta directa en caja' }}</td>
                        <td>{{ $recibo->cliente ?? '-' }}</td>
                        <td>{{ $recibo->tipo_venta }}</td>
                        <td>
                            <span class="etiqueta {{ $recibo->estado_venta === 'ANULADA' ? 'etiqueta-roja' : 'etiqueta-verde' }}">
                                {{ $recibo->estado_venta }}
                            </span>
                        </td>
                        <td>Bs {{ number_format($recibo->total_venta, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7">No hay recibos en este turno.</td></tr>
                @endforelse
            </tbody>
        </table>
        <p style="margin-bottom:0; font-size:13px; color:#64748b;">
            Los recibos anulados ({{ $anulados->count() }}) no se suman en los totales.
        </p>
    </div>

    <div class="no-imprimir" style="display:flex; gap:8px;">
        <button type="button" class="boton" onclick="window.print()">Imprimir</button>
        <a href="{{ route('caja.turnos.listar') }}" class="boton boton-gris">Volver</a>

        @if ($turno->estado === 'CERRADO' && auth()->user()->tieneRol('ADMINISTRADOR'))
            <form method="POST" action="{{ route('caja.turnos.arqueo.confirmar', $turno) }}"
                  onsubmit="return confirm('¿Confirmar este arqueo?');">
                @csrf
                @method('PATCH')
                <button type="submit" class="boton">Confirmar arqueo</button>
            </form>
        @endif
    </div>
@endsection