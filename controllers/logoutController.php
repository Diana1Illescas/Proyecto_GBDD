<?php
session_start();

$username = $_SESSION['username'] ?? null;
$rol      = $_SESSION['rol'] ?? null;
$id       = $_SESSION['id_usuario'] ?? null;
$ip       = $_SERVER['REMOTE_ADDR'] ?? 'DESCONOCIDA';

// Si quieres auditar el cierre de sesión desde PHP:
if ($username && $rol && $id) {
    require_once __DIR__ . '/../config/conexion.php';
            $conn = getConnection();


    $params = [
        [$username, SQLSRV_PARAM_IN],
        [$rol, SQLSRV_PARAM_IN],
        [$id, SQLSRV_PARAM_IN],
        [$ip, SQLSRV_PARAM_IN],
    ];

    // Ignoramos errores aquí para no romper el logout
    @sqlsrv_query($conn, "EXEC sp_logout ?, ?, ?, ?", $params);
}

session_unset();
session_destroy();

header('Location: /sistema-academico/views/login/login.php');
exit;
