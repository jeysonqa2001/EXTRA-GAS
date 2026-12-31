<a href="{{ route('administrador.panel') }}" class="{{ ($activo ?? '') === 'inicio' ? 'activo' : '' }}">Inicio</a>
<a href="{{ route('administrador.usuarios.listar') }}" class="{{ ($activo ?? '') === 'usuarios' ? 'activo' : '' }}">Usuarios</a>
<a href="{{ route('administrador.cajas.listar') }}" class="{{ ($activo ?? '') === 'cajas' ? 'activo' : '' }}">Cajas</a>
{{-- Próximamente: Almacenes, Clientes, Proveedores --}}