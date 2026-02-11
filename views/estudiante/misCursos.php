<?php
session_start();

// Solo ESTUDIANTE
if (!isset($_SESSION['id_usuario']) || ($_SESSION['rol'] ?? '') !== 'ESTUDIANTE') {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

$id_estudiante = (int)($_SESSION['id_estudiante'] ?? 0);

require_once __DIR__ . '/../../models/EstudianteCursos.php';
$model = new EstudianteCursos();

$result = null;
if ($id_estudiante > 0) {
    $result = $model->obtenerCursosDelPeriodoActivo($id_estudiante);
}
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Cursos - Sistema Académico</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body { background-color:#0d1117; color:#c9d1d9; }
        .navbar { background-color:#161b22 !important; border-bottom:1px solid #30363d; }
        .card { background-color:#161b22; border:1px solid #30363d; }
        .table { color:#c9d1d9; }
        .table thead th { border-bottom:1px solid #30363d; }
        .table td, .table th { border-top:1px solid #30363d; }
        .btn-primary { background-color:#388bfd; border-color:#388bfd; }
        .btn-primary:hover { background-color:#1f6feb; border-color:#1f6feb; }
        .text-muted { color:#8b949e !important; }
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
                <i class="bi bi-person-circle me-2"></i>
                <?= htmlspecialchars($_SESSION['username'] ?? 'Estudiante') ?>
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
            <h1 class="mb-1 fw-semibold fs-3">
                <i class="bi bi-journal-bookmark-fill me-2 text-primary"></i>Mis cursos
            </h1>
            <p class="text-muted mb-0">
                Materias matriculadas en el período activo.
            </p>
        </div>

        <a href="/sistema-academico/views/estudiante/panel.php" class="btn btn-primary">
            <i class="bi bi-arrow-left me-2"></i>Volver
        </a>
    </div>

    <div class="card p-3">
        <?php if ($id_estudiante <= 0): ?>
            <div class="alert alert-warning mb-0">
                Tu usuario no está vinculado a un registro de <b>estudiante</b> (id_estudiante).  
                Debes asignar <code>usuarios.id_estudiante</code> para este usuario.
            </div>

        <?php elseif (!$result || !$result['ok']): ?>
            <div class="alert alert-warning mb-0">
                <?= htmlspecialchars($result['msg'] ?? 'No se pudo cargar la información.') ?>
            </div>

        <?php else: ?>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="text-muted small">
                    <i class="bi bi-calendar3 me-2"></i>
                    Período activo: <b><?= htmlspecialchars($result['periodo']['nombre'] ?? '-') ?></b>
                </div>
                <div class="text-muted small">
                    Total: <b><?= count($result['data']) ?></b>
                </div>
            </div>

            <?php if (count($result['data']) === 0): ?>
                <div class="alert alert-info mb-0">
                    No tienes cursos matriculados en el período activo.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width:80px;">#</th>
                                <th>Curso</th>
                                <th>Descripción</th>
                                <th style="width:180px;">Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach ($result['data'] as $row): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($row['curso'] ?? '') ?></td>
                                    <td class="text-muted"><?= htmlspecialchars($row['descripcion'] ?? '-') ?></td>
                                    <td>
                                        <?php
                                            $estado = $row['estado_matricula_curso'] ?? 'MATRICULADO';
                                            $badge  = ($estado === 'MATRICULADO') ? 'success' : 'secondary';
                                        ?>
                                        <span class="badge bg-<?= $badge ?>"><?= htmlspecialchars($estado) ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
