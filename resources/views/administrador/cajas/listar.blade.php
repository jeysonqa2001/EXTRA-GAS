@extends('layouts.principal')

@section('titulo', 'Cajas')

@section('menu')
    @include('administrador._menu', ['activo' => 'cajas'])
@endsection

@section('contenido')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <h1 style="margin:0;">Cajas</h1>
        <a href="{{ route('administrador.cajas.crear') }}" class="boton">+ Nueva caja</a>
    </div>

    <div class="tarjeta">
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre de la caja</th>
                    <th>Chofer asignado</th>
                    <th>Camión / almacén</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($cajas as $caja)
                    <tr>
                        <td><strong>{{ $caja->codigo }}</strong></td>
                        <td>{{ $caja->nombre }}</td>
                        <td>{{ $caja->chofer->nombre ?? '-' }}</td>
                        <td>{{ $caja->almacen?->etiqueta() ?? '-' }}</td>
                        <td>
                            @if ($caja->activo)
                                <span class="etiqueta etiqueta-verde">Habilitada</span>
                            @else
                                <span class="etiqueta etiqueta-roja">Deshabilitada</span>
                            @endif
                        </td>
                        <td style="display:flex; gap:6px; flex-wrap:wrap;">
                            <a href="{{ route('administrador.cajas.editar', $caja) }}"
                               class="boton boton-chico boton-gris">Editar</a>

                            <form method="POST" action="{{ route('administrador.cajas.estado', $caja) }}"
                                  onsubmit="return confirm('¿Seguro que deseas {{ $caja->activo ? 'deshabilitar' : 'habilitar' }} esta caja?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="boton boton-chico">
                                    {{ $caja->activo ? 'Deshabilitar' : 'Habilitar' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">No hay cajas registradas.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:16px;">{{ $cajas->links() }}</div>
    </div>
@endsection