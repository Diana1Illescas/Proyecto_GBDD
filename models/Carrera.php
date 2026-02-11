<?php

class Carrera
{
    private $conn;

    public function __construct()
    {
        require_once __DIR__ . '/../config/conexion.php';
        $this->conn = getConnection(); // usa la misma función que Estudiante
    }

    public function listar()
    {
        $sql = "SELECT * FROM carreras ORDER BY id_carrera DESC";
        $stmt = sqlsrv_query($this->conn, $sql);

        if ($stmt === false) {
            die(print_r(sqlsrv_errors(), true));
        }

        $data = [];
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $data[] = $row;
        }

        return $data;
    }

    public function crear($nombre, $duracion_semestres, $usuario_admin, $ip)
    {
        $sql = "EXEC sp_crear_carrera ?, ?, ?, ?";

        $params = [
            $nombre,
            $duracion_semestres,
            $usuario_admin,
            $ip
        ];

        $stmt = sqlsrv_query($this->conn, $sql, $params);

        if ($stmt === false) {
            die(print_r(sqlsrv_errors(), true));
        }

        return true;
    }

    public function cambiarEstado($id_carrera, $estado, $usuario_admin, $ip)
    {
        $sql = "EXEC sp_actualizar_estado_carrera ?, ?, ?, ?";

        $params = [
            $id_carrera,
            $estado,
            $usuario_admin,
            $ip
        ];

        $stmt = sqlsrv_query($this->conn, $sql, $params);

        if ($stmt === false) {
            die(print_r(sqlsrv_errors(), true));
        }

        return true;
    }
}
