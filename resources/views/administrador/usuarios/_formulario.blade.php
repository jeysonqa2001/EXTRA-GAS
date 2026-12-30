@if ($errors->any())
    <div class="error">
        @foreach ($errors->all() as $mensaje)
            <div>{{ $mensaje }}</div>
        @endforeach
    </div>
@endif

<label>Código</label>
<input type="text" value="{{ $usuario->codigo ?? $codigoSiguiente }}" disabled>

<label for="nombre">Nombre completo</label>
<input type="text" id="nombre" name="nombre" value="{{ old('nombre', $usuario->nombre ?? '') }}" required>

<label for="usuario">Usuario</label>
<input type="text" id="usuario" name="usuario" value="{{ old('usuario', $usuario->usuario ?? '') }}"
       placeholder="Ej: rene.cayo" autocomplete="off" required>

<label for="email">Correo</label>
<input type="email" id="email" name="email" value="{{ old('email', $usuario->email ?? '') }}" required>

@unless (isset($usuario))
    <label for="contrasena">Contraseña</label>
    <input type="password" id="contrasena" name="contrasena" required>

    <label for="contrasena_confirmation">Confirmar contraseña</label>
    <input type="password" id="contrasena_confirmation" name="contrasena_confirmation" required>
@endunless

<label>Roles</label>
@foreach ($roles as $rol)
    <label style="margin:6px 0;">
        <input type="checkbox" name="roles[]" value="{{ $rol->id }}"
               {{ in_array($rol->id, old('roles', $rolesDelUsuario ?? [])) ? 'checked' : '' }}>
        {{ $rol->nombre }}
    </label>
@endforeach

<div style="margin-top:20px; display:flex; gap:8px;">
    <button type="submit" class="boton">Guardar</button>
    <a href="{{ route('administrador.usuarios.listar') }}" class="boton boton-gris">Cancelar</a>
</div>