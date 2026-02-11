<?php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'ADMIN') {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

require_once __DIR__ . '/../../models/Estudiante.php';

$estudianteModel = new Estudiante();
$estudiantes     = $estudianteModel->listar();

$nombreUsuario = htmlspecialchars(
    $_SESSION['nombre_completo'] 
    ?? $_SESSION['username'] 
    ?? 'Administrador'
);

$flash = $_SESSION['flash_message'] ?? null;
unset($_SESSION['flash_message']);
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Estudiantes - Sistema Académico</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
          rel="stylesheet">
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
        .table thead {
            background-color: #161b22;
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
                <?php echo $nombreUsuario; ?>
            </span>
            <a href="/sistema-academico/controllers/logoutController.php" 
               class="btn btn-outline-secondary btn-sm px-3">
                <i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión
            </a>
        </div>
    </div>
</nav>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-3 mb-1">
                <i class="bi bi-people-fill me-2 text-primary"></i>
                Gestión de Estudiantes
            </h1>
            <p class="text-muted mb-0">
                Administra los datos de los estudiantes registrados en el sistema.
            </p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalNuevoEstudiante">
            <i class="bi bi-person-plus-fill me-2"></i>
            Nuevo estudiante
        </button>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($flash); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cédula</th>
                            <th>Apellidos y nombres</th>
                            <th>Correo</th>
                            <th>Teléfono</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($estudiantes)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                No hay estudiantes registrados.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($estudiantes as $est): ?>
                            <tr>
                                <td><?php echo $est['id_estudiante']; ?></td>
                                <td><?php echo htmlspecialchars($est['cedula']); ?></td>
                                <td>
                                    <?php 
                                        echo htmlspecialchars($est['apellidos'] . ' ' . $est['nombres']); 
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars($est['correo'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($est['telefono'] ?? ''); ?></td>
                                <td>
                                    <?php if ($est['estado'] == 1): ?>
                                        <span class="badge badge-activo">Activo</span>
                                    <?php else: ?>
                                        <span class="badge badge-inactivo">Inactivo</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <!-- Editar -->
                                    <button 
                                        class="btn btn-sm btn-outline-light me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditarEstudiante"
                                        data-id="<?php echo $est['id_estudiante']; ?>"
                                        data-cedula="<?php echo htmlspecialchars($est['cedula']); ?>"
                                        data-nombres="<?php echo htmlspecialchars($est['nombres']); ?>"
                                        data-apellidos="<?php echo htmlspecialchars($est['apellidos']); ?>"
                                        data-correo="<?php echo htmlspecialchars($est['correo'] ?? ''); ?>"
                                        data-telefono="<?php echo htmlspecialchars($est['telefono'] ?? ''); ?>"
                                    >
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <!-- Activar / Inactivar -->
                                    <?php if ($est['estado'] == 1): ?>
                                        <a href="/sistema-academico/controllers/estudianteController.php?action=cambiarEstado&id=<?php echo $est['id_estudiante']; ?>&estado=0"
                                           class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('¿Inactivar este estudiante?');">
                                            <i class="bi bi-person-dash"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="/sistema-academico/controllers/estudianteController.php?action=cambiarEstado&id=<?php echo $est['id_estudiante']; ?>&estado=1"
                                           class="btn btn-sm btn-outline-success"
                                           onclick="return confirm('¿Activar este estudiante?');">
                                            <i class="bi bi-person-check"></i>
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
</div>

<!-- MODAL NUEVO ESTUDIANTE -->
<div class="modal fade" id="modalNuevoEstudiante" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" 
          method="POST" 
          action="/sistema-academico/controllers/estudianteController.php?action=crear">
      <div class="modal-header">
        <h5 class="modal-title">
            <i class="bi bi-person-plus-fill me-2 text-primary"></i>
            Nuevo estudiante
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">

        <div class="mb-3">
            <label class="form-label">Cédula</label>
            <input type="text" name="cedula" class="form-control" required maxlength="15">
        </div>

        <div class="mb-3">
            <label class="form-label">Nombres</label>
            <input type="text" name="nombres" class="form-control" required maxlength="100">
        </div>

        <div class="mb-3">
            <label class="form-label">Apellidos</label>
            <input type="text" name="apellidos" class="form-control" required maxlength="100">
        </div>

        <div class="mb-3">
            <label class="form-label">Correo</label>
            <input type="email" name="correo" class="form-control" maxlength="100">
        </div>

        <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control" maxlength="20">
        </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            Cancelar
        </button>
        <button type="submit" class="btn btn-primary">
            Guardar
        </button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL EDITAR ESTUDIANTE -->
<div class="modal fade" id="modalEditarEstudiante" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" 
          method="POST" 
          action="/sistema-academico/controllers/estudianteController.php?action=actualizar">
      <div class="modal-header">
        <h5 class="modal-title">
            <i class="bi bi-pencil-square me-2 text-primary"></i>
            Editar estudiante
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">

        <input type="hidden" name="id_estudiante" id="edit_id_estudiante">

        <div class="mb-3">
            <label class="form-label">Cédula</label>
            <input type="text" name="cedula" id="edit_cedula" class="form-control" required maxlength="15">
        </div>

        <div class="mb-3">
            <label class="form-label">Nombres</label>
            <input type="text" name="nombres" id="edit_nombres" class="form-control" required maxlength="100">
        </div>

        <div class="mb-3">
            <label class="form-label">Apellidos</label>
            <input type="text" name="apellidos" id="edit_apellidos" class="form-control" required maxlength="100">
        </div>

        <div class="mb-3">
            <label class="form-label">Correo</label>
            <input type="email" name="correo" id="edit_correo" class="form-control" maxlength="100">
        </div>

        <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" id="edit_telefono" class="form-control" maxlength="20">
        </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            Cancelar
        </button>
        <button type="submit" class="btn btn-primary">
            Guardar cambios
        </button>
      </div>
    </form>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Pasar datos al modal de edición
const modalEditar = document.getElementById('modalEditarEstudiante');
if (modalEditar) {
    modalEditar.addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget;

        const id        = button.getAttribute('data-id');
        const cedula    = button.getAttribute('data-cedula');
        const nombres   = button.getAttribute('data-nombres');
        const apellidos = button.getAttribute('data-apellidos');
        const correo    = button.getAttribute('data-correo');
        const telefono  = button.getAttribute('data-telefono');

        document.getElementById('edit_id_estudiante').value = id;
        document.getElementById('edit_cedula').value        = cedula;
        document.getElementById('edit_nombres').value       = nombres;
        document.getElementById('edit_apellidos').value     = apellidos;
        document.getElementById('edit_correo').value        = correo;
        document.getElementById('edit_telefono').value      = telefono;
    });
}
</script>

</body>
</html>
