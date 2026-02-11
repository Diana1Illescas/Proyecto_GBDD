<?php
// controllers/calificacionesController.php
session_start();

if (!isset($_SESSION['id_usuario']) || ($_SESSION['rol'] ?? '') !== 'DOCENTE') {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

if (empty($_SESSION['id_docente'])) {
    die("Tu usuario no está vinculado a un registro de docente (id_docente).");
}

require_once __DIR__ . '/../models/Calificacion.php';

$model = new Calificacion();

$id_docente = (int)$_SESSION['id_docente'];
$usuario_docente = $_SESSION['username'] ?? 'DOCENTE';
$ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

$accion = $_GET['action'] ?? 'index';

$periodoActivo = $model->obtenerPeriodoActivo();
$id_periodo_activo = $periodoActivo['id_periodo'] ?? null;

switch ($accion) {

    case 'index':
        $cursos = $model->listarCursosDelDocente($id_docente);
        $id_curso = (int)($_GET['curso'] ?? 0);

        $estudiantes = [];
        if ($id_curso > 0) {
            $estudiantes = $model->listarEstudiantesParaCalificar($id_docente, $id_curso, $id_periodo_activo);
        }

        require __DIR__ . '/../views/docente/calificaciones.php';
        exit;

    case 'guardar':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /sistema-academico/controllers/calificacionesController.php?action=index');
            exit;
        }

        $id_curso = (int)($_POST['id_curso'] ?? 0);
        $notas = $_POST['notas'] ?? [];

        $resp = $model->guardarLote($id_docente, $id_curso, $notas, $usuario_docente, $ip);

        $_SESSION['flash_message'] = $resp['ok']
            ? "Calificaciones guardadas: " . (int)($resp['guardadas'] ?? 0)
            : ("Error: " . ($resp['msg'] ?? 'No se pudo guardar.'));

        header('Location: /sistema-academico/controllers/calificacionesController.php?action=index&curso=' . $id_curso);
        exit;

    default:
        header('Location: /sistema-academico/controllers/calificacionesController.php?action=index');
        exit;
}
