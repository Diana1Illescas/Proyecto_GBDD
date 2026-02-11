<?php
// controllers/cursoController.php
session_start();

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'ADMIN') {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

require_once __DIR__ . '/../models/Curso.php';

$accion = $_GET['accion'] ?? '';

try {
    $usuario_admin = $_SESSION['username'] ?? 'admin';
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'DESCONOCIDA';

    switch ($accion) {

        case 'crear':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $nombre = trim($_POST['nombre'] ?? '');
                $descripcion = trim($_POST['descripcion'] ?? '');

                if ($nombre === '') {
                    header('Location: /sistema-academico/views/admin/cursos.php?error=El+nombre+del+curso+es+obligatorio');
                    exit;
                }

                Curso::crear($nombre, $descripcion, $usuario_admin, $ip);

                header('Location: /sistema-academico/views/admin/cursos.php?success=Curso+creado+correctamente');
                exit;
            }
            break;

        case 'actualizar':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $id_curso   = (int) ($_POST['id_curso'] ?? 0);
                $nombre     = trim($_POST['nombre'] ?? '');
                $descripcion = trim($_POST['descripcion'] ?? '');

                if ($id_curso <= 0 || $nombre === '') {
                    header('Location: /sistema-academico/views/admin/cursos.php?error=Datos+inválidos+al+actualizar');
                    exit;
                }

                Curso::actualizar($id_curso, $nombre, $descripcion, $usuario_admin, $ip);

                header('Location: /sistema-academico/views/admin/cursos.php?success=Curso+actualizado+correctamente');
                exit;
            }
            break;

        case 'cambiar_estado':
            $id_curso = (int) ($_GET['id'] ?? 0);
            $estado   = (int) ($_GET['estado'] ?? 0); // 0 o 1

            if ($id_curso <= 0) {
                header('Location: /sistema-academico/views/admin/cursos.php?error=ID+de+curso+inválido');
                exit;
            }

            $nuevo_estado = $estado === 1 ? 0 : 1; // toggle

            Curso::cambiarEstado($id_curso, $nuevo_estado, $usuario_admin, $ip);

            header('Location: /sistema-academico/views/admin/cursos.php?success=Estado+de+curso+actualizado');
            exit;

        default:
            header('Location: /sistema-academico/views/admin/cursos.php');
            exit;
    }

} catch (Exception $e) {
    $msg = urlencode('Error: ' . $e->getMessage());
    header("Location: /sistema-academico/views/admin/cursos.php?error={$msg}");
    exit;
}
