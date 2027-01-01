@extends('layouts.principal')

@section('titulo', 'Almacenes')

@section('menu')
    @include('administrador._menu', ['activo' => 'almacenes'])
@endsection

@section('contenido')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <h1 style="margin:0;">Almacenes</h1>
        <a href="{{ route('administrador.almacenes.crear') }}" class="boton">+ Nuevo almacén</a>
    </div>

    <div class="tarjeta">
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre del almacén</th>
                    <th>Tipo</th>
                    <th>Placa</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($almacenes as $almacen)
                    <tr>
                        <td><strong>{{ $almacen->codigo }}</strong></td>
                        <td>{{ $almacen->nombre }}</td>
                        <td><span class="etiqueta">{{ $almacen->nombreTipo() }}</span></td>
                        <td>{{ $almacen->placa ?? '-' }}</td>
                        <td>
                            @if ($almacen->activo)
                                <span class="etiqueta etiqueta-verde">Habilitado</span>
                            @else
                                <span class="etiqueta etiqueta-roja">Deshabilitado</span>
                            @endif
                        </td>
                        <td style="display:flex; gap:6px; flex-wrap:wrap;">
                            <a href="{{ route('administrador.almacenes.editar', $almacen) }}"
                               class="boton boton-chico boton-gris">Editar</a>

                            <form method="POST" action="{{ route('administrador.almacenes.estado', $almacen) }}"
                                  onsubmit="return confirm('¿Seguro que deseas {{ $almacen->activo ? 'deshabilitar' : 'habilitar' }} este almacén?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="boton boton-chico">
                                    {{ $almacen->activo ? 'Deshabilitar' : 'Habilitar' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">No hay almacenes registrados.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:16px;">{{ $almacenes->links() }}</div>
    </div>
@endsection