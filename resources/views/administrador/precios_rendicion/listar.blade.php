@extends('layouts.principal')

@section('titulo', 'Precios de rendición')

@section('menu')
    @include('administrador._menu', ['activo' => 'precios'])
@endsection

@section('contenido')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
        <h1 style="margin:0;">Precios de rendición</h1>
        <a href="{{ route('administrador.precios.crear') }}" class="boton">+ Nuevo precio</a>
    </div>

    <p style="color:#64748b; margin-top:0;">
        Es el precio con el que rinden su dinero los camiones <strong>tercerizados</strong>.
        El precio de venta al cliente no cambia.
    </p>

    @if ($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <div class="tarjeta" style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio de rendición</th>
                    <th>Vigencia</th>
                    <th>Estado</th>
                    <th>Observación</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($precios as $precio)
                    @php $estado = $precio->estadoVigencia(); @endphp
                    <tr>
                        <td>{{ $productos[$precio->producto_id]->descripcion ?? 'Producto' }}</td>
                        <td><strong>Bs {{ number_format($precio->precio, 2) }}</strong></td>
                        <td>
                            Desde {{ $precio->desde->format('d/m/Y') }}<br>
                            <span style="font-size:13px; color:#64748b;">
                                {{ $precio->hasta ? 'hasta '.$precio->hasta->format('d/m/Y') : 'indefinido (sin fecha final)' }}
                            </span>
                        </td>
                        <td>
                            <span class="etiqueta {{ $estado === 'Vigente' ? 'etiqueta-verde' : ($estado === 'Deshabilitado' ? 'etiqueta-roja' : '') }}">
                                {{ $estado }}
                            </span>
                        </td>
                        <td>{{ $precio->observacion ?? '-' }}</td>
                        <td style="display:flex; gap:6px; flex-wrap:wrap;">
                            <a href="{{ route('administrador.precios.editar', $precio) }}"
                               class="boton boton-chico boton-gris">Editar</a>

                            <form method="POST" action="{{ route('administrador.precios.estado', $precio) }}"
                                  onsubmit="return confirm('¿Seguro que deseas {{ $precio->activo ? 'deshabilitar' : 'habilitar' }} este precio?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="boton boton-chico">
                                    {{ $precio->activo ? 'Deshabilitar' : 'Habilitar' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Todavía no hay precios de rendición.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:16px;">{{ $precios->links() }}</div>
    </div>
@endsection