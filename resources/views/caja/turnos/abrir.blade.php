@extends('layouts.principal')

@section('titulo', 'Abrir caja')

@section('menu')
    @include('caja._menu', ['activo' => 'turnos'])
@endsection

@section('contenido')
    <div class="formulario-centrado">
        <h1>Abrir caja</h1>

        <div class="tarjeta">
            <form method="POST" action="{{ route('caja.turnos.guardar') }}">
                @csrf

                @if ($errors->any())
                    <div class="error">
                        @foreach ($errors->all() as $mensaje)
                            <div>{{ $mensaje }}</div>
                        @endforeach
                    </div>
                @endif

                <label for="caja_id">Caja a abrir</label>
                <select id="caja_id" name="caja_id" required autofocus
                        style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; background:#fff;">
                    <option value="">Selecciona una caja</option>
                    @foreach ($cajas as $caja)
                        <option value="{{ $caja->id }}" {{ (string) old('caja_id') === (string) $caja->id ? 'selected' : '' }}>
                            {{ $caja->codigo }} - {{ $caja->nombre }}
                        </option>
                    @endforeach
                </select>

                @if ($cajas->isEmpty())
                    <p class="error" style="margin-top:8px;">
                        No hay cajas habilitadas disponibles. Crea una en Administrador → Cajas o cierra una que esté abierta.
                    </p>
                @endif

                <label for="fecha_apertura">Fecha de apertura</label>
                <input type="date" id="fecha_apertura" name="fecha_apertura"
                    value="{{ old('fecha_apertura', now()->format('Y-m-d')) }}"
                    max="{{ now()->addDay()->format('Y-m-d') }}" required
                    style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; background:#fff;">

                <p style="font-size:13px; color:#64748b;">
                    La caja se abre con monto de apertura Bs 0.00. Puedes elegir hasta el día siguiente como máximo.
                </p>

                <div style="margin-top:20px; display:flex; gap:8px;">
                    <button type="submit" class="boton">Abrir caja</button>
                    <a href="{{ route('caja.turnos.listar') }}" class="boton boton-gris">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection