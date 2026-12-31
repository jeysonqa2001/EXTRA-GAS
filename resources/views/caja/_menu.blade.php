<a href="{{ route('caja.panel') }}" class="{{ ($activo ?? '') === 'inicio' ? 'activo' : '' }}">Inicio</a>
<a href="{{ route('caja.turnos.listar') }}" class="{{ ($activo ?? '') === 'turnos' ? 'activo' : '' }}">Turnos de caja</a>
{{-- Próximamente: Cajas --}}