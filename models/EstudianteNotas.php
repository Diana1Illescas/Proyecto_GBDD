<?php
// models/EstudianteNotas.php
require_once __DIR__ . '/../config/conexion.php';

class EstudianteNotas
{
    private $conn;

    public function __construct()
    {
        $this->conn = getConnection();
    }

    public function obtenerPeriodoActivo()
    {
        $sql  = "SELECT TOP 1 id_periodo, nombre FROM periodos WHERE estado=1 ORDER BY id_periodo DESC";
        $stmt = sqlsrv_query($this->conn, $sql);
        if ($stmt === false) return null;

        $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
        sqlsrv_free_stmt($stmt);
        return $row ?: null;
    }

    public function misNotas($id_estudiante, $id_periodo = null)
    {
        $sql = "EXEC sp_mis_notas_estudiante ?, ?";
        $stmt = sqlsrv_query($this->conn, $sql, [$id_estudiante, $id_periodo]);
        if ($stmt === false) die(print_r(sqlsrv_errors(), true));

        $data = [];
        while ($r = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) $data[] = $r;
        sqlsrv_free_stmt($stmt);
        return $data;
    }
}
