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
        <a href="/" class="navbar-brand">🏆 Sistema de Torneos</a>
        <div>
            <a href="/" style="color: white; margin-right: 15px; text-decoration: none;">Inicio</a>
            <a href="/torneos" style="color: white; text-decoration: none;">Torneos</a>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>
</body>
</html>