@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Alumnos</h4>
            <p class="text-muted mb-0">Gestión de alumnos registrados</p>
        </div>
        <button class="btn btn-primary" onclick="abrirModalCrear()">
            <i class="bi bi-person-plus me-1"></i> Nuevo Alumno
        </button>
    </div>

    {{-- BUSCADOR --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body py-2">
            <div class="row g-2 align-items-center">
                <div class="col-md-4">
                    <input type="text" id="buscador" class="form-control" placeholder="Buscar por nombre, DNI o email...">
                </div>
                <div class="col-md-3">
                    <select id="filtroEstado" class="form-select">
                        <option value="">Todos los estados</option>
                        <option value="matriculado">Matriculado</option>
                        <option value="inactivo">Inactivo</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    {{-- TABLA --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tablaAlumnos">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Nombre</th>
                            <th>DNI</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Fecha Nac.</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="cuerpoTabla">
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                <div class="spinner-border spinner-border-sm me-2"></div>
                                Cargando alumnos...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- PAGINACIÓN --}}
        <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
            <small class="text-muted" id="infoPaginacion"></small>
            <div id="controlesPaginacion" class="d-flex gap-2"></div>
        </div>
    </div>

</div>

{{-- ===================== MODAL CREAR / EDITAR ===================== --}}
<div class="modal fade" id="modalAlumno" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalTitulo">Nuevo Alumno</h5>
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
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">DNI <span class="text-danger">*</span></label>
                        <input type="text" id="f_dni" class="form-control" placeholder="12345678">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Fecha de Nacimiento <span class="text-danger">*</span></label>
                        <input type="date" id="f_fecha_nacimiento" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" id="f_email" class="form-control" placeholder="correo@ejemplo.com">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Teléfono</label>
                        <input type="text" id="f_telefono" class="form-control" placeholder="999 999 999">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Dirección</label>
                        <input type="text" id="f_direccion" class="form-control" placeholder="Av. Ejemplo 123">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Estado</label>
                        <select id="f_estado_matricula" class="form-select">
                            <option value="inactivo">Inactivo</option>
                            <option value="matriculado">Matriculado</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button class="btn btn-primary" id="btnGuardar" onclick="guardarAlumno()">
                    <i class="bi bi-save me-1"></i> Guardar
                </button>
            </div>

        </div>
    </div>
</div>

{{-- ===================== MODAL ELIMINAR ===================== --}}
<div class="modal fade" id="modalEliminar" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h6 class="modal-title fw-bold">¿Eliminar alumno?</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-muted small">
                Esta acción no se puede deshacer. Se eliminarán también sus matrículas.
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
const API = '/api/alumnos';
const TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

let paginaActual = 1;
let modoEdicion  = false;
let idEditando   = null;

// ── Cargar tabla ────────────────────────────────────────────────────
async function cargarAlumnos(pagina = 1) {
    paginaActual = pagina;
    const busqueda = document.getElementById('buscador').value;
    const estado   = document.getElementById('filtroEstado').value;

    const res  = await fetch(`${API}?page=${pagina}&search=${busqueda}&estado=${estado}`);
    const json = await res.json();

    renderTabla(json.data);
    renderPaginacion(json);
}

function renderTabla(alumnos) {
    const tbody = document.getElementById('cuerpoTabla');

    if (!alumnos.length) {
        tbody.innerHTML = `<tr><td colspan="8" class="text-center text-muted py-4">No se encontraron alumnos</td></tr>`;
        return;
    }

    tbody.innerHTML = alumnos.map((a, i) => `
        <tr>
            <td class="ps-3 text-muted small">${a.id}</td>
            <td><strong>${a.nombre} ${a.apellidos}</strong></td>
            <td>${a.dni}</td>
            <td>${a.email}</td>
            <td>${a.telefono ?? '—'}</td>
            <td>${a.fecha_nacimiento}</td>
            <td>
                <span class="badge ${a.estado_matricula === 'matriculado' ? 'bg-success' : 'bg-secondary'}">
                    ${a.estado_matricula}
                </span>
            </td>
            <td class="text-center">
                <button class="btn btn-sm btn-outline-primary me-1" onclick="abrirModalEditar(${JSON.stringify(a).replace(/"/g, '&quot;')})">
                    <i class="bi bi-pencil"></i>
                </button>
                <button class="btn btn-sm btn-outline-danger" onclick="confirmarEliminar(${a.id})">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        </tr>
    `).join('');
}

function renderPaginacion(json) {
    document.getElementById('infoPaginacion').textContent =
        `Mostrando ${json.from ?? 0}–${json.to ?? 0} de ${json.total} alumnos`;

    const div = document.getElementById('controlesPaginacion');
    div.innerHTML = '';

    if (json.prev_page_url) {
        const btn = document.createElement('button');
        btn.className = 'btn btn-sm btn-outline-secondary';
        btn.innerHTML = '<i class="bi bi-chevron-left"></i>';
        btn.onclick = () => cargarAlumnos(paginaActual - 1);
        div.appendChild(btn);
    }

    if (json.next_page_url) {
        const btn = document.createElement('button');
        btn.className = 'btn btn-sm btn-outline-secondary';
        btn.innerHTML = '<i class="bi bi-chevron-right"></i>';
        btn.onclick = () => cargarAlumnos(paginaActual + 1);
        div.appendChild(btn);
    }
}

// ── Modales ─────────────────────────────────────────────────────────
function abrirModalCrear() {
    modoEdicion = false;
    idEditando  = null;
    document.getElementById('modalTitulo').textContent = 'Nuevo Alumno';
    limpiarFormulario();
    ocultarAlerta();
    new bootstrap.Modal(document.getElementById('modalAlumno')).show();
}

function abrirModalEditar(alumno) {
    modoEdicion = true;
    idEditando  = alumno.id;
    document.getElementById('modalTitulo').textContent = 'Editar Alumno';

    document.getElementById('f_nombre').value           = alumno.nombre;
    document.getElementById('f_apellidos').value        = alumno.apellidos;
    document.getElementById('f_dni').value              = alumno.dni;
    document.getElementById('f_fecha_nacimiento').value = alumno.fecha_nacimiento;
    document.getElementById('f_email').value            = alumno.email;
    document.getElementById('f_telefono').value         = alumno.telefono ?? '';
    document.getElementById('f_direccion').value        = alumno.direccion ?? '';
    document.getElementById('f_estado_matricula').value = alumno.estado_matricula;

    ocultarAlerta();
    new bootstrap.Modal(document.getElementById('modalAlumno')).show();
}

function limpiarFormulario() {
    ['f_nombre','f_apellidos','f_dni','f_fecha_nacimiento',
     'f_email','f_telefono','f_direccion'].forEach(id => {
        document.getElementById(id).value = '';
    });
    document.getElementById('f_estado_matricula').value = 'inactivo';
}

// ── Guardar (crear o editar) ─────────────────────────────────────────
async function guardarAlumno() {
    const body = {
        nombre:           document.getElementById('f_nombre').value.trim(),
        apellidos:        document.getElementById('f_apellidos').value.trim(),
        dni:              document.getElementById('f_dni').value.trim(),
        fecha_nacimiento: document.getElementById('f_fecha_nacimiento').value,
        email:            document.getElementById('f_email').value.trim(),
        telefono:         document.getElementById('f_telefono').value.trim(),
        direccion:        document.getElementById('f_direccion').value.trim(),
        estado_matricula: document.getElementById('f_estado_matricula').value,
    };

    if (!body.nombre || !body.apellidos || !body.dni || !body.email || !body.fecha_nacimiento) {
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
                'Accept': 'application/json',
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

        bootstrap.Modal.getInstance(document.getElementById('modalAlumno')).hide();
        cargarAlumnos(paginaActual);

    } catch (e) {
        mostrarAlerta('Error de conexión.', 'danger');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-save me-1"></i> Guardar';
    }
}

// ── Eliminar ─────────────────────────────────────────────────────────
function confirmarEliminar(id) {
    document.getElementById('btnConfirmarEliminar').onclick = () => eliminarAlumno(id);
    new bootstrap.Modal(document.getElementById('modalEliminar')).show();
}

async function eliminarAlumno(id) {
    await fetch(`${API}/${id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': TOKEN, 'Accept': 'application/json' },
    });

    bootstrap.Modal.getInstance(document.getElementById('modalEliminar')).hide();
    cargarAlumnos(paginaActual);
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

// ── Búsqueda con debounce ────────────────────────────────────────────
let debounce;
document.getElementById('buscador').addEventListener('input', () => {
    clearTimeout(debounce);
    debounce = setTimeout(() => cargarAlumnos(1), 400);
});
document.getElementById('filtroEstado').addEventListener('change', () => cargarAlumnos(1));

// ── Inicio ───────────────────────────────────────────────────────────
cargarAlumnos();
</script>
@endpush