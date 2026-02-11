<?php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'ADMIN') {
    http_response_code(401);
    echo json_encode(['ok' => false, 'msg' => 'No autorizado']);
    exit;
}

require_once __DIR__ . '/../models/Matricula.php';

$id_carrera = intval($_GET['id_carrera'] ?? 0);

$model = new Matricula();
$cursos = ($id_carrera > 0) ? $model->listarCursosPorCarrera($id_carrera) : [];

header('Content-Type: application/json; charset=utf-8');
echo json_encode(['ok' => true, 'cursos' => $cursos]);
