@extends('layouts.principal')

@section('titulo', 'Cerrar caja')

@section('menu')
    @include('caja._menu', ['activo' => 'turnos'])
@endsection

@section('contenido')
    <div class="formulario-centrado">
        <h1>Cerrar caja</h1>
        <p style="text-align:center;">
            Caja: <strong>{{ $turno->caja?->codigo ?? '-' }} - {{ $turno->caja?->nombre ?? 'Sin caja' }}</strong><br>
            Chofer: {{ $turno->caja?->chofer?->nombre ?? '-' }} · Abierta el {{ $turno->fecha_apertura?->format('d/m/Y H:i') }}
        </p>

        <div class="tarjeta">
            <form method="POST" action="{{ route('caja.turnos.cerrar.guardar', $turno) }}"
                  onsubmit="return confirm('¿Seguro que deseas cerrar la caja? Esta acción no se puede deshacer.');">
                @csrf
                @method('PUT')

                @if ($errors->any())
                    <div class="error">
                        @foreach ($errors->all() as $mensaje)
                            <div>{{ $mensaje }}</div>
                        @endforeach
                    </div>
                @endif

                <label for="monto_cierre_declarado">Efectivo contado en caja (Bs)</label>
                <input type="number" step="0.01" min="0" id="monto_cierre_declarado" name="monto_cierre_declarado"
                       value="{{ old('monto_cierre_declarado') }}" required autofocus
                       style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px;">

                <p style="font-size:13px; color:#64748b;">
                    La caja se cerrará con la fecha y hora actual: <strong>{{ now()->format('d/m/Y H:i') }}</strong>.
                </p>

                <div style="margin-top:20px; display:flex; gap:8px;">
                    <button type="submit" class="boton">Cerrar caja</button>
                    <a href="{{ route('caja.turnos.listar') }}" class="boton boton-gris">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection