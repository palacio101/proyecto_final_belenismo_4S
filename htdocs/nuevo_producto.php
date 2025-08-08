<?php
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $producto = $_POST['producto'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    $cantidad = isset($_POST['cantidad']) ? (int)$_POST['cantidad'] : 0;
    $precio = isset($_POST['precio']) ? (float)$_POST['precio'] : 0;
    $estado = $_POST['estado'] ?? 'Disponible';
    $codigo_barras = $_POST['codigo_barras'] ?? null;

    // Procesar imagen
    $nombre_imagen = null;
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        $directorio = "imagenes/";
        // Crear nombre único para la imagen
        $nombre_imagen = uniqid() . "_" . basename($_FILES["imagen"]["name"]);
        $ruta_destino = $directorio . $nombre_imagen;
        move_uploaded_file($_FILES["imagen"]["tmp_name"], $ruta_destino);
    }

    if ($producto && $tipo && $cantidad > 0 && $precio >= 0 && $estado) {
        $stmt = $conexion->prepare("INSERT INTO productos (producto, tipo, cantidad, precio, estado, codigo_barras, imagen) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssidsss", $producto, $tipo, $cantidad, $precio, $estado, $codigo_barras, $nombre_imagen);
        $stmt->execute();
        $stmt->close();
    }
}

header("Location: inventario.php");
exit; 
