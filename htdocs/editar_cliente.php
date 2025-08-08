<?php
require 'conexion.php';

// Obtener datos del cliente
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
} else {
    $id = $_GET['id'] ?? null;
}
if (!$id || !is_numeric($id)) {
    echo '<p style="color:red;text-align:center;margin-top:2rem;">ID de cliente no proporcionado o no válido.</p>';
    echo '<p style="text-align:center;"><a href="clientes.php">Volver a clientes</a></p>';
    exit;
}

// Si se envió el formulario, actualizar datos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $apellido = $_POST['apellido'] ?? '';
    $cedula = $_POST['cedula'] ?? '';
    $direccion = $_POST['direccion'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $correo = $_POST['correo'] ?? '';

    $stmt = $conexion->prepare("UPDATE clientes SET nombre=?, apellido=?, cedula=?, direccion=?, telefono=?, correo=? WHERE id=?");
    $stmt->bind_param("ssssssi", $nombre, $apellido, $cedula, $direccion, $telefono, $correo, $id);
    if ($stmt->execute()) {
        echo 'ok';
    } else {
        echo 'Error al actualizar';
    }
    $stmt->close();
    exit;
}

// Obtener datos actuales del cliente
$stmt = $conexion->prepare("SELECT nombre, apellido, cedula, direccion, telefono, correo FROM clientes WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($nombre, $apellido, $cedula, $direccion, $telefono, $correo);
$stmt->fetch();
$stmt->close();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Cliente</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; }
        .form-container { max-width: 500px; margin: 3rem auto; background: #fff; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        h2 { text-align: center; color: #1b4332; }
        label { display: block; margin-top: 1rem; color: #333; }
        input { width: 100%; padding: 0.5rem; border-radius: 6px; border: 1px solid #ccc; margin-top: 0.3rem; }
        button { margin-top: 1.5rem; width: 100%; background: #2d6a4f; color: white; border: none; padding: 0.8rem; border-radius: 6px; font-size: 1rem; cursor: pointer; }
        button:hover { background: #1b4332; }
        a { display: block; text-align: center; margin-top: 1rem; color: #2d6a4f; text-decoration: none; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Editar Cliente</h2>
        <form method="POST">
            <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
            <label>Nombre
                <input type="text" name="nombre" value="<?= htmlspecialchars($nombre) ?>" required>
            </label>
            <label>Apellido
                <input type="text" name="apellido" value="<?= htmlspecialchars($apellido) ?>" required>
            </label>
            <label>Cédula
                <input type="text" name="cedula" value="<?= htmlspecialchars($cedula) ?>" required>
            </label>
            <label>Dirección
                <input type="text" name="direccion" value="<?= htmlspecialchars($direccion) ?>">
            </label>
            <label>Teléfono
                <input type="text" name="telefono" value="<?= htmlspecialchars($telefono) ?>">
            </label>
            <label>Correo
                <input type="email" name="correo" value="<?= htmlspecialchars($correo) ?>">
            </label>
            <button type="submit">Guardar cambios</button>
        </form>
        <a href="clientes.php">Volver a clientes</a>
    </div>
</body>
</html> 