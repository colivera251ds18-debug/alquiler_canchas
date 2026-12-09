<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Inicio') · {{ config('app.name') }}</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <style>
        .aviso-ok { border-left: 6px solid #2f7d52; }
        .aviso-error { border-left: 6px solid #b3261e; }
        .acciones { display: flex; gap: 1rem; align-items: center; }
        .acciones form, nav form { margin: 0; }
        .acciones button, nav button { margin: 0; width: auto; }
        .activa { background: #e6f2ea; color: #2f7d52; }
        .inactiva { background: #f6e3e3; color: #b3261e; }
        .alq-pendiente { background: #fbf4e6; color: #8a5a00; }
        .alq-pagado { background: #e6f2ea; color: #1f6b45; }
        .alq-cancelado { background: #f6e3e3; color: #b3261e; }
    </style>
</head>
<body>
<header class="container">
    <nav>
        <ul><li><strong>{{ config('app.name') }}</strong></li></ul>
        @auth
            <ul>
                <li><a href="{{ route('inicio') }}">Inicio</a></li>
                <li><a href="{{ route('clientes.index') }}">Clientes</a></li>
                <li><a href="{{ route('canchas.index') }}">Canchas</a></li>
                @if (auth()->user()->tieneRol('administrador'))
                    <li><a href="{{ route('usuarios.index') }}">Usuarios</a></li>
                @endif
                <li><a href="{{ route('alquileres.index') }}">Alquileres</a></li>
                <li><a href="{{ route('agenda') }}">Agenda</a></li>
            </ul>
            <ul>
                <li><small>{{ auth()->user()->name }}</small></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="secondary outline">Salir</button>
                    </form>
                </li>
            </ul>
        @endauth
    </nav>
</header>
<main class="container">
    @if (session('ok'))
        <article class="aviso-ok">{{ session('ok') }}</article>
    @endif
    @if (session('error'))
        <article class="aviso-error">{{ session('error') }}</article>
    @endif

    @yield('contenido')
</main>
</body>
</html>
