<?php
// controllers/estudianteMatriculasController.php
session_start();

if (!isset($_SESSION['id_usuario']) || ($_SESSION['rol'] ?? '') !== 'ESTUDIANTE') {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

if (!isset($_SESSION['id_estudiante']) || !$_SESSION['id_estudiante']) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => false, 'msg' => 'Tu usuario no está vinculado a un registro de estudiante (id_estudiante).']);
    exit;
}

require_once __DIR__ . '/../models/EstudiantePortal.php';
$model = new EstudiantePortal();

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'materias':
        $id_matricula = intval($_GET['id'] ?? 0);
        $resp = $model->materiasPorMatricula($id_matricula);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($resp);
        exit;

    default:
        header('Location: /sistema-academico/views/estudiante/misMatriculas.php');
        exit;
}
