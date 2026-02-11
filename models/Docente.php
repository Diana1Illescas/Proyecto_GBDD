<?php
// models/Docente.php
require_once __DIR__ . '/../config/conexion.php';

class Docente
{
    private $conn;

    public function __construct()
    {
        $this->conn = getConnection();
    }

    public function obtenerPeriodoActivo()
    {
        $sql  = "SELECT TOP 1 id_periodo, nombre 
                 FROM periodos 
                 WHERE estado = 1 
                 ORDER BY id_periodo DESC";
        $stmt = sqlsrv_query($this->conn, $sql);

        if ($stmt === false) {
            return null;
        }

        $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
        sqlsrv_free_stmt($stmt);
        return $row ?: null;
    }

    public function listarCursosAsignados($id_docente)
    {
        $sql = "
            SELECT 
                dc.id_docente_curso,
                c.id_curso,
                c.nombre,
                c.descripcion,
                dc.estado,
                dc.fecha_asignacion
            FROM docente_curso dc
            INNER JOIN cursos c ON c.id_curso = dc.id_curso
            WHERE dc.id_docente = ?
              AND dc.estado = 1
              AND c.estado = 1
            ORDER BY c.nombre ASC
        ";

        $stmt = sqlsrv_query($this->conn, $sql, [$id_docente]);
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

    // Estudiantes matriculados en un curso, filtrado por periodo activo (si existe)
    public function listarEstudiantesPorCurso($id_curso, $id_periodo = null)
    {
        $params = [$id_curso];
        $filtroPeriodo = "";

        if (!empty($id_periodo)) {
            $filtroPeriodo = " AND m.id_periodo = ? ";
            $params[] = $id_periodo;
        }

        $sql = "
            SELECT
                e.id_estudiante,
                e.cedula,
                CONCAT(e.apellidos,' ',e.nombres) AS estudiante,
                m.id_matricula,
                mc.id_matricula_curso,
                m.id_periodo,
                m.periodo,
                mc.estado AS estado_materia,
                c.nombre AS curso
            FROM matricula_curso mc
            INNER JOIN matriculas m ON m.id_matricula = mc.id_matricula
            INNER JOIN estudiantes e ON e.id_estudiante = m.id_estudiante
            INNER JOIN cursos c ON c.id_curso = mc.id_curso
            WHERE mc.id_curso = ?
              AND m.estado = 1
              $filtroPeriodo
            ORDER BY e.apellidos, e.nombres
        ";

        $stmt = sqlsrv_query($this->conn, $sql, $params);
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
}
