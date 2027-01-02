@if ($errors->any())
    <div class="error">
        @foreach ($errors->all() as $mensaje)
            <div>{{ $mensaje }}</div>
        @endforeach
    </div>
@endif

<label for="codigo">Código de la lista</label>
<input type="text" id="codigo" name="codigo" value="{{ old('codigo', $lista->codigo ?? '') }}"
       placeholder="Ej: 01-001" autocomplete="off" required>

<label for="nombre">Nombre de la lista</label>
<input type="text" id="nombre" name="nombre" value="{{ old('nombre', $lista->nombre ?? '') }}"
       placeholder="Ej: Lista general, Lista mayoristas" required>

<h3 style="margin:24px 0 0;">Precios por producto</h3>

@forelse ($productos as $producto)
    <div style="border:1px solid #e2e8f0; border-radius:8px; padding:12px; margin-top:10px;">
        <strong>{{ $producto->descripcion }} ({{ $producto->capacidad_kg }})</strong>

        <div style="display:flex; gap:12px; flex-wrap:wrap;">
            <div style="flex:1; min-width:140px;">
                <label for="contado_{{ $producto->id }}">Precio contado (Bs)</label>
                <input type="number" step="0.01" min="0" id="contado_{{ $producto->id }}"
                       name="precios[{{ $producto->id }}][contado]"
                       value="{{ old("precios.{$producto->id}.contado", $precios[$producto->id]->precio_contado ?? $producto->precio_venta_contado) }}"
                       required
                       style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px;">
            </div>

            <div style="flex:1; min-width:140px;">
                <label for="credito_{{ $producto->id }}">Precio crédito (Bs)</label>
                <input type="number" step="0.01" min="0" id="credito_{{ $producto->id }}"
                       name="precios[{{ $producto->id }}][credito]"
                       value="{{ old("precios.{$producto->id}.credito", $precios[$producto->id]->precio_credito ?? $producto->precio_venta_credito) }}"
                       required
                       style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px;">
            </div>
        </div>
    </div>
@empty
    <div class="error" style="margin-top:10px;">No hay productos registrados en productos_glp.</div>
@endforelse

<div style="margin-top:20px; display:flex; gap:8px;">
    <button type="submit" class="boton">Guardar</button>
    <a href="{{ route('administrador.listas.listar') }}" class="boton boton-gris">Cancelar</a>
</div>