<?php
session_start();

// Solo ADMIN
if (!isset($_SESSION['id_usuario']) || ($_SESSION['rol'] ?? '') !== 'ADMIN') {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

require_once __DIR__ . '/../../config/conexion.php';
$conn = getConnection();

$username = htmlspecialchars($_SESSION['username'] ?? 'Administrador');

$sql = "
    SELECT TOP 200
        fecha,
        usuario,
        rol,
        accion,
        modulo,
        detalle,
        ip
    FROM auditoria
    ORDER BY fecha DESC
";

$stmt = sqlsrv_query($conn, $sql);

if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

$rows = [];
while ($r = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $rows[] = $r;
}
sqlsrv_free_stmt($stmt);

// Helpers
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function fmtDate($dt) {
    if ($dt instanceof DateTime) return $dt->format('Y-m-d H:i:s');
    // sqlsrv puede devolver DateTime o string según config
    return h($dt ?? '');
}

function rolBadgeClass($rol) {
    $rol = strtoupper(trim((string)$rol));
    return match ($rol) {
        'ADMIN' => 'bg-primary',
        'DOCENTE' => 'bg-info text-dark',
        'ESTUDIANTE' => 'bg-warning text-dark',
        default => 'bg-success'
    };
}
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auditoría - Sistema Académico</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body{background:#0d1117;color:#c9d1d9}
        .navbar{background:#161b22!important;border-bottom:1px solid #30363d}
        .card{background:#161b22;border:1px solid #30363d}
        h1,h5{color:#e6edf3}
        .text-muted{color:#8b949e!important}
        .table thead th{border-bottom:1px solid #30363d}
        .table tbody td{border-top:1px solid #30363d}
        .table{color:#c9d1d9}
        .table-hover tbody tr:hover{background:#0b1220}
        .badge{font-weight:600; letter-spacing:.3px}
        .mono{font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;}
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold fs-5" href="/sistema-academico/views/admin/panel.php">
            <i class="bi bi-mortarboard-fill me-2"></i> Sistema Académico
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
            <h1 class="mb-1 fw-semibold fs-3">
                <i class="bi bi-shield-check me-2 text-primary"></i> Registros de auditoría
            </h1>
            <div class="text-muted small">Últimos eventos registrados en el sistema.</div>
        </div>
        <a href="/sistema-academico/views/admin/panel.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Volver
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="min-width:160px;">Fecha / Hora</th>
                            <th style="min-width:160px;">Usuario</th>
                            <th style="min-width:120px;">Rol</th>
                            <th style="min-width:220px;">Acción</th>
                            <th style="min-width:160px;">Módulo</th>
                            <th>Detalle</th>
                            <th style="min-width:120px;">IP</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($rows)): ?>
                        <tr>
                            <td colspan="7" class="text-muted text-center py-4">No hay registros todavía.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($rows as $r): ?>
                            <?php
                                $rol = strtoupper(trim((string)($r['rol'] ?? '')));
                                $badgeClass = rolBadgeClass($rol);
                            ?>
                            <tr>
                                <td class="mono"><?= fmtDate($r['fecha'] ?? '') ?></td>
                                <td class="fw-semibold"><?= h($r['usuario'] ?? '') ?></td>

                                <!-- ✅ Columna Rol (separada) -->
                                <td>
                                    <span class="badge <?= $badgeClass ?> px-3 py-2">
                                        <?= h($rol !== '' ? $rol : 'DESCONOCIDO') ?>
                                    </span>
                                </td>

                                <td class="fw-semibold"><?= h($r['accion'] ?? '') ?></td>
                                <td><?= h($r['modulo'] ?? '') ?></td>
                                <td class="text-muted"><?= h($r['detalle'] ?? '') ?></td>
                                <td class="mono"><?= h($r['ip'] ?? '') ?></td>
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
