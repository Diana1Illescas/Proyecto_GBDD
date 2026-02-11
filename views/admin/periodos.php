<?php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'ADMIN') {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

require_once __DIR__ . '/../../models/Periodo.php';

$periodoModel = new Periodo();
$periodos     = $periodoModel->listar();

$username = htmlspecialchars($_SESSION['username'] ?? 'Administrador');
$flash    = $_SESSION['flash_message'] ?? '';
unset($_SESSION['flash_message']);
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Gestión de períodos - Sistema Académico</title>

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
                <i class="bi bi-calendar3 me-2 text-primary"></i>Gestión de Períodos
            </h1>
            <p class="text-muted mb-0">Administra los períodos académicos disponibles en el sistema.</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalNuevo">
            <i class="bi bi-plus-circle me-2"></i>Nuevo período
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
                        <th>Nombre</th>
                        <th>Fecha inicio</th>
                        <th>Fecha fin</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($periodos)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            No hay períodos registrados.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($periodos as $p): ?>
                        <tr>
                            <td><?= $p['id_periodo'] ?></td>
                            <td><?= htmlspecialchars($p['nombre']) ?></td>
                            <td><?= $p['fecha_inicio'] ? $p['fecha_inicio']->format('Y-m-d') : '-' ?></td>
                            <td><?= $p['fecha_fin'] ? $p['fecha_fin']->format('Y-m-d') : '-' ?></td>
                            <td>
                                <?php if ($p['estado']): ?>
                                    <span class="badge badge-activo">Activo</span>
                                <?php else: ?>
                                    <span class="badge badge-inactivo">Inactivo</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <!-- Activar / desactivar -->
                                <?php if ($p['estado']): ?>
                                    <a href="/sistema-academico/controllers/periodoController.php?action=cambiarEstado&id=<?= $p['id_periodo'] ?>&estado=0"
                                       class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-x-circle me-1"></i>Desactivar
                                    </a>
                                <?php else: ?>
                                    <a href="/sistema-academico/controllers/periodoController.php?action=cambiarEstado&id=<?= $p['id_periodo'] ?>&estado=1"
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

<!-- Modal nuevo período -->
<div class="modal fade" id="modalNuevo" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="POST"
          action="/sistema-academico/controllers/periodoController.php?action=crear">
        <div class="modal-header">
            <h5 class="modal-title">Nuevo período</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <div class="mb-3">
                <label class="form-label">Nombre (ej: 2025-1)</label>
                <input type="text" name="nombre" class="form-control" required maxlength="20">
            </div>
            <div class="mb-3">
                <label class="form-label">Fecha inicio</label>
                <input type="date" name="fecha_inicio" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Fecha fin</label>
                <input type="date" name="fecha_fin" class="form-control">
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
