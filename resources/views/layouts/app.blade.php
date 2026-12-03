<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arena Torneos | Gestión Deportiva</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
    <nav class="navbar-custom">
        <div style="display: flex; align-items: center;">
            <a href="{{ route('torneos.index') }}" class="navbar-brand">
                <span class="logo-badge">PRO</span>
                Arena Torneos
            </a>
            <div class="nav-links">
                <a href="{{ route('torneos.index') }}" class="nav-link {{ request()->routeIs('torneos.*') ? 'active' : '' }}">
                    Torneos
                </a>
                <a href="{{ route('equipos.index') }}" class="nav-link {{ request()->routeIs('equipos.*') ? 'active' : '' }}">
                    Equipos
                </a>
                <a href="{{ route('partidos.index') }}" class="nav-link {{ request()->routeIs('partidos.*') ? 'active' : '' }}">
                    Partidos y Posiciones
                </a>
            </div>
        </div>

        <div style="display: flex; align-items: center; gap: 16px;">
            <span style="font-size: 0.85rem; color: #cbd5e1;">
                Hola, <strong style="color: #fff;">{{ Auth::user()->name ?? 'Admin' }}</strong>
            </span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Cerrar Sesión</button>
            </form>
        </div>
    </nav>

    <main class="container-main">
        @yield('content')
    </main>

    <footer class="footer-custom">
        Sistema de Gestión de Torneos Deportivos © {{ date('Y') }} — Ingeniería de Sistemas UDH
    </footer>
</body>
</html>