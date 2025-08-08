<?php
require 'conexion.php';

$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    echo '<p style="color:red;text-align:center;margin-top:2rem;">ID de cliente no proporcionado o no válido.</p>';
    echo '<p style="text-align:center;"><a href="clientes.php">Volver a clientes</a></p>';
    exit;
}

if (!isset($_GET['confirmar'])) {
    echo 'Falta confirmación';
    exit;
}

$stmt = $conexion->prepare("DELETE FROM clientes WHERE id=?");
$stmt->bind_param("i", $id);
if ($stmt->execute()) {
    echo 'ok';
} else {
    echo 'Error al eliminar';
}
$stmt->close();
exit; 