<?php
// views/admin/cursos.php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'ADMIN') {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

$username = htmlspecialchars($_SESSION['username'] ?? 'Administrador');

require_once __DIR__ . '/../../models/Curso.php';

try {
    $cursos = Curso::obtenerTodos();
} catch (Exception $e) {
    $cursos = [];
    $error_carga = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Gestión de cursos - Sistema Académico</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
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
        .table {
            color: #c9d1d9;
        }
        .table thead {
            background-color: #161b22;
        }
        .badge-estado {
            border-radius: 999px;
            padding: 0.35rem 0.7rem;
            font-size: 0.75rem;
        }
        .badge-activo {
            background-color: #238636;
        }
        .badge-inactivo {
            background-color: #7d8590;
        }
        .btn-primary {
            background-color: #388bfd;
            border-color: #388bfd;
        }
        .btn-primary:hover {
            background-color: #1f6feb;
            border-color: #1f6feb;
        }
        .btn-outline-secondary {
            border-color: #30363d;
            color: #c9d1d9;
        }
        .btn-outline-secondary:hover {
            background-color: #30363d;
            border-color: #30363d;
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

    <!-- Título y breadcrumb -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 fw-semibold mb-1">
                <i class="bi bi-journal-bookmark-fill me-2 text-primary"></i>
                Gestión de cursos
            </h1>
            <p class="text-muted mb-0 small">
                Crea, actualiza y administra los cursos del sistema académico.
            </p>
        </div>

        <a href="/sistema-academico/views/admin/panel.php"
           class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Volver al panel
        </a>
    </div>

    <!-- Mensajes -->
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-sm py-2">
            <i class="bi bi-check-circle me-2"></i>
            <?php echo htmlspecialchars($_GET['success']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-sm py-2">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($error_carga)): ?>
        <div class="alert alert-danger alert-sm py-2">
            Error al cargar cursos: <?php echo htmlspecialchars($error_carga); ?>
        </div>
    <?php endif; ?>

    <!-- Card: Crear curso -->
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center">
            <i class="bi bi-plus-circle me-2 text-primary"></i>
            <span class="fw-semibold">Nuevo curso</span>
        </div>
        <div class="card-body">
            <form action="/sistema-academico/controllers/cursoController.php?accion=crear"
                  method="POST" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Nombre del curso <span class="text-danger">*</span></label>
                    <input type="text" name="nombre" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Descripción</label>
                    <input type="text" name="descripcion" class="form-control form-control-sm">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-save me-1"></i> Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Card: Lista de cursos -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-list-ul me-2 text-primary"></i>
                <span class="fw-semibold">Listado de cursos</span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                    <tr>
                        <th style="width: 5%;">ID</th>
                        <th style="width: 25%;">Nombre</th>
                        <th style="width: 40%;">Descripción</th>
                        <th style="width: 10%;">Estado</th>
                        <th style="width: 20%;" class="text-end">Acciones</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($cursos)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">
                                <i class="bi bi-info-circle me-1"></i>
                                No hay cursos registrados.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($cursos as $curso): ?>
                            <tr>
                                <td><?php echo (int)$curso['id_curso']; ?></td>
                                <td><?php echo htmlspecialchars($curso['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($curso['descripcion'] ?? ''); ?></td>
                                <td>
                                    <?php if ((int)$curso['estado'] === 1): ?>
                                        <span class="badge badge-estado badge-activo">
                                            <i class="bi bi-check-circle me-1"></i> Activo
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-estado badge-inactivo">
                                            <i class="bi bi-slash-circle me-1"></i> Inactivo
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <!-- Botón editar: abre modal -->
                                    <button class="btn btn-sm btn-outline-secondary me-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditarCurso"
                                            data-id="<?php echo (int)$curso['id_curso']; ?>"
                                            data-nombre="<?php echo htmlspecialchars($curso['nombre'], ENT_QUOTES, 'UTF-8'); ?>"
                                            data-descripcion="<?php echo htmlspecialchars($curso['descripcion'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                        <i class="bi bi-pencil-square me-1"></i>Editar
                                    </button>

                                    <!-- Botón activar / desactivar -->
                                    <?php
                                    $estado = (int)$curso['estado'];
                                    $icon = $estado === 1 ? 'bi-toggle-off' : 'bi-toggle-on';
                                    $label = $estado === 1 ? 'Desactivar' : 'Activar';
                                    $btnClass = $estado === 1 ? 'btn-outline-warning' : 'btn-outline-success';
                                    ?>
                                    <a href="/sistema-academico/controllers/cursoController.php?accion=cambiar_estado&id=<?php echo (int)$curso['id_curso']; ?>&estado=<?php echo $estado; ?>"
                                       class="btn btn-sm <?php echo $btnClass; ?>">
                                        <i class="bi <?php echo $icon; ?> me-1"></i><?php echo $label; ?>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- Modal editar curso -->
<div class="modal fade" id="modalEditarCurso" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content"
              method="POST"
              action="/sistema-academico/controllers/cursoController.php?accion=actualizar">

            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-pencil-square me-2 text-primary"></i>
                    Editar curso
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" name="id_curso" id="edit_id_curso">

                <div class="mb-3">
                    <label class="form-label">Nombre del curso</label>
                    <input type="text" class="form-control" name="nombre" id="edit_nombre" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea class="form-control" name="descripcion" id="edit_descripcion" rows="3"></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-outline-secondary btn-sm"
                        data-bs-dismiss="modal">
                    Cancelar
                </button>
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="bi bi-save me-1"></i> Guardar cambios
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const modalEditarCurso = document.getElementById('modalEditarCurso');

    if (modalEditarCurso) {
        modalEditarCurso.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;

            const id   = button.getAttribute('data-id');
            const nombre = button.getAttribute('data-nombre');
            const descripcion = button.getAttribute('data-descripcion');

            document.getElementById('edit_id_curso').value = id;
            document.getElementById('edit_nombre').value = nombre;
            document.getElementById('edit_descripcion').value = descripcion;
        });
    }
</script>

</body>
</html>
