<?php
session_start();
require_once __DIR__ . '/../config/conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

$conn = getConnection();
$ip   = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $pass1 = trim($_POST['password1'] ?? '');
    $pass2 = trim($_POST['password2'] ?? '');

    if ($pass1 === '' || $pass2 === '' || $pass1 !== $pass2) {
        $_SESSION['flash_message'] = 'Las contraseñas no coinciden.';
        header('Location: /sistema-academico/views/auth/cambiar_password.php');
        exit;
    }

    $id_usuario = (int)$_SESSION['id_usuario'];
    $usuario    = $_SESSION['username'] ?? 'USER';

    $newHash = md5($pass1);

    $sql = "EXEC dbo.sp_cambiar_password ?, ?, ?, ?";
    $params = [$id_usuario, $newHash, $usuario, $ip];

    $stmt = sqlsrv_query($conn, $sql, $params);
    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    sqlsrv_free_stmt($stmt);

    // ✅ ya no debe forzar cambio
    $_SESSION['must_change_password'] = 0;

    // redirigir por rol
    $rol = $_SESSION['rol'] ?? '';
    if ($rol === 'ADMIN') header('Location: /sistema-academico/views/admin/panel.php');
    elseif ($rol === 'DOCENTE') header('Location: /sistema-academico/views/docente/panel.php');
    else header('Location: /sistema-academico/views/estudiante/panel.php');
    exit;
}
