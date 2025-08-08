<?php
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $producto = $_POST['producto'];
    $tipo = $_POST['tipo'];
    $cantidad = $_POST['cantidad'];
    $precio = $_POST['precio'];
    $estado = $_POST['estado'];
    $codigo_barras = $_POST['codigo_barras'] ?? null;

    // Procesar imagen
    $nombre_imagen = null;
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        $directorio = "imagenes/";
        $nombre_imagen = uniqid() . "_" . basename($_FILES["imagen"]["name"]);
        $ruta_destino = $directorio . $nombre_imagen;
        move_uploaded_file($_FILES["imagen"]["tmp_name"], $ruta_destino);
    }

    // Validar que el id sea numérico y mayor que 0
    if (is_numeric($id) && $id > 0) {
        if ($nombre_imagen !== null) {
            // Si se subió una nueva imagen, actualizarla
            $stmt = $conexion->prepare("UPDATE productos SET producto=?, tipo=?, cantidad=?, precio=?, estado=?, codigo_barras=?, imagen=? WHERE id=?");
            $stmt->bind_param("ssidsssi", $producto, $tipo, $cantidad, $precio, $estado, $codigo_barras, $nombre_imagen, $id);
        } else {
            // Si no, obtener la imagen actual
            $stmt_img = $conexion->prepare("SELECT imagen FROM productos WHERE id=?");
            $stmt_img->bind_param("i", $id);
            $stmt_img->execute();
            $stmt_img->bind_result($imagen_actual);
            $stmt_img->fetch();
            $stmt_img->close();
            if (empty($imagen_actual)) {
                // Si no tiene imagen, asignar 'no disponible.jpeg'
                $stmt = $conexion->prepare("UPDATE productos SET producto=?, tipo=?, cantidad=?, precio=?, estado=?, codigo_barras=?, imagen=? WHERE id=?");
                $img_default = 'no disponible.jpeg';
                $stmt->bind_param("ssidsssi", $producto, $tipo, $cantidad, $precio, $estado, $codigo_barras, $img_default, $id);
            } else {
                $stmt = $conexion->prepare("UPDATE productos SET producto=?, tipo=?, cantidad=?, precio=?, estado=?, codigo_barras=? WHERE id=?");
                $stmt->bind_param("ssidssi", $producto, $tipo, $cantidad, $precio, $estado, $codigo_barras, $id);
            }
        }
        $stmt->execute();
        $stmt->close();
        header("Location: inventario.php");
        exit;
    } else {
        echo '<p style="color:red;text-align:center;margin-top:2rem;">ID de producto no proporcionado o no válido.</p>';
        echo '<p style="text-align:center;"><a href="inventario.php">Volver al inventario</a></p>';
        exit;
    }
}

header("Location: inventario.php");
exit;
