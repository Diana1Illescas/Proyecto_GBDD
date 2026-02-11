<?php
// models/Calificacion.php
require_once __DIR__ . '/../config/conexion.php';

class Calificacion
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

    public function listarCursosDelDocente($id_docente)
    {
        $sql = "
            SELECT c.id_curso, c.nombre
            FROM docente_curso dc
            INNER JOIN cursos c ON c.id_curso = dc.id_curso
            WHERE dc.id_docente = ?
              AND dc.estado = 1
              AND c.estado = 1
            ORDER BY c.nombre
        ";
        $stmt = sqlsrv_query($this->conn, $sql, [$id_docente]);
        if ($stmt === false) die(print_r(sqlsrv_errors(), true));

        $data = [];
        while ($r = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) $data[] = $r;
        sqlsrv_free_stmt($stmt);
        return $data;
    }

    public function listarEstudiantesParaCalificar($id_docente, $id_curso, $id_periodo = null)
    {
        $sql = "EXEC sp_listar_estudiantes_calificar ?, ?, ?";
        $params = [$id_docente, $id_curso, $id_periodo];

        $stmt = sqlsrv_query($this->conn, $sql, $params);
        if ($stmt === false) die(print_r(sqlsrv_errors(), true));

        $data = [];
        while ($r = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) $data[] = $r;
        sqlsrv_free_stmt($stmt);
        return $data;
    }

    private function validarNota($v)
    {
        if ($v === '' || $v === null) return null;
        $v = str_replace(',', '.', trim((string)$v));
        if (!is_numeric($v)) return null;
        $n = (float)$v;
        // escala 0-10
        if ($n < 0 || $n > 10) return null;
        return $n;
    }

    public function guardarLote($id_docente, $id_curso, $notasPost, $usuario_docente, $ip)
    {
        // $notasPost: notas[id_matricula_curso][nota1|nota2|obs]
        if (!is_array($notasPost) || empty($notasPost)) {
            return ['ok' => false, 'msg' => 'No se recibieron calificaciones.'];
        }

        sqlsrv_begin_transaction($this->conn);

        try {
            $guardadas = 0;

            foreach ($notasPost as $id_matricula_curso => $vals) {
                $id_matricula_curso = (int)$id_matricula_curso;
                if ($id_matricula_curso <= 0) continue;

                $nota1 = $this->validarNota($vals['nota1'] ?? null);
                $nota2 = $this->validarNota($vals['nota2'] ?? null);
                $obs   = trim((string)($vals['obs'] ?? ''));

                // si todo vacío, no guardes
                if ($nota1 === null && $nota2 === null && $obs === '') {
                    continue;
                }

                // ✅ SP nuevo: (id_matricula_curso, id_docente, nota1, nota2, observacion, usuario_docente, ip)
                $sql = "EXEC dbo.sp_guardar_calificacion ?, ?, ?, ?, ?, ?, ?";
                $params = [
                    $id_matricula_curso,
                    (int)$id_docente,
                    $nota1,
                    $nota2,
                    ($obs === '' ? null : $obs),
                    $usuario_docente,
                    $ip
                ];

                $stmt = sqlsrv_query($this->conn, $sql, $params);
                if ($stmt === false) {
                    throw new Exception(print_r(sqlsrv_errors(), true));
                }
                sqlsrv_free_stmt($stmt);

                $guardadas++;
            }

            sqlsrv_commit($this->conn);
            return ['ok' => true, 'guardadas' => $guardadas];

        } catch (Exception $e) {
            sqlsrv_rollback($this->conn);
            return ['ok' => false, 'msg' => $e->getMessage()];
        }
    }
}
