<?php
// controllers/carreraCursoController.php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'ADMIN') {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

require_once __DIR__ . '/../models/CarreraCurso.php';

$model          = new CarreraCurso();
$accion         = $_GET['action'] ?? '';
$usuario_admin  = $_SESSION['username'] ?? 'ADMIN';
$ip             = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

switch ($accion) {

    case 'crear':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_carrera = intval($_POST['id_carrera'] ?? 0);
            $id_curso   = intval($_POST['id_curso'] ?? 0);
            $semestre   = $_POST['semestre'] !== '' ? intval($_POST['semestre']) : null;

            $ok = $model->crear($id_carrera, $id_curso, $semestre, $usuario_admin, $ip);

            $_SESSION['flash_message'] = $ok
                ? 'Curso asignado a la carrera correctamente.'
                : 'Error al asignar curso a la carrera.';

            header('Location: /sistema-academico/views/admin/carrera_curso.php');
            exit;
        }
        break;

    case 'cambiarEstado':
        $id_cc  = intval($_GET['id'] ?? 0);
        $estado = intval($_GET['estado'] ?? 0);

        $ok = $model->cambiarEstado($id_cc, $estado, $usuario_admin, $ip);

        $_SESSION['flash_message'] = $ok
            ? 'Estado de la asignación actualizado.'
            : 'Error al cambiar el estado de la asignación.';

        header('Location: /sistema-academico/views/admin/carrera_curso.php');
        exit;

    default:
        header('Location: /sistema-academico/views/admin/carrera_curso.php');
        exit;
}
