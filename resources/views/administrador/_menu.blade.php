<a href="{{ route('administrador.panel') }}" class="{{ ($activo ?? '') === 'inicio' ? 'activo' : '' }}">Inicio</a>
<a href="{{ route('administrador.usuarios.listar') }}" class="{{ ($activo ?? '') === 'usuarios' ? 'activo' : '' }}">Usuarios</a>
<a href="{{ route('administrador.cajas.listar') }}" class="{{ ($activo ?? '') === 'cajas' ? 'activo' : '' }}">Cajas</a>
<a href="{{ route('administrador.almacenes.listar') }}" class="{{ ($activo ?? '') === 'almacenes' ? 'activo' : '' }}">Almacenes</a>
<a href="{{ route('administrador.listas.listar') }}" class="{{ ($activo ?? '') === 'listas' ? 'activo' : '' }}">Listas de precios</a>
<a href="{{ route('administrador.precios.listar') }}" class="{{ ($activo ?? '') === 'precios' ? 'activo' : '' }}">Precios de rendición</a>
{{-- Próximamente: Clientes, Proveedores, Plantillas de venta --}}