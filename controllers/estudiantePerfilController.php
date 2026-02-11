<?php
session_start();

if (!isset($_SESSION['id_usuario']) || ($_SESSION['rol'] ?? '') !== 'ESTUDIANTE') {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

if (!isset($_SESSION['id_estudiante']) || !$_SESSION['id_estudiante']) {
    header('Location: /sistema-academico/views/estudiante/panel.php');
    exit;
}

require_once __DIR__ . '/../models/EstudiantePortal.php';
$model = new EstudiantePortal();

$usuario = $_SESSION['username'] ?? 'ESTUDIANTE';
$ip      = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo   = trim($_POST['correo'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');

    $resp = $model->actualizarContacto((int)$_SESSION['id_estudiante'], $correo, $telefono, $usuario, $ip);

    $_SESSION['flash_message'] = $resp['ok']
        ? 'Perfil actualizado correctamente.'
        : 'Error: ' . ($resp['msg'] ?? 'No se pudo actualizar.');

    header('Location: /sistema-academico/views/estudiante/perfil.php');
    exit;
}

header('Location: /sistema-academico/views/estudiante/perfil.php');
exit;
