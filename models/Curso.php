<?php
// models/Curso.php
require_once __DIR__ . '/../config/conexion.php';

class Curso
{
    public static function obtenerTodos()
    {
        $conn = getConnection();

        $sql  = "EXEC sp_listar_cursos";
        $stmt = sqlsrv_query($conn, $sql);

        if ($stmt === false) {
            throw new Exception('Error al listar cursos: ' . print_r(sqlsrv_errors(), true));
        }

        $cursos = [];
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $cursos[] = $row;
        }

        sqlsrv_free_stmt($stmt);
        return $cursos;
    }

    public static function crear($nombre, $descripcion, $usuario_admin, $ip)
    {
        $conn = getConnection();

        $sql = "EXEC sp_crear_curso 
                    @nombre = ?, 
                    @descripcion = ?, 
                    @usuario_admin = ?, 
                    @ip = ?";
        $params = [$nombre, $descripcion, $usuario_admin, $ip];

        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt === false) {
            throw new Exception('Error al crear curso: ' . print_r(sqlsrv_errors(), true));
        }

        sqlsrv_free_stmt($stmt);
        return true;
    }

    public static function obtenerPorId($id_curso)
    {
        $conn = getConnection();

        $sql    = "EXEC sp_obtener_curso_por_id @id_curso = ?";
        $params = [$id_curso];

        $stmt = sqlsrv_query($conn, $sql, $params);
        if ($stmt === false) {
            throw new Exception('Error al obtener curso: ' . print_r(sqlsrv_errors(), true));
        }

        $curso = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
        sqlsrv_free_stmt($stmt);

        return $curso;
    }

    public static function actualizar($id_curso, $nombre, $descripcion, $usuario_admin, $ip)
    {
        $conn = getConnection();

        $sql = "EXEC sp_actualizar_curso 
                    @id_curso = ?, 
                    @nombre = ?, 
                    @descripcion = ?, 
                    @usuario_admin = ?, 
                    @ip = ?";
        $params = [$id_curso, $nombre, $descripcion, $usuario_admin, $ip];

        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt === false) {
            throw new Exception('Error al actualizar curso: ' . print_r(sqlsrv_errors(), true));
        }

        sqlsrv_free_stmt($stmt);
        return true;
    }

    public static function cambiarEstado($id_curso, $nuevo_estado, $usuario_admin, $ip)
    {
        $conn = getConnection();

        $sql = "EXEC sp_cambiar_estado_curso 
                    @id_curso = ?, 
                    @nuevo_estado = ?, 
                    @usuario_admin = ?, 
                    @ip = ?";
        $params = [$id_curso, $nuevo_estado, $usuario_admin, $ip];

        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt === false) {
            throw new Exception('Error al cambiar estado del curso: ' . print_r(sqlsrv_errors(), true));
        }

        sqlsrv_free_stmt($stmt);
        return true;
    }
}
