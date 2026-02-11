<?php
// models/EstudianteCursos.php
require_once __DIR__ . '/../config/conexion.php';

class EstudianteCursos
{
    private $conn;

    public function __construct()
    {
        $this->conn = getConnection();
    }

    public function obtenerPeriodoActivo()
    {
        $sql = "SELECT TOP 1 id_periodo, nombre
                FROM periodos
                WHERE estado = 1
                ORDER BY id_periodo DESC";

        $stmt = sqlsrv_query($this->conn, $sql);
        if ($stmt === false) {
            die(print_r(sqlsrv_errors(), true));
        }

        $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
        sqlsrv_free_stmt($stmt);

        return $row ?: null; // ['id_periodo'=>..., 'nombre'=>...]
    }

    public function obtenerCursosDelPeriodoActivo($id_estudiante)
    {
        $periodo = $this->obtenerPeriodoActivo();
        if (!$periodo) {
            return ['ok' => false, 'msg' => 'No existe un período activo.', 'periodo' => null, 'data' => []];
        }

        $id_periodo = (int)$periodo['id_periodo'];

        $sql = "
            SELECT
                c.id_curso,
                c.nombre AS curso,
                c.descripcion,
                mc.estado AS estado_matricula_curso,
                m.id_matricula,
                m.fecha_matricula
            FROM matriculas m
            INNER JOIN matricula_curso mc ON mc.id_matricula = m.id_matricula
            INNER JOIN cursos c ON c.id_curso = mc.id_curso
            WHERE
                m.id_estudiante = ?
                AND m.id_periodo = ?
                AND m.estado = 1
            ORDER BY c.nombre ASC
        ";

        $stmt = sqlsrv_query($this->conn, $sql, [(int)$id_estudiante, $id_periodo]);
        if ($stmt === false) {
            die(print_r(sqlsrv_errors(), true));
        }

        $data = [];
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $data[] = $row;
        }
        sqlsrv_free_stmt($stmt);

        return ['ok' => true, 'periodo' => $periodo, 'data' => $data];
    }
}
