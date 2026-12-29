@extends('layouts.principal')

@section('titulo', 'Inicio')

@section('estilos')
    .modulo { display: block; text-decoration: none; color: inherit; background: #fff;
              border-radius: 12px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,.06);
              border-top: 4px solid #ea580c; transition: transform .15s, box-shadow .15s; }
    .modulo:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,0,0,.12); }
    .modulo .icono { font-size: 40px; margin-bottom: 8px; }
    .modulo h3 { margin: 0 0 6px; color: #ea580c; }
    .modulo p { margin: 0; color: #64748b; font-size: 14px; }
    .rol-texto { color: #64748b; font-size: 14px; margin-top: -8px; }
@endsection

@section('contenido')
    <h1>Bienvenido, {{ auth()->user()->nombre }}</h1>
    <p class="rol-texto">Rol: {{ implode(', ', $rolesDelUsuario) }}</p>

    <h2>Módulos</h2>

    <div class="cuadricula">
        @forelse ($modulos as $modulo)
            <a href="{{ route($modulo['ruta']) }}" class="modulo">
                <div class="icono">{{ $modulo['icono'] }}</div>
                <h3>{{ $modulo['nombre'] }}</h3>
                <p>{{ $modulo['descripcion'] }}</p>
            </a>
        @empty
            <div class="tarjeta">Todavía no tienes módulos asignados. Habla con el administrador.</div>
        @endforelse
    </div>
@endsection