<?php
// models/CarreraCurso.php

require_once __DIR__ . '/../config/conexion.php';

class CarreraCurso
{
    private $conn;

    public function __construct()
    {
        $this->conn = getConnection();
    }

    public function listar()
    {
        $sql  = "EXEC sp_listar_carrera_curso";
        $stmt = sqlsrv_query($this->conn, $sql);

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

    public function crear($id_carrera, $id_curso, $semestre, $usuario_admin, $ip)
    {
        $sql = "EXEC sp_asignar_curso_carrera ?, ?, ?, ?, ?";

        $params = [
            $id_carrera,
            $id_curso,
            $semestre ?: null,
            $usuario_admin,
            $ip
        ];

        $stmt = sqlsrv_query($this->conn, $sql, $params);

        if ($stmt === false) {
            die(print_r(sqlsrv_errors(), true));
        }

        sqlsrv_free_stmt($stmt);
        return true;
    }

    public function cambiarEstado($id_carrera_curso, $estado, $usuario_admin, $ip)
    {
        $sql = "EXEC sp_cambiar_estado_carrera_curso ?, ?, ?, ?";

        $params = [
            $id_carrera_curso,
            $estado,
            $usuario_admin,
            $ip
        ];

        $stmt = sqlsrv_query($this->conn, $sql, $params);

        if ($stmt === false) {
            die(print_r(sqlsrv_errors(), true));
        }

        sqlsrv_free_stmt($stmt);
        return true;
    }
}
