<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Torneos</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
    <nav class="navbar-custom">
        <div style="display: flex; align-items: center; gap: 25px;">
            <a href="{{ route('torneos.index') }}" class="navbar-brand">Arena Torneos</a>
            <a href="{{ route('torneos.index') }}" style="color: white; text-decoration: none; font-weight: 600;">Torneos</a>
            <a href="{{ route('equipos.index') }}" style="color: white; text-decoration: none; font-weight: 600;">Equipos</a>
        </div>

        <form method="POST" action="{{ route('logout') }}" style="margin-left: auto;">
            @csrf
            <button type="submit" style="background: transparent; border: 1px solid white; color: white; padding: 5px 12px; border-radius: 4px; cursor: pointer;">
                Cerrar Sesión
            </button>
        </form>
    </nav>

    <main style="padding: 20px;">
        @yield('content')
    </main>
</body>
</html>