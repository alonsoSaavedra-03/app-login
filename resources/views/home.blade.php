@extends('layouts.app')

@section('content')

<div class="container-fluid py-4 px-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Panel de Control</h4>
            <p class="text-muted mb-0">Sistema de Gestión Escolar</p>
        </div>
        <span class="badge bg-success px-3 py-2 fs-6">● En línea</span>
    </div>

    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- TARJETAS DE ESTADÍSTICAS --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                        <i class="bi bi-people-fill text-primary fs-4"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small">Total Alumnos</p>
                        <h3 class="fw-bold mb-0">{{ $stats['total_alumnos'] }}</h3>
                        <small class="text-success">{{ $stats['alumnos_activos'] }} matriculados</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-success bg-opacity-10 p-3">
                        <i class="bi bi-book-fill text-success fs-4"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small">Total Cursos</p>
                        <h3 class="fw-bold mb-0">{{ $stats['total_cursos'] }}</h3>
                        <small class="text-muted">cursos activos</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                        <i class="bi bi-person-workspace text-warning fs-4"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small">Profesores</p>
                        <h3 class="fw-bold mb-0">{{ $stats['total_profesores'] }}</h3>
                        <small class="text-muted">registrados</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-info bg-opacity-10 p-3">
                        <i class="bi bi-clipboard2-check-fill text-info fs-4"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small">Matrículas</p>
                        <h3 class="fw-bold mb-0">{{ $stats['total_matriculas'] }}</h3>
                        <small class="text-muted">total registradas</small>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- FILA PRINCIPAL: tabla + resumen --}}
    <div class="row g-3 mb-4">

        {{-- MATRÍCULAS RECIENTES --}}
        <div class="col-md-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Matrículas Recientes</h6>
                    <a href="{{ route('mostrar.alumnos') }}" class="btn btn-primary">Ver todo</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Alumno</th>
                                    <th>Curso</th>
                                    <th>Profesor</th>
                                    <th>Semestre</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($matriculas_recientes as $matricula)
                                <tr>
                                    <td class="ps-3">
                                        <strong>{{ $matricula->alumno->nombre }} {{ $matricula->alumno->apellidos }}</strong>
                                    </td>
                                    <td>{{ $matricula->curso->nombre_curso }}</td>
                                    <td>{{ $matricula->profesor?->nombre ?? '—' }}</td>
                                    <td>{{ $matricula->semestre }}</td>
                                    <td>
                                        @php
                                            $badge = match($matricula->estado) {
                                                'aprobado'  => 'success',
                                                'reprobado' => 'danger',
                                                default     => 'warning',
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $badge }}">{{ ucfirst($matricula->estado) }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">No hay matrículas registradas</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- RESUMEN DE ESTADOS --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h6 class="fw-bold mb-0">Estado de Matrículas</h6>
                </div>
                <div class="card-body">

                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="small">Cursando</span>
                            <span class="small fw-bold">{{ $stats['cursando'] }}</span>
                        </div>
                        <div class="progress" style="height:8px">
                            <div class="progress-bar bg-warning"
                                style="width: {{ $stats['total_matriculas'] > 0 ? ($stats['cursando'] / $stats['total_matriculas']) * 100 : 0 }}%">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="small">Aprobados</span>
                            <span class="small fw-bold">{{ $stats['aprobados'] }}</span>
                        </div>
                        <div class="progress" style="height:8px">
                            <div class="progress-bar bg-success"
                                style="width: {{ $stats['total_matriculas'] > 0 ? ($stats['aprobados'] / $stats['total_matriculas']) * 100 : 0 }}%">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="small">Reprobados</span>
                            <span class="small fw-bold">{{ $stats['reprobados'] }}</span>
                        </div>
                        <div class="progress" style="height:8px">
                            <div class="progress-bar bg-danger"
                                style="width: {{ $stats['total_matriculas'] > 0 ? ($stats['reprobados'] / $stats['total_matriculas']) * 100 : 0 }}%">
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between text-muted small">
                        <span>Total matrículas</span>
                        <strong>{{ $stats['total_matriculas'] }}</strong>
                    </div>

                </div>
            </div>
        </div>

    </div>

    {{-- ACCESOS RÁPIDOS --}}
    <div class="row g-3">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Accesos Rápidos</h6>
                    <div class="d-flex flex-wrap gap-2">
                       <a href="{{ route('mostrar.alumnos') }}" class="btn btn-primary">
                            <i class="bi bi-people me-1"></i> Alumnos
                        </a>
                        <a href="{{ route('mostrar.cursos') }}" class="btn btn-success">
                            <i class="bi bi-book me-1"></i> Cursos
                        </a>
                        <a href="{{ route('mostrar.profesores') }}" class="btn btn-warning">
                            <i class="bi bi-person-workspace me-1"></i> Profesores
                        </a>
                        <a href="{{ route('mostrar.matriculas') }}" class="btn btn-info text-white">
                            <i class="bi bi-clipboard2-check me-1"></i> Matrículas
                        </a>
                        <a href="{{ route('mostrar.horarios') }}" class="btn btn-secondary">
                            <i class="bi bi-calendar3 me-1"></i> Horarios
                        </a>
                        <a href="{{ route('logout') }}"
                           class="btn btn-outline-danger ms-auto"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right me-1"></i> Cerrar sesión
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection