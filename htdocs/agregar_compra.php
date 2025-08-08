<?php
header('Content-Type: application/json');
require 'conexion.php';

// Validar datos recibidos
$producto_id = isset($_POST['producto']) ? intval($_POST['producto']) : 0;
$cantidad = isset($_POST['cantidad']) ? intval($_POST['cantidad']) : 0;
$costo_compra = isset($_POST['costo_compra']) ? floatval($_POST['costo_compra']) : 0;
$costo_venta = isset($_POST['costo_venta']) ? floatval($_POST['costo_venta']) : 0;
$proveedor = isset($_POST['proveedor']) ? trim($_POST['proveedor']) : '';
$fecha = isset($_POST['fecha']) ? $_POST['fecha'] : date('Y-m-d');

if (!$producto_id || $cantidad <= 0 || $costo_compra < 0 || $costo_venta < 0 || $costo_venta < $costo_compra) {
    echo json_encode(['status'=>'error','msg'=>'Datos inválidos.']);
    exit;
}

// Calcular utilidades
$utilidad_u = $costo_venta - $costo_compra;
$utilidad_total = $utilidad_u * $cantidad;

$conexion->begin_transaction();
try {
    // 1. Insertar en compras (cabecera)
    $stmt = $conexion->prepare("INSERT INTO compras (proveedor, fecha) VALUES (?, ?)");
    $stmt->bind_param('ss', $proveedor, $fecha);
    $stmt->execute();
    $compra_id = $conexion->insert_id;

    // 2. Insertar en detalle_compras
    $stmt2 = $conexion->prepare("INSERT INTO detalle_compras (compra_id, producto_id, cantidad, costo_compra, costo_venta, utilidad_unitaria, utilidad_total) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt2->bind_param('iiidddd', $compra_id, $producto_id, $cantidad, $costo_compra, $costo_venta, $utilidad_u, $utilidad_total);
    $stmt2->execute();

    // 3. Actualizar stock en productos
    $stmt3 = $conexion->prepare("UPDATE productos SET cantidad = cantidad + ? WHERE id = ?");
    $stmt3->bind_param('ii', $cantidad, $producto_id);
    $stmt3->execute();

    $conexion->commit();
    echo json_encode(['status'=>'ok']);
} catch (Exception $e) {
    $conexion->rollback();
    echo json_encode(['status'=>'error','msg'=>'Error al registrar la compra: '.$e->getMessage()]);
} 