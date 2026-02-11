<?php
// controllers/docenteController.php
session_start();

if (!isset($_SESSION['id_usuario']) || ($_SESSION['rol'] ?? '') !== 'DOCENTE') {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

if (empty($_SESSION['id_docente'])) {
    die("Tu usuario no está vinculado a un registro de docente (id_docente). Debes asignar usuarios.id_docente.");
}

require_once __DIR__ . '/../models/Docente.php';

$model = new Docente();
$action = $_GET['action'] ?? 'cursos';

$id_docente = (int)$_SESSION['id_docente'];

$periodoActivo = $model->obtenerPeriodoActivo();
$id_periodo_activo = $periodoActivo['id_periodo'] ?? null;

switch ($action) {

    case 'cursos':
        $cursos = $model->listarCursosAsignados($id_docente);
        require __DIR__ . '/../views/docente/misCursos.php';
        exit;

    case 'estudiantes':
        $id_curso = (int)($_GET['curso'] ?? 0);
        if ($id_curso <= 0) {
            header('Location: /sistema-academico/controllers/docenteController.php?action=cursos');
            exit;
        }

        $cursos = $model->listarCursosAsignados($id_docente);
        $estudiantes = $model->listarEstudiantesPorCurso($id_curso, $id_periodo_activo);

        require __DIR__ . '/../views/docente/estudiantesCurso.php';
        exit;

    default:
        header('Location: /sistema-academico/controllers/docenteController.php?action=cursos');
        exit;
}
