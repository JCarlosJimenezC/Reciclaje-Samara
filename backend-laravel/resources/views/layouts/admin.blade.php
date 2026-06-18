<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Panel') — Reciclaje Sámara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --verde: #2e7d32; --verde-claro: #4caf50; }
        body { background: #f5f5f5; }
        .sidebar { width: 240px; min-height: 100vh; background: var(--verde); }
        .sidebar a { color: rgba(255,255,255,.85); text-decoration: none; }
        .sidebar a:hover, .sidebar a.active { color: #fff; background: rgba(0,0,0,.15); border-radius: 6px; }
        .sidebar .brand { color: #fff; font-weight: 700; font-size: 1.1rem; }
        .navbar-top { background: #fff; border-bottom: 1px solid #e0e0e0; }
        .stat-card { border: none; border-radius: 12px; }
        .stat-card .icon { font-size: 2rem; opacity: .8; }
        .table th { background: #f1f8e9; }
        .badge-puntos { background: var(--verde); }
    </style>
</head>
<body>
<div class="d-flex">
    {{-- Sidebar --}}
    <nav class="sidebar d-flex flex-column p-3 gap-1">
        <div class="brand mb-4 text-center">
            <i class="bi bi-recycle fs-2"></i><br>
            Reciclaje Sámara
        </div>
        <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 p-2 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('admin.materiales.index') }}" class="d-flex align-items-center gap-2 p-2 {{ request()->routeIs('admin.materiales*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Materiales
        </a>
        <a href="{{ route('admin.estaciones.index') }}" class="d-flex align-items-center gap-2 p-2 {{ request()->routeIs('admin.estaciones*') ? 'active' : '' }}">
            <i class="bi bi-geo-alt"></i> Estaciones
        </a>
        <a href="{{ route('admin.usuarios.index') }}" class="d-flex align-items-center gap-2 p-2 {{ request()->routeIs('admin.usuarios*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Usuarios
        </a>
        <hr class="border-light">
        <small class="text-white-50 text-center">API: <code class="text-white-50">{{ config('app.url') }}/api</code></small>
    </nav>

    {{-- Main content --}}
    <div class="flex-grow-1">
        <header class="navbar-top px-4 py-2 d-flex align-items-center justify-content-between">
            <h6 class="mb-0 fw-semibold text-secondary">@yield('titulo', 'Dashboard')</h6>
            <span class="text-muted small">Guanacaste, Costa Rica</span>
        </header>

        <main class="p-4">
            @if(session('exito'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('exito') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('contenido')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
@stack('scripts')
</body>
</html>
