<?php
// config/conexion.php

function getConnection()
{
    static $conn = null;

    if ($conn !== null) {
        return $conn;
    }

    $serverName = "DESKTOP-3GUB8TR\MSSQLSERVER1";  // o tu instancia, si fuera distinta
    $connectionOptions = [
        "Database" => "BD_Sistema_Academico",
        "Uid"      => "sa",
        "PWD"      => "sa123",
        "CharacterSet" => "UTF-8"
    ];

    $conn = sqlsrv_connect($serverName, $connectionOptions);

    if ($conn === false) {
        die("Error de conexión SQL Server:\n" . print_r(sqlsrv_errors(), true));
    }

    return $conn;
}
