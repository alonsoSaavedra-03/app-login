@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Cursos</h4>
            <p class="text-muted mb-0">Gestión de cursos registrados</p>
        </div>
        <button class="btn btn-success" onclick="abrirModalCrear()">
            <i class="bi bi-book me-1"></i> Nuevo Curso
        </button>
    </div>

    {{-- BUSCADOR --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body py-2">
            <div class="col-md-4">
                <input type="text" id="buscador" class="form-control" placeholder="Buscar por nombre o código...">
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
                            <th>Nombre del Curso</th>
                            <th>Código</th>
                            <th>Créditos</th>
                            <th>Descripción</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="cuerpoTabla">
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <div class="spinner-border spinner-border-sm me-2"></div>
                                Cargando cursos...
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
<div class="modal fade" id="modalCurso" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalTitulo">Nuevo Curso</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div id="alertaModal" class="alert d-none"></div>

                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Nombre del Curso <span class="text-danger">*</span></label>
                        <input type="text" id="f_nombre_curso" class="form-control" placeholder="Ej: Matemáticas I">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Código <span class="text-danger">*</span></label>
                        <input type="text" id="f_codigo_curso" class="form-control" placeholder="MAT-101">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Créditos <span class="text-danger">*</span></label>
                        <input type="number" id="f_creditos" class="form-control" min="1" placeholder="4">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Descripción</label>
                        <textarea id="f_descripcion" class="form-control" rows="3" placeholder="Descripción del curso..."></textarea>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button class="btn btn-success" id="btnGuardar" onclick="guardarCurso()">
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
                <h6 class="modal-title fw-bold">¿Eliminar curso?</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-muted small">
                Esta acción eliminará el curso y sus horarios asociados.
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
const API   = '/api/cursos';
const TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

let paginaActual = 1;
let modoEdicion  = false;
let idEditando   = null;

// ── Cargar tabla ─────────────────────────────────────────────────────
async function cargarCursos(pagina = 1) {
    paginaActual = pagina;
    const busqueda = document.getElementById('buscador').value;

    const res  = await fetch(`${API}?page=${pagina}&search=${busqueda}`);
    const json = await res.json();

    renderTabla(json.data);
    renderPaginacion(json);
}

function renderTabla(cursos) {
    const tbody = document.getElementById('cuerpoTabla');

    if (!cursos.length) {
        tbody.innerHTML = `<tr><td colspan="6" class="text-center text-muted py-4">No se encontraron cursos</td></tr>`;
        return;
    }

    tbody.innerHTML = cursos.map(c => `
        <tr>
            <td class="ps-3 text-muted small">${c.id}</td>
            <td><strong>${c.nombre_curso}</strong></td>
            <td><span class="badge bg-light text-dark border">${c.codigo_curso}</span></td>
            <td>${c.creditos} créditos</td>
            <td class="text-muted small">${c.descripcion ?? '—'}</td>
            <td class="text-center">
                <button class="btn btn-sm btn-outline-primary me-1" onclick="abrirModalEditar(${JSON.stringify(c).replace(/"/g, '&quot;')})">
                    <i class="bi bi-pencil"></i>
                </button>
                <button class="btn btn-sm btn-outline-danger" onclick="confirmarEliminar(${c.id})">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        </tr>
    `).join('');
}

function renderPaginacion(json) {
    document.getElementById('infoPaginacion').textContent =
        `Mostrando ${json.from ?? 0}–${json.to ?? 0} de ${json.total} cursos`;

    const div = document.getElementById('controlesPaginacion');
    div.innerHTML = '';

    if (json.prev_page_url) {
        const btn = document.createElement('button');
        btn.className = 'btn btn-sm btn-outline-secondary';
        btn.innerHTML = '<i class="bi bi-chevron-left"></i>';
        btn.onclick = () => cargarCursos(paginaActual - 1);
        div.appendChild(btn);
    }

    if (json.next_page_url) {
        const btn = document.createElement('button');
        btn.className = 'btn btn-sm btn-outline-secondary';
        btn.innerHTML = '<i class="bi bi-chevron-right"></i>';
        btn.onclick = () => cargarCursos(paginaActual + 1);
        div.appendChild(btn);
    }
}

// ── Modales ──────────────────────────────────────────────────────────
function abrirModalCrear() {
    modoEdicion = false;
    idEditando  = null;
    document.getElementById('modalTitulo').textContent = 'Nuevo Curso';
    limpiarFormulario();
    ocultarAlerta();
    new bootstrap.Modal(document.getElementById('modalCurso')).show();
}

function abrirModalEditar(curso) {
    modoEdicion = true;
    idEditando  = curso.id;
    document.getElementById('modalTitulo').textContent = 'Editar Curso';

    document.getElementById('f_nombre_curso').value = curso.nombre_curso;
    document.getElementById('f_codigo_curso').value = curso.codigo_curso;
    document.getElementById('f_creditos').value     = curso.creditos;
    document.getElementById('f_descripcion').value  = curso.descripcion ?? '';

    ocultarAlerta();
    new bootstrap.Modal(document.getElementById('modalCurso')).show();
}

function limpiarFormulario() {
    ['f_nombre_curso','f_codigo_curso','f_creditos','f_descripcion']
        .forEach(id => document.getElementById(id).value = '');
}

// ── Guardar ──────────────────────────────────────────────────────────
async function guardarCurso() {
    const body = {
        nombre_curso: document.getElementById('f_nombre_curso').value.trim(),
        codigo_curso: document.getElementById('f_codigo_curso').value.trim(),
        creditos:     parseInt(document.getElementById('f_creditos').value),
        descripcion:  document.getElementById('f_descripcion').value.trim(),
    };

    if (!body.nombre_curso || !body.codigo_curso || !body.creditos) {
        mostrarAlerta('Completa los campos obligatorios.', 'danger');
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

        bootstrap.Modal.getInstance(document.getElementById('modalCurso')).hide();
        cargarCursos(paginaActual);

    } catch (e) {
        mostrarAlerta('Error de conexión.', 'danger');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-save me-1"></i> Guardar';
    }
}

// ── Eliminar ─────────────────────────────────────────────────────────
function confirmarEliminar(id) {
    document.getElementById('btnConfirmarEliminar').onclick = () => eliminarCurso(id);
    new bootstrap.Modal(document.getElementById('modalEliminar')).show();
}

async function eliminarCurso(id) {
    await fetch(`${API}/${id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': TOKEN, 'Accept': 'application/json' },
    });

    bootstrap.Modal.getInstance(document.getElementById('modalEliminar')).hide();
    cargarCursos(paginaActual);
}

// ── Utilidades ───────────────────────────────────────────────────────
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
    debounce = setTimeout(() => cargarCursos(1), 400);
});

// ── Inicio ───────────────────────────────────────────────────────────
cargarCursos();
</script>
@endpush