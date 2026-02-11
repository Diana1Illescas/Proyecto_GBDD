<?php
session_start();

// Solo ADMIN
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'ADMIN') {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

require_once __DIR__ . '/../models/Estudiante.php';
require_once __DIR__ . '/../config/conexion.php';

$estudianteModel = new Estudiante();

$accion = $_GET['action'] ?? '';

$usuario_admin = $_SESSION['username'] ?? 'ADMIN';
$ip            = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

switch ($accion) {

    case 'crear':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cedula    = trim($_POST['cedula'] ?? '');
            $nombres   = trim($_POST['nombres'] ?? '');
            $apellidos = trim($_POST['apellidos'] ?? '');
            $correo    = trim($_POST['correo'] ?? '');
            $telefono  = trim($_POST['telefono'] ?? '');

            $ok = $estudianteModel->crear(
                $cedula,
                $nombres,
                $apellidos,
                $correo,
                $telefono,
                $usuario_admin,
                $ip
            );

            $_SESSION['flash_message'] = $ok
                ? 'Estudiante registrado correctamente.'
                : 'Error al registrar estudiante.';

            header('Location: /sistema-academico/views/admin/estudiantes.php');
            exit;
        }
        break;

    case 'actualizar':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_estudiante = intval($_POST['id_estudiante'] ?? 0);
            $cedula        = trim($_POST['cedula'] ?? '');
            $nombres       = trim($_POST['nombres'] ?? '');
            $apellidos     = trim($_POST['apellidos'] ?? '');
            $correo        = trim($_POST['correo'] ?? '');
            $telefono      = trim($_POST['telefono'] ?? '');

            $ok = $estudianteModel->actualizar(
                $id_estudiante,
                $cedula,
                $nombres,
                $apellidos,
                $correo,
                $telefono,
                $usuario_admin,
                $ip
            );

            $_SESSION['flash_message'] = $ok
                ? 'Estudiante actualizado correctamente.'
                : 'Error al actualizar estudiante.';

            header('Location: /sistema-academico/views/admin/estudiantes.php');
            exit;
        }
        break;

    case 'cambiarEstado':
        $id_estudiante = intval($_GET['id'] ?? 0);
        $estado        = intval($_GET['estado'] ?? 0); // 0 o 1

        $ok = $estudianteModel->cambiarEstado(
            $id_estudiante,
            $estado,
            $usuario_admin,
            $ip
        );

        $_SESSION['flash_message'] = $ok
            ? 'Estado del estudiante actualizado.'
            : 'Error al cambiar el estado del estudiante.';

        header('Location: /sistema-academico/views/admin/estudiantes.php');
        exit;

    default:
        header('Location: /sistema-academico/views/admin/estudiantes.php');
        exit;
}
