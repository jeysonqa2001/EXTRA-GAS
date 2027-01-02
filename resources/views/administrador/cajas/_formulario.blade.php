@if ($errors->any())
    <div class="error">
        @foreach ($errors->all() as $mensaje)
            <div>{{ $mensaje }}</div>
        @endforeach
    </div>
@endif

<label for="codigo">Código de la caja</label>
<input type="text" id="codigo" name="codigo" value="{{ old('codigo', $caja->codigo ?? '') }}"
       placeholder="Ej: 01-021-001" autocomplete="off" required>

<label for="nombre">Nombre de la caja</label>
<input type="text" id="nombre" name="nombre" value="{{ old('nombre', $caja->nombre ?? '') }}"
       placeholder="Ej: Caja Chofer - Marco Nina" required>

<label for="chofer_id">Chofer asignado</label>
<select id="chofer_id" name="chofer_id" required
        style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; background:#fff;">
    <option value="">Selecciona un chofer</option>
    @foreach ($choferes as $chofer)
        <option value="{{ $chofer->id }}"
                {{ (string) old('chofer_id', $caja->chofer_id ?? '') === (string) $chofer->id ? 'selected' : '' }}>
            {{ $chofer->codigo }} - {{ $chofer->nombre }}
        </option>
    @endforeach
</select>

@if ($choferes->isEmpty())
    <p class="error" style="margin-top:8px;">
        No hay usuarios habilitados con el rol CHOFER. Créalos primero en Usuarios.
    </p>
@endif

<label for="almacen_id">Camión o almacén de la caja (opcional)</label>
<select id="almacen_id" name="almacen_id"
        style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; background:#fff;">
    <option value="">Sin almacén asignado</option>
    @foreach ($almacenes as $almacen)
        <option value="{{ $almacen->id }}"
                {{ (string) old('almacen_id', $caja->almacen_id ?? '') === (string) $almacen->id ? 'selected' : '' }}>
            {{ $almacen->etiqueta() }}
        </option>
    @endforeach
</select>
<p style="font-size:13px; color:#64748b; margin:4px 0 0;">
    Si eliges un camión tercerizado, esta caja rinde con el precio de rendición.
</p>

<div style="margin-top:20px; display:flex; gap:8px;">
    <button type="submit" class="boton">Guardar</button>
    <a href="{{ route('administrador.cajas.listar') }}" class="boton boton-gris">Cancelar</a>
</div>