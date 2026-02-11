<?php
// controllers/asignacionesController.php
session_start();

if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['rol']) || $_SESSION['rol'] !== 'ADMIN') {
    header('Location: /sistema-academico/views/login/login.php');
    exit;
}

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../models/Asignacion.php';

// Función auxiliar para IP
function obtenerIpCliente()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) return $_SERVER['HTTP_CLIENT_IP'];
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) return $_SERVER['HTTP_X_FORWARDED_FOR'];
    return $_SERVER['REMOTE_ADDR'] ?? 'DESCONOCIDA';
}

$usuario_admin = $_SESSION['username'] ?? 'admin';
$ip = obtenerIpCliente();

// Crear nueva asignación
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_docente = $_POST['id_docente'] ?? null;
    $id_curso = $_POST['id_curso'] ?? null;

    if ($id_docente && $id_curso) {
        try {
            Asignacion::crear($id_docente, $id_curso, $usuario_admin, $ip);
            header('Location: /sistema-academico/views/admin/asignaciones.php?msg=asignacion_creada');
            exit;
        } catch (Exception $e) {
            header('Location: /sistema-academico/views/admin/asignaciones.php?error=1');
            exit;
        }
    } else {
        header('Location: /sistema-academico/views/admin/asignaciones.php?error=datos');
        exit;
    }
}

// Cambiar estado (activar/desactivar)
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'toggle') {
    $id = $_GET['id'] ?? null;
    $estado_actual = $_GET['estado'] ?? null;

    if ($id !== null && $estado_actual !== null) {
        $nuevo_estado = $estado_actual == 1 ? 0 : 1;

        try {
            Asignacion::cambiarEstado($id, $nuevo_estado, $usuario_admin, $ip);
            header('Location: /sistema-academico/views/admin/asignaciones.php?msg=estado_actualizado');
            exit;
        } catch (Exception $e) {
            header('Location: /sistema-academico/views/admin/asignaciones.php?error=estado');
            exit;
        }
    } else {
        header('Location: /sistema-academico/views/admin/asignaciones.php?error=param');
        exit;
    }
}
