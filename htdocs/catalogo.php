<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesebres Artesanales</title>
  <link rel="stylesheet" href="catalogo.css">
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
            <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
                <div class="menu-item">
                    <a href="usuarios.php">
                    <img src="/iconos/usuarios-blanca.png" class="icon">
                    <span>Usuarios</span>
                    </a>
                </div>
                <div class="menu-item active">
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
            <?php else: ?>
                <div class="menu-item active">
                    <a href="catalogo.php">
                    <img src="/iconos/catalogo-blanca.png" class="icon">
                    <span>Catálogo</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a href="ventas.php">
                    <img src="/iconos/ventas-blanca.png" class="icon">
                    <span>Ventas</span>
                    </a>
                </div>
            <?php endif; ?>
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
    <h1>Pesebres Artesanales</h1>

    <p class="description">
      Descubre nuestra colección exclusiva de pesebres artesanales elaborados con materiales de alta calidad. 
      Cada diseño refleja tradición, creatividad y dedicación, ideal para decorar tu hogar en Navidad.
    </p>

    <div class="gallery">
      <div class="gallery-item">
        <img src="iconos/pesebre_clasico.jpeg" alt="Pesebre 1">
        <div class="gallery-caption">Pesebre Clásico</div>
      </div>
      <div class="gallery-item">
        <img src="iconos/pesebre_moderno.jpg" alt="Pesebre 2">
        <div class="gallery-caption">Pesebre Moderno</div>
      </div>
      <div class="gallery-item">
        <img src="iconos/pesebre_madera.jpg" alt="Pesebre 3">
        <div class="gallery-caption">Pesebre de Madera</div>
      </div>
      <div class="gallery-item">
        <img src="iconos/pesebre_miniatura.webp" alt="Pesebre 4">
        <div class="gallery-caption">Pesebre Miniatura</div>
      </div>
    </div>
  </div>
   <footer style="width:100%;text-align:center;padding:1rem 0 0.5rem 0;font-size:0.95rem;color:#888;background:none;position: fixed;left:0;bottom:0;z-index:100;box-shadow:0 -2px 8px rgba(30,105,110,0.10);">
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
