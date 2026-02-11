<?php
$username = htmlspecialchars($_SESSION['username'] ?? 'Docente');
$nombrePeriodo = htmlspecialchars($periodoActivo['nombre'] ?? 'No definido');

$idCursoActual = (int)($_GET['curso'] ?? 0);
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estudiantes por curso - Docente</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body { background-color:#0d1117; color:#c9d1d9; }
        .navbar { background-color:#161b22!important; border-bottom:1px solid #30363d; }
        .card { background-color:#161b22; border:1px solid #30363d; }
        .text-muted { color:#8b949e!important; }
        h1, h5 { color:#e6edf3; }
        .badge-soft { background:#0b2f4a; border:1px solid #1f6feb; color:#9ecbff; }
        .btn-primary { background-color:#388bfd; border-color:#388bfd; }
        .btn-primary:hover { background-color:#1f6feb; border-color:#1f6feb; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold fs-5" href="/sistema-academico/views/docente/panel.php">
            <i class="bi bi-mortarboard-fill me-2"></i>Panel Docente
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
            <h1 class="mb-1 fw-semibold fs-3"><i class="bi bi-people-fill me-2 text-primary"></i>Estudiantes por curso</h1>
            <div class="text-muted small">Período activo: <span class="badge badge-soft"><?= $nombrePeriodo ?></span></div>
        </div>

        <a href="/sistema-academico/controllers/docenteController.php?action=cursos" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Volver
        </a>
    </div>

    <div class="card p-3 mb-3">
        <form method="GET" action="/sistema-academico/controllers/docenteController.php" class="row g-2 align-items-end">
            <input type="hidden" name="action" value="estudiantes">
            <div class="col-md-6">
                <label class="form-label">Curso</label>
                <select name="curso" class="form-select" required>
                    <option value="">Seleccione</option>
                    <?php foreach ($cursos as $c): ?>
                        <option value="<?= (int)$c['id_curso'] ?>" <?= ((int)$c['id_curso'] === $idCursoActual) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 d-flex gap-2">
                <button class="btn btn-primary">
                    <i class="bi bi-search me-2"></i>Consultar
                </button>

                <!-- más adelante aquí irá el botón "Registrar notas" -->
                <a class="btn btn-outline-secondary"
                   href="/sistema-academico/controllers/docenteController.php?action=cursos">
                    <i class="bi bi-journal-bookmark me-2"></i>Mis cursos
                </a>
            </div>
        </form>
    </div>

    <div class="card p-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="text-muted small">
                Total: <?= (int)count($estudiantes) ?>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Cédula</th>
                    <th>Estudiante</th>
                    <th class="d-none d-md-table-cell">Estado</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($estudiantes)): ?>
                    <tr><td colspan="4" class="text-muted">No hay estudiantes matriculados en este curso (en el período activo).</td></tr>
                <?php else: ?>
                    <?php foreach ($estudiantes as $i => $e): ?>
                        <tr>
                            <td><?= $i+1 ?></td>
                            <td><?= htmlspecialchars($e['cedula']) ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($e['estudiante']) ?></td>
                            <td class="d-none d-md-table-cell">
                                <span class="badge bg-success"><?= htmlspecialchars($e['estado_materia'] ?? 'MATRICULADO') ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
