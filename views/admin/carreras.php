<?php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'ADMIN') {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

$username = htmlspecialchars($_SESSION['username'] ?? 'Administrador');

require_once __DIR__ . '/../../models/Carrera.php';
require_once __DIR__ . '/../../config/conexion.php';

$carreraModel = new Carrera();
$carreras = $carreraModel->listar();

// Mensaje flash
$flash = $_SESSION['flash_message'] ?? null;
unset($_SESSION['flash_message']);
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Carreras - Sistema Académico</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
          crossorigin="anonymous">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>
        body {
            background-color: #0d1117;
            color: #c9d1d9;
        }
        .navbar {
            background-color: #161b22 !important;
            border-bottom: 1px solid #30363d;
        }
        .card {
            background-color: #161b22;
            border: 1px solid #30363d;
        }
        h1, h5 {
            color: #e6edf3;
        }
        .text-muted {
            color: #8b949e !important;
        }
        .badge-activo {
            background-color: #238636;
        }
        .badge-inactivo {
            background-color: #f85149;
        }
        .table-dark {
            --bs-table-bg: #0d1117;
            --bs-table-striped-bg: #161b22;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold fs-5" href="/sistema-academico/views/admin/panel.php">
            <i class="bi bi-mortarboard-fill me-2"></i>
            Sistema Académico
        </a>

        <div class="d-flex align-items-center">
            <span class="text-white me-3">
                <i class="bi bi-person-circle me-2"></i>
                <?php echo $username; ?>
            </span>
            <a href="/sistema-academico/controllers/logoutController.php"
               class="btn btn-outline-secondary btn-sm px-3">
                <i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión
            </a>
        </div>
    </div>
</nav>

<div class="container py-4">

    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 mb-1">
                <i class="bi bi-diagram-3-fill text-primary me-2"></i>
                Gestión de Carreras
            </h1>
            <p class="text-muted mb-0">
                Administra las carreras disponibles en el sistema académico.
            </p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalNuevaCarrera">
            <i class="bi bi-plus-circle me-2"></i>Nueva carrera
        </button>
    </div>

    <!-- Mensaje flash -->
    <?php if ($flash): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($flash); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>

    <!-- Tabla de carreras -->
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <?php if (empty($carreras)): ?>
                <p class="text-muted mb-0">No hay carreras registradas todavía.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-dark table-striped align-middle mb-0">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Nombre</th>
                            <th>Duración (semestres)</th>
                            <th>Estado</th>
                            <th>Fecha creación</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($carreras as $carrera): ?>
                            <tr>
                                <td><?php echo $carrera['id_carrera']; ?></td>
                                <td><?php echo htmlspecialchars($carrera['nombre']); ?></td>
                                <td><?php echo (int)$carrera['duracion_semestres']; ?></td>
                                <td>
                                    <?php if ($carrera['estado'] == 1): ?>
                                        <span class="badge badge-activo">Activa</span>
                                    <?php else: ?>
                                        <span class="badge badge-inactivo">Inactiva</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    if (isset($carrera['fecha_creacion']) && $carrera['fecha_creacion'] instanceof DateTime) {
                                        echo $carrera['fecha_creacion']->format('Y-m-d H:i');
                                    } elseif (isset($carrera['fecha_creacion'])) {
                                        echo htmlspecialchars($carrera['fecha_creacion']);
                                    } else {
                                        echo '-';
                                    }
                                    ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($carrera['estado'] == 1): ?>
                                        <a href="/sistema-academico/controllers/carreraController.php?action=cambiarEstado&id=<?php echo $carrera['id_carrera']; ?>&estado=0"
                                           class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-x-circle me-1"></i>Desactivar
                                        </a>
                                    <?php else: ?>
                                        <a href="/sistema-academico/controllers/carreraController.php?action=cambiarEstado&id=<?php echo $carrera['id_carrera']; ?>&estado=1"
                                           class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-check-circle me-1"></i>Activar
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal: Nueva Carrera -->
<div class="modal fade" id="modalNuevaCarrera" tabindex="-1" aria-labelledby="modalNuevaCarreraLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="/sistema-academico/controllers/carreraController.php?action=crear" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalNuevaCarreraLabel">
                    <i class="bi bi-plus-circle me-2"></i>Registrar nueva carrera
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">

                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre de la carrera</label>
                    <input type="text" name="nombre" id="nombre" class="form-control" required
                           placeholder="Ej: Ingeniería en Sistemas">
                </div>

                <div class="mb-3">
                    <label for="duracion_semestres" class="form-label">Duración (semestres)</label>
                    <input type="number" name="duracion_semestres" id="duracion_semestres"
                           class="form-control" min="1" max="20" required placeholder="Ej: 10">
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Cancelar
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i>Guardar carrera
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>
</html>
