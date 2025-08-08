<?php
include("conexion.php");

if (isset($_POST['agregar'])) {
    if (!empty($_POST['nombre']) && !empty($_POST['apellido']) &&
        !empty($_POST['cedula']) && !empty($_POST['password'])) {

        $nombre = trim($_POST['nombre']);
        $apellido = trim($_POST['apellido']);
        $cedula = trim($_POST['cedula']);
        $password = trim($_POST['password']);
        // Hashear la contraseña antes de guardar
        $password_hash = password_hash($password, PASSWORD_BCRYPT);
        $email = trim($_POST['email']);

        // Verificar si la cédula ya existe
        $stmt = $conexion->prepare("SELECT id FROM usuario WHERE cedula = ? LIMIT 1");
        $stmt->bind_param("s", $cedula);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            echo '<h3 class="error">La cédula ya está registrada.</h3>';
            $stmt->close();
            $conexion->close();
            exit;
        }
        $stmt->close();

        // Guardar contraseña de forma segura (opcional pero recomendado)
        // $clave = password_hash($clave, PASSWORD_DEFAULT);

        $stmt = $conexion->prepare("INSERT INTO usuario (nombre, apellido, cedula, password, email) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nombre, $apellido, $cedula, $password_hash, $email);

        if ($stmt->execute()) {
            header("Location: usuarios.php?error=1");
        } else {
            echo '<h3 class="error">Error al registrar: ' . $stmt->error . '</h3>';
        }

        $stmt->close();
        $conexion->close();
    } else {
        echo '<h3 class="error">Por favor, completa todos los campos.</h3>';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Agregar Usuario</title>
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      background-color: #f8f9fa;
      color: #333;
    }
    .sidebar {
      display: flex;
      flex-direction: column;
      position: relative;
      width: 250px;
      height: 100vh;
      background-color: #1E696E;
      color: white;
      padding: 20px 0;
      transition: all 0.3s;
    }
    .sidebar-header {
      padding: 0 0 20px;
      border-bottom: 1px solid #0f3639;
      text-align: center;
    }
    .sidebar-header h3 {
      margin-bottom: 10px;
    }
    .sidebar-footer {
      margin-top: auto;
      border-top: 1px solid #0f3639;
      padding-top: 10px;
    }
    .menu-items {
      padding: 20px 0;
    }
    .menu-item {
      padding: 15px 20px;
      transition: all 0.3s;
      cursor: pointer;
      display: flex;
      align-items: center;
    }
    .menu-item a{
      display: flex;
      align-items: center;
      color: white;
      text-decoration: none;
      width: 100%;
      padding: 15px 20px;
      margin: -15px -20px;
    }
    .logout-btn a{
      display: flex;
      align-items: center;
      color: white;
      text-decoration: none;
      width: 100%;
      padding: 15px 20px;
      margin: -15px -20px;
    }
    .logout-btn{
      display: flex;
      align-items: center;
      background-color: #c0392b;
      color: white;
      padding: 15px 20px;
      cursor: pointer;
      transition: all 0.5s;
    }
    .logout-btn:hover{
      background-color: #e74c3c;
    }
    .menu-item:hover {
      background-color: #34495e;
      border-left: 4px solid #3498db;
    }
    .menu-item.active {
      background-color: #34495e;
      border-left: 4px solid #3498db;
    }
    .logo-sidebar{
      width: 250px;
      height: 175px;
    }
    .icon{
      width: 25px;
      height: 25px;
      margin-right: 10px;
    }
    .icon-close{
      width: 25px;
      height: 25px;
      margin-right: 10px;
      filter: invert(1);
    }
    .main {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 2rem;
    }
    .form-container {
      width: 100%;
      max-width: 400px;
      background-color: white;
      padding: 2rem;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      text-align: center;
    }
    h2 {
      color: #1b4332;
      margin-bottom: 1.5rem;
    }
    input[type="text"], input[type="password"] {
      width: 100%;
      padding: 0.8rem;
      margin-bottom: 1rem;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
      background-color: #f9f9f9;
    }
    input[type="text"]:focus, input[type="password"]:focus {
      border-color: #1E696E;
      outline: none;
      box-shadow: 0 0 0 2px rgba(30, 105, 110, 0.15);
    }
    .btn-registrar {
      width: 100%;
      padding: 10px;
      background-color: #1E696E;
      color: white;
      font-weight: bold;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
      transition: background-color 0.3s;
    }
    .btn-registrar:hover {
      background-color: #155357;
    }
    .error {
      color: #d00000;
      background: #ffeaea;
      border: 1px solid #ffb3b3;
      padding: 0.7rem;
      border-radius: 6px;
      margin-bottom: 1rem;
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <div class="sidebar-header">
      <a href="inicio.php">
        <img src="/iconos/logo-belenismo-negro-sinFondo.png" alt="Logo Belenismo4S" class="logo-sidebar">
      </a>
      <h2></h2>
      <p></p>
    </div>
    <div class="menu-items">
      <div class="menu-item">
        <a href="usuarios.php">
          <img src="/iconos/usuarios-blanca.png" class="icon">
          <span>Usuarios</span>
        </a>
      </div>
      <div class="menu-item">
        <a href="catalogo.php">
          <img src="/iconos/catalogo-blanca.png" class="icon">
          <span>Catálogo</span>
        </a>
      </div>
      <div class="menu-item">
        <a href="clientes.php">
          <img src="/iconos/clientes-blanca.png" class="icon">
          <span>Clientes</span>
        </a>
      </div>
      <div class="menu-item">
        <a href="inventario.php">
          <img src="/iconos/inventario-blanca.png" class="icon">
          <span>Inventario</span>
        </a>
      </div>
      <div class="menu-item">
        <a href="ventas.php">
          <img src="/iconos/ventas-blanca.png" class="icon">
          <span>Ventas</span>
        </a>
      </div>
    </div>
    <div class = "sidebar-footer">
      <div class = "logout-btn">
        <a href="index.php">
          <img src="/iconos/cerrar-sesion.png" class="icon-close">
          <span> Cerrar Sesión</span>
        </a>
      </div>
    </div>
  </div>
  <div class="main">
    <div class="form-container">
      <h2>Registrar Usuario</h2>
      <form method="post" action="agregar_usuario.php">
        <input type="text" name="nombre" placeholder="Nombre" required />
        <input type="text" name="apellido" placeholder="Apellido" required />
        <input type="text" name="cedula" placeholder="Cédula" required />
        <input type="email" name="email" placeholder="Correo Electrónico" required />
        <input type="password" name="password" placeholder="Contraseña" required />
        <input class="btn-registrar" type="submit" name="agregar" value="Registrar" />
      </form>
    </div>
  </div>
</body>
</html>

