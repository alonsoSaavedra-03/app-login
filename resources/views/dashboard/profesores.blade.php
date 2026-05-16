@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Profesores</h4>
            <p class="text-muted mb-0">Gestión de profesores registrados</p>
        </div>
        <button class="btn btn-warning" onclick="abrirModalCrear()">
            <i class="bi bi-person-workspace me-1"></i> Nuevo Profesor
        </button>
    </div>

    {{-- BUSCADOR --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body py-2">
            <div class="col-md-4">
                <input type="text" id="buscador" class="form-control" placeholder="Buscar por nombre o especialidad...">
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
                            <th>Nombre</th>
                            <th>Apellidos</th>
                            <th>Especialidad</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="cuerpoTabla">
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                <div class="spinner-border spinner-border-sm me-2"></div>
                                Cargando profesores...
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
<div class="modal fade" id="modalProfesor" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalTitulo">Nuevo Profesor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div id="alertaModal" class="alert d-none"></div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nombre <span class="text-danger">*</span></label>
                        <input type="text" id="f_nombre" class="form-control" placeholder="Nombre">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Apellidos <span class="text-danger">*</span></label>
                        <input type="text" id="f_apellidos" class="form-control" placeholder="Apellidos">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Especialidad <span class="text-danger">*</span></label>
                        <input type="text" id="f_especialidad" class="form-control" placeholder="Ej: Matemáticas, Física...">
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button class="btn btn-warning" id="btnGuardar" onclick="guardarProfesor()">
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
                <h6 class="modal-title fw-bold">¿Eliminar profesor?</h6>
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
const API   = '/api/profesores';
const TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

let paginaActual = 1;
let modoEdicion  = false;
let idEditando   = null;

// ── Cargar tabla ─────────────────────────────────────────────────────
async function cargarProfesores(pagina = 1) {
    paginaActual = pagina;
    const busqueda = document.getElementById('buscador').value;

    const res  = await fetch(`${API}?page=${pagina}&search=${busqueda}`);
    const json = await res.json();

    renderTabla(json.data);
    renderPaginacion(json);
}

function renderTabla(profesores) {
    const tbody = document.getElementById('cuerpoTabla');

    if (!profesores.length) {
        tbody.innerHTML = `<tr><td colspan="5" class="text-center text-muted py-4">No se encontraron profesores</td></tr>`;
        return;
    }

    tbody.innerHTML = profesores.map(p => `
        <tr>
            <td class="ps-3 text-muted small">${p.id}</td>
            <td><strong>${p.nombre}</strong></td>
            <td>${p.apellidos}</td>
            <td><span class="badge bg-warning text-dark">${p.especialidad}</span></td>
            <td class="text-center">
                <button class="btn btn-sm btn-outline-primary me-1" onclick="abrirModalEditar(${JSON.stringify(p).replace(/"/g, '&quot;')})">
                    <i class="bi bi-pencil"></i>
                </button>
                <button class="btn btn-sm btn-outline-danger" onclick="confirmarEliminar(${p.id})">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        </tr>
    `).join('');
}

function renderPaginacion(json) {
    document.getElementById('infoPaginacion').textContent =
        `Mostrando ${json.from ?? 0}–${json.to ?? 0} de ${json.total} profesores`;

    const div = document.getElementById('controlesPaginacion');
    div.innerHTML = '';

    if (json.prev_page_url) {
        const btn = document.createElement('button');
        btn.className = 'btn btn-sm btn-outline-secondary';
        btn.innerHTML = '<i class="bi bi-chevron-left"></i>';
        btn.onclick = () => cargarProfesores(paginaActual - 1);
        div.appendChild(btn);
    }

    if (json.next_page_url) {
        const btn = document.createElement('button');
        btn.className = 'btn btn-sm btn-outline-secondary';
        btn.innerHTML = '<i class="bi bi-chevron-right"></i>';
        btn.onclick = () => cargarProfesores(paginaActual + 1);
        div.appendChild(btn);
    }
}

// ── Modales ──────────────────────────────────────────────────────────
function abrirModalCrear() {
    modoEdicion = false;
    idEditando  = null;
    document.getElementById('modalTitulo').textContent = 'Nuevo Profesor';
    limpiarFormulario();
    ocultarAlerta();
    new bootstrap.Modal(document.getElementById('modalProfesor')).show();
}

function abrirModalEditar(profesor) {
    modoEdicion = true;
    idEditando  = profesor.id;
    document.getElementById('modalTitulo').textContent = 'Editar Profesor';

    document.getElementById('f_nombre').value       = profesor.nombre;
    document.getElementById('f_apellidos').value    = profesor.apellidos;
    document.getElementById('f_especialidad').value = profesor.especialidad;

    ocultarAlerta();
    new bootstrap.Modal(document.getElementById('modalProfesor')).show();
}

function limpiarFormulario() {
    ['f_nombre', 'f_apellidos', 'f_especialidad']
        .forEach(id => document.getElementById(id).value = '');
}

// ── Guardar ──────────────────────────────────────────────────────────
async function guardarProfesor() {
    const body = {
        nombre:       document.getElementById('f_nombre').value.trim(),
        apellidos:    document.getElementById('f_apellidos').value.trim(),
        especialidad: document.getElementById('f_especialidad').value.trim(),
    };

    if (!body.nombre || !body.apellidos || !body.especialidad) {
        mostrarAlerta('Completa todos los campos obligatorios.', 'danger');
        return;
    }

    const url    = modoEdicion ? `${API}/${idEditando}` : API;
    const method = modoEdicion ? 'PUT' : 'POST';

    const btn = document.getElementById('btnGuardar');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Guardando...';

    try {
        const res = await fetch(url, {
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

        bootstrap.Modal.getInstance(document.getElementById('modalProfesor')).hide();
        cargarProfesores(paginaActual);

    } catch (e) {
        mostrarAlerta('Error de conexión.', 'danger');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-save me-1"></i> Guardar';
    }
}

// ── Eliminar ─────────────────────────────────────────────────────────
function confirmarEliminar(id) {
    document.getElementById('btnConfirmarEliminar').onclick = () => eliminarProfesor(id);
    new bootstrap.Modal(document.getElementById('modalEliminar')).show();
}

async function eliminarProfesor(id) {
    await fetch(`${API}/${id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': TOKEN, 'Accept': 'application/json' },
    });

    bootstrap.Modal.getInstance(document.getElementById('modalEliminar')).hide();
    cargarProfesores(paginaActual);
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
    debounce = setTimeout(() => cargarProfesores(1), 400);
});

cargarProfesores();
</script>
@endpush