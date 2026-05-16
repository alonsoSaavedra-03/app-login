@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Matrículas</h4>
            <p class="text-muted mb-0">Gestión de matrículas registradas</p>
        </div>
        <button class="btn btn-info text-white" onclick="abrirModalCrear()">
            <i class="bi bi-clipboard2-plus me-1"></i> Nueva Matrícula
        </button>
    </div>

    {{-- FILTROS --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body py-2">
            <div class="row g-2 align-items-center">
                <div class="col-md-4">
                    <input type="text" id="buscador" class="form-control" placeholder="Buscar por alumno o curso...">
                </div>
                <div class="col-md-3">
                    <select id="filtroEstado" class="form-select">
                        <option value="">Todos los estados</option>
                        <option value="cursando">Cursando</option>
                        <option value="aprobado">Aprobado</option>
                        <option value="reprobado">Reprobado</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    {{-- TABLA --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Alumno</th>
                            <th>Curso</th>
                            <th>Profesor</th>
                            <th>Semestre</th>
                            <th>Fecha</th>
                            <th>Nota</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="cuerpoTabla">
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">
                                <div class="spinner-border spinner-border-sm me-2"></div>
                                Cargando matrículas...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
            <small class="text-muted" id="infoPaginacion"></small>
            <div id="controlesPaginacion" class="d-flex gap-2"></div>
        </div>
    </div>

</div>

{{-- MODAL CREAR / EDITAR --}}
<div class="modal fade" id="modalMatricula" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalTitulo">Nueva Matrícula</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div id="alertaModal" class="alert d-none"></div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Alumno <span class="text-danger">*</span></label>
                        <select id="f_id_alumno" class="form-select">
                            <option value="">Seleccionar alumno...</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Curso <span class="text-danger">*</span></label>
                        <select id="f_id_curso" class="form-select">
                            <option value="">Seleccionar curso...</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Profesor</label>
                        <select id="f_id_profesor" class="form-select">
                            <option value="">Sin asignar</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Horario</label>
                        <select id="f_id_horario" class="form-select">
                            <option value="">Sin asignar</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Semestre <span class="text-danger">*</span></label>
                        <input type="text" id="f_semestre" class="form-control" placeholder="Ej: 2024-I">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Fecha de Matrícula <span class="text-danger">*</span></label>
                        <input type="date" id="f_fecha_matricula" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nota Final</label>
                        <input type="number" id="f_nota_final" class="form-control" min="0" max="20" step="0.01" placeholder="0.00 - 20.00">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Estado</label>
                        <select id="f_estado" class="form-select">
                            <option value="cursando">Cursando</option>
                            <option value="aprobado">Aprobado</option>
                            <option value="reprobado">Reprobado</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button class="btn btn-info text-white" id="btnGuardar" onclick="guardarMatricula()">
                    <i class="bi bi-save me-1"></i> Guardar
                </button>
            </div>

        </div>
    </div>
</div>

{{-- MODAL ELIMINAR --}}
<div class="modal fade" id="modalEliminar" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h6 class="modal-title fw-bold">¿Eliminar matrícula?</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-muted small">
                Esta acción no se puede deshacer.
            </div>
            <div class="modal-footer border-0">
                <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
                <button class="btn btn-danger btn-sm" id="btnConfirmarEliminar">Eliminar</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const API   = '/api/matriculas';
const TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

let paginaActual = 1;
let modoEdicion  = false;
let idEditando   = null;

// ── Cargar selects ────────────────────────────────────────────────────
async function cargarSelects() {
    const [alumnos, cursos, profesores, horarios] = await Promise.all([
        fetch('/api/alumnos?paginate=false').then(r => r.json()),
        fetch('/api/cursos?paginate=false').then(r => r.json()),
        fetch('/api/profesores?paginate=false').then(r => r.json()),
        fetch('/api/horarios?paginate=false').then(r => r.json()),
    ]);

    llenarSelect('f_id_alumno', alumnos.data,    a => `${a.nombre} ${a.apellidos}`, 'id');
    llenarSelect('f_id_curso',  cursos.data,     c => c.nombre_curso,               'id');
    llenarSelect('f_id_profesor', profesores.data, p => `${p.nombre} ${p.apellidos}`, 'id', true);
    llenarSelect('f_id_horario',  horarios.data,   h => `${h.curso} - ${h.dia_semana} ${h.hora_inicio}`, 'id_horario', true);
}

function llenarSelect(id, items, labelFn, valueFn, nullable = false) {
    const sel = document.getElementById(id);
    const placeholder = sel.options[0].text;
    sel.innerHTML = `<option value="">${placeholder}</option>`;
    items.forEach(item => {
        const opt = document.createElement('option');
        opt.value       = item[valueFn];
        opt.textContent = labelFn(item);
        sel.appendChild(opt);
    });
}

// ── Cargar tabla ──────────────────────────────────────────────────────
async function cargarMatriculas(pagina = 1) {
    paginaActual = pagina;
    const busqueda = document.getElementById('buscador').value;
    const estado   = document.getElementById('filtroEstado').value;

    const res  = await fetch(`${API}?page=${pagina}&search=${busqueda}&estado=${estado}`);
    const json = await res.json();

    renderTabla(json.data);
    renderPaginacion(json);
}

function renderTabla(matriculas) {
    const tbody = document.getElementById('cuerpoTabla');

    if (!matriculas.length) {
        tbody.innerHTML = `<tr><td colspan="9" class="text-center text-muted py-4">No se encontraron matrículas</td></tr>`;
        return;
    }

    tbody.innerHTML = matriculas.map(m => {
        const badge = { aprobado: 'success', reprobado: 'danger', cursando: 'warning' }[m.estado] ?? 'secondary';
        return `
        <tr>
            <td class="ps-3 text-muted small">${m.id_matricula}</td>
            <td><strong>${m.alumno ?? '—'}</strong></td>
            <td>${m.curso ?? '—'}</td>
            <td>${m.profesor ?? '—'}</td>
            <td>${m.semestre}</td>
            <td>${m.fecha_matricula}</td>
            <td>${m.nota_final !== null ? m.nota_final : '—'}</td>
            <td><span class="badge bg-${badge}">${m.estado}</span></td>
            <td class="text-center">
                <button class="btn btn-sm btn-outline-primary me-1" onclick="abrirModalEditar(${JSON.stringify(m).replace(/"/g, '&quot;')})">
                    <i class="bi bi-pencil"></i>
                </button>
                <button class="btn btn-sm btn-outline-danger" onclick="confirmarEliminar(${m.id_matricula})">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        </tr>`;
    }).join('');
}

function renderPaginacion(json) {
    document.getElementById('infoPaginacion').textContent =
        `Mostrando ${json.from ?? 0}–${json.to ?? 0} de ${json.total} matrículas`;

    const div = document.getElementById('controlesPaginacion');
    div.innerHTML = '';

    if (json.prev_page_url) {
        const btn = document.createElement('button');
        btn.className = 'btn btn-sm btn-outline-secondary';
        btn.innerHTML = '<i class="bi bi-chevron-left"></i>';
        btn.onclick = () => cargarMatriculas(paginaActual - 1);
        div.appendChild(btn);
    }

    if (json.next_page_url) {
        const btn = document.createElement('button');
        btn.className = 'btn btn-sm btn-outline-secondary';
        btn.innerHTML = '<i class="bi bi-chevron-right"></i>';
        btn.onclick = () => cargarMatriculas(paginaActual + 1);
        div.appendChild(btn);
    }
}

// ── Modales ───────────────────────────────────────────────────────────
function abrirModalCrear() {
    modoEdicion = false;
    idEditando  = null;
    document.getElementById('modalTitulo').textContent = 'Nueva Matrícula';
    limpiarFormulario();
    ocultarAlerta();
    new bootstrap.Modal(document.getElementById('modalMatricula')).show();
}

function abrirModalEditar(m) {
    modoEdicion = true;
    idEditando  = m.id_matricula;
    document.getElementById('modalTitulo').textContent = 'Editar Matrícula';

    document.getElementById('f_id_alumno').value   = m.id_alumno   ?? '';
    document.getElementById('f_id_curso').value    = m.id_curso    ?? '';
    document.getElementById('f_id_profesor').value = m.id_profesor ?? '';
    document.getElementById('f_id_horario').value  = m.id_horario  ?? '';
    document.getElementById('f_semestre').value    = m.semestre;
    document.getElementById('f_fecha_matricula').value = m.fecha_matricula;
    document.getElementById('f_nota_final').value  = m.nota_final ?? '';
    document.getElementById('f_estado').value      = m.estado;

    ocultarAlerta();
    new bootstrap.Modal(document.getElementById('modalMatricula')).show();
}

function limpiarFormulario() {
    ['f_id_alumno','f_id_curso','f_id_profesor','f_id_horario',
     'f_semestre','f_fecha_matricula','f_nota_final'].forEach(id => {
        document.getElementById(id).value = '';
    });
    document.getElementById('f_estado').value = 'cursando';
}

// ── Guardar ───────────────────────────────────────────────────────────
async function guardarMatricula() {
    const body = {
        id_alumno:      document.getElementById('f_id_alumno').value      || null,
        id_curso:       document.getElementById('f_id_curso').value       || null,
        id_profesor:    document.getElementById('f_id_profesor').value    || null,
        id_horario:     document.getElementById('f_id_horario').value     || null,
        semestre:       document.getElementById('f_semestre').value.trim(),
        fecha_matricula:document.getElementById('f_fecha_matricula').value,
        nota_final:     document.getElementById('f_nota_final').value     || null,
        estado:         document.getElementById('f_estado').value,
    };

    if (!body.id_alumno || !body.id_curso || !body.semestre || !body.fecha_matricula) {
        mostrarAlerta('Alumno, curso, semestre y fecha son obligatorios.', 'danger');
        return;
    }

    const url    = modoEdicion ? `${API}/${idEditando}` : API;
    const method = modoEdicion ? 'PUT' : 'POST';

    const btn = document.getElementById('btnGuardar');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Guardando...';

    try {
        const res  = await fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': TOKEN,
                'Accept':       'application/json',
            },
            body: JSON.stringify(body),
        });

        const data = await res.json();

        if (!res.ok) {
            const errores = data.errors
                ? Object.values(data.errors).flat().join(' ')
                : data.message ?? 'Error desconocido';
            mostrarAlerta(errores, 'danger');
            return;
        }

        bootstrap.Modal.getInstance(document.getElementById('modalMatricula')).hide();
        cargarMatriculas(paginaActual);

    } catch (e) {
        mostrarAlerta('Error de conexión.', 'danger');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-save me-1"></i> Guardar';
    }
}

// ── Eliminar ──────────────────────────────────────────────────────────
function confirmarEliminar(id) {
    document.getElementById('btnConfirmarEliminar').onclick = () => eliminarMatricula(id);
    new bootstrap.Modal(document.getElementById('modalEliminar')).show();
}

async function eliminarMatricula(id) {
    await fetch(`${API}/${id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': TOKEN, 'Accept': 'application/json' },
    });

    bootstrap.Modal.getInstance(document.getElementById('modalEliminar')).hide();
    cargarMatriculas(paginaActual);
}

// ── Utilidades ────────────────────────────────────────────────────────
function mostrarAlerta(msg, tipo) {
    const el = document.getElementById('alertaModal');
    el.className = `alert alert-${tipo}`;
    el.textContent = msg;
}

function ocultarAlerta() {
    document.getElementById('alertaModal').className = 'alert d-none';
}

let debounce;
document.getElementById('buscador').addEventListener('input', () => {
    clearTimeout(debounce);
    debounce = setTimeout(() => cargarMatriculas(1), 400);
});
document.getElementById('filtroEstado').addEventListener('change', () => cargarMatriculas(1));

// ── Inicio ────────────────────────────────────────────────────────────
cargarSelects();
cargarMatriculas();
</script>
@endpush