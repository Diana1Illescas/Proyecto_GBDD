<?php
// models/Periodo.php

require_once __DIR__ . '/../config/conexion.php';

class Periodo
{
    private $conn;

    public function __construct()
    {
        $this->conn = getConnection();
    }

    public function listar()
    {
        $sql  = "SELECT * FROM periodos ORDER BY id_periodo DESC";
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

    public function crear($nombre, $fecha_inicio, $fecha_fin, $usuario_admin, $ip)
    {
        $sql = "EXEC sp_crear_periodo ?, ?, ?, ?, ?";

        $params = [
            $nombre,
            $fecha_inicio ?: null,
            $fecha_fin ?: null,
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

    public function actualizar($id_periodo, $nombre, $fecha_inicio, $fecha_fin, $usuario_admin, $ip)
    {
        $sql = "EXEC sp_actualizar_periodo ?, ?, ?, ?, ?, ?";

        $params = [
            $id_periodo,
            $nombre,
            $fecha_inicio ?: null,
            $fecha_fin ?: null,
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

    public function cambiarEstado($id_periodo, $estado, $usuario_admin, $ip)
    {
        $sql = "EXEC sp_actualizar_estado_periodo ?, ?, ?, ?";

        $params = [
            $id_periodo,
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
