<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel') — Sistema Policial Institucional</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Source+Sans+3:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --azul-institucional: #003580;
            --azul-medio:         #1a56a0;
            --azul-claro:         #e8f0fb;
            --dorado:             #c9a84c;
            --sidebar-ancho:      260px;
            --header-alto:        62px;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Source Sans 3', sans-serif;
            background: #f0f4f9;
            color: #1a2535;
        }

        /* ── SIDEBAR ── */
        #sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-ancho);
            height: 100vh;
            background: linear-gradient(180deg, #002060 0%, #003580 60%, #0a4fa8 100%);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            box-shadow: 4px 0 20px rgba(0,0,0,.25);
            transition: transform .3s ease;
        }

        .sidebar-brand {
            padding: 0 20px;
            height: var(--header-alto);
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,.12);
            text-decoration: none;
        }

        .sidebar-brand .escudo {
            width: 36px; height: 36px;
            background: var(--dorado);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: #002060;
            font-weight: 700;
            flex-shrink: 0;
            box-shadow: 0 0 0 3px rgba(201,168,76,.3);
        }

        .sidebar-brand .brand-text {
            font-family: 'Oswald', sans-serif;
            font-size: 13px;
            line-height: 1.2;
            color: #fff;
            font-weight: 600;
            letter-spacing: .5px;
        }

        .sidebar-brand .brand-text small {
            display: block;
            font-family: 'Source Sans 3', sans-serif;
            font-size: 10px;
            font-weight: 300;
            color: rgba(255,255,255,.55);
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .sidebar-nav { flex: 1; padding: 16px 0; overflow-y: auto; }

        .nav-section-title {
            font-size: 9.5px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(255,255,255,.35);
            padding: 14px 22px 6px;
            font-weight: 600;
        }

        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 22px;
            color: rgba(255,255,255,.72);
            font-size: 14px;
            font-weight: 400;
            border-radius: 0;
            transition: all .18s;
            border-left: 3px solid transparent;
            text-decoration: none;
        }

        .sidebar-nav .nav-link i { font-size: 17px; width: 20px; text-align: center; }

        .sidebar-nav .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,.08);
            border-left-color: rgba(201,168,76,.5);
        }

        .sidebar-nav .nav-link.active {
            color: #fff;
            background: rgba(255,255,255,.13);
            border-left-color: var(--dorado);
            font-weight: 600;
        }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,.1);
        }

        .user-badge {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px;
            background: rgba(255,255,255,.08);
            border-radius: 8px;
        }

        .user-badge .avatar {
            width: 34px; height: 34px;
            background: var(--dorado);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 700; color: #002060;
            flex-shrink: 0;
        }

        .user-badge .info { flex: 1; min-width: 0; }
        .user-badge .info .nombre {
            font-size: 13px; font-weight: 600; color: #fff;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .user-badge .info .rol {
            font-size: 10.5px; color: rgba(255,255,255,.5);
            text-transform: capitalize;
        }

        /* ── MAIN ── */
        #main {
            margin-left: var(--sidebar-ancho);
            min-height: 100vh;
            display: flex; flex-direction: column;
        }

        /* ── TOPBAR ── */
        #topbar {
            height: var(--header-alto);
            background: #fff;
            border-bottom: 2px solid var(--azul-claro);
            display: flex; align-items: center;
            padding: 0 28px;
            gap: 12px;
            position: sticky; top: 0; z-index: 900;
            box-shadow: 0 2px 8px rgba(0,53,128,.07);
        }

        #topbar .page-title {
            font-family: 'Oswald', sans-serif;
            font-size: 20px;
            font-weight: 600;
            color: var(--azul-institucional);
            letter-spacing: .3px;
            flex: 1;
        }

        .topbar-badge {
            background: var(--azul-claro);
            color: var(--azul-medio);
            font-size: 12px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 20px;
            border: 1px solid #c5d8f5;
        }

        /* ── CONTENT ── */
        #content {
            flex: 1;
            padding: 28px;
        }

        /* ── CARDS ── */
        .stat-card {
            background: #fff;
            border-radius: 10px;
            padding: 22px 24px;
            border: 1px solid #dce8f7;
            box-shadow: 0 2px 8px rgba(0,53,128,.05);
            display: flex; align-items: center; gap: 18px;
            transition: transform .2s, box-shadow .2s;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,53,128,.1);
        }
        .stat-icon {
            width: 52px; height: 52px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }
        .stat-card .stat-num {
            font-family: 'Oswald', sans-serif;
            font-size: 30px; font-weight: 700;
            line-height: 1; color: var(--azul-institucional);
        }
        .stat-card .stat-label {
            font-size: 12px; color: #6b7c99;
            text-transform: uppercase; letter-spacing: 1px; font-weight: 600;
        }

        /* ── TABLE CARD ── */
        .table-card {
            background: #fff;
            border-radius: 10px;
            border: 1px solid #dce8f7;
            box-shadow: 0 2px 8px rgba(0,53,128,.05);
            overflow: hidden;
        }
        .table-card .card-header-inst {
            padding: 16px 22px;
            border-bottom: 2px solid var(--azul-claro);
            display: flex; align-items: center; justify-content: space-between;
        }
        .table-card .card-header-inst h6 {
            font-family: 'Oswald', sans-serif;
            font-size: 15px; font-weight: 600;
            color: var(--azul-institucional); margin: 0;
            letter-spacing: .4px;
        }

        .table thead th {
            background: var(--azul-claro);
            color: var(--azul-institucional);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: none;
            padding: 11px 16px;
        }
        .table tbody td {
            padding: 12px 16px;
            font-size: 14px;
            vertical-align: middle;
            border-color: #edf2fb;
        }
        .table tbody tr:hover { background: #f6f9ff; }

        /* ── BADGES STATUS ── */
        .badge-pending  { background: #fff3cd; color: #856404; }
        .badge-approved { background: #d1e7dd; color: #0a5230; }
        .badge-rejected { background: #f8d7da; color: #842029; }
        .badge-closed   { background: #e2e3e5; color: #41464b; }

        /* ── ALERTS ── */
        .alert { border-radius: 8px; font-size: 14px; }

        /* ── BUTTONS ── */
        .btn-inst {
            background: var(--azul-institucional);
            color: #fff; border: none;
            font-weight: 600; font-size: 13.5px;
            border-radius: 7px; padding: 8px 18px;
            transition: background .2s;
        }
        .btn-inst:hover { background: var(--azul-medio); color: #fff; }

        .btn-gold {
            background: var(--dorado); color: #002060;
            border: none; font-weight: 700; font-size: 13.5px;
            border-radius: 7px; padding: 8px 18px;
        }
        .btn-gold:hover { background: #b8903a; color: #fff; }

        /* ── FORMS ── */
        .form-label { font-weight: 600; font-size: 13px; color: #3a4a6b; }
        .form-control, .form-select {
            font-size: 14px; border-radius: 7px;
            border-color: #c5d8f5;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--azul-medio);
            box-shadow: 0 0 0 3px rgba(26,86,160,.15);
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.open { transform: translateX(0); }
            #main { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- SIDEBAR --}}
<nav id="sidebar">
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        <div class="escudo">⚖</div>
        <div class="brand-text">
            Sistema Policial
            <small>Institucional</small>
        </div>
    </a>

    <div class="sidebar-nav">
        <div class="nav-section-title">Principal</div>

        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="nav-section-title">Gestión</div>

        <a href="{{ route('users.index') }}"
           class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i> Usuarios
        </a>

        <a href="{{ route('officers.index') }}"
           class="nav-link {{ request()->routeIs('officers.*') ? 'active' : '' }}">
            <i class="bi bi-shield-fill-check"></i> Oficiales
        </a>

        <a href="{{ route('reports.index') }}"
           class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text-fill"></i> Reportes
        </a>

        <div class="nav-section-title">Sistema</div>

        <a href="{{ route('profile') }}"
        class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i> Mi Perfil
        </a>

        <a href="{{ route('logout.post') }}" class="nav-link"
        onclick="event.preventDefault(); document.getElementById('logout-form').submit()">
            <i class="bi bi-box-arrow-left"></i> Cerrar Sesión
        </a>
        <form id="logout-form" action="{{ route('logout.post') }}" method="POST" class="d-none">
            @csrf
        </form>
    </div>

    <div class="sidebar-footer">
        <div class="user-badge">
            <div class="avatar">{{ strtoupper(substr(session('user.full_name', 'U'), 0, 1)) }}</div>
            <div class="info">
                <div class="nombre">{{ session('user.full_name', 'Usuario') }}</div>
                <div class="rol">{{ session('user.role_label', '') }}</div>
            </div>
        </div>
    </div>
</nav>

{{-- MAIN --}}
<div id="main">
    {{-- TOPBAR --}}
    <header id="topbar">
        <button class="btn btn-sm btn-light d-md-none me-2" id="sidebarToggle">
            <i class="bi bi-list fs-5"></i>
        </button>
        <span class="page-title">@yield('page-title', 'Panel')</span>
        <span class="topbar-badge">
            <i class="bi bi-shield-lock-fill me-1"></i>
            {{ strtoupper(session('user.role', 'usuario')) }}
        </span>
    </header>

    {{-- CONTENT --}}
    <main id="content">
        {{-- Alertas globales --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Toggle sidebar en móvil
    document.getElementById('sidebarToggle')?.addEventListener('click', () => {
        document.getElementById('sidebar').classList.toggle('open');
    });
</script>
@stack('scripts')
</body>
</html>
