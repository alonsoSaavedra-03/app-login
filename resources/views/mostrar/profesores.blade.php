{{-- resources/views/mostrar/profesores.blade.php --}}
@extends('layouts.dashboard')
@section('title', 'Profesores')

@push('styles')
<style>
    .kpi-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px; margin-bottom: 32px; }
    .kpi-card { background: var(--surface); border: 1px solid var(--border); border-radius: 12px; padding: 20px 22px; animation: fadeUp .5s ease both; transition: transform .2s, border-color .2s; }
    .kpi-card:hover { transform: translateY(-2px); border-color: var(--accent); }
    .kpi-label { font-size: .7rem; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; color: var(--muted); margin-bottom: 8px; }
    .kpi-value { font-family: 'Syne', sans-serif; font-size: 2rem; font-weight: 800; color: var(--accent); line-height: 1; }
    .kpi-sub   { font-size: .75rem; color: var(--muted); margin-top: 6px; }
    .section-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
    .section-title { font-family: 'Syne', sans-serif; font-size: 1rem; font-weight: 700; display: flex; align-items: center; gap: 10px; }
    .section-title::before { content: ''; width: 4px; height: 18px; border-radius: 2px; background: var(--accent); display: inline-block; }
    .search-wrap { position: relative; }
    .search-wrap input { background: var(--surface); border: 1px solid var(--border); border-radius: 8px; padding: 8px 14px 8px 36px; color: var(--text); font-size: .82rem; outline: none; width: 220px; transition: border-color .2s, width .3s; }
    .search-wrap input:focus { border-color: var(--accent); width: 280px; }
    .search-wrap svg { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: var(--muted); pointer-events: none; }
    .table-wrap { background: var(--surface); border: 1px solid var(--border); border-radius: 12px; overflow: hidden; animation: fadeUp .6s ease both; }
    .data-table { width: 100%; border-collapse: collapse; }
    .data-table thead { background: rgba(255,255,255,.03); }
    .data-table th { text-align: left; padding: 12px 16px; font-size: .68rem; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; color: var(--muted); border-bottom: 1px solid var(--border); }
    .data-table td { padding: 12px 16px; font-size: .84rem; border-bottom: 1px solid rgba(255,255,255,.04); color: var(--text); vertical-align: middle; }
    .data-table tbody tr:last-child td { border-bottom: none; }
    .data-table tbody tr:hover { background: rgba(255,255,255,.025); }
    .avatar { width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, #7c3aed, #0066ff); display: inline-flex; align-items: center; justify-content: center; font-size: .72rem; font-weight: 800; color: #fff; flex-shrink: 0; margin-right: 10px; }
    .name-cell { display: flex; align-items: center; }
    .especialidad-tag { background: rgba(124,58,237,.12); color: #a78bfa; border: 1px solid rgba(124,58,237,.25); display: inline-flex; font-size: .67rem; font-weight: 700; letter-spacing: .7px; text-transform: uppercase; padding: 3px 10px; border-radius: 20px; }
    .empty-state { text-align: center; padding: 60px 24px; color: var(--muted); }
    .empty-state svg { margin: 0 auto 16px; display: block; color: var(--border); }
    .pagination { display: flex; justify-content: flex-end; padding: 16px 20px; border-top: 1px solid var(--border); }
    .page-link { display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 6px; font-size: .8rem; margin: 0 2px; color: var(--muted); text-decoration: none; transition: background .15s, color .15s; }
    .page-link:hover { background: rgba(255,255,255,.07); color: var(--text); }
    .page-link.active { background: var(--accent); color: #000; font-weight: 700; }
    .page-link.disabled { opacity: .3; pointer-events: none; }
    @keyframes fadeUp { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endpush

@section('content')
<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-label">Total profesores</div>
        <div class="kpi-value">{{ $totalProfesores }}</div>
        <div class="kpi-sub">En el sistema</div>
    </div>
</div>

<div class="section-header">
    <h2 class="section-title">Listado de Profesores</h2>
    <div class="search-wrap">
        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/></svg>
        <input type="text" id="searchInput" placeholder="Buscar profesor…">
    </div>
</div>

<div class="table-wrap">
    @if($datos->count())
    <table class="data-table" id="dataTable">
        <thead><tr><th>#</th><th>Profesor</th><th>Especialidad</th></tr></thead>
        <tbody>
        @foreach($datos as $prof)
        <tr>
            <td style="color:var(--muted);font-size:.78rem;">{{ $prof->id }}</td>
            <td>
                <div class="name-cell">
                    <span class="avatar">{{ strtoupper(substr($prof->nombre,0,1)) }}{{ strtoupper(substr($prof->apellidos,0,1)) }}</span>
                    <span style="font-weight:600;">{{ $prof->nombre }} {{ $prof->apellidos }}</span>
                </div>
            </td>
            <td><span class="especialidad-tag">{{ $prof->especialidad }}</span></td>
        </tr>
        @endforeach
        </tbody>
    </table>
    <div class="pagination">
        @if($datos->onFirstPage())<span class="page-link disabled">‹</span>@else<a class="page-link" href="{{ $datos->previousPageUrl() }}">‹</a>@endif
        @for($p=max(1,$datos->currentPage()-2);$p<=min($datos->lastPage(),$datos->currentPage()+2);$p++)
            <a class="page-link {{ $p==$datos->currentPage()?'active':'' }}" href="{{ $datos->url($p) }}">{{ $p }}</a>
        @endfor
        @if($datos->hasMorePages())<a class="page-link" href="{{ $datos->nextPageUrl() }}">›</a>@else<span class="page-link disabled">›</span>@endif
    </div>
    @else
    <div class="empty-state">
        <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
        <p>No hay profesores registrados.</p>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.getElementById('searchInput')?.addEventListener('input', function(){
    const q = this.value.toLowerCase();
    document.querySelectorAll('#dataTable tbody tr').forEach(r => r.style.display = r.textContent.toLowerCase().includes(q)?'':'none');
});
</script>
@endpush