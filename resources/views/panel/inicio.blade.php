<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel - Extra Gas</title>
    <link rel="icon" type="image/png" href="{{ asset('imagenes/Logo_extra_gas.png') }}">
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { margin: 0; background: #f1f5f9; }
        .barra { background: #fff; padding: 4px 24px; display: flex; align-items: center;
         justify-content: space-between; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
        .logo { height: 150px; width: auto; margin: -35px 0; }
        .contenido { padding: 32px 24px; }
        .roles { color: #64748b; font-size: 14px; }
        button { padding: 10px 16px; background: #ea580c; color: #fff; border: 0;
                 border-radius: 8px; font-size: 14px; cursor: pointer; }
        button:hover { background: #c2410c; }
    </style>
</head>
<body>
    @php
        $usuario = auth()->user();
    @endphp

    <header class="barra">
        <img src="{{ asset('imagenes/Logo_extra_gas.png') }}" alt="Logo de EXTRA GAS" class="logo">

        <form method="POST" action="{{ route('cerrar-sesion') }}">
            @csrf
            <button type="submit">Cerrar sesión</button>
        </form>
    </header>

    <main class="contenido">
        <h1>Bienvenido, {{ $usuario->nombre }}</h1>
        <p class="roles">Rol: {{ $usuario->roles->pluck('nombre')->implode(', ') }}</p>
    </main>
</body>
</html>