<?php
session_start();
require_once __DIR__ . '/../models/Usuario.php';

$ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $resultado = Usuario::login($username, $password, $ip);

    if (empty($resultado['ok'])) {
        $_SESSION['error_login'] = 'Usuario o contraseña incorrectos';
        header('Location: /sistema-academico/views/login/login.php');
        exit;
    }

    $_SESSION['id_usuario'] = $resultado['id_usuario'];
    $_SESSION['username']   = $resultado['username'];
    $_SESSION['rol']        = $resultado['rol'];
    $_SESSION['id_estudiante'] = $resultado['id_estudiante'];
    $_SESSION['id_docente'] = $resultado['id_docente'];
    $_SESSION['must_change_password'] = $resultado['must_change_password'];

    // ✅ Obligar cambio de clave si aplica
    if ((int)$_SESSION['must_change_password'] === 1) {
        header('Location: /sistema-academico/views/auth/cambiar_password.php');
        exit;
    }

    if ($_SESSION['rol'] === 'ADMIN') {
        header('Location: /sistema-academico/views/admin/panel.php');
        exit;
    }

    if ($_SESSION['rol'] === 'DOCENTE') {
        header('Location: /sistema-academico/views/docente/panel.php');
        exit;
    }

    header('Location: /sistema-academico/views/estudiante/panel.php');
    exit;
}
