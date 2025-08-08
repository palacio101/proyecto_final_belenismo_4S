<?php

// Verifica si el usuario está logueado
if (!session_start()) {
    header("Location: index.php?logout=1");
    exit();
}

// Estas cabeceras impiden que el navegador almacene en caché la página protegida
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");


require 'conexion.php';
$nombre_usuario = '';
if (isset($_SESSION['cedula'])) {
    $cedula = $_SESSION['cedula'];
    $stmt = $conexion->prepare("SELECT nombre, apellido FROM usuario WHERE cedula = ? LIMIT 1");
    $stmt->bind_param("s", $cedula);
    $stmt->execute();
    $stmt->bind_result($nombre, $apellido);
    if ($stmt->fetch()) {
        $nombre_usuario = $nombre . ' ' . $apellido;
    }
    $stmt->close();
} else {
    header('Location: index.php?logout=1');
    exit();
}

// Estadísticas reales
// Total productos en stock
$res = $conexion->query("SELECT SUM(cantidad) as total_stock FROM productos WHERE cantidad > 0");
$total_stock = $res && ($row = $res->fetch_assoc()) ? (int)$row['total_stock'] : 0;
// Total productos sin stock
$res = $conexion->query("SELECT COUNT(*) as sin_stock FROM productos WHERE cantidad = 0");
$sin_stock = $res && ($row = $res->fetch_assoc()) ? (int)$row['sin_stock'] : 0;
// Total clientes
$res = $conexion->query("SELECT COUNT(*) as total_clientes FROM clientes");
$total_clientes = $res && ($row = $res->fetch_assoc()) ? (int)$row['total_clientes'] : 0;
// Ventas del día
$res = $conexion->query("SELECT SUM(total) as ventas_dia FROM ventas WHERE DATE(fecha) = CURDATE()");
$ventas_dia = $res && ($row = $res->fetch_assoc()) ? (float)$row['ventas_dia'] : 0;
// Ventas totales
$res = $conexion->query("SELECT SUM(total) as ventas_totales FROM ventas");
$ventas_totales = $res && ($row = $res->fetch_assoc()) ? (float)$row['ventas_totales'] : 0;

?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesebres Artesanales</title>
  <link rel="stylesheet" href="inicio.css">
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
            <?php else: ?>
            <div class="menu-item">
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
    <h1 style="text-align:center;margin-bottom:1.5rem;">
      <span style="vertical-align:middle;display:inline-block;">
        <svg width="36" height="36" viewBox="0 0 32 32" fill="none" style="vertical-align:middle;margin-right:0.5rem;">
          <circle cx="16" cy="12" r="7" fill="#b2dfdb"/>
          <ellipse cx="16" cy="25" rx="10" ry="6" fill="#b2dfdb"/>
        </svg>
      </span>
      <span style="color:#1E696E;vertical-align:middle;">Bienvenido, <?= htmlspecialchars($nombre_usuario) ?></span>
    </h1>
    <div id="tarjetas-estadisticas" class="gallery" style="margin-top:2rem;">
      <div class="gallery-item">
        <div class="card-icon" style="margin-top:1.2rem;">
          <svg width="32" height="32" fill="none"><rect x="6" y="10" width="20" height="14" rx="3" fill="#b2dfdb"/><rect x="10" y="6" width="12" height="6" rx="2" fill="#1E696E"/></svg>
        </div>
        <div class="card-value" style="font-size:2.1rem;font-weight:700;color:#1E696E;margin-bottom:0.2rem;">
          <?= $total_stock ?>
        </div>
        <div class="gallery-caption">Productos en stock</div>
        <canvas id="pie-stock" height="120" style="margin-top:1rem;"></canvas>
      </div>
      <div class="gallery-item">
        <div class="card-icon" style="margin-top:1.2rem;">
          <svg width="32" height="32" fill="none"><circle cx="16" cy="16" r="14" fill="#b2dfdb"/><text x="16" y="22" text-anchor="middle" font-size="16" fill="#1E696E" font-family="Segoe UI,Arial,sans-serif">👥</text></svg>
        </div>
        <div class="card-value" style="font-size:2.1rem;font-weight:700;color:#1E696E;margin-bottom:0.2rem;">
          <?= $total_clientes ?>
        </div>
        <div class="gallery-caption">Clientes registrados</div>
        <canvas id="pie-clientes" height="120" style="margin-top:1rem;"></canvas>
      </div>
      <div class="gallery-item">
        <div class="card-icon" style="margin-top:1.2rem;">
          <svg width="32" height="32" fill="none"><circle cx="16" cy="16" r="14" fill="#b2dfdb"/><text x="16" y="22" text-anchor="middle" font-size="20" fill="#1E696E" font-family="Segoe UI,Arial,sans-serif">×</text></svg>
        </div>
        <div class="card-value" style="font-size:2.1rem;font-weight:700;color:#1E696E;margin-bottom:0.2rem;">
          <?= $sin_stock ?>
        </div>
        <div class="gallery-caption">Productos sin stock</div>
        <canvas id="pie-sinstock" height="120" style="margin-top:1rem;"></canvas>
      </div>
      <div class="gallery-item">
        <div class="card-icon" style="margin-top:1.2rem;">
          <svg width="32" height="32" fill="none"><circle cx="16" cy="16" r="14" fill="#b2dfdb"/><text x="16" y="22" text-anchor="middle" font-size="20" fill="#1E696E" font-family="Segoe UI,Arial,sans-serif">$</text></svg>
        </div>
        <div class="card-value" style="font-size:2.1rem;font-weight:700;color:#1E696E;margin-bottom:0.2rem;">
          $<?= number_format($ventas_dia, 2) ?> <span style="font-size:1rem;font-weight:400;color:#888;">COP</span>
        </div>
        <div class="gallery-caption">Ventas del día</div>
        <canvas id="pie-ventasdia" height="120" style="margin-top:1rem;"></canvas>
      </div>
      <div class="gallery-item">
        <div class="card-icon" style="margin-top:1.2rem;">
          <svg width="32" height="32" fill="none"><circle cx="16" cy="16" r="14" fill="#b2dfdb"/><text x="16" y="22" text-anchor="middle" font-size="20" fill="#1E696E" font-family="Segoe UI,Arial,sans-serif">Σ</text></svg>
        </div>
        <div class="card-value" style="font-size:2.1rem;font-weight:700;color:#1E696E;margin-bottom:0.2rem;">
          $<?= number_format($ventas_totales, 2) ?> <span style="font-size:1rem;font-weight:400;color:#888;">COP</span>
        </div>
        <div class="gallery-caption">Ventas totales</div>
        <canvas id="pie-ventastotales" height="120" style="margin-top:1rem;"></canvas>
      </div>
    </div>
    <div style="text-align:center;margin:2rem 0 1rem 0;">
      <button id="btn-imprimir-tarjetas" style="padding:0.5rem 1.2rem;font-size:1rem;border-radius:6px;background:#fff;color:#1E696E;border:1px solid #1E696E;cursor:pointer;font-weight:bold;">Imprimir / PDF</button>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
      document.getElementById('btn-imprimir-tarjetas').addEventListener('click', function() {
        var tarjetas = document.getElementById('tarjetas-estadisticas');
        var btn = document.getElementById('btn-imprimir-tarjetas');
        btn.style.display = 'none';
        html2pdf().from(tarjetas).set({
          margin: 10,
          filename: 'estadisticas_belenismo.pdf',
          html2canvas: { scale: 2 },
          jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
        }).save().then(function() {
          btn.style.display = 'inline-block';
        });
      });
      window.onbeforeprint = function() {
        document.getElementById('btn-imprimir-tarjetas').style.display = 'none';
      };
      window.onafterprint = function() {
        document.getElementById('btn-imprimir-tarjetas').style.display = 'inline-block';
      };
    </script>
  </div>
  <!-- Modales de detalle para cada tarjeta -->
  <div id="modal-detalle" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.25);z-index:9999;align-items:center;justify-content:center;">
    <div id="modal-contenido" style="background:#fff;max-width:840px;width:95vw;padding:1.5rem 1.2rem 1.2rem 1.2rem;border-radius:10px;box-shadow:0 2px 16px #0002;position:relative;">
      <button id="cerrar-modal-detalle" style="position:absolute;top:10px;right:10px;background:none;border:none;font-size:1.5rem;color:#000;cursor:pointer;">&times;</button>
      <div id="detalle-tarjeta"></div>
      <div style="display:flex;gap:0.5rem;justify-content:center;margin-top:1.2rem;">
        <button id="btn-imprimir-detalle" style="font-size:0.95rem;padding:0.4rem 1rem;border-radius:5px;background:#fff;color:#1E696E;border:1px solid #1E696E;cursor:pointer;">Imprimir</button>
        <button id="btn-pdf-detalle" style="font-size:0.95rem;padding:0.4rem 1rem;border-radius:5px;background:#fff;color:#1E696E;border:1px solid #1E696E;cursor:pointer;">PDF</button>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
  <script>
  // Ejemplo de datos para productos en stock por tipo
  const productosPorTipo = <?php
  $res = $conexion->query("SELECT tipo, SUM(cantidad) as total FROM productos GROUP BY tipo");
  $tipos = [];
  $totales = [];
  while ($row = $res->fetch_assoc()) {
    $tipos[] = $row['tipo'];
    $totales[] = (int)$row['total'];
  }
  echo json_encode(['labels'=>$tipos,'data'=>$totales]);
  ?>;

  // Datos de productos en stock y próximos a agotarse
  const productosStock = <?php
  $res = $conexion->query("SELECT producto, tipo, cantidad, precio, estado FROM productos WHERE cantidad > 0 ORDER BY cantidad DESC");
  $productos = [];
  $proximos = [];
  while ($row = $res->fetch_assoc()) {
    $productos[] = $row;
    if ($row['cantidad'] <= 5) $proximos[] = $row;
  }
  echo json_encode(['productos'=>$productos,'proximos'=>$proximos]);
  ?>;

  // Datos de clientes
  const clientesRegistrados = <?php
  $res = $conexion->query("SELECT nombre, apellido, cedula, direccion, telefono, correo FROM clientes ORDER BY nombre, apellido");
  $clientes = [];
  while ($row = $res->fetch_assoc()) $clientes[] = $row;
  echo json_encode($clientes);
  ?>;

  function abrirModalDetalle(titulo, contenidoHtml, chartConfig) {
    document.getElementById('detalle-tarjeta').innerHTML =
      `<h2 style='text-align:center;color:#1E696E;font-size:1.2rem;margin-bottom:1rem;'>${titulo}</h2>` +
      contenidoHtml +
      `<canvas id='grafico-tarjeta' style='margin:1.2rem auto;max-width:340px;'></canvas>`;
    document.getElementById('modal-detalle').style.display = 'flex';
    if (chartConfig) {
      setTimeout(() => {
        new Chart(document.getElementById('grafico-tarjeta').getContext('2d'), chartConfig);
      }, 100);
    }
  }
  // Función para obtener datos de ventas por fecha vía AJAX
  async function obtenerInformeVentas(tipo, fechaInicio, fechaFin) {
    const res = await fetch('informe_ventas_ajax.php?tipo='+tipo+'&inicio='+fechaInicio+'&fin='+fechaFin);
    return await res.text();
  }
  // Modificar el evento de la tarjeta de ventas del día (idx 3) y ventas totales (idx 4)
  document.querySelectorAll('.gallery-item').forEach((item, idx) => {
    item.style.cursor = 'pointer';
    item.onclick = async function() {
      if (idx === 0) { // Productos en stock
        let html = '';
        if (productosStock.productos.length === 0) {
          html = `<p style='color:#c00;text-align:center;'>No hay productos en stock.</p>`;
        } else {
          html = `<table style='width:100%;font-size:13px;margin-bottom:1rem;border-collapse:collapse;'>
            <thead><tr><th>Producto</th><th>Tipo</th><th>Cant.</th><th>Precio</th><th>Estado</th></tr></thead><tbody>` +
            productosStock.productos.map(p => `<tr><td>${p.producto}</td><td>${p.tipo}</td><td>${p.cantidad}</td><td>$${parseFloat(p.precio).toFixed(2)}</td><td>${p.estado}</td></tr>`).join('') +
            `</tbody></table>`;
          if (productosStock.proximos.length > 0) {
            html += `<div style='margin-top:1rem;'><strong>Próximos a agotarse:</strong><ul style='margin:0;padding-left:1.2em;'>` +
              productosStock.proximos.map(p => `<li>${p.producto} (${p.cantidad} unidades)</li>`).join('') +
              `</ul></div>`;
          }
        }
        abrirModalDetalle('Detalle de productos en stock', html, null);
      }
      else if (idx === 1) { // Clientes registrados
        let html = '';
        if (clientesRegistrados.length === 0) {
          html = `<p style='color:#c00;text-align:center;'>No hay clientes registrados.</p>`;
        } else {
          html = `<table style='width:100%;font-size:13px;margin-bottom:1rem;border-collapse:collapse;'>
            <thead><tr><th>Nombre</th><th>Apellido</th><th>Cédula</th><th>Dirección</th><th>Teléfono</th><th>Correo</th></tr></thead><tbody>` +
            clientesRegistrados.map(c => `<tr><td>${c.nombre}</td><td>${c.apellido}</td><td>${c.cedula}</td><td>${c.direccion}</td><td>${c.telefono}</td><td>${c.correo}</td></tr>`).join('') +
            `</tbody></table>`;
        }
        abrirModalDetalle('Clientes registrados', html, null);
      }
      else if (idx === 2) { /* ... productos sin stock ... */ }
      else if (idx === 3 || idx === 4) { // Ventas del día o totales
        let hoy = new Date().toISOString().slice(0,10);
        let desde = hoy, hasta = hoy;
        if (idx === 4) desde = '';
        abrirModalDetalle(
          idx === 3 ? 'Informe de ventas del día' : 'Consolidado de ventas',
          `<div style='margin-bottom:1rem;'>
            <label>Desde: <input type='date' id='fecha-inicio' value='${desde}'></label>
            <label style='margin-left:1rem;'>Hasta: <input type='date' id='fecha-fin' value='${hasta}'></label>
          </div>
          <div id='informe-ventas-detalle'>Cargando...</div>`,
          null
        );
        async function cargarInforme() {
          const inicio = document.getElementById('fecha-inicio').value;
          const fin = document.getElementById('fecha-fin').value;
          document.getElementById('informe-ventas-detalle').innerHTML = 'Cargando...';
          document.getElementById('informe-ventas-detalle').innerHTML = await obtenerInformeVentas(idx === 3 ? 'dia' : 'total', inicio, fin);
        }
        document.getElementById('fecha-inicio').onchange = cargarInforme;
        document.getElementById('fecha-fin').onchange = cargarInforme;
        cargarInforme();
      }
    };
  });
  document.getElementById('cerrar-modal-detalle').onclick = function() {
    document.getElementById('modal-detalle').style.display = 'none';
    document.getElementById('detalle-tarjeta').innerHTML = '';
  };
  document.getElementById('btn-imprimir-detalle').onclick = function() {
    var printContents = document.getElementById('modal-contenido').innerHTML;
    var printWindow = window.open('', '', 'width=420,height=600');
    printWindow.document.write('<html><head><title>Imprimir Detalle</title>');
    printWindow.document.write('<style>body{font-family:Segoe UI,sans-serif;font-size:13px;color:#1E696E;margin:0;padding:0;}h2{text-align:center;}@media print{body{margin:0;padding:0;}}</style>');
    printWindow.document.write('</head><body>' + printContents + '</body></html>');
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
  };
  document.getElementById('btn-pdf-detalle').onclick = function() {
    var modal = document.getElementById('modal-contenido');
    var btns = document.querySelectorAll('#btn-imprimir-detalle,#btn-pdf-detalle,#cerrar-modal-detalle');
    btns.forEach(b=>b.style.display='none');
    html2pdf().from(modal).set({
      margin: 10,
      filename: 'detalle_estadistica.pdf',
      html2canvas: { scale: 2 },
      jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
    }).save().then(function() {
      btns.forEach(b=>b.style.display='inline-block');
    });
  };
  // Función para mostrar porcentajes en los gráficos
  Chart.register(window.ChartDataLabels);
  function getPieOptions() {
    return {
      plugins: {
        legend: { position: 'bottom' },
        datalabels: {
          color: '#222',
          font: { weight: 'bold' },
          formatter: (value, ctx) => {
            let sum = ctx.chart.data.datasets[0].data.reduce((a,b)=>a+b,0);
            let pct = sum ? (value/sum*100).toFixed(1) : 0;
            return pct+"%";
          }
        }
      },
      responsive:true
    };
  }
  // Gráfica pastel para productos en stock por tipo
  new Chart(document.getElementById('pie-stock').getContext('2d'), {
    type: 'pie',
    data: {
      labels: productosPorTipo.labels,
      datasets: [{
        data: productosPorTipo.data,
        backgroundColor: ['#1E696E','#b2dfdb','#40916c','#ffc107','#e74c3c','#888'],
      }]
    },
    options: getPieOptions()
  });
  // Gráfica pastel para clientes por inicial del apellido
  const clientesPorInicial = (() => {
    const conteo = {};
    clientesRegistrados.forEach(c => {
      const ini = (c.apellido||'').charAt(0).toUpperCase();
      conteo[ini] = (conteo[ini]||0)+1;
    });
    return conteo;
  })();
  new Chart(document.getElementById('pie-clientes').getContext('2d'), {
    type: 'pie',
    data: {
      labels: Object.keys(clientesPorInicial),
      datasets: [{
        data: Object.values(clientesPorInicial),
        backgroundColor: ['#1E696E','#b2dfdb','#40916c','#ffc107','#e74c3c','#888'],
      }]
    },
    options: getPieOptions()
  });
  // Gráfica pastel para productos sin stock por tipo
  const productosSinStock = <?php
  $res = $conexion->query("SELECT tipo, COUNT(*) as total FROM productos WHERE cantidad = 0 GROUP BY tipo");
  $tipos = [];
  $totales = [];
  while ($row = $res->fetch_assoc()) {
    $tipos[] = $row['tipo'];
    $totales[] = (int)$row['total'];
  }
  echo json_encode(['labels'=>$tipos,'data'=>$totales]);
  ?>;
  new Chart(document.getElementById('pie-sinstock').getContext('2d'), {
    type: 'pie',
    data: {
      labels: productosSinStock.labels,
      datasets: [{
        data: productosSinStock.data,
        backgroundColor: ['#e74c3c','#ffc107','#b2dfdb','#1E696E','#40916c','#888'],
      }]
    },
    options: getPieOptions()
  });
  // Gráfica pastel para ventas del día y ventas totales (dummy, puedes personalizar)
  new Chart(document.getElementById('pie-ventasdia').getContext('2d'), {
    type: 'pie',
    data: {
      labels: ['Ventas','Resto'],
      datasets: [{
        data: [<?= $ventas_dia ?>, Math.max(1,<?= $ventas_totales ?>-<?= $ventas_dia ?>)],
        backgroundColor: ['#40916c','#b2dfdb'],
      }]
    },
    options: getPieOptions()
  });
  new Chart(document.getElementById('pie-ventastotales').getContext('2d'), {
    type: 'pie',
    data: {
      labels: ['Ventas totales'],
      datasets: [{
        data: [<?= $ventas_totales ?>],
        backgroundColor: ['#1E696E'],
      }]
    },
    options: getPieOptions()
  });
  </script>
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
<footer style="width:100%;text-align:center;padding:1rem 0 0.5rem 0;font-size:0.95rem;color:#888;background:none;position:fixed;left:0;bottom:0;z-index:100;box-shadow:0 -2px 8px rgba(30,105,110,0.10);">
    © ConstruSoftware. Propiedad de ConstruSoftware.
  </footer>
</body>
</html>
