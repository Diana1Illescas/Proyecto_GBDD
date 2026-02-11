<?php
session_start();

// Solo ADMIN
if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['rol']) || $_SESSION['rol'] !== 'ADMIN') {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}
require_once __DIR__ . '/../../config/conexion.php';
$conn = getConnection();

$username_admin = htmlspecialchars($_SESSION['username'] ?? 'Administrador');

require_once __DIR__ . '/../../config/conexion.php';

// IP para auditoría
$ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

/* ==========================
   MANEJO DE ACCIONES (POST)
========================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'crear') {
        // Crear usuario nuevo
        $nuevo_username = trim($_POST['username'] ?? '');
        $nuevo_password = trim($_POST['password'] ?? '');
        $nuevo_rol      = trim($_POST['rol'] ?? 'ESTUDIANTE');

        if ($nuevo_username !== '' && $nuevo_password !== '') {
            // IMPORTANTÍSIMO: por ahora enviamos el password tal cual,
            // porque tu sp_login compara directamente password_hash.
            // Si luego mejoramos a hashing real, habrá que ajustar sp_login también.
            $password_hash = $nuevo_password;

            $sql = "{CALL sp_crear_usuario(?, ?, ?, ?, ?)}";
            $params = [
                $nuevo_username,
                $password_hash,
                $nuevo_rol,
                $username_admin,
                $ip
            ];
            sqlsrv_query($conn, $sql, $params);
        }

        header('Location: /sistema-academico/views/admin/usuarios.php');
        exit;
    }

    if ($accion === 'editar') {
        $id_usuario     = (int)($_POST['id_usuario'] ?? 0);
        $nuevo_username = trim($_POST['username'] ?? '');
        $nuevo_rol      = trim($_POST['rol'] ?? '');
        $nuevo_estado   = (int)($_POST['estado'] ?? 1);

        if ($id_usuario > 0 && $nuevo_username !== '' && $nuevo_rol !== '') {
            $sql = "{CALL sp_actualizar_usuario(?, ?, ?, ?, ?, ?)}";
            $params = [
                $id_usuario,
                $nuevo_username,
                $nuevo_rol,
                $nuevo_estado,
                $username_admin,
                $ip
            ];
            sqlsrv_query($conn, $sql, $params);
        }

        header('Location: /sistema-academico/views/admin/usuarios.php');
        exit;
    }

    if ($accion === 'reset_password') {
        // Versión simple: poner una nueva contraseña escrita por el admin
        $id_usuario   = (int)($_POST['id_usuario'] ?? 0);
        $nuevo_pass   = trim($_POST['nuevo_password'] ?? '');

        if ($id_usuario > 0 && $nuevo_pass !== '') {
            $password_hash = $nuevo_pass;

            $sql = "UPDATE usuarios SET password_hash = ? WHERE id_usuario = ?";
            $params = [$password_hash, $id_usuario];
            sqlsrv_query($conn, $sql, $params);

            // Registrar auditoría manualmente
            $detalle = 'Se reseteó la contraseña del usuario ID ' . $id_usuario;

            $sqlAud = "{CALL sp_registrar_auditoria(?, ?, ?, ?, ?, ?, ?, ?)}";
            $paramsAud = [
                $username_admin,
                'ADMIN',
                'Reset de contraseña',
                $detalle,
                'Usuarios',
                'usuarios',
                $id_usuario,
                $ip
            ];
            sqlsrv_query($conn, $sqlAud, $paramsAud);
        }

        header('Location: /sistema-academico/views/admin/usuarios.php');
        exit;
    }
    
}

/* ==========================
   LISTADO DE USUARIOS
========================== */
$sqlList = "SELECT id_usuario, username, rol, estado
            FROM usuarios
            ORDER BY username ASC";

$stmt = sqlsrv_query($conn, $sqlList);
$usuarios = [];
if ($stmt !== false) {
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $usuarios[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de usuarios - Sistema Académico</title>

    <!-- Bootstrap -->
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
        .card-header {
            border-bottom: 1px solid #30363d;
        }
        .table {
            color: #c9d1d9;
        }
        .table thead {
            background-color: #161b22;
        }
        .badge-rol-admin {
            background-color: #1f6feb;
        }
        .badge-rol-docente {
            background-color: #a371f7;
        }
        .badge-rol-estudiante {
            background-color: #238636;
        }
        .badge-estado-activo {
            background-color: #238636;
        }
        .badge-estado-inactivo {
            background-color: #6e7681;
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
                <?php echo $username_admin; ?>
            </span>
            <a href="/sistema-academico/controllers/logoutController.php"
               class="btn btn-outline-secondary btn-sm px-3">
                <i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión
            </a>
        </div>
    </div>
</nav>

<div class="container py-4">

    <!-- Título -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fs-3 mb-0">
            <i class="bi bi-people-fill me-2 text-primary"></i>
            Gestión de usuarios
        </h1>
        <a href="/sistema-academico/views/admin/panel.php"
           class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Volver al panel
        </a>
    </div>

    <!-- Crear usuario -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-person-plus-fill me-2 text-primary"></i>
            Crear nuevo usuario
        </div>
        <div class="card-body">
            <form class="row g-3" method="POST" action="">
                <input type="hidden" name="accion" value="crear">

                <div class="col-md-4">
                    <label class="form-label">Nombre de usuario</label>
                    <input type="text" name="username"
                           class="form-control form-control-sm"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Contraseña</label>
                    <input type="text" name="password"
                           class="form-control form-control-sm"
                           required>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Rol</label>
                    <select name="rol" class="form-select form-select-sm">
                        <option value="ADMIN">ADMIN</option>
                        <option value="DOCENTE">DOCENTE</option>
                        <option value="ESTUDIANTE" selected>ESTUDIANTE</option>
                    </select>
                </div>

                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        <i class="bi bi-save me-1"></i>Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Listado de usuarios -->
    <div class="card">
        <div class="card-header">
            <i class="bi bi-list-ul me-2 text-primary"></i>
            Usuarios registrados
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($usuarios)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="bi bi-info-circle me-2"></i>
                                No hay usuarios registrados.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($usuarios as $u): ?>
                            <?php
                            $rol = $u['rol'];
                            $estado = (int)$u['estado'];

                            $badgeRol = 'badge-rol-estudiante';
                            if ($rol === 'ADMIN')   $badgeRol = 'badge-rol-admin';
                            if ($rol === 'DOCENTE') $badgeRol = 'badge-rol-docente';

                            $badgeEstado = $estado === 1
                                ? 'badge-estado-activo'
                                : 'badge-estado-inactivo';
                            ?>
                            <tr>
                                <td><?php echo (int)$u['id_usuario']; ?></td>
                                <td>
                                    <form method="POST" action="" class="row g-2 align-items-center">
                                        <input type="hidden" name="accion" value="editar">
                                        <input type="hidden" name="id_usuario"
                                               value="<?php echo (int)$u['id_usuario']; ?>">

                                        <div class="col-md-5 col-12 mb-1 mb-md-0">
                                            <input type="text" name="username"
                                                   class="form-control form-control-sm"
                                                   value="<?php echo htmlspecialchars($u['username']); ?>">
                                        </div>

                                        <div class="col-md-3 col-6 mb-1 mb-md-0">
                                            <select name="rol" class="form-select form-select-sm">
                                                <option value="ADMIN" <?php echo $rol === 'ADMIN' ? 'selected' : ''; ?>>ADMIN</option>
                                                <option value="DOCENTE" <?php echo $rol === 'DOCENTE' ? 'selected' : ''; ?>>DOCENTE</option>
                                                <option value="ESTUDIANTE" <?php echo $rol === 'ESTUDIANTE' ? 'selected' : ''; ?>>ESTUDIANTE</option>
                                            </select>
                                        </div>

                                        <div class="col-md-2 col-6 mb-1 mb-md-0">
                                            <select name="estado" class="form-select form-select-sm">
                                                <option value="1" <?php echo $estado === 1 ? 'selected' : ''; ?>>Activo</option>
                                                <option value="0" <?php echo $estado === 0 ? 'selected' : ''; ?>>Inactivo</option>
                                            </select>
                                        </div>

                                        <div class="col-md-2 col-12 text-md-end">
                                            <button type="submit" class="btn btn-outline-primary btn-sm">
                                                <i class="bi bi-save me-1"></i>Guardar
                                            </button>
                                        </div>
                                    </form>
                                </td>
                                <td>
                                    <span class="badge <?php echo $badgeRol; ?>">
                                        <?php echo htmlspecialchars($rol); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge <?php echo $badgeEstado; ?>">
                                        <?php echo $estado === 1 ? 'Activo' : 'Inactivo'; ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <!-- Reset password simple -->
                                    <form method="POST" action="" class="d-inline-flex align-items-center gap-1">
                                        <input type="hidden" name="accion" value="reset_password">
                                        <input type="hidden" name="id_usuario"
                                               value="<?php echo (int)$u['id_usuario']; ?>">
                                        <input type="text" name="nuevo_password"
                                               class="form-control form-control-sm"
                                               placeholder="Nueva contraseña" style="max-width: 150px;">
                                        <button type="submit"
                                                class="btn btn-outline-warning btn-sm">
                                            <i class="bi bi-key me-1"></i>Reset
                                        </button>
                                    </form>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
