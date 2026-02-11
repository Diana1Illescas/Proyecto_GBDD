<?php
session_start();

if (!isset($_SESSION['id_usuario']) || ($_SESSION['rol'] ?? '') !== 'ESTUDIANTE') {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

if (!isset($_SESSION['id_estudiante']) || !$_SESSION['id_estudiante']) {
    die("Tu usuario no está vinculado a un registro de estudiante (id_estudiante).");
}

require_once __DIR__ . '/../../models/EstudiantePortal.php';
$model = new EstudiantePortal();

$username = htmlspecialchars($_SESSION['username'] ?? 'Estudiante');
$id_estudiante = intval($_SESSION['id_estudiante']);

$periodoActivo = $model->obtenerPeriodoActivo();
$matriculas    = $model->listarMatriculas($id_estudiante);

$periodoNombre = ($periodoActivo['ok'] && $periodoActivo['data']) ? $periodoActivo['data']['nombre'] : '—';
$dataMatriculas = $matriculas['ok'] ? $matriculas['data'] : [];
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mis Matrículas</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <style>
    body { background:#0d1117; color:#c9d1d9; }
    .navbar { background:#161b22 !important; border-bottom:1px solid #30363d; }
    .card { background:#161b22; border:1px solid #30363d; }
    h1,h5 { color:#e6edf3; }
    .text-muted { color:#8b949e !important; }
    .table-dark { --bs-table-bg:#161b22; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid px-4">
    <a class="navbar-brand fw-bold fs-5" href="/sistema-academico/views/estudiante/panel.php">
      <i class="bi bi-mortarboard-fill me-2"></i>Panel Estudiante
    </a>

    <div class="d-flex align-items-center">
      <span class="text-white me-3">
        <i class="bi bi-person-circle me-2"></i><?= $username ?>
      </span>
      <a href="/sistema-academico/controllers/logoutController.php" class="btn btn-outline-secondary btn-sm px-3">
        <i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión
      </a>
    </div>
  </div>
</nav>

<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h1 class="mb-1 fw-semibold fs-3"><i class="bi bi-clipboard2-check me-3 text-primary"></i>Mis matrículas</h1>
      <div class="text-muted">Período activo: <span class="text-white"><?= htmlspecialchars($periodoNombre) ?></span></div>
    </div>
    <a class="btn btn-primary" href="/sistema-academico/views/estudiante/panel.php">
      <i class="bi bi-arrow-left me-2"></i>Volver
    </a>
  </div>

  <div class="card p-3">
    <div class="table-responsive">
      <table class="table table-dark table-striped align-middle mb-0">
        <thead>
          <tr>
            <th>#</th>
            <th>Período</th>
            <th>Carrera</th>
            <th>Estado</th>
            <th>Fecha</th>
            <th>Materias</th>
          </tr>
        </thead>
        <tbody>
        <?php if (empty($dataMatriculas)): ?>
          <tr><td colspan="6" class="text-muted">No tienes matrículas registradas.</td></tr>
        <?php else: ?>
          <?php foreach ($dataMatriculas as $i => $m): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td><?= htmlspecialchars($m['periodo'] ?? '—') ?></td>
              <td><?= htmlspecialchars($m['carrera'] ?? '') ?></td>
              <td>
                <?php if ((int)($m['estado'] ?? 0) === 1): ?>
                  <span class="badge bg-success">ACTIVA</span>
                <?php else: ?>
                  <span class="badge bg-secondary">INACTIVA</span>
                <?php endif; ?>
              </td>
              <td>
                <?php
                  $f = $m['fecha_matricula'] ?? null;
                  echo ($f instanceof DateTime) ? $f->format('Y-m-d H:i') : ($f ? htmlspecialchars((string)$f) : '—');
                ?>
              </td>
              <td>
                <button class="btn btn-sm btn-outline-primary"
                        onclick="verMaterias(<?= (int)$m['id_matricula'] ?>)">
                  <i class="bi bi-eye me-1"></i>Ver
                </button>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal materias -->
<div class="modal fade" id="modalMaterias" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="background:#161b22; border:1px solid #30363d;">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-journal-text me-2"></i>Materias inscritas</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <div id="materiasBody" class="table-responsive"></div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
async function verMaterias(idMatricula) {
  const url = `/sistema-academico/controllers/estudianteMatriculasController.php?action=materias&id=${idMatricula}`;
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
    .replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;')
    .replaceAll('"','&quot;').replaceAll("'","&#039;");
}
</script>
</body>
</html>
