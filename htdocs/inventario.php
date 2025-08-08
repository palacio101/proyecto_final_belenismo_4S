<?php
require 'conexion.php';
$productos = [];

$busqueda = $_GET['busqueda'] ?? '';
$filtro = $_GET['filtro'] ?? '';

$sql = "SELECT id, producto, tipo, cantidad, precio, estado, imagen, codigo_barras FROM productos WHERE 1";

if (!empty($busqueda)) {
  $busqueda = $conexion->real_escape_string($busqueda);
  $sql .= " AND producto LIKE '%$busqueda%'";
}

if (!empty($filtro)) {
  $filtro = $conexion->real_escape_string($filtro);
  $sql .= " AND tipo = '$filtro'";
}

$resultado = $conexion->query($sql);
if ($resultado) {
  $productos = $resultado->fetch_all(MYSQLI_ASSOC);
}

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
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Inventario de Pesebres</title>
  <link rel="stylesheet" href="inventario.css">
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
            
            <div class="menu-item active">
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
    <h1>Inventario de Pesebres</h1>

    <button class="btn-accion" style="margin-bottom: 1rem;" title="Crear nuevo producto" onclick="openNuevoProductoModal()"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-bag-plus-fill" viewBox="0 0 16 16">
     <path fill-rule="evenodd" d="M10.5 3.5a2.5 2.5 0 0 0-5 0V4h5zm1 0V4H15v10a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V4h3.5v-.5a3.5 3.5 0 1 1 7 0M8.5 8a.5.5 0 0 0-1 0v1.5H6a.5.5 0 0 0 0 1h1.5V12a.5.5 0 0 0 1 0v-1.5H10a.5.5 0 0 0 0-1H8.5z"/>
      </svg></button>

    <form class="filtro-barra" method="get">
      <input type="text" name="busqueda" placeholder="Buscar producto..." value="<?= htmlspecialchars($busqueda) ?>">
      <select name="filtro">
        <option value="">Todos los tipos</option>
        <option value="Madera" <?= $filtro == 'Madera' ? 'selected' : '' ?>>Madera</option>
        <option value="Recina" <?= $filtro == 'Recina' ? 'selected' : '' ?>>Recina</option>
        <option value="Arcilla" <?= $filtro == 'Arcilla' ? 'selected' : '' ?>>Arcilla</option>
        <option value="Porcelana" <?= $filtro == 'Porcelana' ? 'selected' : '' ?>>Porcelana</option>
      </select>
      <button type="submit">Filtrar</button>
    </form>

    <?php if (count($productos) > 0): ?>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Producto</th>
            <th>Tipo</th>
            <th>Cantidad</th>
            <th>Precio</th>
            <th>Estado</th>
            <th>Código de Barras</th> <!-- Nueva columna -->
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($productos as $p): ?>
            <tr>
              <td><?= htmlspecialchars($p['id']) ?></td>
              <td><?= htmlspecialchars($p['producto']) ?></td>
              <td><?= htmlspecialchars($p['tipo']) ?></td>
              <td><?= htmlspecialchars($p['cantidad']) ?></td>
              <td>$<?= number_format($p['precio'], 2) ?></td>
              <td><?= htmlspecialchars($p['estado']) ?></td>
              <td><?= isset($p['codigo_barras']) ? htmlspecialchars($p['codigo_barras']) : '' ?></td>
              <td class="acciones">
                <button class="btn-accion" title="Editar producto" onclick='openModal("editar", <?= json_encode($p) ?>)'><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
                <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0                  0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325"/>
               </svg></button>
                <button class="btn-accion" title="Eliminar producto" onclick='openModal("eliminar", <?= json_encode($p) ?>)'><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
               <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5                 3h11V2h-11z"/>
              </svg></button>
                <button class="btn-accion" title="Agregar cantidad al producto" onclick='openModal("agregar", <?= json_encode($p) ?>)'><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cloud-plus" viewBox="0 0 16 16">
               <path fill-rule="evenodd" d="M8 5.5a.5.5 0 0 1 .5.5v1.5H10a.5.5 0 0 1 0 1H8.5V10a.5.5 0 0 1-1 0V8.5H6a.5.5 0 0 1 0-1h1.5V6a.5.5 0 0 1 .5-.5"/>
               <path d="M4.406 3.342A5.53 5.53 0 0 1 8 2c2.69 0 4.923 2 5.166 4.579C14.758 6.804 16 8.137 16 9.773 16 11.569 14.502 13 12.687 13H3.781C1.708 13 0 11.366 0 9.318c0-1.763 1.266-3.223 2.942-3.593.143-.863.698-1.723                           1.464-2.383m.653.757c-.757.653-1.153 1.44-1.153 2.056v.448l-.445.049C2.064 6.805 1 7.952 1 9.318 1 10.785 2.23 12 3.781 12h8.906C13.98 12 15 10.988 15 9.773c0-1.216-1.02-2.228-2.313-2.228h-.5v-.5C12.188 4.825 10.328 3 8                  3a4.53 4.53 0 0 0-2.941 1.1z"/>
             </svg></button>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p>No hay productos que coincidan con los criterios.</p>
    <?php endif; ?>
  </div>

  <!-- Modal -->
  <div id="modal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeModal()">&times;</span>
      <form id="modal-form" method="POST" action="" enctype="multipart/form-data">
        <h2 id="modal-title">Acción</h2>
        <input type="hidden" name="id" id="modal-id">

        <div id="modal-fields">
          <input type="text" name="producto" id="modal-producto" placeholder="Nombre del producto">
          <select name="tipo" id="modal-tipo">
            <option value="Madera">Madera</option>
            <option value="Recina">Recina</option>
            <option value="Arcilla">Arcilla</option>
            <option value="Porcelana">Porcelana</option>
          </select>
          <input type="number" name="cantidad" id="modal-cantidad" placeholder="Cantidad">
          <input type="number" name="precio" id="modal-precio" placeholder="Precio" step="0.01">
          <select name="estado" id="modal-estado">
            <option value="Disponible">Disponible</option>
            <option value="Agotado">Agotado</option>
          </select>
          <!-- Campo para código de barras -->
          <input type="text" name="codigo_barras" id="modal-codigo-barras" placeholder="Código de barras">
          
        </div>

        <div id="modal-delete-options" style="display: none;">
          <label><input type="radio" name="delete_option" value="producto"> Eliminar producto completo</label>
        </div>

        <button type="submit">Aceptar</button>
      </form>
    </div>
  </div>

  <!-- Modal para nuevo producto -->
  <div id="modal-nuevo-producto" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeNuevoProductoModal()">&times;</span>
      <form id="nuevo-producto-form" method="POST" action="nuevo_producto.php" enctype="multipart/form-data">
        <h2>Nuevo producto</h2>
        <input type="text" name="producto" placeholder="Nombre del producto" required>
        <select name="tipo" required>
          <option value="Madera">Madera</option>
          <option value="Recina">Recina</option>
          <option value="Arcilla">Arcilla</option>
          <option value="Porcelana">Porcelana</option>
        </select>
        <input type="number" name="cantidad" placeholder="Cantidad" min="1" required>
        <input type="number" name="precio" placeholder="Precio" step="0.01" min="0" required>
        <select name="estado" required>
          <option value="Disponible">Disponible</option>
          <option value="Agotado">Agotado</option>
        </select>
        <!-- Campo para código de barras -->
        <input type="text" name="codigo_barras" placeholder="Código de barras">
        <button type="submit">Crear producto</button>
      </form>
    </div>
  </div>

  <footer style="width:100%;text-align:center;padding:1rem 0 0.5rem 0;font-size:0.95rem;color:#888;background:none;position:fixed;left:0;bottom:0;z-index:100;box-shadow:0 -2px 8px rgba(30,105,110,0.10);">
    © ConstruSoftware. Propiedad de ConstruSoftware.
  </footer>

  <script>
    const modal = document.getElementById('modal');
    const form = document.getElementById('modal-form');
    const title = document.getElementById('modal-title');
    const fields = document.getElementById('modal-fields');
    const deleteOptions = document.getElementById('modal-delete-options');

    function openModal(action, data = {}) {
      modal.style.display = "block";
      form.reset();
      
      if (action === 'eliminar') {
        form.method = "GET";
        form.action = "eliminar_producto.php";
      } else {
        form.method = "POST";
        form.action = action + "_producto.php";
      }

      document.getElementById('modal-id').value = data.id || '';
      document.getElementById('modal-producto').value = data.producto || '';
      document.getElementById('modal-tipo').value = data.tipo || 'Madera';
      document.getElementById('modal-cantidad').value = data.cantidad || '';
      document.getElementById('modal-precio').value = data.precio || '';
      document.getElementById('modal-estado').value = data.estado || 'Disponible';
      document.getElementById('modal-codigo-barras').value = data.codigo_barras || '';
      // Mostrar imagen actual
      if (data.imagen) {
        document.getElementById('modal-imagen-actual').innerHTML = '<img src="imagenes/' + data.imagen + '" alt="Imagen actual" style="width:60px;height:60px;object-fit:cover;border-radius:6px;">';
      } else {
        document.getElementById('modal-imagen-actual').innerHTML = '<img src="imagenes/sin-imagen.png" alt="Sin imagen" style="width:60px;height:60px;object-fit:cover;border-radius:6px;">';
      }

      if (action === 'agregar') {
        title.textContent = "Agregar cantidad al producto";
        fields.style.display = "block";
        deleteOptions.style.display = "none";
        document.getElementById('modal-producto').disabled = true;
        document.getElementById('modal-tipo').disabled = true;
        document.getElementById('modal-precio').disabled = true;
        document.getElementById('modal-estado').disabled = true;
      } else if (action === 'editar') {
        title.textContent = "Editar producto";
        fields.style.display = "block";
        deleteOptions.style.display = "none";
        document.getElementById('modal-producto').disabled = false;
        document.getElementById('modal-tipo').disabled = false;
        document.getElementById('modal-precio').disabled = false;
        document.getElementById('modal-estado').disabled = false;
      } else if (action === 'eliminar') {
        title.textContent = "Eliminar producto";
        fields.style.display = "none";
        deleteOptions.style.display = "block";
        const radios = deleteOptions.querySelectorAll('input[name="delete_option"]');
        radios.forEach(r => r.checked = (r.value === 'producto'));
      }
    }

    function closeModal() {
      modal.style.display = "none";
    }

    window.onclick = function(event) {
      if (event.target === modal) {
        closeModal();
      }
    }

    function openNuevoProductoModal() {
      document.getElementById('modal-nuevo-producto').style.display = 'block';
      document.getElementById('nuevo-producto-form').reset();
    }
    function closeNuevoProductoModal() {
      document.getElementById('modal-nuevo-producto').style.display = 'none';
    }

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







