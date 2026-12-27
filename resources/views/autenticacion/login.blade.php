<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión - Extra Gas</title>
    <link rel="icon" type="image/png" href="{{ asset('imagenes/Logo_extra_gas.png') }}">
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { margin: 0; min-height: 100vh; display: flex; align-items: center;
               justify-content: center; background: #f1f5f9; }
        .tarjeta { background: #fff; padding: 32px; border-radius: 12px; width: 100%;
                   max-width: 440px; box-shadow: 0 4px 20px rgba(0,0,0,.08); }
        .logo { display: block; width: 300px; max-width: 100%; height: auto;
                margin: -20px auto -10px; }
        p.subtitulo { margin: 0 0 24px; color: #64748b; font-size: 14px; text-align: center; }
        label { display: block; font-size: 14px; margin-bottom: 4px; }
        input[type=email], input[type=password] { width: 100%; padding: 10px;
               border: 1px solid #cbd5e1; border-radius: 8px; margin-bottom: 16px; }
        button { width: 100%; padding: 11px; background: #ea580c; color: #fff;
                 border: 0; border-radius: 8px; font-size: 15px; cursor: pointer; }
        button:hover { background: #c2410c; }
        .error { background: #fee2e2; color: #b91c1c; padding: 10px;
                 border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
        .recordar { font-size: 14px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <div class="tarjeta">
        <img src="{{ asset('imagenes/Logo_extra_gas.png') }}"
             alt="Logo de EXTRA GAS"
             class="logo">

        <p class="subtitulo">Sistema de gestión y distribución de GLP</p>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $mensaje)
                    <div>{{ $mensaje }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.enviar') }}">
            @csrf

            <label for="correo">Correo</label>
            <input type="email" id="correo" name="correo" value="{{ old('correo') }}" required autofocus>

            <label for="contrasena">Contraseña</label>
            <input type="password" id="contrasena" name="contrasena" required>

            <div class="recordar">
                <label><input type="checkbox" name="recordarme"> Recordarme</label>
            </div>

            <button type="submit">Entrar</button>
        </form>
    </div>
</body>
</html>