<?php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'ADMIN') {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../../models/Matricula.php';

$conn  = getConnection();
$model = new Matricula();

$username   = htmlspecialchars($_SESSION['username'] ?? 'Administrador');
$flash      = $_SESSION['flash_message'] ?? '';
unset($_SESSION['flash_message']);

$matriculas = $model->listarAdmin();

/* Estudiantes activos */
$sqlE = "SELECT id_estudiante, CONCAT(apellidos, ' ', nombres) AS nombre
         FROM estudiantes WHERE estado = 1 ORDER BY apellidos, nombres";
$stmtE = sqlsrv_query($conn, $sqlE);
$estudiantes = [];
while ($row = sqlsrv_fetch_array($stmtE, SQLSRV_FETCH_ASSOC)) $estudiantes[] = $row;
sqlsrv_free_stmt($stmtE);

/* Carreras activas */
$sqlC = "SELECT id_carrera, nombre FROM carreras WHERE estado = 1 ORDER BY nombre";
$stmtC = sqlsrv_query($conn, $sqlC);
$carreras = [];
while ($row = sqlsrv_fetch_array($stmtC, SQLSRV_FETCH_ASSOC)) $carreras[] = $row;
sqlsrv_free_stmt($stmtC);

/* Periodos activos */
$sqlP = "SELECT id_periodo, nombre FROM periodos WHERE estado = 1 ORDER BY id_periodo DESC";
$stmtP = sqlsrv_query($conn, $sqlP);
$periodos = [];
while ($row = sqlsrv_fetch_array($stmtP, SQLSRV_FETCH_ASSOC)) $periodos[] = $row;
sqlsrv_free_stmt($stmtP);
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Matrículas - Sistema Académico</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body { background-color: #0d1117; color: #c9d1d9; }
        .navbar { background-color: #161b22 !important; border-bottom: 1px solid #30363d; }
        .card { background-color: #161b22; border: 1px solid #30363d; }
        h1, h5 { color: #e6edf3; }
        .text-muted { color: #8b949e !important; }
        .badge-activo { background-color: #238636; }
        .badge-inactivo { background-color: #6e7681; }
        .curso-item { border: 1px solid #30363d; background: #0d1117; border-radius: 10px; padding: 10px 12px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="/sistema-academico/views/admin/panel.php">
            <i class="bi bi-mortarboard-fill me-2"></i>Sistema Académico
        </a>
        <div class="d-flex align-items-center">
            <span class="text-white me-3">
                <i class="bi bi-person-circle me-2"></i><?= $username ?>
            </span>
            <a href="/sistema-academico/controllers/logoutController.php"
               class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión
            </a>
        </div>
    </div>
</nav>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 mb-1">
                <i class="bi bi-person-check-fill me-2 text-primary"></i>Gestión de Matrículas
            </h1>
            <p class="text-muted mb-0">El administrador registra matrículas por estudiante, carrera y período.</p>
        </div>

        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalNueva">
            <i class="bi bi-plus-circle me-2"></i>Nueva matrícula
        </button>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-info py-2"><?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-body p-0">
            <table class="table table-dark table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Cédula</th>
                        <th>Estudiante</th>
                        <th>Carrera</th>
                        <th>Período</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th>Materias</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($matriculas)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No existen matrículas registradas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($matriculas as $m): ?>
                        <tr>
                            <td><?= $m['id_matricula'] ?></td>
                            <td><?= htmlspecialchars($m['cedula'] ?? '') ?></td>
                            <td><?= htmlspecialchars($m['estudiante'] ?? '') ?></td>
                            <td><?= htmlspecialchars($m['carrera'] ?? '') ?></td>
                            <td><?= htmlspecialchars($m['periodo'] ?? '-') ?></td>
                            <td>
                                <?php if ($m['estado']): ?>
                                    <span class="badge badge-activo">Activa</span>
                                <?php else: ?>
                                    <span class="badge badge-inactivo">Inactiva</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= $m['fecha_matricula']
                                    ? $m['fecha_matricula']->format('Y-m-d H:i')
                                    : '-' ?>
                            </td>
                            <td></td>
                            <td>
                              <button 
                                class="btn btn-sm btn-outline-primary"
                                onclick="verMaterias(<?= (int)$m['id_matricula'] ?>)">
                                <i class="bi bi-eye"></i> Ver materias
                              </button>

                              <?php if ((int)$m['estado'] === 1): ?>
                                <a
                                  class="btn btn-sm btn-outline-danger ms-2"
                                  href="/sistema-academico/controllers/matriculasController.php?action=anular&id=<?= (int)$m['id_matricula'] ?>"
                                  onclick="return confirm('¿Seguro que deseas anular esta matrícula?');">
                                  <i class="bi bi-x-circle"></i> Anular
                                </a>
                              <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal Nueva Matrícula -->
<div class="modal fade" id="modalNueva" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form class="modal-content" method="POST"
          action="/sistema-academico/controllers/matriculasController.php?action=crear">
        <div class="modal-header">
            <h5 class="modal-title">Nueva matrícula</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">Estudiante</label>
                    <select name="id_estudiante" class="form-select" required>
                        <option value="">Seleccione</option>
                        <?php foreach ($estudiantes as $e): ?>
                            <option value="<?= $e['id_estudiante'] ?>"><?= htmlspecialchars($e['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Carrera</label>
                    <select name="id_carrera" id="selectCarrera" class="form-select" required>
                        <option value="">Seleccione</option>
                        <?php foreach ($carreras as $c): ?>
                            <option value="<?= $c['id_carrera'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text text-muted">Al elegir carrera, se cargan sus cursos.</div>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Período</label>
                    <select name="id_periodo" class="form-select" required>
                        <option value="">Seleccione</option>
                        <?php foreach ($periodos as $p): ?>
                            <option value="<?= $p['id_periodo'] ?>"><?= htmlspecialchars($p['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <hr class="border-secondary">

            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>Materias de la carrera</h5>
                <span class="text-muted small" id="cursosHint">Seleccione una carrera para ver materias.</span>
            </div>

            <div id="contenedorCursos" class="row g-2">
                <!-- cursos dinámicos -->
            </div>

            <div class="alert alert-warning mt-3 d-none" id="alertNoCursos">
                Esta carrera no tiene cursos asignados. Ve a <b>Asignar cursos a carreras</b> y agrega materias.
            </div>

        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save2 me-2"></i>Guardar matrícula
            </button>
        </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
const selectCarrera = document.getElementById('selectCarrera');
const contCursos    = document.getElementById('contenedorCursos');
const alertNoCursos = document.getElementById('alertNoCursos');
const cursosHint    = document.getElementById('cursosHint');

function renderCursos(cursos) {
  contCursos.innerHTML = '';
  alertNoCursos.classList.add('d-none');

  if (!cursos || cursos.length === 0) {
    alertNoCursos.classList.remove('d-none');
    cursosHint.textContent = 'No hay materias asignadas.';
    return;
  }

  cursosHint.textContent = cursos.length + ' materia(s) disponibles';

  cursos.forEach(c => {
    const col = document.createElement('div');
    col.className = 'col-md-6';

    col.innerHTML = `
      <label class="curso-item d-flex align-items-start gap-2">
        <input class="form-check-input mt-1" type="checkbox" name="cursos[]" value="${c.id_curso}" required>
        <div>
          <div class="fw-semibold">${escapeHtml(c.nombre)}</div>
          <div class="text-muted small">${escapeHtml(c.descripcion ?? '')}</div>
        </div>
      </label>
    `;
    contCursos.appendChild(col);
  });

  // Quitar required del resto si al menos uno existe (validación custom)
  const checks = contCursos.querySelectorAll('input[type="checkbox"]');
  checks.forEach(ch => ch.required = false);
}

function escapeHtml(str) {
  return (str ?? '').toString()
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#039;');
}

selectCarrera.addEventListener('change', async () => {
  const id = parseInt(selectCarrera.value || '0', 10);

  contCursos.innerHTML = '';
  alertNoCursos.classList.add('d-none');

  if (!id) {
    cursosHint.textContent = 'Seleccione una carrera para ver materias.';
    return;
  }

  cursosHint.textContent = 'Cargando materias...';

  try {
    const resp = await fetch(`/sistema-academico/controllers/apiCursosPorCarrera.php?id_carrera=${id}`);
    const json = await resp.json();
    renderCursos(json.cursos || []);
  } catch (e) {
    cursosHint.textContent = 'Error al cargar materias.';
    console.error(e);
  }
});

// Validación: al enviar, debe haber al menos 1 checkbox marcado
document.querySelector('form[action*="matriculasController.php"]').addEventListener('submit', function(e){
  const checks = contCursos.querySelectorAll('input[type="checkbox"]');
  if (checks.length === 0) return; // no cursos, SQL/UX ya lo avisó

  let anyChecked = false;
  checks.forEach(ch => { if (ch.checked) anyChecked = true; });

  if (!anyChecked) {
    e.preventDefault();
    alert('Seleccione al menos una materia para matricular.');
  }
});
</script>

<div class="modal fade" id="modalMaterias" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="background:#161b22; border:1px solid #30363d;">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-journal-text me-2"></i>Materias de la matrícula</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <div id="materiasBody" class="table-responsive"></div>
      </div>
    </div>
  </div>
</div>

<script>
async function verMaterias(idMatricula) {
  const url = `/sistema-academico/controllers/matriculasController.php?action=verMaterias&id=${idMatricula}`;
  const res = await fetch(url);
  const data = await res.json();

  const container = document.getElementById('materiasBody');

  if (!data.ok) {
    container.innerHTML = `<div class="alert alert-danger">Error al cargar materias</div>`;
  } else if (!data.data || data.data.length === 0) {
    container.innerHTML = `<div class="alert alert-secondary">No hay materias registradas.</div>`;
  } else {
    let html = `
      <table class="table table-dark table-striped align-middle mb-0">
        <thead>
          <tr>
            <th>#</th>
            <th>Materia</th>
            <th>Descripción</th>
            <th>Estado</th>
          </tr>
        </thead>
        <tbody>
    `;

    data.data.forEach((x, idx) => {
      html += `
        <tr>
          <td>${idx + 1}</td>
          <td>${escapeHtml(x.nombre ?? '')}</td>
          <td class="text-muted">${escapeHtml(x.descripcion ?? '')}</td>
          <td><span class="badge bg-success">${escapeHtml(x.estado ?? '')}</span></td>
        </tr>
      `;
    });

    html += `</tbody></table>`;
    container.innerHTML = html;
  }

  const modal = new bootstrap.Modal(document.getElementById('modalMaterias'));
  modal.show();
}

function escapeHtml(str) {
  return String(str)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#039;');
}
</script>

</body>
</html>
