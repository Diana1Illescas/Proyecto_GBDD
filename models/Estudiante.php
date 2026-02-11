<?php
// models/Estudiante.php
require_once __DIR__ . '/../config/conexion.php';

class Estudiante {

    private $conn;

    public function __construct() {
        $this->conn = getConnection();
    }

    public function listar() {
        $sql  = "SELECT * FROM estudiantes ORDER BY id_estudiante DESC";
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

    public function crear($cedula, $nombres, $apellidos, $correo, $telefono, $usuario_admin, $ip) {

        $sql = "EXEC sp_crear_estudiante ?, ?, ?, ?, ?, ?, ?";

        $params = [
            $cedula,
            $nombres,
            $apellidos,
            $correo,
            $telefono,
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

    public function actualizar($id_estudiante, $cedula, $nombres, $apellidos, $correo, $telefono, $usuario_admin, $ip) {

        $sql = "EXEC sp_actualizar_estudiante ?, ?, ?, ?, ?, ?, ?";

        $params = [
            $id_estudiante,
            $cedula,
            $nombres,
            $apellidos,
            $correo,
            $telefono,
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

    public function cambiarEstado($id_estudiante, $estado, $usuario_admin, $ip) {

        $sql = "EXEC sp_actualizar_estado_estudiante ?, ?, ?, ?";

        $params = [
            $id_estudiante,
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
