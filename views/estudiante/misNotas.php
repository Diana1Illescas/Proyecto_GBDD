<?php
session_start();

if (!isset($_SESSION['id_usuario']) || ($_SESSION['rol'] ?? '') !== 'ESTUDIANTE') {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

if (empty($_SESSION['id_estudiante'])) {
    die("Tu usuario no está vinculado a un registro de estudiante (id_estudiante).");
}

require_once __DIR__ . '/../../models/EstudianteNotas.php';

$model = new EstudianteNotas();
$periodoActivo = $model->obtenerPeriodoActivo();
$id_periodo = $periodoActivo['id_periodo'] ?? null;

$notas = $model->misNotas((int)$_SESSION['id_estudiante'], $id_periodo);

$username = htmlspecialchars($_SESSION['username'] ?? 'Estudiante');
$nombrePeriodo = htmlspecialchars($periodoActivo['nombre'] ?? 'No definido');
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis notas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body { background-color:#0d1117; color:#c9d1d9; }
        .navbar { background-color:#161b22!important; border-bottom:1px solid #30363d; }
        .card { background-color:#161b22; border:1px solid #30363d; }
        .text-muted { color:#8b949e!important; }
        h1 { color:#e6edf3; }
        .badge-soft { background:#0b2f4a; border:1px solid #1f6feb; color:#9ecbff; }
        .btn-primary { background-color:#388bfd; border-color:#388bfd; }
        .btn-primary:hover { background-color:#1f6feb; border-color:#1f6feb; }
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
            <h1 class="mb-1 fw-semibold fs-3"><i class="bi bi-clipboard-check me-2 text-primary"></i>Mis notas</h1>
            <div class="text-muted small">Período activo: <span class="badge badge-soft"><?= $nombrePeriodo ?></span></div>
        </div>
        <a href="/sistema-academico/views/estudiante/panel.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Volver
        </a>
    </div>

    <div class="card p-3">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Curso</th>
                    <th style="width:110px;">Nota 1</th>
                    <th style="width:110px;">Nota 2</th>
                    <th style="width:120px;">Final</th>
                    <th>Observación</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($notas)): ?>
                    <tr><td colspan="6" class="text-muted">No tienes cursos en el período activo.</td></tr>
                <?php else: ?>
                    <?php foreach ($notas as $i => $n): ?>
                        <tr>
                            <td><?= $i+1 ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($n['curso']) ?></td>
                            <td><?= htmlspecialchars((string)($n['nota1'] ?? '-')) ?></td>
                            <td><?= htmlspecialchars((string)($n['nota2'] ?? '-')) ?></td>
                            <td><span class="badge bg-success"><?= htmlspecialchars((string)($n['nota_final'] ?? '-')) ?></span></td>
                            <td class="text-muted"><?= htmlspecialchars((string)($n['observacion'] ?? '-')) ?></td>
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
