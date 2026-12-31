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
       placeholder="Ej: Caja Chofer - Nombre Apellido" required>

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

<div style="margin-top:20px; display:flex; gap:8px;">
    <button type="submit" class="boton">Guardar</button>
    <a href="{{ route('administrador.cajas.listar') }}" class="boton boton-gris">Cancelar</a>
</div>