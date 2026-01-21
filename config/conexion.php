<?php

$serverName = "."; // o DESKTOP-XXXX\\SQLEXPRESS
$connectionOptions = [
    "Database" => "BD_Sistema_Academico",
    "Uid" => "sa",
    "PWD" => "sasa",
    "CharacterSet" => "UTF-8"
];

$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}