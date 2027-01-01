<a href="{{ route('inventario.panel') }}" class="{{ ($activo ?? '') === 'inicio' ? 'activo' : '' }}">Inicio</a>
<a href="{{ route('inventario.existencias') }}" class="{{ ($activo ?? '') === 'existencias' ? 'activo' : '' }}">Existencias</a>
<a href="{{ route('inventario.kardex') }}" class="{{ ($activo ?? '') === 'kardex' ? 'activo' : '' }}">Kardex</a>
<a href="{{ route('inventario.movimientos.listar') }}" class="{{ ($activo ?? '') === 'movimientos' ? 'activo' : '' }}">Movimientos</a>
<a href="{{ route('inventario.movimientos.ingreso') }}" class="{{ ($activo ?? '') === 'ingreso' ? 'activo' : '' }}">Ingreso</a>
<a href="{{ route('inventario.movimientos.traspaso') }}" class="{{ ($activo ?? '') === 'traspaso' ? 'activo' : '' }}">Traspaso</a>
<a href="{{ route('inventario.movimientos.ajuste') }}" class="{{ ($activo ?? '') === 'ajuste' ? 'activo' : '' }}">Ajuste / Merma</a>