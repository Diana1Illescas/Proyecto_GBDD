<?php
// controllers/periodoController.php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'ADMIN') {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

require_once __DIR__ . '/../models/Periodo.php';

$periodoModel = new Periodo();

$accion        = $_GET['action'] ?? '';
$usuario_admin = $_SESSION['username'] ?? 'ADMIN';
$ip            = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

switch ($accion) {

    case 'crear':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre       = trim($_POST['nombre'] ?? '');
            $fecha_inicio = $_POST['fecha_inicio'] ?: null;
            $fecha_fin    = $_POST['fecha_fin'] ?: null;

            $ok = $periodoModel->crear($nombre, $fecha_inicio, $fecha_fin, $usuario_admin, $ip);

            $_SESSION['flash_message'] = $ok
                ? 'Período creado correctamente.'
                : 'Error al crear período.';

            header('Location: /sistema-academico/views/admin/periodos.php');
            exit;
        }
        break;

    case 'actualizar':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_periodo   = intval($_POST['id_periodo'] ?? 0);
            $nombre       = trim($_POST['nombre'] ?? '');
            $fecha_inicio = $_POST['fecha_inicio'] ?: null;
            $fecha_fin    = $_POST['fecha_fin'] ?: null;

            $ok = $periodoModel->actualizar($id_periodo, $nombre, $fecha_inicio, $fecha_fin, $usuario_admin, $ip);

            $_SESSION['flash_message'] = $ok
                ? 'Período actualizado correctamente.'
                : 'Error al actualizar período.';

            header('Location: /sistema-academico/views/admin/periodos.php');
            exit;
        }
        break;

    case 'cambiarEstado':
        $id_periodo = intval($_GET['id'] ?? 0);
        $estado     = intval($_GET['estado'] ?? 0);

        $ok = $periodoModel->cambiarEstado($id_periodo, $estado, $usuario_admin, $ip);

        $_SESSION['flash_message'] = $ok
            ? 'Estado del período actualizado.'
            : 'Error al cambiar el estado del período.';

        header('Location: /sistema-academico/views/admin/periodos.php');
        exit;

    default:
        header('Location: /sistema-academico/views/admin/periodos.php');
        exit;
}
