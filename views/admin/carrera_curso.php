<?php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'ADMIN') {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../../models/CarreraCurso.php';

$conn         = getConnection();
$model        = new CarreraCurso();
$asignaciones = $model->listar();

$username = htmlspecialchars($_SESSION['username'] ?? 'Administrador');
$flash    = $_SESSION['flash_message'] ?? '';
unset($_SESSION['flash_message']);

/* Cargar carreras activas */
$sqlCarreras = "SELECT id_carrera, nombre FROM carreras WHERE estado = 1 ORDER BY nombre";
$stmtCarr    = sqlsrv_query($conn, $sqlCarreras);
$carreras    = [];
while ($row = sqlsrv_fetch_array($stmtCarr, SQLSRV_FETCH_ASSOC)) {
    $carreras[] = $row;
}
sqlsrv_free_stmt($stmtCarr);

/* Cargar cursos activos */
$sqlCursos = "SELECT id_curso, nombre FROM cursos WHERE estado = 1 ORDER BY nombre";
$stmtCur   = sqlsrv_query($conn, $sqlCursos);
$cursos    = [];
while ($row = sqlsrv_fetch_array($stmtCur, SQLSRV_FETCH_ASSOC)) {
    $cursos[] = $row;
}
sqlsrv_free_stmt($stmtCur);
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Asignar cursos a carreras - Sistema Académico</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body { background-color: #0d1117; color: #c9d1d9; }
        .navbar { background-color: #161b22 !important; border-bottom: 1px solid #30363d; }
        .card { background-color: #161b22; border: 1px solid #30363d; }
        h1, h5 { color: #e6edf3; }
        .badge-activo { background-color: #238636; }
        .badge-inactivo { background-color: #6e7681; }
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
                <i class="bi bi-diagram-3-fill me-2 text-primary"></i>Asignar cursos a carreras
            </h1>
            <p class="text-muted mb-0">
                Relaciona las materias disponibles con cada carrera para usarlas en las matrículas.
            </p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalNuevo">
            <i class="bi bi-plus-circle me-2"></i>Nueva asignación
        </button>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-info py-2"><?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-dark table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Carrera</th>
                        <th>Curso</th>
                        <th>Semestre</th>
                        <th>Estado</th>
                        <th>Fecha asignación</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($asignaciones)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            No hay cursos asignados a carreras.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($asignaciones as $a): ?>
                        <tr>
                            <td><?= $a['id_carrera_curso'] ?></td>
                            <td><?= htmlspecialchars($a['carrera']) ?></td>
                            <td><?= htmlspecialchars($a['curso']) ?></td>
                            <td><?= $a['semestre'] ?: '-' ?></td>
                            <td>
                                <?php if ($a['estado']): ?>
                                    <span class="badge badge-activo">Activa</span>
                                <?php else: ?>
                                    <span class="badge badge-inactivo">Inactiva</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= $a['fecha_asignacion']
                                    ? $a['fecha_asignacion']->format('Y-m-d H:i')
                                    : '-' ?>
                            </td>
                            <td class="text-end">
                                <?php if ($a['estado']): ?>
                                    <a href="/sistema-academico/controllers/carreraCursoController.php?action=cambiarEstado&id=<?= $a['id_carrera_curso'] ?>&estado=0"
                                       class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-x-circle me-1"></i>Desactivar
                                    </a>
                                <?php else: ?>
                                    <a href="/sistema-academico/controllers/carreraCursoController.php?action=cambiarEstado&id=<?= $a['id_carrera_curso'] ?>&estado=1"
                                       class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-check-circle me-1"></i>Activar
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

<!-- Modal nueva asignación -->
<div class="modal fade" id="modalNuevo" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="POST"
          action="/sistema-academico/controllers/carreraCursoController.php?action=crear">
        <div class="modal-header">
            <h5 class="modal-title">Nueva asignación carrera–curso</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">

            <div class="mb-3">
                <label class="form-label">Carrera</label>
                <select name="id_carrera" class="form-select" required>
                    <option value="">Seleccione una carrera</option>
                    <?php foreach ($carreras as $c): ?>
                        <option value="<?= $c['id_carrera'] ?>">
                            <?= htmlspecialchars($c['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Curso</label>
                <select name="id_curso" class="form-select" required>
                    <option value="">Seleccione un curso</option>
                    <?php foreach ($cursos as $c): ?>
                        <option value="<?= $c['id_curso'] ?>">
                            <?= htmlspecialchars($c['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Semestre (opcional)</label>
                <input type="number" name="semestre" min="1" max="12" class="form-control" placeholder="Ej: 1, 2, 3...">
            </div>

        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
