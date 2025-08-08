<?php
require 'conexion.php';

// Permitir tanto GET como POST
$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'POST') {
    $id = $_POST['id'] ?? null;
    $cantidad = isset($_POST['cantidad']) ? (int)$_POST['cantidad'] : null;
} else {
    $id = $_GET['id'] ?? null;
    $cantidad = isset($_GET['cantidad']) ? (int)$_GET['cantidad'] : null;
}

if ($id && $cantidad > 0) {
    // Obtener cantidad actual
    $stmt = $conexion->prepare("SELECT cantidad FROM productos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($cantidad_actual);
    $stmt->fetch();
    $stmt->close();

    if ($cantidad_actual !== null) {
        $nueva_cantidad = $cantidad_actual + $cantidad;
        $stmt = $conexion->prepare("UPDATE productos SET cantidad = ?, estado = 'Disponible' WHERE id = ?");
        $stmt->bind_param("ii", $nueva_cantidad, $id);
        $stmt->execute();
        $stmt->close();
    }
}

header("Location: inventario.php");
exit;

