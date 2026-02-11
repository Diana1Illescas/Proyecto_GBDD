<?php
// models/Matricula.php
require_once __DIR__ . '/../config/conexion.php';

class Matricula
{
    private $conn;

    public function __construct()
    {
        $this->conn = getConnection();
        if (!$this->conn) {
            die("No se pudo obtener conexión a SQL Server.");
        }
    }

    public function listarAdmin()
    {
        $sql  = "EXEC sp_listar_matriculas_admin";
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

    public function listarCursosPorCarrera($id_carrera)
    {
        $id_carrera = intval($id_carrera);
        if ($id_carrera <= 0) return [];

        $sql    = "EXEC sp_listar_cursos_por_carrera ?";
        $params = [$id_carrera];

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

    public function crearMatriculaCompleta($id_estudiante, $id_carrera, $id_periodo, $cursosSeleccionados, $usuario_admin, $ip)
    {
        $id_estudiante = intval($id_estudiante);
        $id_carrera    = intval($id_carrera);
        $id_periodo    = intval($id_periodo);

        if ($id_estudiante <= 0 || $id_carrera <= 0 || $id_periodo <= 0) {
            return ['ok' => false, 'msg' => 'Debe seleccionar Estudiante, Carrera y Período.'];
        }

        if (!is_array($cursosSeleccionados) || count($cursosSeleccionados) === 0) {
            return ['ok' => false, 'msg' => 'Debe seleccionar al menos un curso.'];
        }

        // Limpia cursos (evita strings raros y duplicados)
        $cursosLimpios = [];
        foreach ($cursosSeleccionados as $id_curso) {
            $id_curso = intval($id_curso);
            if ($id_curso > 0) $cursosLimpios[$id_curso] = true;
        }
        $cursosLimpios = array_keys($cursosLimpios);

        if (count($cursosLimpios) === 0) {
            return ['ok' => false, 'msg' => 'Cursos inválidos.'];
        }

        if (!sqlsrv_begin_transaction($this->conn)) {
            return ['ok' => false, 'msg' => 'No se pudo iniciar la transacción.'];
        }

        try {
            // 1) Cabecera: debe DEVOLVER id_matricula (SELECT id_matricula AS id_matricula)
            $sqlCab    = "EXEC sp_crear_matricula_cabecera ?, ?, ?, ?, ?";
            $paramsCab = [$id_estudiante, $id_carrera, $id_periodo, $usuario_admin, $ip];

            $stmtCab = sqlsrv_query($this->conn, $sqlCab, $paramsCab);
            if ($stmtCab === false) {
                throw new Exception(print_r(sqlsrv_errors(), true));
            }

            $row = sqlsrv_fetch_array($stmtCab, SQLSRV_FETCH_ASSOC);
            sqlsrv_free_stmt($stmtCab);

            $id_matricula = intval($row['id_matricula'] ?? 0);
            if ($id_matricula <= 0) {
                throw new Exception("sp_crear_matricula_cabecera no devolvió id_matricula. Revisa que haga: SELECT @id_matricula AS id_matricula;");
            }

            // 2) Detalle: agrega cursos
            $sqlDet = "EXEC sp_agregar_curso_a_matricula ?, ?";
            foreach ($cursosLimpios as $id_curso) {
                $stmtDet = sqlsrv_query($this->conn, $sqlDet, [$id_matricula, $id_curso]);
                if ($stmtDet === false) {
                    throw new Exception(print_r(sqlsrv_errors(), true));
                }
                sqlsrv_free_stmt($stmtDet);
            }

            // 3) Auditoría resumida (OPCIONAL)
            // Recomendación: si tus SP ya registran auditoría, comenta este bloque.
            $detalle = "Matrícula ID $id_matricula: se agregaron " . count($cursosLimpios) . " curso(s).";
            $sqlAud  = "
                INSERT INTO auditoria (usuario, rol, accion, detalle, modulo, tabla_afectada, id_registro, ip)
                VALUES (?, 'ADMIN', 'MATRICULA_COMPLETA', ?, 'Matrículas', 'matricula_curso', ?, ?)
            ";
            $stmtAud = sqlsrv_query($this->conn, $sqlAud, [$usuario_admin, $detalle, $id_matricula, $ip]);
            if ($stmtAud === false) {
                throw new Exception(print_r(sqlsrv_errors(), true));
            }
            sqlsrv_free_stmt($stmtAud);

            sqlsrv_commit($this->conn);
            return ['ok' => true, 'id_matricula' => $id_matricula];

        } catch (Exception $e) {
            sqlsrv_rollback($this->conn);
            return ['ok' => false, 'msg' => $e->getMessage()];
        }
    }
    public function materiasPorMatricula($id_matricula)
{
    $sql = "EXEC sp_listar_materias_por_matricula ?";
    $stmt = sqlsrv_query($this->conn, $sql, [intval($id_matricula)]);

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

public function anular($id_matricula, $usuario_admin, $ip)
{
    $sql = "EXEC sp_anular_matricula ?, ?, ?";
    $params = [intval($id_matricula), $usuario_admin, $ip];

    $stmt = sqlsrv_query($this->conn, $sql, $params);
    if ($stmt === false) {
        return ['ok' => false, 'msg' => print_r(sqlsrv_errors(), true)];
    }
    sqlsrv_free_stmt($stmt);
    return ['ok' => true];
}

public function editarDetalle($id_matricula, $cursosSeleccionados, $usuario_admin, $ip)
{
    if (empty($cursosSeleccionados)) {
        return ['ok' => false, 'msg' => 'Debes seleccionar al menos 1 materia.'];
    }

    sqlsrv_begin_transaction($this->conn);

    try {
        // 1) borrar detalle
        $stmtReset = sqlsrv_query($this->conn, "EXEC sp_reemplazar_detalle_matricula ?, ?, ?", [
            intval($id_matricula),
            $usuario_admin,
            $ip
        ]);

        if ($stmtReset === false) {
            throw new Exception(print_r(sqlsrv_errors(), true));
        }
        sqlsrv_free_stmt($stmtReset);

        // 2) reinsertar detalle
        foreach ($cursosSeleccionados as $id_curso) {
            $id_curso = intval($id_curso);
            if ($id_curso <= 0) continue;

            $stmtDet = sqlsrv_query($this->conn, "EXEC sp_agregar_curso_a_matricula ?, ?", [
                intval($id_matricula),
                $id_curso
            ]);

            if ($stmtDet === false) {
                throw new Exception(print_r(sqlsrv_errors(), true));
            }
            sqlsrv_free_stmt($stmtDet);
        }

        sqlsrv_commit($this->conn);
        return ['ok' => true];

    } catch (Exception $e) {
        sqlsrv_rollback($this->conn);
        return ['ok' => false, 'msg' => $e->getMessage()];
    }
}

}
