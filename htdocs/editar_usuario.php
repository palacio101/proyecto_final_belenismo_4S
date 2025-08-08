<?php
require 'conexion.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);

$mensaje = '';

if (isset($_GET['id']) && filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    $id = $_GET['id'];

    $stmt = $conexion->prepare("SELECT id, nombre, apellido, cedula, password, email FROM usuario WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $usuario = $resultado->fetch_assoc();
    $stmt->close();

    if (!$usuario) {
        die("Usuario no encontrado.");
    }
} else {
    die("ID de usuario no proporcionado o no válido.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $cedula = trim($_POST['cedula']);
    $password = trim($_POST['password']);
    // Hashear la contraseña antes de guardar
    $password_hash = password_hash($password, PASSWORD_BCRYPT);
    $email = trim($_POST['email']);

    if (empty($nombre) || empty($apellido) || empty($cedula) || empty($password) || empty($email)) {
        $mensaje = "Todos los campos son obligatorios.";
    } else {
        $stmt = $conexion->prepare("UPDATE usuario SET nombre = ?, apellido = ?, cedula = ?, password = ?, email = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $nombre, $apellido, $cedula, $password_hash, $email, $id);

        if ($stmt->execute()) {
            header("Location: usuarios.php?mensaje=actualizado");
            exit();
        } else {
            $mensaje = 'Error al actualizar el usuario: ' . $conexion->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Usuario</title>
  <style>
    * {
      box-sizing: border-box;
    }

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
    .btn {
      width: 100%;
      padding: 10px;
      background-color: #1E696E;
      border: none;
      color: white;
      font-weight: bold;
      border-radius: 5px;
      cursor: pointer;
      transition: background 0.3s;
    }
    .btn:hover {
      background-color: #155357;
    }


    .main {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

    .register-container {
      width: 400px;
      border-radius: 20px;
      background-color: white;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      padding: 2rem;
      text-align: center;
    }

    h1 {
      font-size: 24px;
      color: #1b4332;
    }

    h2 {
      margin-bottom: 20px;
      font-weight: normal;
      color: #2d6a4f;
    }

    input[type="text"],
    input[type="password"],
    input[type="email"] {
      width: 100%;
      padding: 0.8rem;
      margin-bottom: 1rem;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
      background-color: #f9f9f9;
    }

    input[type="text"]:focus,
    input[type="password"]:focus,
    input[type="email"]:focus {
      border-color: #1b4332;
      outline: none;
      box-shadow: 0 0 0 2px rgba(27, 67, 50, 0.2);
    }

    .btn {
      width: 100%;
      padding: 10px;
      background-color: #1E696E;
      color: white;
      font-weight: bold;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 15px;
      transition: background-color 0.3s ease;
    }

    .btn:hover {
      background-color: #155357;
    }

    .mensaje {
      text-align: center;
      padding: 10px;
      margin-bottom: 15px;
      color: #721c24;
      background-color: #f8d7da;
      border: 1px solid #f5c6cb;
      border-radius: 5px;
    }

    a {
      display: block;
      text-align: center;
      margin-top: 10px;
      color: #2d6a4f;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <!-- Menú lateral -->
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

  <!-- Contenido principal -->

  <div class="main">
    <div class="register-container">
      <h1>Editar Usuario</h1>
      <h2>Belenismo 4S</h2>

      <?php if ($mensaje): ?>
        <div class="mensaje"><?php echo $mensaje; ?></div>
      <?php endif; ?>

      <form method="post">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($usuario['id']); ?>">
        <input type="text" name="nombre" placeholder="Nombre" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required />
        <input type="text" name="apellido" placeholder="Apellido" value="<?php echo htmlspecialchars($usuario['apellido']); ?>" required />
        <input type="text" name="cedula" placeholder="Cédula" value="<?php echo htmlspecialchars($usuario['cedula']); ?>" required />
        <input type="email" name="email" placeholder="Correo Electrónico" value="<?php echo htmlspecialchars($usuario['email']); ?>" required />
        <input type="password" name="password" placeholder="Contraseña" required />
        <input class="btn" type="submit" value="Guardar Cambios" />
      </form>
    </div>
  </div>

</body>
</html>

<?php $conexion->close(); ?>
