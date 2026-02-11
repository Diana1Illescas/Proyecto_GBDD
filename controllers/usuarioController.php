<?php
// controllers/usuarioController.php
session_start();

// Solo ADMIN puede usar este controlador
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'ADMIN') {
    header("Location: /sistema-academico/views/login/login.php");
    exit;
}

require_once __DIR__ . '/../config/conexion.php';

$conn = getConnection();

$usuario_admin = $_SESSION['username'] ?? 'ADMIN';
$ip            = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

/* ==========================================
   ACCIÓN DESDE FORMULARIO (POST)
========================================== */
$accion = $_POST['accion'] ?? null;

/* ==========================================
   1) CREAR USUARIO
========================================== */
if ($accion === 'crear') {

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $rol      = trim($_POST['rol'] ?? '');

    if ($username === '' || $password === '' || $rol === '') {
        header("Location: /sistema-academico/views/admin/usuarios.php?msg=Faltan+datos&tipo=error");
        exit;
    }

    // ✅ Docente pidió MD5
    $password_hash = md5($password);

    $sql = "EXEC sp_crear_usuario ?, ?, ?, ?, ?";
    $params = [$username, $password_hash, $rol, $usuario_admin, $ip];

    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt === false) {
        header("Location: /sistema-academico/views/admin/usuarios.php?msg=Error+al+crear+usuario&tipo=error");
        exit;
    }

    header("Location: /sistema-academico/views/admin/usuarios.php?msg=Usuario+creado+correctamente&tipo=ok");
    exit;
}

/* ==========================================
   2) RESET PASSWORD (GET)
========================================== */
if (isset($_GET['action']) && $_GET['action'] === 'resetPassword') {

    $id_usuario = intval($_GET['id'] ?? 0);

    if ($id_usuario <= 0) {
        header("Location: /sistema-academico/views/admin/usuarios.php?msg=ID+inválido&tipo=error");
        exit;
    }

    // Generar clave temporal
    $tempPlain = "Tmp" . random_int(100000, 999999);
    $tempHash  = md5($tempPlain);

    $sql = "EXEC dbo.sp_reset_password ?, ?, ?, ?, ?";
    $params = [$id_usuario, $tempHash, $tempPlain, $usuario_admin, $ip];

    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt === false) {
        die("Error Reset Password: " . print_r(sqlsrv_errors(), true));
    }

    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    sqlsrv_free_stmt($stmt);

    if (!isset($row['ok']) || (int)$row['ok'] !== 1) {
        header("Location: /sistema-academico/views/admin/usuarios.php?msg=No+se+pudo+resetear&tipo=error");
        exit;
    }

    // Mostrar contraseña temporal en pantalla
    header("Location: /sistema-academico/views/admin/usuarios.php?msg=Contraseña+temporal:+{$row['temp_password']}&tipo=ok");
    exit;
}

/* ==========================================
   SI NO HAY ACCIÓN, REDIRIGIR
========================================== */
header("Location: /sistema-academico/views/admin/usuarios.php");
exit;
