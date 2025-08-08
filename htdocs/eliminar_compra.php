<?php
header('Content-Type: application/json');
require 'conexion.php';

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
if (!$id) {
    echo json_encode(['status'=>'error','msg'=>'ID inválido.']);
    exit;
}
// Buscar datos de la compra
$stmt = $conexion->prepare("SELECT producto_id, cantidad, compra_id FROM detalle_compras WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if (!$row = $res->fetch_assoc()) {
    echo json_encode(['status'=>'error','msg'=>'Compra no encontrada.']);
    exit;
}
$producto_id = $row['producto_id'];
$cantidad = $row['cantidad'];
$compra_id = $row['compra_id'];

$conexion->begin_transaction();
try {
    // 1. Eliminar detalle de compra
    $stmt2 = $conexion->prepare("DELETE FROM detalle_compras WHERE id = ?");
    $stmt2->bind_param('i', $id);
    $stmt2->execute();
    // 2. Ajustar stock
    $stmt3 = $conexion->prepare("UPDATE productos SET cantidad = cantidad - ? WHERE id = ?");
    $stmt3->bind_param('ii', $cantidad, $producto_id);
    $stmt3->execute();
    // 3. Si no quedan detalles, eliminar cabecera de compra
    $stmt4 = $conexion->prepare("SELECT COUNT(*) as total FROM detalle_compras WHERE compra_id = ?");
    $stmt4->bind_param('i', $compra_id);
    $stmt4->execute();
    $res4 = $stmt4->get_result();
    $total = $res4->fetch_assoc()['total'];
    if ($total == 0) {
        $stmt5 = $conexion->prepare("DELETE FROM compras WHERE id = ?");
        $stmt5->bind_param('i', $compra_id);
        $stmt5->execute();
    }
    $conexion->commit();
    echo json_encode(['status'=>'ok']);
} catch (Exception $e) {
    $conexion->rollback();
    echo json_encode(['status'=>'error','msg'=>'Error al eliminar la compra: '.$e->getMessage()]);
} 