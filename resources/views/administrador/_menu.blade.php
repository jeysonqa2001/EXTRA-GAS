<a href="{{ route('administrador.panel') }}" class="{{ ($activo ?? '') === 'inicio' ? 'activo' : '' }}">Inicio</a>
<a href="{{ route('administrador.usuarios.listar') }}" class="{{ ($activo ?? '') === 'usuarios' ? 'activo' : '' }}">Usuarios</a>
<a href="{{ route('administrador.cajas.listar') }}" class="{{ ($activo ?? '') === 'cajas' ? 'activo' : '' }}">Cajas</a>
<a href="{{ route('administrador.almacenes.listar') }}" class="{{ ($activo ?? '') === 'almacenes' ? 'activo' : '' }}">Almacenes</a>
{{-- Próximamente: Listas de precios, Clientes, Proveedores, Plantillas de venta --}}