{{-- resources/views/layouts/dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | Sistema</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #0a0c10; --surface: #12151c; --border: #1e2330;
            --accent: #00e5a0; --accent2: #0066ff;
            --text: #e8eaf0; --muted: #5a6180; --danger: #ff4d6d;
            --sidebar-w: 240px;
        }
        html, body { height: 100%; background: var(--bg); color: var(--text); font-family: 'DM Sans', sans-serif; }
 
        .sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar-w); height: 100vh;
            background: var(--surface); border-right: 1px solid var(--border);
            display: flex; flex-direction: column; z-index: 100;
            transition: transform .3s ease;
        }
        .sidebar-logo {
            padding: 28px 24px 20px;
            font-family: 'Syne', sans-serif; font-weight: 800; font-size: 1.3rem;
            letter-spacing: -.5px; display: flex; align-items: center; gap: 10px;
            border-bottom: 1px solid var(--border);
        }
        .logo-dot {
            width: 10px; height: 10px; border-radius: 50%;
            background: var(--accent); box-shadow: 0 0 10px var(--accent);
            animation: pulse 2s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50%       { opacity: .5; transform: scale(.8); }
        }
        .sidebar-nav { flex: 1; padding: 20px 12px; overflow-y: auto; }
        .nav-label {
            font-size: .65rem; font-weight: 600; letter-spacing: 1.5px;
            color: var(--muted); text-transform: uppercase;
            padding: 0 12px 8px; margin-top: 16px;
        }
        .nav-item {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 14px; border-radius: 8px;
            color: var(--muted); text-decoration: none;
            font-size: .875rem; font-weight: 500;
            transition: background .15s, color .15s; position: relative;
        }
        .nav-item:hover { background: rgba(255,255,255,.04); color: var(--text); }
        .nav-item.active { background: rgba(0,229,160,.07); color: var(--accent); }
        .nav-item.active::before {
            content: ''; position: absolute; left: 0; top: 20%; height: 60%;
            width: 3px; border-radius: 0 3px 3px 0; background: var(--accent);
        }
        .nav-icon { width: 18px; height: 18px; flex-shrink: 0; }
        .sidebar-footer { padding: 16px 24px; border-top: 1px solid var(--border); font-size: .75rem; color: var(--muted); }
 
        .main { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }
        .topbar {
            background: var(--surface); border-bottom: 1px solid var(--border);
            padding: 16px 32px; display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 50;
        }
        .topbar-title { font-family: 'Syne', sans-serif; font-size: 1.1rem; font-weight: 700; letter-spacing: -.3px; }
        .topbar-badge {
            font-size: .7rem; font-weight: 600; letter-spacing: 1px;
            text-transform: uppercase; padding: 4px 10px; border-radius: 20px;
            background: rgba(0,229,160,.1); color: var(--accent); border: 1px solid rgba(0,229,160,.2);
        }
        .content { flex: 1; padding: 32px; }
        .menu-toggle { display: none; background: none; border: none; color: var(--text); cursor: pointer; padding: 6px; }
 
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main { margin-left: 0; }
            .menu-toggle { display: flex; }
            .content { padding: 20px 16px; }
        }
    </style>
    @stack('styles')
</head>
<body>
 
<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <span class="logo-dot"></span>
        {{ config('app.name', 'Sistema') }}
    </div>
 
    <nav class="sidebar-nav">
        <div class="nav-label">Tablas</div>
 
        <a href="{{ route('mostrar.alumnos') }}" class="nav-item {{ request()->routeIs('mostrar.alumnos') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
            </svg>
            Alumnos
        </a>
 
        <a href="{{ route('mostrar.cursos') }}" class="nav-item {{ request()->routeIs('mostrar.cursos') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
            Cursos
        </a>
 
        <a href="{{ route('mostrar.profesores') }}" class="nav-item {{ request()->routeIs('mostrar.profesores') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            Profesores
        </a>
 
        <a href="{{ route('mostrar.horarios') }}" class="nav-item {{ request()->routeIs('mostrar.horarios') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Horarios
        </a>
 
        <a href="{{ route('mostrar.matriculas') }}" class="nav-item {{ request()->routeIs('mostrar.matriculas') ? 'active' : '' }}">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Matrículas
        </a>
    </nav>
 
    <div class="sidebar-footer">Solo lectura &mdash; sin autenticación</div>
</aside>
 
<div class="main">
    <header class="topbar">
        <button class="menu-toggle" id="menuToggle" aria-label="Menú">
            <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
        <span class="topbar-title">@yield('title', 'Dashboard')</span>
        <span class="topbar-badge">Vista Pública</span>
    </header>
    <main class="content">@yield('content')</main>
</div>
 
<script>
    document.getElementById('menuToggle')?.addEventListener('click', () => {
        document.getElementById('sidebar').classList.toggle('open');
    });
</script>
@stack('scripts')
</body>
</html>