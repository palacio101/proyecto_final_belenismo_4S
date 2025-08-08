<?php
require 'conexion.php';

// Validar datos recibidos
$nombre = $_POST['nombre'] ?? '';
$apellido = $_POST['apellido'] ?? '';
$cedula = $_POST['cedula'] ?? '';
$direccion = $_POST['direccion'] ?? '';
$telefono = $_POST['telefono'] ?? '';
$correo = $_POST['correo'] ?? '';

if ($nombre === '' || $apellido === '' || $cedula === '') {
    echo 'Faltan datos obligatorios';
    exit;
}

// Verificar si ya existe un cliente con la misma cédula
$stmt = $conexion->prepare('SELECT id FROM clientes WHERE cedula = ?');
$stmt->bind_param('s', $cedula);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    echo 'cliente existente';
    $stmt->close();
    exit;
}
$stmt->close();

// Insertar nuevo cliente
$stmt = $conexion->prepare('INSERT INTO clientes (nombre, apellido, cedula, direccion, telefono, correo) VALUES (?, ?, ?, ?, ?, ?)');
$stmt->bind_param('ssssss', $nombre, $apellido, $cedula, $direccion, $telefono, $correo);
if ($stmt->execute()) {
    echo 'ok';
} else {
    echo 'Error al agregar';
}
$stmt->close(); 