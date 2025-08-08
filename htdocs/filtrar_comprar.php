<?php
require 'conexion.php';
// Recibir filtros
$fecha_inicio = isset($_POST['fecha_inicio']) ? $_POST['fecha_inicio'] : '';
$fecha_fin = isset($_POST['fecha_fin']) ? $_POST['fecha_fin'] : '';
$proveedor = isset($_POST['proveedor']) ? trim($_POST['proveedor']) : '';

// Construir consulta
$sql = "SELECT d.id, p.producto, d.cantidad, d.costo_compra, d.costo_venta, d.utilidad_total, c.fecha, c.proveedor FROM detalle_compras d JOIN productos p ON d.producto_id = p.id JOIN compras c ON d.compra_id = c.id WHERE 1";
$params = [];
$types = '';
if ($fecha_inicio) {
    $sql .= " AND c.fecha >= ?";
    $params[] = $fecha_inicio;
    $types .= 's';
}
if ($fecha_fin) {
    $sql .= " AND c.fecha <= ?";
    $params[] = $fecha_fin;
    $types .= 's';
}
if ($proveedor) {
    $sql .= " AND c.proveedor LIKE ?";
    $params[] = "%$proveedor%";
    $types .= 's';
}
$sql .= " ORDER BY c.fecha DESC, d.id DESC";
$stmt = $conexion->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$res = $stmt->get_result();
while ($h = $res->fetch_assoc()) {
    echo '<tr>';
    echo '<td>' . htmlspecialchars($h['producto']) . '</td>';
    echo '<td>' . htmlspecialchars($h['cantidad']) . '</td>';
    echo '<td>$' . number_format($h['costo_compra'],2) . '</td>';
    echo '<td>$' . number_format($h['costo_venta'],2) . '</td>';
    echo '<td>$' . number_format($h['utilidad_total'],2) . '</td>';
    echo '<td>' . htmlspecialchars($h['fecha']) . '</td>';
    echo '<td>' . htmlspecialchars($h['proveedor']) . '</td>';
    echo '<td>';
    echo '<button class="btn btn-sm btn-warning btn-editar-compra" data-id="' . $h['id'] . '">Editar</button> ';
    echo '<button class="btn btn-sm btn-danger btn-eliminar-compra" data-id="' . $h['id'] . '">Eliminar</button>';
    echo '</td>';
    echo '</tr>';
}
?> 