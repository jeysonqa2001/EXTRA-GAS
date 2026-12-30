@extends('layouts.principal')

@section('titulo', 'Usuarios')

@section('menu')
    @include('administrador._menu', ['activo' => 'usuarios'])
@endsection

@section('contenido')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <h1 style="margin:0;">Usuarios</h1>
        <a href="{{ route('administrador.usuarios.crear') }}" class="boton">+ Nuevo usuario</a>
    </div>

    @if ($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <div class="tarjeta">
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Usuario</th>
                    <th>Correo</th>
                    <th>Roles</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($usuarios as $usuario)
                    <tr>
                        <td><strong>{{ $usuario->codigo }}</strong></td>
                        <td>{{ $usuario->nombre }}</td>
                        <td>{{ $usuario->usuario }}</td>
                        <td>{{ $usuario->email }}</td>
                        <td>
                            @foreach ($usuario->roles as $rol)
                                <span class="etiqueta">{{ $rol->nombre }}</span>
                            @endforeach
                        </td>
                        <td>
                            @if ($usuario->activo)
                                <span class="etiqueta etiqueta-verde">Habilitado</span>
                            @else
                                <span class="etiqueta etiqueta-roja">Deshabilitado</span>
                            @endif
                        </td>
                        <td style="display:flex; gap:6px; flex-wrap:wrap;">
                            <a href="{{ route('administrador.usuarios.editar', $usuario) }}"
                               class="boton boton-chico boton-gris">Editar</a>

                            <a href="{{ route('administrador.usuarios.restablecer', $usuario) }}"
                               class="boton boton-chico boton-gris">Contraseña</a>

                            <form method="POST" action="{{ route('administrador.usuarios.estado', $usuario) }}"
                                  onsubmit="return confirm('¿Seguro que deseas {{ $usuario->activo ? 'deshabilitar' : 'habilitar' }} a este usuario?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="boton boton-chico">
                                    {{ $usuario->activo ? 'Deshabilitar' : 'Habilitar' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">No hay usuarios registrados.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:16px;">{{ $usuarios->links() }}</div>
    </div>
@endsection