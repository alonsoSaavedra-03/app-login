{{-- resources/views/mostrar.blade.php --}}
@extends('layouts.dashboard')
 
@section('title', 'Alumnos')
 
@section('nav-items')
    <a href="{{ route('mostrar') }}" class="nav-item {{ request()->routeIs('mostrar') ? 'active' : '' }}">
        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                  d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
        </svg>
        Alumnos
    </a>
@endsection
 
@push('styles')
<style>
    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 32px;
    }
    .kpi-card {
        background: var(--surface); border: 1px solid var(--border);
        border-radius: 12px; padding: 20px 22px;
        position: relative; overflow: hidden;
        transition: transform .2s, border-color .2s;
        animation: fadeUp .5s ease both;
    }
    .kpi-card:hover { transform: translateY(-2px); border-color: var(--accent); }
    .kpi-card::after {
        content: ''; position: absolute; top: 0; right: 0;
        width: 60px; height: 60px;
        background: radial-gradient(circle, rgba(0,229,160,.15), transparent 70%);
        border-radius: 50%; transform: translate(20px, -20px);
    }
    .kpi-label { font-size: .7rem; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; color: var(--muted); margin-bottom: 8px; }
    .kpi-value { font-family: 'Syne', sans-serif; font-size: 2rem; font-weight: 800; color: var(--accent); line-height: 1; }
    .kpi-sub   { font-size: .75rem; color: var(--muted); margin-top: 6px; }
    .kpi-card:nth-child(1) { animation-delay: .05s; }
    .kpi-card:nth-child(2) { animation-delay: .10s; }
    .kpi-card:nth-child(3) { animation-delay: .15s; }
 
    .section-header {
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 16px;
    }
    .section-title {
        font-family: 'Syne', sans-serif; font-size: 1rem; font-weight: 700;
        display: flex; align-items: center; gap: 10px;
    }
    .section-title::before {
        content: ''; width: 4px; height: 18px; border-radius: 2px;
        background: var(--accent); display: inline-block;
    }
 
    .search-wrap { position: relative; }
    .search-wrap input {
        background: var(--surface); border: 1px solid var(--border);
        border-radius: 8px; padding: 8px 14px 8px 36px;
        color: var(--text); font-family: 'DM Sans', sans-serif;
        font-size: .82rem; outline: none; width: 220px;
        transition: border-color .2s, width .3s;
    }
    .search-wrap input:focus { border-color: var(--accent); width: 280px; }
    .search-wrap svg { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: var(--muted); pointer-events: none; }
 
    .table-wrap {
        background: var(--surface); border: 1px solid var(--border);
        border-radius: 12px; overflow: hidden;
        animation: fadeUp .6s ease both;
    }
    .data-table { width: 100%; border-collapse: collapse; }
    .data-table thead { background: rgba(255,255,255,.03); }
    .data-table th {
        text-align: left; padding: 12px 16px;
        font-size: .68rem; font-weight: 700; letter-spacing: 1.2px;
        text-transform: uppercase; color: var(--muted);
        border-bottom: 1px solid var(--border); white-space: nowrap;
    }
    .data-table td {
        padding: 12px 16px; font-size: .84rem;
        border-bottom: 1px solid rgba(255,255,255,.04);
        color: var(--text); vertical-align: middle;
    }
    .data-table tbody tr:last-child td { border-bottom: none; }
    .data-table tbody tr { transition: background .12s; }
    .data-table tbody tr:hover { background: rgba(255,255,255,.025); }
 
    .badge {
        display: inline-flex; align-items: center;
        font-size: .67rem; font-weight: 700; letter-spacing: .7px;
        text-transform: uppercase; padding: 3px 10px;
        border-radius: 20px; white-space: nowrap;
    }
    .badge-green { background: rgba(0,229,160,.12); color: #00e5a0; border: 1px solid rgba(0,229,160,.25); }
    .badge-red   { background: rgba(255,77,109,.12); color: #ff4d6d; border: 1px solid rgba(255,77,109,.25); }
 
    .avatar {
        width: 32px; height: 32px; border-radius: 50%;
        background: linear-gradient(135deg, #0066ff, #00e5a0);
        display: inline-flex; align-items: center; justify-content: center;
        font-size: .72rem; font-weight: 800; color: #000;
        flex-shrink: 0; margin-right: 10px;
    }
    .name-cell { display: flex; align-items: center; }
 
    .empty-state { text-align: center; padding: 60px 24px; color: var(--muted); }
    .empty-state svg { margin: 0 auto 16px; display: block; color: var(--border); }
 
    .pagination {
        display: flex; justify-content: flex-end;
        padding: 16px 20px; border-top: 1px solid var(--border);
    }
    .page-link {
        display: inline-flex; align-items: center; justify-content: center;
        width: 32px; height: 32px; border-radius: 6px;
        font-size: .8rem; font-weight: 500; margin: 0 2px;
        color: var(--muted); text-decoration: none;
        transition: background .15s, color .15s;
    }
    .page-link:hover    { background: rgba(255,255,255,.07); color: var(--text); }
    .page-link.active   { background: var(--accent); color: #000; font-weight: 700; }
    .page-link.disabled { opacity: .3; pointer-events: none; }
 
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(14px); }
        to   { opacity: 1; transform: translateY(0); }
    }
</style>
@endpush
 
@section('content')
 
{{-- ── KPIs ── --}}
<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-label">Total alumnos</div>
        <div class="kpi-value">{{ $totalAlumnos }}</div>
        <div class="kpi-sub">Registrados en el sistema</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Matriculados</div>
        <div class="kpi-value" style="color:#00e5a0;">{{ $matriculados }}</div>
        <div class="kpi-sub">Con matrícula activa</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Inactivos</div>
        <div class="kpi-value" style="color:#ff4d6d;">{{ $inactivos }}</div>
        <div class="kpi-sub">Sin matrícula vigente</div>
    </div>
</div>
 
{{-- ── Tabla ── --}}
<div class="section-header">
    <h2 class="section-title">Listado de Alumnos</h2>
    <div style="display:flex;align-items:center;gap:12px;">
        <div class="search-wrap">
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
            </svg>
            <input type="text" id="searchInput" placeholder="Buscar alumno…">
        </div>
    </div>
</div>
 
<div class="table-wrap">
    @if($datos->count())
        <table class="data-table" id="dataTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Alumno</th>
                    <th>DNI</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Nacimiento</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($datos as $alumno)
                <tr>
                    <td style="color:var(--muted);font-size:.78rem;">{{ $alumno->id }}</td>
 
                    <td>
                        <div class="name-cell">
                            <span class="avatar">
                                {{ strtoupper(substr($alumno->nombre, 0, 1)) }}{{ strtoupper(substr($alumno->apellidos, 0, 1)) }}
                            </span>
                            <div>
                                <div style="font-weight:600;">{{ $alumno->nombre }} {{ $alumno->apellidos }}</div>
                                @if($alumno->direccion)
                                    <div style="font-size:.75rem;color:var(--muted);">{{ $alumno->direccion }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
 
                    <td style="font-family:monospace;letter-spacing:.5px;">{{ $alumno->dni }}</td>
                    <td style="color:var(--muted);">{{ $alumno->email }}</td>
                    <td style="color:var(--muted);">{{ $alumno->telefono ?? '–' }}</td>
                    <td style="color:var(--muted);font-size:.8rem;">
                        {{ \Carbon\Carbon::parse($alumno->fecha_nacimiento)->format('d/m/Y') }}
                    </td>
                    <td>
                        @if($alumno->estado_matricula === 'matriculado')
                            <span class="badge badge-green">Matriculado</span>
                        @else
                            <span class="badge badge-red">Inactivo</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
 
        <div class="pagination">
            @if($datos->onFirstPage())
                <span class="page-link disabled">‹</span>
            @else
                <a class="page-link" href="{{ $datos->previousPageUrl() }}">‹</a>
            @endif
 
            @for($p = max(1, $datos->currentPage()-2); $p <= min($datos->lastPage(), $datos->currentPage()+2); $p++)
                <a class="page-link {{ $p == $datos->currentPage() ? 'active' : '' }}"
                   href="{{ $datos->url($p) }}">{{ $p }}</a>
            @endfor
 
            @if($datos->hasMorePages())
                <a class="page-link" href="{{ $datos->nextPageUrl() }}">›</a>
            @else
                <span class="page-link disabled">›</span>
            @endif
        </div>
 
    @else
        <div class="empty-state">
            <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2"
                      d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
            </svg>
            <p>No hay alumnos registrados todavía.</p>
        </div>
    @endif
</div>
 
@endsection
 
@push('scripts')
<script>
    document.getElementById('searchInput')?.addEventListener('input', function () {
        const q = this.value.toLowerCase();
        document.querySelectorAll('#dataTable tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });
</script>
@endpush
 