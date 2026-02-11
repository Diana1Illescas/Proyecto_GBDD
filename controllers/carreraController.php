<?php
session_start();

// Solo ADMIN
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'ADMIN') {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

require_once __DIR__ . '/../models/Carrera.php';
require_once __DIR__ . '/../config/conexion.php';

$carreraModel = new Carrera();

$accion        = $_GET['action'] ?? '';
$usuario_admin = $_SESSION['username'] ?? 'ADMIN';
$ip            = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

switch ($accion) {

    case 'crear':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre             = trim($_POST['nombre'] ?? '');
            $duracion_semestres = intval($_POST['duracion_semestres'] ?? 0);

            if ($nombre === '' || $duracion_semestres <= 0) {
                $_SESSION['flash_message'] = 'Debes ingresar un nombre y una duración válida.';
                header('Location: /sistema-academico/views/admin/carreras.php');
                exit;
            }

            $ok = $carreraModel->crear(
                $nombre,
                $duracion_semestres,
                $usuario_admin,
                $ip
            );

            $_SESSION['flash_message'] = $ok
                ? 'Carrera registrada correctamente.'
                : 'Error al registrar la carrera.';

            header('Location: /sistema-academico/views/admin/carreras.php');
            exit;
        }
        break;

    case 'cambiarEstado':
        $id_carrera = intval($_GET['id'] ?? 0);
        $estado     = intval($_GET['estado'] ?? 0); // 0 o 1

        if ($id_carrera <= 0) {
            $_SESSION['flash_message'] = 'Carrera no válida.';
            header('Location: /sistema-academico/views/admin/carreras.php');
            exit;
        }

        $ok = $carreraModel->cambiarEstado(
            $id_carrera,
            $estado,
            $usuario_admin,
            $ip
        );

        $_SESSION['flash_message'] = $ok
            ? 'Estado de la carrera actualizado.'
            : 'Error al cambiar el estado de la carrera.';

        header('Location: /sistema-academico/views/admin/carreras.php');
        exit;

    default:
        header('Location: /sistema-academico/views/admin/carreras.php');
        exit;
}
