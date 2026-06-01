<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Biblioteca Digital')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/hyperlane.css') }}">
    @stack('styles')
</head>
<body>
    <div class="ambient-glow"></div>
    <div class="ambient-glow-2"></div>

    @auth
    <div class="app-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="{{ route('dashboard') }}" class="sidebar-brand">
                    <div class="sidebar-brand-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div class="sidebar-brand-text">
                        Biblioteca <span>Digital</span>
                    </div>
                </a>
            </div>

            <nav class="sidebar-nav">
                @if(auth()->user()->esAdmin())
                    <div class="nav-section">
                        <div class="nav-section-title">Administracion</div>
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="fas fa-chart-line"></i>
                            Dashboard
                        </a>
                        <a href="{{ route('admin.generos.index') }}" class="nav-link {{ request()->routeIs('admin.generos.*') ? 'active' : '' }}">
                            <i class="fas fa-tags"></i>
                            Generos
                        </a>
                        <a href="{{ route('admin.libros.index') }}" class="nav-link {{ request()->routeIs('admin.libros.*') ? 'active' : '' }}">
                            <i class="fas fa-book"></i>
                            Libros
                        </a>
                        <a href="{{ route('admin.usuarios.index') }}" class="nav-link {{ request()->routeIs('admin.usuarios.*') ? 'active' : '' }}">
                            <i class="fas fa-users"></i>
                            Usuarios
                        </a>
                    </div>
                @else
                    <div class="nav-section">
                        <div class="nav-section-title">Catalogo</div>
                        <a href="{{ route('catalogo.index') }}" class="nav-link {{ request()->routeIs('catalogo.*') ? 'active' : '' }}">
                            <i class="fas fa-compass"></i>
                            Explorar
                        </a>
                        <a href="{{ route('carrito.index') }}" class="nav-link {{ request()->routeIs('carrito.*') ? 'active' : '' }}">
                            <i class="fas fa-shopping-cart"></i>
                            Carrito
                            @php
                                $cartCount = \App\Models\Carrito::where('user_id', auth()->id())->sum('cantidad');
                            @endphp
                            @if($cartCount > 0)
                                <span class="nav-badge">{{ $cartCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('compras.historial') }}" class="nav-link {{ request()->routeIs('compras.*') ? 'active' : '' }}">
                            <i class="fas fa-receipt"></i>
                            Mis Compras
                        </a>
                    </div>
                @endif

                <div class="nav-section">
                    <div class="nav-section-title">Cuenta</div>
                    <a href="{{ route('perfil.edit') }}" class="nav-link {{ request()->routeIs('perfil.*') ? 'active' : '' }}">
                        <i class="fas fa-user-circle"></i>
                        Mi Perfil
                    </a>
                </div>
            </nav>

            <div class="sidebar-footer">
                <div class="user-card">
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->nombre, 0, 1)) }}
                    </div>
                    <div class="user-info">
                        <div class="user-name">{{ auth()->user()->nombre }}</div>
                        <div class="user-role">{{ auth()->user()->rol }}</div>
                    </div>
                </div>
            </div>
        </aside>

        <div class="main-content">
            <header class="topbar">
                <h1 class="page-title">@yield('page-title', 'Panel')</h1>
                <div class="topbar-actions">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm">
                            <i class="fas fa-sign-out-alt"></i>
                            Cerrar Sesion
                        </button>
                    </form>
                </div>
            </header>

            <main class="content">
                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="app-footer">
                Biblioteca Digital - Desarrollado por <span class="developer">[TU NOMBRE]</span>
            </footer>
        </div>
    </div>
    @else
        @yield('content')
    @endauth

    @stack('scripts')
</body>
</html>