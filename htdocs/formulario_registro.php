<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Registro de Usuario</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      display: flex;
      background-color: #f8f9fa;
      color: #1b4332;
      height: 100vh;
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

    .agregar {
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

    .agregar:hover {
      background-color: #155357;
    }

    .links {
      margin-top: 15px;
      font-size: 14px;
    }

    .links a {
      color: #1b4332;
      text-decoration: none;
    }

    .links a:hover {
      text-decoration: underline;
    }

    .success-message {
      background-color: #d4edda;
      color: #155724;
      padding: 10px;
      border-radius: 5px;
      margin-bottom: 15px;
      font-size: 14px;
      display: none;
    }
  </style>
</head>
<body>

  <!-- Barra lateral con logo -->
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

  <!-- Contenido principal con formulario -->
  <div class="main">
    <div class="register-container">
      <h1>Registro de Usuario</h1>
      <h2>Belenismo 4S</h2>

      <div class="success-message" id="successMessage">
        ✅ Registro exitoso.
      </div>

      <form method="post" action="agregar_usuario.php">
        <input type="text" name="nombre" placeholder="Nombre" required />
        <input type="text" name="apellido" placeholder="Apellido" required />
        <input type="text" name="cedula" placeholder="Cédula" required />
        <input type="email" name="email" placeholder="Correo Electrónico" required />
        <input type="password" name="password" placeholder="Contraseña" required />
        <input class="agregar" type="submit" name="agregar" value="Registrar" />
      </form>

      
    </div>
  </div>

  <?php if (isset($_GET['exito']) && $_GET['exito'] == 1): ?>
    <script>
      const msg = document.getElementById('successMessage');
      msg.style.display = 'block';
      setTimeout(() => {
        msg.style.display = 'none';
      }, 4000);
    </script>
  <?php endif; ?>
   <footer style="width:100%;text-align:center;padding:1rem 0 0.5rem 0;font-size:0.95rem;color:#888;background:none;position: fixed;left:0;bottom:0;z-index:100;box-shadow:0 -2px 8px rgba(30,105,110,0.10);">
    © ConstruSoftware. Propiedad de ConstruSoftware.
  </footer>

</body>
</html>
