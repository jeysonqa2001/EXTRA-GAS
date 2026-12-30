@extends('layouts.principal')

@section('titulo', 'Restablecer contraseña')

@section('menu')
    @include('administrador._menu', ['activo' => 'usuarios'])
@endsection

@section('contenido')
    <div class="formulario-centrado">
        <h1>Restablecer contraseña</h1>
        <p style="text-align:center;">
            Usuario: <strong>{{ $usuario->codigo }}</strong> - {{ $usuario->nombre }}
        </p>

        <div class="tarjeta">
            <form method="POST" action="{{ route('administrador.usuarios.restablecer.guardar', $usuario) }}">
                @csrf
                @method('PUT')

                @if ($errors->any())
                    <div class="error">
                        @foreach ($errors->all() as $mensaje)
                            <div>{{ $mensaje }}</div>
                        @endforeach
                    </div>
                @endif

                <label for="contrasena">Nueva contraseña</label>
                <input type="password" id="contrasena" name="contrasena" required autofocus>

                <label for="contrasena_confirmation">Confirmar nueva contraseña</label>
                <input type="password" id="contrasena_confirmation" name="contrasena_confirmation" required>

                <div style="margin-top:20px; display:flex; gap:8px;">
                    <button type="submit" class="boton">Restablecer</button>
                    <a href="{{ route('administrador.usuarios.listar') }}" class="boton boton-gris">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection