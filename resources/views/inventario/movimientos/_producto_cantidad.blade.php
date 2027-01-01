@if ($productos->isEmpty())
    <div class="error">
        No hay productos registrados. Crea la garrafa de 10 kg en la tabla productos_glp.
    </div>
@elseif ($productos->count() === 1)
    @php $unico = $productos->first(); @endphp

    <input type="hidden" name="producto_id" value="{{ $unico->id }}">

    <label>Producto</label>
    <input type="text" value="{{ $unico->descripcion }} ({{ $unico->capacidad_kg }})" disabled>
@else
    <label for="producto_id">Producto</label>
    <select id="producto_id" name="producto_id" required>
        <option value="">Selecciona un producto</option>
        @foreach ($productos as $producto)
            <option value="{{ $producto->id }}" {{ (string) old('producto_id') === (string) $producto->id ? 'selected' : '' }}>
                {{ $producto->descripcion }} ({{ $producto->capacidad_kg }})
            </option>
        @endforeach
    </select>
@endif

<label for="estado_garrafa">Estado de las garrafas</label>
<select id="estado_garrafa" name="estado_garrafa" required>
    <option value="">Selecciona el estado</option>
    @foreach (\App\Servicios\InventarioServicio::ESTADOS as $valor => $etiqueta)
        <option value="{{ $valor }}" {{ old('estado_garrafa') === $valor ? 'selected' : '' }}>{{ $etiqueta }}</option>
    @endforeach
</select>

<label for="cantidad">Cantidad</label>
<input type="number" id="cantidad" name="cantidad" min="1" step="1" value="{{ old('cantidad') }}" required>