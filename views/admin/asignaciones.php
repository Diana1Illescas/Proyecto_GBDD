<?php
session_start();

if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['rol']) || $_SESSION['rol'] !== 'ADMIN') {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

$username = htmlspecialchars($_SESSION['username'] ?? 'Administrador');

require_once __DIR__ . '/../../config/conexion.php';
$conn = getConnection();

require_once __DIR__ . '/../../models/Asignacion.php';

// Cargar asignaciones
$asignaciones = Asignacion::obtenerTodas();

// Cargar docentes
$sqlDoc = "SELECT id_docente, nombres + ' ' + apellidos AS nombre FROM docentes WHERE estado = 1";
$stmtDoc = sqlsrv_query($conn, $sqlDoc);
$docentes = [];
while ($row = sqlsrv_fetch_array($stmtDoc, SQLSRV_FETCH_ASSOC)) {
    $docentes[] = $row;
}
sqlsrv_free_stmt($stmtDoc);

// Cargar cursos
$sqlCur = "SELECT id_curso, nombre FROM cursos WHERE estado = 1";
$stmtCur = sqlsrv_query($conn, $sqlCur);
$cursos = [];
while ($row = sqlsrv_fetch_array($stmtCur, SQLSRV_FETCH_ASSOC)) {
    $cursos[] = $row;
}
sqlsrv_free_stmt($stmtCur);
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asignaciones docente–curso - Sistema Académico</title>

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
        .table thead {
            background-color: #161b22;
        }
        .badge-activo {
            background-color: #238636;
        }
        .badge-inactivo {
            background-color: #6e7681;
        }
    </style>
</head>
<body>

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

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fs-3 mb-0">
            <i class="bi bi-person-gear me-3 text-primary"></i>
            Asignaciones docente–curso
        </h1>

        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAsignacion">
            <i class="bi bi-plus-circle me-2"></i>Nueva asignación
        </button>
    </div>

    <!-- Tabla de asignaciones -->
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h5 class="card-title mb-3">Listado de asignaciones</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Docente</th>
                        <th>Curso</th>
                        <th>Fecha asignación</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($asignaciones)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No hay asignaciones registradas.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($asignaciones as $i => $asig): ?>
                            <tr>
                                <td><?php echo $i + 1; ?></td>
                                <td><?php echo htmlspecialchars($asig['nombre_docente']); ?></td>
                                <td><?php echo htmlspecialchars($asig['nombre_curso']); ?></td>
                                <td>
                                    <?php
                                    if (!empty($asig['fecha_asignacion'])) {
                                        echo $asig['fecha_asignacion']->format('Y-m-d H:i');
                                    } else {
                                        echo '-';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php if ($asig['estado'] == 1): ?>
                                        <span class="badge badge-activo">Activo</span>
                                    <?php else: ?>
                                        <span class="badge badge-inactivo">Inactivo</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($asig['estado'] == 1): ?>
                                        <a href="/sistema-academico/controllers/asignacionesController.php?action=toggle&id=<?php echo $asig['id_docente_curso']; ?>&estado=1"
                                           class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-slash-circle me-1"></i>Desactivar
                                        </a>
                                    <?php else: ?>
                                        <a href="/sistema-academico/controllers/asignacionesController.php?action=toggle&id=<?php echo $asig['id_docente_curso']; ?>&estado=0"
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

</div>

<!-- Modal nueva asignación -->
<div class="modal fade" id="modalAsignacion" tabindex="-1" aria-labelledby="modalAsignacionLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="/sistema-academico/controllers/asignacionesController.php">
            <div class="modal-header">
                <h5 class="modal-title" id="modalAsignacionLabel">
                    <i class="bi bi-person-gear me-2"></i>
                    Nueva asignación
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">

                <div class="mb-3">
                    <label for="id_docente" class="form-label">Docente</label>
                    <select name="id_docente" id="id_docente" class="form-select" required>
                        <option value="">Seleccione un docente...</option>
                        <?php foreach ($docentes as $doc): ?>
                            <option value="<?php echo $doc['id_docente']; ?>">
                                <?php echo htmlspecialchars($doc['nombre']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="id_curso" class="form-label">Curso</label>
                    <select name="id_curso" id="id_curso" class="form-select" required>
                        <option value="">Seleccione un curso...</option>
                        <?php foreach ($cursos as $cur): ?>
                            <option value="<?php echo $cur['id_curso']; ?>">
                                <?php echo htmlspecialchars($cur['nombre']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Cancelar
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i>Guardar asignación
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
