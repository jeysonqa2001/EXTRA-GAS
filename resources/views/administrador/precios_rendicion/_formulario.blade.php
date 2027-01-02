@if ($errors->any())
    <div class="error">
        @foreach ($errors->all() as $mensaje)
            <div>{{ $mensaje }}</div>
        @endforeach
    </div>
@endif

@if ($productos->count() === 1)
    @php $unico = $productos->first(); @endphp

    <input type="hidden" name="producto_id" value="{{ $unico->id }}">

    <label>Producto</label>
    <input type="text" value="{{ $unico->descripcion }} ({{ $unico->capacidad_kg }})" disabled>
    <p style="font-size:13px; color:#64748b; margin:4px 0 0;">
        Precio de venta al cliente: Bs {{ number_format($unico->precio_venta_contado, 2) }}
    </p>
@else
    <label for="producto_id">Producto</label>
    <select id="producto_id" name="producto_id" required
            style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; background:#fff;">
        <option value="">Selecciona un producto</option>
        @foreach ($productos as $producto)
            <option value="{{ $producto->id }}"
                    {{ (string) old('producto_id', $precio?->producto_id) === (string) $producto->id ? 'selected' : '' }}>
                {{ $producto->descripcion }} ({{ $producto->capacidad_kg }})
            </option>
        @endforeach
    </select>
@endif

<label for="precio">Precio de rendición (Bs)</label>
<input type="number" step="0.01" min="0.01" id="precio" name="precio"
       value="{{ old('precio', $precio?->precio) }}" required
       style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px;">

<label for="desde">Vigente desde</label>
<input type="date" id="desde" name="desde"
       value="{{ old('desde', $precio?->desde?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required
       style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px;">

@php
    $vigencia = old('vigencia', ($precio && $precio->hasta) ? 'RANGO' : 'INDEFINIDO');
@endphp

<label>Duración</label>
<label style="margin:4px 0;">
    <input type="radio" name="vigencia" value="INDEFINIDO" {{ $vigencia === 'INDEFINIDO' ? 'checked' : '' }}>
    Indefinido (rige hasta que la empresa defina otro precio)
</label>
<label style="margin:4px 0;">
    <input type="radio" name="vigencia" value="RANGO" {{ $vigencia === 'RANGO' ? 'checked' : '' }}>
    Hasta una fecha
</label>

<div id="campo-hasta">
    <label for="hasta">Vigente hasta</label>
    <input type="date" id="hasta" name="hasta"
           value="{{ old('hasta', $precio?->hasta?->format('Y-m-d')) }}"
           style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px;">
</div>

<label for="observacion">Observación (opcional)</label>
<input type="text" id="observacion" name="observacion" maxlength="200"
       value="{{ old('observacion', $precio?->observacion) }}" placeholder="Ej: Acuerdo con los tercerizados">

<div style="margin-top:20px; display:flex; gap:8px;">
    <button type="submit" class="boton">Guardar</button>
    <a href="{{ route('administrador.precios.listar') }}" class="boton boton-gris">Cancelar</a>
</div>

<script>
    (function () {
        const opciones = document.querySelectorAll('input[name="vigencia"]');
        const campoHasta = document.getElementById('campo-hasta');
        const hasta = document.getElementById('hasta');

        // La fecha final solo se pide (y se envía) cuando la duración es "hasta una fecha"
        function actualizarHasta() {
            const esRango = document.querySelector('input[name="vigencia"]:checked').value === 'RANGO';
            campoHasta.style.display = esRango ? 'block' : 'none';
            hasta.required = esRango;
            hasta.disabled = !esRango;
        }

        opciones.forEach(function (opcion) {
            opcion.addEventListener('change', actualizarHasta);
        });

        actualizarHasta();
    })();
</script>