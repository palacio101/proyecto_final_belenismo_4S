<?php
session_start();
if (!isset($_SESSION['cedula'])) {
    header('Location: index.php?logout=1');
    exit();
}
// Evitar volver atrás después de logout
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');
// Restricción por rol
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header('Location: inicio.php?acceso_denegado=1');
    exit();
}
require 'conexion.php';
$clientes = [];

// Parámetros de búsqueda y filtro
$busqueda = $_GET['busqueda'] ?? '';
$filtro = $_GET['filtro'] ?? '';

// Construir la consulta SQL
$sql = "SELECT id, nombre, apellido, cedula, direccion, telefono, correo FROM clientes WHERE 1";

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
  $clientes = $resultado->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Gestión de Clientes</title>
  <link rel="stylesheet" href="clientes.css">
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
            
            <div class="menu-item active">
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
    <h1>Gestión de Clientes</h1>

    <!-- Filtros -->
    <form class="filtro-barra" method="get">
      <input type="text" name="busqueda" placeholder="Buscar por nombre..." value="<?= htmlspecialchars($busqueda) ?>">
      <input type="text" name="filtro" placeholder="Filtrar por cédula..." value="<?= htmlspecialchars($filtro) ?>">
      <button type="submit"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-funnel-fill" viewBox="0 0 16 16">
     <path d="M1.5 1.5A.5.5 0 0 1 2 1h12a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-.128.334L10 8.692V13.5a.5.5 0 0 1-.342.474l-3 1A.5.5 0 0 1 6 14.5V8.692L1.628 3.834A.5.5 0 0 1 1.5 3.5z"/>
     </svg></button>
      <a class="btn" href="#" id="btn-agregar-cliente" title="Agregar cliente">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-bag-plus-fill" viewBox="0 0 16 16">
          <path fill-rule="evenodd" d="M10.5 3.5a2.5 2.5 0 0 0-5 0V4h5zm1 0V4H15v10a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V4h3.5v-.5a3.5 3.5 0 1 1 7 0M8.5 8a.5.5 0 0 0-1 0v1.5H6a.5.5 0 0 0 0 1h1.5V12a.5.5 0 0 0 1 0v-1.5H10a.5.5 0 0 0 0-1H8.5z"/>
        </svg>
      </a>
    </form>

    <?php if (count($clientes) > 0): ?>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Apellido</th>
          <th>Cédula</th>
          <th>Dirección</th>
          <th>Teléfono</th>
          <th>Correo</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($clientes as $c): ?>
          <tr>
            <td><?= htmlspecialchars($c['id']) ?></td>
            <td><?= htmlspecialchars($c['nombre']) ?></td>
            <td><?= htmlspecialchars($c['apellido']) ?></td>
            <td><?= htmlspecialchars($c['cedula']) ?></td>
            <td><?= htmlspecialchars($c['direccion']) ?></td>
            <td><?= htmlspecialchars($c['telefono']) ?></td>
            <td><?= htmlspecialchars($c['correo']) ?></td>
                          <td>
                <div class="acciones">
                  <a class="btn" href="editar_cliente.php?id=<?= $c['id'] ?>" title="Editar cliente" onclick="window.open('editar_cliente.php?id=<?= $c['id'] ?>','Editar Cliente','width=500,height=650,modal=yes,alwaysRaised=yes'); return false;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
                      <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325"/>
                    </svg>
                  </a>
                  <a class="btn btn-eliminar" data-id="<?= $c['id'] ?>" data-nombre="<?= htmlspecialchars($c['nombre']) ?>" title="Eliminar cliente">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                      <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
                      <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
                    </svg>
                  </a>
                </div>
              </td>
          </tr>
        <?php endforeach ?>
      </tbody>
    </table>
    <?php else: ?>
      <p>No hay clientes que coincidan con los criterios.</p>
    <?php endif; ?>

    <!-- Modal de edición de cliente -->
    <div id="modal-editar-cliente" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.25);z-index:2000;align-items:center;justify-content:center;">
      <div style="background:#fff;max-width:400px;width:95vw;padding:2rem 1.5rem 1.5rem 1.5rem;border-radius:16px;box-shadow:0 4px 24px rgba(27,67,50,0.12);position:relative;">
        <span onclick="cerrarModalEditar()" style="position:absolute;top:10px;right:18px;font-size:1.7rem;color:#aaa;cursor:pointer;font-weight:bold;">&times;</span>
        <h2 style="text-align:center;color:#1b4332;margin-bottom:1.2rem;">Editar Cliente</h2>
        <form id="form-editar-cliente">
          <input type="hidden" name="id" id="edit-id">
          <div style="display: flex; flex-direction: column; gap: 1.1rem;">
            <div>
              <label for="edit-nombre" style="font-weight:500;color:#234b36;">Nombre</label>
              <input type="text" name="nombre" id="edit-nombre" required style="width:100%;padding:0.7rem;border-radius:6px;border:1px solid #ccc;font-size:1rem;">
            </div>
            <div>
              <label for="edit-apellido" style="font-weight:500;color:#234b36;">Apellido</label>
              <input type="text" name="apellido" id="edit-apellido" required style="width:100%;padding:0.7rem;border-radius:6px;border:1px solid #ccc;font-size:1rem;">
            </div>
            <div>
              <label for="edit-cedula" style="font-weight:500;color:#234b36;">Cédula</label>
              <input type="text" name="cedula" id="edit-cedula" required style="width:100%;padding:0.7rem;border-radius:6px;border:1px solid #ccc;font-size:1rem;">
            </div>
            <div>
              <label for="edit-direccion" style="font-weight:500;color:#234b36;">Dirección</label>
              <input type="text" name="direccion" id="edit-direccion" style="width:100%;padding:0.7rem;border-radius:6px;border:1px solid #ccc;font-size:1rem;">
            </div>
            <div>
              <label for="edit-telefono" style="font-weight:500;color:#234b36;">Teléfono</label>
              <input type="text" name="telefono" id="edit-telefono" style="width:100%;padding:0.7rem;border-radius:6px;border:1px solid #ccc;font-size:1rem;">
            </div>
            <div>
              <label for="edit-correo" style="font-weight:500;color:#234b36;">Correo</label>
              <input type="email" name="correo" id="edit-correo" style="width:100%;padding:0.7rem;border-radius:6px;border:1px solid #ccc;font-size:1rem;">
            </div>
            <button type="submit" style="margin-top:0.5rem;width:100%;background:#2d6a4f;color:white;border:none;padding:0.8rem;border-radius:6px;font-size:1rem;cursor:pointer;font-weight:bold;">Guardar cambios</button>
          </div>
        </form>
        <div id="edit-msg" style="margin-top:1rem;text-align:center;color:#1b4332;font-weight:bold;"></div>
      </div>
    </div>

    <!-- Modal de agregar cliente -->
    <div id="modal-agregar-cliente" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.25);z-index:2000;align-items:center;justify-content:center;">
      <div style="background:#fff;max-width:400px;width:95vw;padding:2rem 1.5rem 1.5rem 1.5rem;border-radius:16px;box-shadow:0 4px 24px rgba(27,67,50,0.12);position:relative;">
        <span onclick="cerrarModalAgregar()" style="position:absolute;top:10px;right:18px;font-size:1.7rem;color:#aaa;cursor:pointer;font-weight:bold;">&times;</span>
        <h2 style="text-align:center;color:#1b4332;margin-bottom:1.2rem;">Agregar Cliente</h2>
        <form id="form-agregar-cliente">
          <div style="display: flex; flex-direction: column; gap: 1.1rem;">
            <div>
              <label for="add-nombre" style="font-weight:500;color:#234b36;">Nombre</label>
              <input type="text" name="nombre" id="add-nombre" required style="width:100%;padding:0.7rem;border-radius:6px;border:1px solid #ccc;font-size:1rem;">
            </div>
            <div>
              <label for="add-apellido" style="font-weight:500;color:#234b36;">Apellido</label>
              <input type="text" name="apellido" id="add-apellido" required style="width:100%;padding:0.7rem;border-radius:6px;border:1px solid #ccc;font-size:1rem;">
            </div>
            <div>
              <label for="add-cedula" style="font-weight:500;color:#234b36;">Cédula</label>
              <input type="text" name="cedula" id="add-cedula" required style="width:100%;padding:0.7rem;border-radius:6px;border:1px solid #ccc;font-size:1rem;">
            </div>
            <div>
              <label for="add-direccion" style="font-weight:500;color:#234b36;">Dirección</label>
              <input type="text" name="direccion" id="add-direccion" style="width:100%;padding:0.7rem;border-radius:6px;border:1px solid #ccc;font-size:1rem;">
            </div>
            <div>
              <label for="add-telefono" style="font-weight:500;color:#234b36;">Teléfono</label>
              <input type="text" name="telefono" id="add-telefono" style="width:100%;padding:0.7rem;border-radius:6px;border:1px solid #ccc;font-size:1rem;">
            </div>
            <div>
              <label for="add-correo" style="font-weight:500;color:#234b36;">Correo</label>
              <input type="email" name="correo" id="add-correo" style="width:100%;padding:0.7rem;border-radius:6px;border:1px solid #ccc;font-size:1rem;">
            </div>
            <button type="submit" style="margin-top:0.5rem;width:100%;background:#2d6a4f;color:white;border:none;padding:0.8rem;border-radius:6px;font-size:1rem;cursor:pointer;font-weight:bold;">Agregar Cliente</button>
          </div>
        </form>
        <div id="add-msg" style="margin-top:1rem;text-align:center;color:#1b4332;font-weight:bold;"></div>
      </div>
    </div>

    <!-- Modal de eliminar cliente -->
    <div id="modal-eliminar-cliente" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.25);z-index:2000;align-items:center;justify-content:center;">
      <div style="background:#fff;max-width:350px;width:95vw;padding:2rem 1.5rem 1.5rem 1.5rem;border-radius:16px;box-shadow:0 4px 24px rgba(27,67,50,0.12);position:relative;text-align:center;">
        <span onclick="cerrarModalEliminar()" style="position:absolute;top:10px;right:18px;font-size:1.7rem;color:#aaa;cursor:pointer;font-weight:bold;">&times;</span>
        <h2 style="color:#d00000;margin-bottom:1.2rem;">Eliminar Cliente</h2>
        <div id="eliminar-texto" style="margin-bottom:1.5rem;"></div>
        <button id="btn-confirmar-eliminar" style="background:#d00000;color:white;border:none;padding:0.7rem 1.5rem;border-radius:6px;font-size:1rem;cursor:pointer;font-weight:bold;margin-right:1rem;">Sí, eliminar</button>
        <button onclick="cerrarModalEliminar()" style="background:#2d6a4f;color:white;border:none;padding:0.7rem 1.5rem;border-radius:6px;font-size:1rem;cursor:pointer;font-weight:bold;">Cancelar</button>
        <div id="eliminar-msg" style="margin-top:1rem;text-align:center;color:#1b4332;font-weight:bold;"></div>
      </div>
    </div>

    <!-- Alerta flotante -->
    <div id="alerta-flotante" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;z-index:3000;align-items:center;justify-content:center;background:rgba(0,0,0,0.25);">
      <div style="background:#fff;padding:2rem 2.5rem;border-radius:14px;box-shadow:0 4px 24px rgba(27,67,50,0.12);min-width:300px;max-width:90vw;position:relative;text-align:center;">
        <span id="cerrar-alerta" style="position:absolute;top:10px;right:18px;font-size:1.7rem;color:#aaa;cursor:pointer;font-weight:bold;">&times;</span>
        <div id="alerta-mensaje" style="color:#d00000;font-weight:bold;font-size:1.1rem;"></div>
      </div>
    </div>

    <script>
    // Abrir modal y llenar datos
    function openModalEditar(cliente) {
      document.getElementById('modal-editar-cliente').style.display = 'flex';
      document.getElementById('edit-id').value = cliente.id;
      document.getElementById('edit-nombre').value = cliente.nombre;
      document.getElementById('edit-apellido').value = cliente.apellido;
      document.getElementById('edit-cedula').value = cliente.cedula;
      document.getElementById('edit-direccion').value = cliente.direccion;
      document.getElementById('edit-telefono').value = cliente.telefono;
      document.getElementById('edit-correo').value = cliente.correo;
      document.getElementById('edit-msg').textContent = '';
    }
    function cerrarModalEditar() {
      document.getElementById('modal-editar-cliente').style.display = 'none';
    }
    // Enviar formulario por AJAX
    const formEditar = document.getElementById('form-editar-cliente');
    formEditar.onsubmit = function(e) {
      e.preventDefault();
      const formData = new FormData(formEditar);
      fetch('editar_cliente.php', {
        method: 'POST',
        body: formData
      })
      .then(r => r.text())
      .then(res => {
        if (res.includes('ID de cliente no proporcionado')) {
          document.getElementById('edit-msg').textContent = 'Error: ID no válido.';
        } else {
          document.getElementById('edit-msg').textContent = '¡Cliente actualizado!';
          setTimeout(() => { location.reload(); }, 900);
        }
      })
      .catch(() => {
        document.getElementById('edit-msg').textContent = 'Error al guardar.';
      });
    }
    // Cambiar los enlaces de editar para usar el modal
    window.addEventListener('DOMContentLoaded', () => {
      document.querySelectorAll('a.btn[href^="editar_cliente.php"]').forEach(btn => {
        btn.onclick = function(e) {
          e.preventDefault();
          // Obtener datos de la fila
          const tr = this.closest('tr');
          const tds = tr.querySelectorAll('td');
          openModalEditar({
            id: tds[0].textContent.trim(),
            nombre: tds[1].textContent.trim(),
            apellido: tds[2].textContent.trim(),
            cedula: tds[3].textContent.trim(),
            direccion: tds[4].textContent.trim(),
            telefono: tds[5].textContent.trim(),
            correo: tds[6].textContent.trim()
          });
          return false;
        }
      });
    });

    // Modal agregar cliente
    function openModalAgregar() {
      document.getElementById('modal-agregar-cliente').style.display = 'flex';
      document.getElementById('form-agregar-cliente').reset();
      document.getElementById('add-msg').textContent = '';
    }
    function cerrarModalAgregar() {
      document.getElementById('modal-agregar-cliente').style.display = 'none';
    }
    document.getElementById('btn-agregar-cliente').onclick = function(e) {
      e.preventDefault();
      openModalAgregar();
    }
    // Enviar formulario agregar por AJAX
    const formAgregar = document.getElementById('form-agregar-cliente');
    formAgregar.onsubmit = function(e) {
      e.preventDefault();
      const formData = new FormData(formAgregar);
      fetch('agregar_cliente.php', {
        method: 'POST',
        body: formData
      })
      .then(r => r.text())
      .then(res => {
        if (res.trim() === 'ok') {
          document.getElementById('add-msg').textContent = '¡Cliente agregado!';
          setTimeout(() => { location.reload(); }, 900);
        } else if (res.includes('cliente existente')) {
          mostrarAlerta('Cliente existente con esa cédula.');
        } else {
          mostrarAlerta('Error al agregar.');
        }
      })
      .catch(() => {
        document.getElementById('add-msg').textContent = 'Error al agregar.';
      });
    }

    // Modal eliminar cliente
    let idEliminar = null;
    function openModalEliminar(id, nombre) {
      idEliminar = id;
      document.getElementById('eliminar-texto').textContent = '¿Seguro que deseas eliminar a ' + nombre + '?';
      document.getElementById('eliminar-msg').textContent = '';
      document.getElementById('modal-eliminar-cliente').style.display = 'flex';
    }
    function cerrarModalEliminar() {
      document.getElementById('modal-eliminar-cliente').style.display = 'none';
      idEliminar = null;
    }
    document.addEventListener('click', function(e) {
      if (e.target.closest('.btn-eliminar')) {
        e.preventDefault();
        const btn = e.target.closest('.btn-eliminar');
        openModalEliminar(btn.getAttribute('data-id'), btn.getAttribute('data-nombre'));
      }
    });
    document.getElementById('btn-confirmar-eliminar').onclick = function() {
      if (!idEliminar) return;
      const formData = new FormData();
      formData.append('id', idEliminar);
      fetch('eliminar_cliente.php?id=' + encodeURIComponent(idEliminar) + '&confirmar=1', {
        method: 'GET'
      })
      .then(r => r.text())
      .then(res => {
        document.getElementById('eliminar-msg').textContent = 'Cliente eliminado.';
        setTimeout(() => { location.reload(); }, 900);
      })
      .catch(() => {
        document.getElementById('eliminar-msg').textContent = 'Error al eliminar.';
      });
    }

    function mostrarAlerta(mensaje) {
      document.getElementById('alerta-mensaje').textContent = mensaje;
      document.getElementById('alerta-flotante').style.display = 'flex';
    }
    document.getElementById('cerrar-alerta').onclick = function() {
      document.getElementById('alerta-flotante').style.display = 'none';
    };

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
  </div>
  <footer style="width:100%;text-align:center;padding:1rem 0 0.5rem 0;font-size:0.95rem;color:#888;background:none;position:fixed;left:0;bottom:0;z-index:100;box-shadow:0 -2px 8px rgba(30,105,110,0.10);">
    © ConstruSoftware. Propiedad de ConstruSoftware.
  </footer>
<script>
window.addEventListener('pageshow', function(event) {
  if (event.persisted) {
    window.location.reload();
  }
});
</script>
</body>
</html>
