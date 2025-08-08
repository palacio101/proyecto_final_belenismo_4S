<?php
session_start();
if (!isset($_SESSION['usuario'])) {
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
      <div class="menu-item active"><a href="compras.php"><img src="/iconos/catalogo-blanca.png" class="icon"><span>Compras</span></a></div>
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
        <button type="submit" class="btn btn-primary">Filtrar</button>
        <button type="button" class="btn btn-secondary" id="btnLimpiarFiltro">Limpiar</button>
        <button type="button" class="btn btn-danger" id="btnExportarPDF">Exportar a PDF</button>
        <button type="button" class="btn btn-success" id="btnExportarExcel">Exportar a Excel</button>
      </div>
    </form>
    <div class="d-flex justify-content-center mb-3">
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCompra">Agregar Compra</button>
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
    <div class="table-responsive mt-4">
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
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
                <button class="btn btn-sm btn-warning btn-editar-compra" data-id="<?= $h['id'] ?>">Editar</button>
                <button class="btn btn-sm btn-danger btn-eliminar-compra" data-id="<?= $h['id'] ?>">Eliminar</button>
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
  fetch('filtrar_compras.php', {
    method: 'POST',
    body: datos
  })
  .then(r => r.text())
  .then(html => {
    document.getElementById('tbody-historial').innerHTML = html;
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