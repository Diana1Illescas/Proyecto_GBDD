<?php
// models/Asignacion.php
require_once __DIR__ . '/../config/conexion.php';

class Asignacion
{
    public static function obtenerTodas()
    {
        $conn = getConnection();

        $sql  = "EXEC sp_listar_asignaciones";
        $stmt = sqlsrv_query($conn, $sql);

        if ($stmt === false) {
            die(print_r(sqlsrv_errors(), true));
        }

        $data = [];
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $data[] = $row;
        }

        sqlsrv_free_stmt($stmt);
        return $data;
    }

    public static function crear($id_docente, $id_curso, $usuario_admin, $ip)
    {
        $conn = getConnection();

        $sql = "EXEC sp_asignar_curso_docente 
                    @id_docente = ?, 
                    @id_curso = ?, 
                    @usuario_admin = ?, 
                    @ip = ?";
        $params = [$id_docente, $id_curso, $usuario_admin, $ip];

        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt === false) {
            throw new Exception('Error al asignar curso: ' . print_r(sqlsrv_errors(), true));
        }

        sqlsrv_free_stmt($stmt);
        return true;
    }

    public static function cambiarEstado($id_docente_curso, $nuevo_estado, $usuario_admin, $ip)
    {
        $conn = getConnection();

        $sql = "EXEC sp_cambiar_estado_asignacion 
                    @id_docente_curso = ?, 
                    @nuevo_estado = ?, 
                    @usuario_admin = ?, 
                    @ip = ?";
        $params = [$id_docente_curso, $nuevo_estado, $usuario_admin, $ip];

        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt === false) {
            throw new Exception('Error al cambiar estado: ' . print_r(sqlsrv_errors(), true));
        }

        sqlsrv_free_stmt($stmt);
        return true;
    }
}
