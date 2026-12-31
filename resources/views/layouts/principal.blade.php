<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') - Extra Gas</title>
    <link rel="icon" type="image/png" href="{{ asset('imagenes/Logo_extra_gas.png') }}">
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { margin: 0; background: #f1f5f9; color: #1e293b; }
        .barra { background: #fff; padding: 4px 24px; display: flex; align-items: center;
                 justify-content: space-between; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
        .logo { height: 150px; width: auto; margin: -35px 0; }
        .menu { background: #ea580c; padding: 0 24px; display: flex; gap: 4px; }
        .menu a { color: #fff; text-decoration: none; padding: 12px 16px; font-size: 14px; }
        .menu a:hover, .menu a.activo { background: #c2410c; }
        .contenido { padding: 24px; max-width: 1100px; margin: 0 auto; }
        .usuario-info { display: flex; align-items: center; gap: 16px; font-size: 14px; }
        .boton { display: inline-block; padding: 9px 16px; background: #ea580c; color: #fff; border: 0;
                 border-radius: 8px; font-size: 14px; cursor: pointer; text-decoration: none; }
        .boton:hover { background: #c2410c; }
        .boton-gris { background: #64748b; }
        .boton-gris:hover { background: #475569; }
        .boton-chico { padding: 6px 12px; font-size: 13px; }
        .tarjeta { background: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
        .exito { background: #dcfce7; color: #166534; padding: 10px; border-radius: 8px; margin-bottom: 16px; }
        .error { background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { text-align: left; padding: 10px; border-bottom: 1px solid #e2e8f0; }
        th { background: #f8fafc; }
        .etiqueta { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 12px; background: #e2e8f0; }
        .etiqueta-verde { background: #dcfce7; color: #166534; }
        .etiqueta-roja { background: #fee2e2; color: #b91c1c; }
        label { display: block; font-size: 14px; margin: 14px 0 4px; }
        input[type=text], input[type=email], input[type=password] { width: 100%; padding: 10px;
               border: 1px solid #cbd5e1; border-radius: 8px; }
        .cuadricula { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; }
        .numero { font-size: 36px; font-weight: bold; color: #ea580c; }
        .formulario-centrado { max-width: 520px; margin: 0 auto; }
        .formulario-centrado h1 { text-align: center; }
        @yield('estilos')
    </style>
</head>
<body>
    <header class="barra">
        <img src="{{ asset('imagenes/Logo_extra_gas.png') }}" alt="Logo de EXTRA GAS" class="logo">

        @if (request()->routeIs('panel.inicio'))
            <div class="usuario-info">
                <form method="POST" action="{{ route('cerrar-sesion') }}">
                    @csrf
                    <button type="submit" class="boton boton-chico">Cerrar sesión</button>
                </form>
            </div>
        @endif
    </header>

    @unless (request()->routeIs('panel.inicio'))
        <nav class="menu">
            <a href="{{ route('panel.inicio') }}">← Módulos</a>
            @yield('menu')
        </nav>
    @endunless

    <main class="contenido">
        @if (session('exito'))
            <div class="exito">{{ session('exito') }}</div>
        @endif

        @yield('contenido')
    </main>
</body>
</html>