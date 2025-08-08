<?php
session_start();
if (!isset($_SESSION['cedula'])) {
    header('Location: index.php?logout=1');
    exit();
}
// Restricción por rol
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header('Location: inicio.php?acceso_denegado=1');
    exit();
}
require 'conexion.php';
$usuarios = [];

// Parámetros de búsqueda y filtro
$busqueda = $_GET['busqueda'] ?? '';
$filtro = $_GET['filtro'] ?? '';

// Construir la consulta SQL
$sql = "SELECT id, nombre, cedula, password, email FROM usuario WHERE 1";

if (!empty($busqueda)) {
  $busqueda = $conexion->real_escape_string($busqueda);
  $sql .= " AND nombre LIKE '%$busqueda%'";
}

if (!empty($filtro)) {
  $filtro = $conexion->real_escape_string($filtro);
  $sql .= " AND cedula = '$filtro'";
}

$resultado = $conexion->query($sql);
if ($resultado) {
  $usuarios = $resultado->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Gestión de Usuarios</title>
  <link rel="stylesheet" href="usuarios.css">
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
            <div class="menu-item active">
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
             <div class="menu-item">
                <a href="compras.php">
                <img src="/iconos/compras.png" class="icon">
                <span>Compras</span>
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
    <h1>Gestión de Usuarios</h1>

    <!-- Filtros -->
    <form class="filtro-barra" method="get">
      <input type="text" name="busqueda" placeholder="Buscar por nombre..." value="<?= htmlspecialchars($busqueda) ?>">
      <input type="text" name="filtro" placeholder="Filtrar por cédula..." value="<?= htmlspecialchars($filtro) ?>">
      <button type="submit"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-funnel-fill" viewBox="0 0 16 16">
   <path d="M1.5 1.5A.5.5 0 0 1 2 1h12a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-.128.334L10 8.692V13.5a.5.5 0 0 1-.342.474l-3 1A.5.5 0 0 1 6 14.5V8.692L1.628 3.834A.5.5 0 0 1 1.5 3.5z"/>
   </svg></button>
      <a class="btn" href="formulario_registro.php"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cloud-plus-fill" viewBox="0 0 16 16">
    <path d="M8 2a5.53 5.53 0 0 0-3.594 1.342c-.766.66-1.321 1.52-1.464 2.383C1.266 6.095 0 7.555 0 9.318 0 11.366 1.708 13 3.781 13h8.906C14.502 13 16 11.57 16 9.773c0-1.636-1.242-2.969-2.834-3.194C12.923 3.999 10.69 2 8 2m.5     4v1.5H10a.5.5 0 0 1 0 1H8.5V10a.5.5 0 0 1-1 0V8.5H6a.5.5 0 0 1 0-1h1.5V6a.5.5 0 0 1 1 0"/>
   </svg></a>
    </form>

    <?php if (count($usuarios) > 0): ?>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Cédula</th>
          <th>Correo</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($usuarios as $u): ?>
          <tr>
            <td><?= htmlspecialchars($u['id']) ?></td>
            <td><?= htmlspecialchars($u['nombre']) ?></td>
            <td><?= htmlspecialchars($u['cedula']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td>
              <a class="btn" href="editar_usuario.php?id=<?= $u['id'] ?>"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-fill" viewBox="0 0 16 16">
              <path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207zm-7.468                   7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.5.5 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11z"/>
              </svg></a>
              <a class="btn" href="eliminar_usuario.php?id=<?= $u['id'] ?>" onclick="return confirm('¿Seguro que deseas eliminar este usuario?')"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"                        class="bi bi-trash-fill" viewBox="0 0 16 16">
              <path d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5M8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5m3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0"/>
             </svg></a>
            </td>
          </tr>
        <?php endforeach ?>
      </tbody>
    </table>
    <?php else: ?>
      <p>No hay usuarios que coincidan con los criterios.</p>
    <?php endif; ?>
  </div>
  <footer style="width:100%;text-align:center;padding:1rem 0 0.5rem 0;font-size:0.95rem;color:#888;background:none;position:fixed;left:0;bottom:0;z-index:100;box-shadow:0 -2px 8px rgba(30,105,110,0.10);">
    © ConstruSoftware. Propiedad de ConstruSoftware.
  </footer>
  <script>
    // Función para ajustar la altura de la barra lateral
    function ajustarAlturaSidebar() {
      const sidebar = document.querySelector('.sidebar');
      const windowHeight = window.innerHeight;
      sidebar.style.height = windowHeight + 'px';
    }

    // Ajustar altura al cargar la página
    window.addEventListener('load', ajustarAlturaSidebar);
    
    // Ajustar altura al hacer scroll
    window.addEventListener('scroll', ajustarAlturaSidebar);
    
    // Ajustar altura al cambiar el tamaño de la ventana
    window.addEventListener('resize', ajustarAlturaSidebar);
  </script>
</body>
</html>

