<?php
// models/EstudiantePortal.php
require_once __DIR__ . '/../config/conexion.php';

class EstudiantePortal
{
    private $conn;

    public function __construct()
    {
        $this->conn = getConnection();
    }

    public function obtenerPeriodoActivo()
    {
        $stmt = sqlsrv_query($this->conn, "EXEC sp_obtener_periodo_activo");
        if ($stmt === false) {
            return ['ok' => false, 'data' => null, 'err' => sqlsrv_errors()];
        }

        $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
        sqlsrv_free_stmt($stmt);

        return ['ok' => true, 'data' => $row ?: null];
    }

    public function listarMatriculas($id_estudiante)
    {
        $stmt = sqlsrv_query($this->conn, "EXEC sp_listar_matriculas_estudiante ?", [intval($id_estudiante)]);
        if ($stmt === false) {
            return ['ok' => false, 'data' => [], 'err' => sqlsrv_errors()];
        }

        $data = [];
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $data[] = $row;
        }
        sqlsrv_free_stmt($stmt);

        return ['ok' => true, 'data' => $data];
    }

    public function materiasPorMatricula($id_matricula)
    {
        $stmt = sqlsrv_query($this->conn, "EXEC sp_listar_materias_por_matricula ?", [intval($id_matricula)]);
        if ($stmt === false) {
            return ['ok' => false, 'data' => [], 'err' => sqlsrv_errors()];
        }

        $data = [];
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $data[] = $row;
        }
        sqlsrv_free_stmt($stmt);

        return ['ok' => true, 'data' => $data];
    }
    public function obtenerPerfil($id_estudiante)
{
    $stmt = sqlsrv_query($this->conn, "EXEC sp_obtener_perfil_estudiante ?", [intval($id_estudiante)]);
    if ($stmt === false) {
        return ['ok' => false, 'data' => null, 'err' => sqlsrv_errors()];
    }
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    sqlsrv_free_stmt($stmt);

    return ['ok' => true, 'data' => $row ?: null];
}

public function actualizarContacto($id_estudiante, $correo, $telefono, $usuario, $ip)
{
    $stmt = sqlsrv_query(
        $this->conn,
        "EXEC sp_actualizar_contacto_estudiante ?, ?, ?, ?, ?",
        [intval($id_estudiante), $correo, $telefono, $usuario, $ip]
    );

    if ($stmt === false) {
        return ['ok' => false, 'msg' => print_r(sqlsrv_errors(), true)];
    }
    sqlsrv_free_stmt($stmt);

    return ['ok' => true];
}

}
