<?php
session_start();
if (!isset($_SESSION['cedula'])) {
    header('Location: index.php?logout=1');
    exit();
}
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header('Location: inicio.php?acceso_denegado=1');
    exit();
}
require 'conexion.php';
// Obtener productos para el dropdown
$productos = [];
$res = $conexion->query("SELECT id, producto FROM productos WHERE cantidad >= 0 ORDER BY producto");
if ($res) {
    $productos = $res->fetch_all(MYSQLI_ASSOC);
}
// Obtener historial de compras (unión con productos)
$historial = [];
$sql = "SELECT d.id, p.producto, d.cantidad, d.costo_compra, d.costo_venta, d.utilidad_total, c.fecha, c.proveedor FROM detalle_compras d JOIN productos p ON d.producto_id = p.id JOIN compras c ON d.compra_id = c.id ORDER BY c.fecha DESC, d.id DESC";
$res2 = $conexion->query($sql);
if ($res2) {
    $historial = $res2->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Gestión de Compras</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="compras.css">
</head>
<body>
<div class="sidebar">
  <!-- ... Sidebar igual que antes ... -->
  <div class="sidebar-header">
      <a href="inicio.php">
          <img src="/iconos/logo-belenismo-negro-sinFondo.png" alt="Logo Belenismo4S" class="logo-sidebar">
      </a>
  </div>
  <div class="menu-items">
      <div class="menu-item"><a href="usuarios.php"><img src="/iconos/usuarios-blanca.png" class="icon"><span>Usuarios</span></a></div>
      <div class="menu-item"><a href="catalogo.php"><img src="/iconos/catalogo-blanca.png" class="icon"><span>Catálogo</span></a></div>
      <div class="menu-item"><a href="clientes.php"><img src="/iconos/clientes-blanca.png" class="icon"><span>Clientes</span></a></div>
      <div class="menu-item"><a href="inventario.php"><img src="/iconos/inventario-blanca.png" class="icon"><span>Inventario</span></a></div>
      <div class="menu-item"><a href="ventas.php"><img src="/iconos/ventas-blanca.png" class="icon"><span>Ventas</span></a></div>
      <div class="menu-item active"><a href="compras.php"><img src="/iconos/compras.png" class="icon"><span>Compras</span></a></div>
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
<div class="main" style="margin-left:300px;">
  <div class="container py-4">
    <h1 class="mb-4 text-center">Gestión de Compras</h1>
    <!-- Filtros de búsqueda -->
    <form id="formFiltroCompras" class="row g-3 align-items-end mb-3">
      <div class="col-md-3">
        <label for="filtro_fecha_inicio" class="form-label">Fecha inicio</label>
        <input type="date" class="form-control" id="filtro_fecha_inicio" name="fecha_inicio">
      </div>
      <div class="col-md-3">
        <label for="filtro_fecha_fin" class="form-label">Fecha fin</label>
        <input type="date" class="form-control" id="filtro_fecha_fin" name="fecha_fin">
      </div>
      <div class="col-md-3">
        <label for="filtro_proveedor" class="form-label">Proveedor</label>
        <input type="text" class="form-control" id="filtro_proveedor" name="proveedor" placeholder="Proveedor">
      </div>
      <div class="col-md-3 d-flex gap-2 align-items-end">
        <button type="submit" class="btn btn-primary"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-funnel-fill" viewBox="0 0 16 16">
       <path d="M1.5 1.5A.5.5 0 0 1 2 1h12a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-.128.334L10 8.692V13.5a.5.5 0 0 1-.342.474l-3 1A.5.5 0 0 1 6 14.5V8.692L1.628 3.834A.5.5 0 0 1 1.5 3.5z"/>
       </svg></button>
        <button type="button" class="btn btn-secondary" id="btnLimpiarFiltro"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eraser-fill" viewBox="0 0 16 16">
        <path d="M8.086 2.207a2 2 0 0 1 2.828 0l3.879 3.879a2 2 0 0 1 0 2.828l-5.5 5.5A2 2 0 0 1 7.879 15H5.12a2 2 0 0 1-1.414-.586l-2.5-2.5a2 2 0 0 1 0-2.828zm.66 11.34L3.453 8.254 1.914 9.793a1 1 0 0 0 0 1.414l2.5 2.5a1 1 0 0 0 .707.293H7.88a1 1 0 0 0 .707-.293z"/>
       </svg></button>
      </div>
    </form>
    <div class="d-flex justify-content-center mb-3">
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCompra" title="Agregar compra">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-bag-plus-fill" viewBox="0 0 16 16">
          <path fill-rule="evenodd" d="M10.5 3.5a2.5 2.5 0 0 0-5 0V4h5zm1 0V4H15v10a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V4h3.5v-.5a3.5 3.5 0 1 1 7 0M8.5 8a.5.5 0 0 0-1 0v1.5H6a.5.5 0 0 0 0 1h1.5V12a.5.5 0 0 0 1 0v-1.5H10a.5.5 0 0 0 0-1H8.5z"/>
        </svg>
        Agregar Compra
      </button>
    </div>
    <div id="mensaje-compra"></div>
    <!-- Modal de compra -->
    <div class="modal fade" id="modalCompra" tabindex="-1" aria-labelledby="modalCompraLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <form id="formCompra">
            <div class="modal-header">
              <h5 class="modal-title" id="modalCompraLabel">Agregar Compra</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
              <div class="mb-3">
                <label for="producto" class="form-label">Producto</label>
                <select class="form-select" id="producto" name="producto" required>
                  <option value="">Seleccione...</option>
                  <?php foreach($productos as $p): ?>
                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['producto']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="mb-3">
                <label for="cantidad" class="form-label">Cantidad</label>
                <input type="number" class="form-control" id="cantidad" name="cantidad" min="1" required>
              </div>
              <div class="mb-3">
                <label for="costo_compra" class="form-label">Costo de compra</label>
                <input type="number" class="form-control" id="costo_compra" name="costo_compra" min="0" step="0.01" required>
              </div>
              <div class="mb-3">
                <label for="costo_venta" class="form-label">Costo de venta</label>
                <input type="number" class="form-control" id="costo_venta" name="costo_venta" min="0" step="0.01" required>
              </div>
              <div class="mb-3">
                <label for="proveedor" class="form-label">Proveedor (opcional)</label>
                <input type="text" class="form-control" id="proveedor" name="proveedor">
              </div>
              <div class="mb-3">
                <label for="fecha" class="form-label">Fecha de compra</label>
                <input type="date" class="form-control" id="fecha" name="fecha" value="<?= date('Y-m-d') ?>" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Utilidad unitaria</label>
                <input type="text" class="form-control" id="utilidad_u" readonly>
              </div>
              <div class="mb-3">
                <label class="form-label">Utilidad total</label>
                <input type="text" class="form-control" id="utilidad_total" readonly>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-success">Agregar</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <!-- Historial de compras -->
    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Costo Compra</th>
            <th>Costo Venta</th>
            <th>Utilidad Total</th>
            <th>Fecha</th>
            <th>Proveedor</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody id="tbody-historial">
          <?php foreach($historial as $h): ?>
            <tr>
              <td><?= htmlspecialchars($h['producto']) ?></td>
              <td><?= htmlspecialchars($h['cantidad']) ?></td>
              <td>$<?= number_format($h['costo_compra'],2) ?></td>
              <td>$<?= number_format($h['costo_venta'],2) ?></td>
              <td>$<?= number_format($h['utilidad_total'],2) ?></td>
              <td><?= htmlspecialchars($h['fecha']) ?></td>
              <td><?= htmlspecialchars($h['proveedor']) ?></td>
              <td>
                <button class="btn btn-sm btn-warning btn-editar-compra" data-id="<?= $h['id'] ?>" title="Editar compra">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
                    <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325"/>
                  </svg>
                </button>
                <button class="btn btn-sm btn-danger btn-eliminar-compra" data-id="<?= $h['id'] ?>" title="Eliminar compra">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                    <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
                    <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
                  </svg>
                </button>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<!-- Modal de edición de compra -->
<div class="modal fade" id="modalEditarCompra" tabindex="-1" aria-labelledby="modalEditarCompraLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formEditarCompra">
        <div class="modal-header">
          <h5 class="modal-title" id="modalEditarCompraLabel">Editar Compra</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="editar_id" name="id">
          <div class="mb-3">
            <label for="editar_cantidad" class="form-label">Cantidad</label>
            <input type="number" class="form-control" id="editar_cantidad" name="cantidad" min="1" required>
          </div>
          <div class="mb-3">
            <label for="editar_costo_compra" class="form-label">Costo de compra</label>
            <input type="number" class="form-control" id="editar_costo_compra" name="costo_compra" min="0" step="0.01" required>
          </div>
          <div class="mb-3">
            <label for="editar_costo_venta" class="form-label">Costo de venta</label>
            <input type="number" class="form-control" id="editar_costo_venta" name="costo_venta" min="0" step="0.01" required>
          </div>
          <div class="mb-3">
            <label for="editar_proveedor" class="form-label">Proveedor (opcional)</label>
            <input type="text" class="form-control" id="editar_proveedor" name="proveedor">
          </div>
          <div class="mb-3">
            <label for="editar_fecha" class="form-label">Fecha de compra</label>
            <input type="date" class="form-control" id="editar_fecha" name="fecha" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Utilidad unitaria</label>
            <input type="text" class="form-control" id="editar_utilidad_u" readonly>
          </div>
          <div class="mb-3">
            <label class="form-label">Utilidad total</label>
            <input type="text" class="form-control" id="editar_utilidad_total" readonly>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-success">Guardar Cambios</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Cálculo dinámico de utilidades
const costoCompra = document.getElementById('costo_compra');
const costoVenta = document.getElementById('costo_venta');
const cantidad = document.getElementById('cantidad');
const utilidadU = document.getElementById('utilidad_u');
const utilidadTotal = document.getElementById('utilidad_total');
function calcularUtilidad() {
  const cc = parseFloat(costoCompra.value) || 0;
  const cv = parseFloat(costoVenta.value) || 0;
  const cant = parseInt(cantidad.value) || 0;
  const uU = cv - cc;
  utilidadU.value = isNaN(uU) ? '' : uU.toFixed(2);
  utilidadTotal.value = isNaN(uU) ? '' : (uU * cant).toFixed(2);
}
costoCompra.addEventListener('input', calcularUtilidad);
costoVenta.addEventListener('input', calcularUtilidad);
cantidad.addEventListener('input', calcularUtilidad);
// Validación y envío AJAX
const form = document.getElementById('formCompra');
form.addEventListener('submit', function(e) {
  e.preventDefault();
  // Validaciones
  if (!form.producto.value || !form.cantidad.value || !form.costo_compra.value || !form.costo_venta.value || !form.fecha.value) {
    mostrarMensaje('Todos los campos obligatorios deben estar completos.', 'danger');
    return;
  }
  if (parseFloat(form.costo_venta.value) < parseFloat(form.costo_compra.value)) {
    mostrarMensaje('El costo de venta no puede ser menor al costo de compra.', 'danger');
    return;
  }
  if (parseInt(form.cantidad.value) <= 0 || parseFloat(form.costo_compra.value) < 0 || parseFloat(form.costo_venta.value) < 0) {
    mostrarMensaje('No se permiten valores negativos o vacíos.', 'danger');
    return;
  }
  // Enviar AJAX
  const datos = new FormData(form);
  fetch('agregar_compra.php', {
    method: 'POST',
    body: datos
  })
  .then(r => r.json())
  .then(res => {
    if (res.status === 'ok') {
      mostrarMensaje('Compra registrada correctamente.', 'success');
      setTimeout(() => { location.reload(); }, 1200);
    } else {
      mostrarMensaje(res.msg || 'Error al registrar la compra.', 'danger');
    }
  })
  .catch(() => mostrarMensaje('Error de conexión.', 'danger'));
});
function mostrarMensaje(msg, tipo) {
  document.getElementById('mensaje-compra').innerHTML = `<div class="alert alert-${tipo} text-center">${msg}</div>`;
}
// --- EDICIÓN DE COMPRA ---
document.querySelectorAll('.btn-editar-compra').forEach(btn => {
  btn.addEventListener('click', function() {
    const id = this.getAttribute('data-id');
    // Buscar la fila y extraer los datos
    const fila = this.closest('tr');
    const tds = fila.querySelectorAll('td');
    document.getElementById('editar_id').value = id;
    document.getElementById('editar_cantidad').value = tds[1].innerText;
    document.getElementById('editar_costo_compra').value = tds[2].innerText.replace('$','');
    document.getElementById('editar_costo_venta').value = tds[3].innerText.replace('$','');
    document.getElementById('editar_proveedor').value = tds[6].innerText;
    document.getElementById('editar_fecha').value = tds[5].innerText;
    // Calcular utilidades
    calcularUtilidadEditar();
    var modal = new bootstrap.Modal(document.getElementById('modalEditarCompra'));
    modal.show();
  });
});
function calcularUtilidadEditar() {
  const cc = parseFloat(document.getElementById('editar_costo_compra').value) || 0;
  const cv = parseFloat(document.getElementById('editar_costo_venta').value) || 0;
  const cant = parseInt(document.getElementById('editar_cantidad').value) || 0;
  const uU = cv - cc;
  document.getElementById('editar_utilidad_u').value = isNaN(uU) ? '' : uU.toFixed(2);
  document.getElementById('editar_utilidad_total').value = isNaN(uU) ? '' : (uU * cant).toFixed(2);
}
document.getElementById('editar_costo_compra').addEventListener('input', calcularUtilidadEditar);
document.getElementById('editar_costo_venta').addEventListener('input', calcularUtilidadEditar);
document.getElementById('editar_cantidad').addEventListener('input', calcularUtilidadEditar);
// Envío AJAX edición
const formEditar = document.getElementById('formEditarCompra');
formEditar.addEventListener('submit', function(e) {
  e.preventDefault();
  const datos = new FormData(formEditar);
  fetch('editar_compra.php', {
    method: 'POST',
    body: datos
  })
  .then(r => r.json())
  .then(res => {
    if (res.status === 'ok') {
      mostrarMensaje('Compra editada correctamente.', 'success');
      setTimeout(() => { location.reload(); }, 1200);
    } else {
      mostrarMensaje(res.msg || 'Error al editar la compra.', 'danger');
    }
  })
  .catch(() => mostrarMensaje('Error de conexión.', 'danger'));
});
// --- FILTRO DE COMPRAS ---
document.getElementById('formFiltroCompras').addEventListener('submit', function(e) {
  e.preventDefault();
  const datos = new FormData(this);
  fetch('filtrar_comprar.php', {
    method: 'POST',
    body: datos
  })
  .then(r => r.text())
  .then(html => {
    document.getElementById('tbody-historial').innerHTML = html;
    // Mantener clases y estilos de la tabla tras el filtrado
    const tabla = document.getElementById('tabla-compras');
    if (tabla) {
      tabla.className = 'table table-striped table-bordered align-middle';
      const thead = tabla.querySelector('thead');
      if (thead) thead.className = '';
      const tr = thead ? thead.querySelector('tr') : null;
      if (tr) {
        tr.style.backgroundColor = '#f8f9fa';
        tr.style.color = '#212529';
        tr.querySelectorAll('th').forEach(th => {
          th.style.fontWeight = '600';
          th.style.borderBottom = '2px solid #dee2e6';
          th.style.backgroundColor = '#f8f9fa';
          th.style.color = '#212529';
        });
      }
    }
    // Reemplazar los botones de acción por el formato correcto si se perdieron los iconos
    document.querySelectorAll('#tbody-historial tr').forEach(tr => {
      const tds = tr.querySelectorAll('td');
      if (tds.length === 8) {
        const id = tds[0].parentNode.querySelector('.btn-editar-compra')?.getAttribute('data-id') || '';
        tds[7].innerHTML = `
          <button class="btn btn-sm btn-warning btn-editar-compra" data-id="${id}" title="Editar compra" style="padding:4px 6px;">
            <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" class=\"bi bi-pencil\" viewBox=\"0 0 16 16\">
              <path d=\"M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325\"/>
            </svg>
          </button>
          <button class="btn btn-sm btn-danger btn-eliminar-compra" data-id="${id}" title="Eliminar compra" style="padding:4px 6px;">
            <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" class=\"bi bi-trash\" viewBox=\"0 0 16 16\">
              <path d=\"M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z\"/>
              <path d=\"M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z\"/>
            </svg>
          </button>
        `;
      }
    });
    // Reasignar eventos a los nuevos botones de editar/eliminar
    asignarEventosBotones();
  });
});
document.getElementById('btnLimpiarFiltro').addEventListener('click', function() {
  document.getElementById('filtro_fecha_inicio').value = '';
  document.getElementById('filtro_fecha_fin').value = '';
  document.getElementById('filtro_proveedor').value = '';
  document.getElementById('formFiltroCompras').dispatchEvent(new Event('submit'));
});
document.getElementById('btnExportarPDF').addEventListener('click', function() {
  exportarReporte('pdf');
});
document.getElementById('btnExportarExcel').addEventListener('click', function() {
  exportarReporte('excel');
});
function exportarReporte(tipo) {
  const form = document.getElementById('formFiltroCompras');
  const datos = new FormData(form);
  let params = new URLSearchParams();
  for (const [key, value] of datos.entries()) {
    params.append(key, value);
  }
  window.open('exportar_compras.php?tipo=' + tipo + '&' + params.toString(), '_blank');
}
function asignarEventosBotones() {
  // Reasignar eventos de editar
  document.querySelectorAll('.btn-editar-compra').forEach(btn => {
    btn.addEventListener('click', function() {
      const id = this.getAttribute('data-id');
      const fila = this.closest('tr');
      const tds = fila.querySelectorAll('td');
      document.getElementById('editar_id').value = id;
      document.getElementById('editar_cantidad').value = tds[1].innerText;
      document.getElementById('editar_costo_compra').value = tds[2].innerText.replace('$','');
      document.getElementById('editar_costo_venta').value = tds[3].innerText.replace('$','');
      document.getElementById('editar_proveedor').value = tds[6].innerText;
      document.getElementById('editar_fecha').value = tds[5].innerText;
      calcularUtilidadEditar();
      var modal = new bootstrap.Modal(document.getElementById('modalEditarCompra'));
      modal.show();
    });
  });
  // Evento para eliminar
  document.querySelectorAll('.btn-eliminar-compra').forEach(btn => {
    btn.addEventListener('click', function() {
      const id = this.getAttribute('data-id');
      if (confirm('¿Estás seguro de eliminar esta compra?')) {
        fetch('eliminar_compra.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: 'id=' + encodeURIComponent(id)
        })
        .then(r => r.json())
        .then(res => {
          if (res.status === 'ok') {
            mostrarMensaje('Compra eliminada correctamente.', 'success');
            // Eliminar la fila de la tabla sin recargar
            btn.closest('tr').remove();
          } else {
            mostrarMensaje(res.msg || 'Error al eliminar la compra.', 'danger');
          }
        })
        .catch(() => mostrarMensaje('Error de conexión.', 'danger'));
      }
    });
  });
}
// Llamar al cargar la página
asignarEventosBotones();
</script>
</body>
</html> 