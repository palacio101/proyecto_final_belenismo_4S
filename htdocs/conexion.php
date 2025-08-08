<?php

$host = "sql210.infinityfree.com";
$usuario = "if0_38986196";
$password = "Ma6333654";
$baseDatos = "if0_38986196_login";
$conexion = new mysqli($host, $usuario, $password, $baseDatos);

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8");


?>