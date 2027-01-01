@if ($errors->any())
    <div class="error">
        @foreach ($errors->all() as $mensaje)
            <div>{{ $mensaje }}</div>
        @endforeach
    </div>
@endif

<label for="codigo">Código del almacén</label>
<input type="text" id="codigo" name="codigo" value="{{ old('codigo', $almacen->codigo ?? '') }}"
       placeholder="Ej: 01-01-001" autocomplete="off" required>

<label for="nombre">Nombre del almacén</label>
<input type="text" id="nombre" name="nombre" value="{{ old('nombre', $almacen->nombre ?? '') }}"
       placeholder="Ej: Almacén central, Almacén de reserva, Camión 1" required>

<label for="tipo">Tipo de almacén</label>
<select id="tipo" name="tipo" required
        style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; background:#fff;">
    <option value="">Selecciona un tipo</option>

    @foreach (\App\Models\Almacen::todosLosTipos() as $valor => $etiqueta)
        <option value="{{ $valor }}" {{ old('tipo', $almacen->tipo ?? '') === $valor ? 'selected' : '' }}>
            {{ $etiqueta }}
        </option>
    @endforeach
</select>

<div id="campo-placa">
    <label for="placa">Placa del camión</label>
    <input type="text" id="placa" name="placa" value="{{ old('placa', $almacen->placa ?? '') }}"
           placeholder="Ej: 1234-ABC" autocomplete="off">
</div>

<div style="margin-top:20px; display:flex; gap:8px;">
    <button type="submit" class="boton">Guardar</button>
    <a href="{{ route('administrador.almacenes.listar') }}" class="boton boton-gris">Cancelar</a>
</div>

<script>
    (function () {
        const tiposCamion = @json(array_keys(\App\Models\Almacen::TIPOS_CAMION));
        const tipo = document.getElementById('tipo');
        const campoPlaca = document.getElementById('campo-placa');
        const placa = document.getElementById('placa');

        function actualizarPlaca() {
            const esCamion = tiposCamion.includes(tipo.value);
            campoPlaca.style.display = esCamion ? 'block' : 'none';
            placa.required = esCamion;
            placa.disabled = !esCamion;
        }

        tipo.addEventListener('change', actualizarPlaca);
        actualizarPlaca();
    })();
</script>