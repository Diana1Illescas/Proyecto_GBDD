<?php
require_once __DIR__ . '/../config/conexion.php';

class Usuario
{
    public static function login($username, $passwordPlano, $ip)
    {
        $conn = getConnection();

        // ✅ Unificado: el hash lo hace PHP
        $password_hash = md5($passwordPlano);

        $sql = "EXEC sp_login ?, ?, ?";

        $params = [
            [$username,      SQLSRV_PARAM_IN],
            [$password_hash, SQLSRV_PARAM_IN],
            [$ip,            SQLSRV_PARAM_IN],
        ];

        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt === false) {
            return ['ok' => false, 'error' => sqlsrv_errors()];
        }

        $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
        sqlsrv_free_stmt($stmt);

        if (!$row || (int)($row['resultado'] ?? 0) === 0) {
            return ['ok' => false];
        }

        return [
            'ok' => true,
            'id_usuario' => (int)$row['id_usuario'],
            'username' => $row['username'],
            'rol' => $row['rol'],
            'id_estudiante' => $row['id_estudiante'] ?? null,
            'id_docente' => $row['id_docente'] ?? null,
            'must_change_password' => (int)($row['must_change_password'] ?? 0),
        ];
    }
}
