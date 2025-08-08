<?php
header('Content-Type: application/json');
require 'conexion.php';

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$cantidad = isset($_POST['cantidad']) ? intval($_POST['cantidad']) : 0;
$costo_compra = isset($_POST['costo_compra']) ? floatval($_POST['costo_compra']) : 0;
$costo_venta = isset($_POST['costo_venta']) ? floatval($_POST['costo_venta']) : 0;
$proveedor = isset($_POST['proveedor']) ? trim($_POST['proveedor']) : '';
$fecha = isset($_POST['fecha']) ? $_POST['fecha'] : date('Y-m-d');

if (!$id || $cantidad <= 0 || $costo_compra < 0 || $costo_venta < 0 || $costo_venta < $costo_compra) {
    echo json_encode(['status'=>'error','msg'=>'Datos inválidos.']);
    exit;
}

// Buscar datos actuales para ajustar stock
$stmt = $conexion->prepare("SELECT producto_id, cantidad, compra_id FROM detalle_compras WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if (!$row = $res->fetch_assoc()) {
    echo json_encode(['status'=>'error','msg'=>'Compra no encontrada.']);
    exit;
}
$producto_id = $row['producto_id'];
$cantidad_anterior = $row['cantidad'];
$compra_id = $row['compra_id'];

$utilidad_u = $costo_venta - $costo_compra;
$utilidad_total = $utilidad_u * $cantidad;

$conexion->begin_transaction();
try {
    // 1. Actualizar detalle_compras
    $stmt2 = $conexion->prepare("UPDATE detalle_compras SET cantidad=?, costo_compra=?, costo_venta=?, utilidad_unitaria=?, utilidad_total=? WHERE id=?");
    $stmt2->bind_param('iddddi', $cantidad, $costo_compra, $costo_venta, $utilidad_u, $utilidad_total, $id);
    $stmt2->execute();

    // 2. Actualizar compras (cabecera)
    $stmt3 = $conexion->prepare("UPDATE compras SET proveedor=?, fecha=? WHERE id=?");
    $stmt3->bind_param('ssi', $proveedor, $fecha, $compra_id);
    $stmt3->execute();

    // 3. Ajustar stock en productos
    $diferencia = $cantidad - $cantidad_anterior;
    $stmt4 = $conexion->prepare("UPDATE productos SET cantidad = cantidad + ? WHERE id = ?");
    $stmt4->bind_param('ii', $diferencia, $producto_id);
    $stmt4->execute();

    $conexion->commit();
    echo json_encode(['status'=>'ok']);
} catch (Exception $e) {
    $conexion->rollback();
    echo json_encode(['status'=>'error','msg'=>'Error al editar la compra: '.$e->getMessage()]);
} 