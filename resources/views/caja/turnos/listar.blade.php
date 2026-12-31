@extends('layouts.principal')

@section('titulo', 'Turnos de caja')

@section('menu')
    @include('caja._menu', ['activo' => 'turnos'])
@endsection

@section('contenido')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <h1 style="margin:0;">Turnos de caja</h1>
        <a href="{{ route('caja.turnos.abrir') }}" class="boton">+ Abrir caja</a>
    </div>

    @if ($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <div class="tarjeta">
        <table>
            <thead>
                <tr>
                    <th>N.º</th>
                    <th>Caja</th>
                    <th>Chofer</th>
                    <th>Abierta por</th>
                    <th>Apertura</th>
                    <th>Cierre</th>
                    <th>Efectivo declarado</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($turnos as $turno)
                    <tr>
                        <td>{{ $turno->id }}</td>
                        <td>
                            @if ($turno->caja)
                                <strong>{{ $turno->caja->codigo }}</strong><br>
                                <span style="font-size:12px; color:#64748b;">{{ $turno->caja->nombre }}</span>
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $turno->caja?->chofer?->nombre ?? '-' }}</td>
                        <td>{{ $turno->cajero->nombre ?? '-' }}</td>
                        <td>{{ $turno->fecha_apertura?->format('d/m/Y H:i') }}</td>
                        <td>{{ $turno->fecha_cierre?->format('d/m/Y H:i') ?? '-' }}</td>
                        <td>
                            {{ $turno->monto_cierre_declarado !== null ? 'Bs '.number_format($turno->monto_cierre_declarado, 2) : '-' }}
                        </td>
                        <td>
                            <span class="etiqueta {{ $turno->estado === 'ABIERTO' ? 'etiqueta-verde' : '' }}">
                                {{ $turno->estado }}
                            </span>
                        </td>
                        <td style="display:flex; gap:6px; flex-wrap:wrap;">
                            <a href="{{ route('caja.turnos.arqueo', $turno) }}" class="boton boton-chico boton-gris">Arqueo</a>

                            @if ($turno->estado === 'ABIERTO')
                                <a href="{{ route('caja.turnos.cerrar', $turno) }}" class="boton boton-chico">Cerrar caja</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9">Todavía no hay turnos de caja.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:16px;">{{ $turnos->links() }}</div>
    </div>
@endsection