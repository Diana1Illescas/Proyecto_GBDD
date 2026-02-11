<?php
// controllers/matriculasController.php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'ADMIN') {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

require_once __DIR__ . '/../models/Matricula.php';

$model         = new Matricula();
$accion        = $_GET['action'] ?? '';
$usuario_admin = $_SESSION['username'] ?? 'ADMIN';
$ip            = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

switch ($accion) {

    case 'crear':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $id_estudiante = intval($_POST['id_estudiante'] ?? 0);
            $id_carrera    = intval($_POST['id_carrera'] ?? 0);
            $id_periodo    = intval($_POST['id_periodo'] ?? 0);
            $cursos        = $_POST['cursos'] ?? [];

            $resp = $model->crearMatriculaCompleta(
                $id_estudiante,
                $id_carrera,
                $id_periodo,
                $cursos,
                $usuario_admin,
                $ip
            );

            $_SESSION['flash_message'] = $resp['ok']
                ? 'Matrícula creada correctamente (ID: ' . $resp['id_matricula'] . ').'
                : 'Error: ' . ($resp['msg'] ?? 'No se pudo crear la matrícula.');

            header('Location: /sistema-academico/views/admin/matriculas.php');
            exit;
        }
        break;

    case 'verMaterias':
        $id_matricula = intval($_GET['id'] ?? 0);
        $resp = $model->materiasPorMatricula($id_matricula);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($resp);
        exit;

    case 'anular':
        $id_matricula = intval($_GET['id'] ?? 0);

        $resp = $model->anular($id_matricula, $usuario_admin, $ip);

        $_SESSION['flash_message'] = $resp['ok']
            ? 'Matrícula anulada correctamente.'
            : 'Error al anular: ' . ($resp['msg'] ?? 'Error');

        header('Location: /sistema-academico/views/admin/matriculas.php');
        exit;

    default:
        header('Location: /sistema-academico/views/admin/matriculas.php');
        exit;
}
