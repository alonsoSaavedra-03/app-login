@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Horarios</h4>
            <p class="text-muted mb-0">Gestión de horarios por curso</p>
        </div>
        <button class="btn btn-secondary" onclick="abrirModalCrear()">
            <i class="bi bi-calendar-plus me-1"></i> Nuevo Horario
        </button>
    </div>

    {{-- FILTROS --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body py-2">
            <div class="row g-2 align-items-center">
                <div class="col-md-4">
                    <input type="text" id="buscador" class="form-control" placeholder="Buscar por curso o día...">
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
                            <th>Curso</th>
                            <th>Día</th>
                            <th>Hora Inicio</th>
                            <th>Hora Fin</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="cuerpoTabla">
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <div class="spinner-border spinner-border-sm me-2"></div>
                                Cargando horarios...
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
<div class="modal fade" id="modalHorario" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalTitulo">Nuevo Horario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div id="alertaModal" class="alert d-none"></div>

                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Curso <span class="text-danger">*</span></label>
                        <select id="f_id_curso" class="form-select">
                            <option value="">Seleccionar curso...</option>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Día de la semana <span class="text-danger">*</span></label>
                        <select id="f_dia_semana" class="form-select">
                            <option value="">Seleccionar día...</option>
                            <option value="Lunes">Lunes</option>
                            <option value="Martes">Martes</option>
                            <option value="Miércoles">Miércoles</option>
                            <option value="Jueves">Jueves</option>
                            <option value="Viernes">Viernes</option>
                            <option value="Sábado">Sábado</option>
                            <option value="Domingo">Domingo</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Hora Inicio <span class="text-danger">*</span></label>
                        <input type="time" id="f_hora_inicio" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Hora Fin <span class="text-danger">*</span></label>
                        <input type="time" id="f_hora_fin" class="form-control">
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button class="btn btn-secondary" id="btnGuardar" onclick="guardarHorario()">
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
                <h6 class="modal-title fw-bold">¿Eliminar horario?</h6>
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
const API   = '/api/horarios';
const TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

let paginaActual = 1;
let modoEdicion  = false;
let idEditando   = null;

// ── Cargar select de cursos ───────────────────────────────────────────
async function cargarCursos() {
    const res  = await fetch('/api/cursos?paginate=false');
    const json = await res.json();

    const sel = document.getElementById('f_id_curso');
    json.data.forEach(c => {
        const opt = document.createElement('option');
        opt.value       = c.id;
        opt.textContent = `${c.nombre_curso} (${c.codigo_curso})`;
        sel.appendChild(opt);
    });
}

// ── Cargar tabla ──────────────────────────────────────────────────────
async function cargarHorarios(pagina = 1) {
    paginaActual = pagina;
    const busqueda = document.getElementById('buscador').value;

    const res  = await fetch(`${API}?page=${pagina}&search=${busqueda}`);
    const json = await res.json();

    renderTabla(json.data);
    renderPaginacion(json);
}

const COLORES_DIA = {
    'Lunes':     'primary',
    'Martes':    'success',
    'Miércoles': 'warning',
    'Jueves':    'info',
    'Viernes':   'danger',
    'Sábado':    'secondary',
    'Domingo':   'dark',
};

function renderTabla(horarios) {
    const tbody = document.getElementById('cuerpoTabla');

    if (!horarios.length) {
        tbody.innerHTML = `<tr><td colspan="6" class="text-center text-muted py-4">No se encontraron horarios</td></tr>`;
        return;
    }

    tbody.innerHTML = horarios.map(h => {
        const color = COLORES_DIA[h.dia_semana] ?? 'secondary';
        return `
        <tr>
            <td class="ps-3 text-muted small">${h.id_horario}</td>
            <td><strong>${h.curso ?? '—'}</strong></td>
            <td><span class="badge bg-${color}">${h.dia_semana}</span></td>
            <td><i class="bi bi-clock me-1 text-muted"></i>${h.hora_inicio}</td>
            <td><i class="bi bi-clock-fill me-1 text-muted"></i>${h.hora_fin}</td>
            <td class="text-center">
                <button class="btn btn-sm btn-outline-primary me-1" onclick="abrirModalEditar(${JSON.stringify(h).replace(/"/g, '&quot;')})">
                    <i class="bi bi-pencil"></i>
                </button>
                <button class="btn btn-sm btn-outline-danger" onclick="confirmarEliminar(${h.id_horario})">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        </tr>`;
    }).join('');
}

function renderPaginacion(json) {
    document.getElementById('infoPaginacion').textContent =
        `Mostrando ${json.from ?? 0}–${json.to ?? 0} de ${json.total} horarios`;

    const div = document.getElementById('controlesPaginacion');
    div.innerHTML = '';

    if (json.prev_page_url) {
        const btn = document.createElement('button');
        btn.className = 'btn btn-sm btn-outline-secondary';
        btn.innerHTML = '<i class="bi bi-chevron-left"></i>';
        btn.onclick = () => cargarHorarios(paginaActual - 1);
        div.appendChild(btn);
    }

    if (json.next_page_url) {
        const btn = document.createElement('button');
        btn.className = 'btn btn-sm btn-outline-secondary';
        btn.innerHTML = '<i class="bi bi-chevron-right"></i>';
        btn.onclick = () => cargarHorarios(paginaActual + 1);
        div.appendChild(btn);
    }
}

// ── Modales ───────────────────────────────────────────────────────────
function abrirModalCrear() {
    modoEdicion = false;
    idEditando  = null;
    document.getElementById('modalTitulo').textContent = 'Nuevo Horario';
    limpiarFormulario();
    ocultarAlerta();
    new bootstrap.Modal(document.getElementById('modalHorario')).show();
}

function abrirModalEditar(h) {
    modoEdicion = true;
    idEditando  = h.id_horario;
    document.getElementById('modalTitulo').textContent = 'Editar Horario';

    document.getElementById('f_id_curso').value   = h.id_curso;
    document.getElementById('f_dia_semana').value = h.dia_semana;
    document.getElementById('f_hora_inicio').value = h.hora_inicio;
    document.getElementById('f_hora_fin').value    = h.hora_fin;

    ocultarAlerta();
    new bootstrap.Modal(document.getElementById('modalHorario')).show();
}

function limpiarFormulario() {
    document.getElementById('f_id_curso').value    = '';
    document.getElementById('f_dia_semana').value  = '';
    document.getElementById('f_hora_inicio').value = '';
    document.getElementById('f_hora_fin').value    = '';
}

// ── Guardar ───────────────────────────────────────────────────────────
async function guardarHorario() {
    const body = {
        id_curso:    document.getElementById('f_id_curso').value    || null,
        dia_semana:  document.getElementById('f_dia_semana').value,
        hora_inicio: document.getElementById('f_hora_inicio').value,
        hora_fin:    document.getElementById('f_hora_fin').value,
    };

    if (!body.id_curso || !body.dia_semana || !body.hora_inicio || !body.hora_fin) {
        mostrarAlerta('Todos los campos son obligatorios.', 'danger');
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

        bootstrap.Modal.getInstance(document.getElementById('modalHorario')).hide();
        cargarHorarios(paginaActual);

    } catch (e) {
        mostrarAlerta('Error de conexión.', 'danger');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-save me-1"></i> Guardar';
    }
}

// ── Eliminar ──────────────────────────────────────────────────────────
function confirmarEliminar(id) {
    document.getElementById('btnConfirmarEliminar').onclick = () => eliminarHorario(id);
    new bootstrap.Modal(document.getElementById('modalEliminar')).show();
}

async function eliminarHorario(id) {
    await fetch(`${API}/${id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': TOKEN, 'Accept': 'application/json' },
    });

    bootstrap.Modal.getInstance(document.getElementById('modalEliminar')).hide();
    cargarHorarios(paginaActual);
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
    debounce = setTimeout(() => cargarHorarios(1), 400);
});

// ── Inicio ────────────────────────────────────────────────────────────
cargarCursos();
cargarHorarios();
</script>
@endpush