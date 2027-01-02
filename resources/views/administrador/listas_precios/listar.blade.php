@extends('layouts.principal')

@section('titulo', 'Listas de precios')

@section('menu')
    @include('administrador._menu', ['activo' => 'listas'])
@endsection

@section('contenido')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <h1 style="margin:0;">Listas de precios</h1>
        <a href="{{ route('administrador.listas.crear') }}" class="boton">+ Nueva lista</a>
    </div>

    <div class="tarjeta">
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre de la lista</th>
                    <th>Precios (Bs)</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($listas as $lista)
                    <tr>
                        <td><strong>{{ $lista->codigo }}</strong></td>
                        <td>{{ $lista->nombre }}</td>
                        <td>
                            @foreach ($lista->detalles as $detalle)
                                <div style="font-size:13px;">
                                    {{ $productos[$detalle->producto_id]->descripcion ?? 'Producto' }}:
                                    contado <strong>{{ number_format($detalle->precio_contado, 2) }}</strong> ·
                                    crédito <strong>{{ number_format($detalle->precio_credito, 2) }}</strong>
                                </div>
                            @endforeach
                        </td>
                        <td>
                            @if ($lista->activo)
                                <span class="etiqueta etiqueta-verde">Habilitada</span>
                            @else
                                <span class="etiqueta etiqueta-roja">Deshabilitada</span>
                            @endif
                        </td>
                        <td style="display:flex; gap:6px; flex-wrap:wrap;">
                            <a href="{{ route('administrador.listas.editar', $lista) }}"
                               class="boton boton-chico boton-gris">Editar</a>

                            <form method="POST" action="{{ route('administrador.listas.estado', $lista) }}"
                                  onsubmit="return confirm('¿Seguro que deseas {{ $lista->activo ? 'deshabilitar' : 'habilitar' }} esta lista?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="boton boton-chico">
                                    {{ $lista->activo ? 'Deshabilitar' : 'Habilitar' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">No hay listas de precios registradas.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:16px;">{{ $listas->links() }}</div>
    </div>
@endsection