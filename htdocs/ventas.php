<?php

// Mostrar errores para depuración
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'conexion.php';
//logout
if (!session_start()) {
    header("Location: logout_ventas.php");
    exit();
}
// Cabeceras para evitar caché
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
// Verificar si el usuario está logueado
if (!isset($_SESSION['cedula'])) {
    header("Location: login.php");
    exit();
}

// Reemplazo el bloque de logout por un enlace a logout_ventas.php
if (isset($_GET['logout'])) {
    header("Location: logout_ventas.php");
    exit();
}

// Verificar conexión básica
if ($conexion->connect_error) {
    die("Error: No se puede conectar a la base de datos.");
}

// Inicializar carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Procesar creación de cliente nuevo
if (isset($_POST['crear_cliente'])) {
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $cedula = trim($_POST['cedula']);
    $telefono = trim($_POST['telefono']);
    $correo = trim($_POST['correo']);
    $direccion = trim($_POST['direccion']);
    
    $errores = [];
    
    if (empty($nombre)) $errores[] = "El nombre es obligatorio";
    if (empty($apellido)) $errores[] = "El apellido es obligatorio";
    if (empty($cedula)) $errores[] = "La cédula es obligatoria";
    
    if (empty($errores)) {
        // Verificar si la cédula ya existe
        $sql_check = "SELECT id FROM clientes WHERE cedula = ?";
        $stmt_check = $conexion->prepare($sql_check);
        if ($stmt_check) {
            $stmt_check->bind_param("s", $cedula);
            $stmt_check->execute();
            $result_check = $stmt_check->get_result();
            
            if ($result_check && $result_check->num_rows > 0) {
                $errores[] = "Ya existe un cliente con esa cédula";
            }
        }
    }
    
    if (empty($errores)) {
        $sql_insert = "INSERT INTO clientes (nombre, apellido, cedula, telefono, correo, direccion) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt_insert = $conexion->prepare($sql_insert);
        
        if ($stmt_insert) {
            $stmt_insert->bind_param("ssssss", $nombre, $apellido, $cedula, $telefono, $correo, $direccion);
            
            if ($stmt_insert->execute()) {
                $mensaje_cliente = "Cliente creado exitosamente. ID: " . $conexion->insert_id;
                $cliente_creado = [
                    'id' => $conexion->insert_id,
                    'nombre' => $nombre,
                    'apellido' => $apellido,
                    'cedula' => $cedula
                ];
            } else {
                $errores[] = "Error al crear el cliente: " . $stmt_insert->error;
            }
        } else {
            $errores[] = "Error al preparar consulta: " . $conexion->error;
        }
    }
    
    if (!empty($errores)) {
        $error_cliente = implode(", ", $errores);
    }
}

// Agregar producto al carrito
if (isset($_GET['agregar'])) {
    $id = (int)$_GET['agregar'];
    $sql = "SELECT id, producto, precio, cantidad FROM productos WHERE id = $id AND estado = 'Disponible' AND cantidad > 0";
    $res = $conexion->query($sql);
    if ($res && $row = $res->fetch_assoc()) {
        if (isset($_SESSION['carrito'][$id])) {
            $_SESSION['carrito'][$id]['cantidad'] += 1;
        } else {
            $_SESSION['carrito'][$id] = $row;
            $_SESSION['carrito'][$id]['cantidad'] = 1;
        }
    } else {
        $_SESSION['error_carrito'] = 'No se pudo agregar el producto al carrito. Puede que no exista o no haya stock.';
    }
    header("Location: ventas.php");
    exit;
}

// Eliminar producto del carrito
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    unset($_SESSION['carrito'][$id]);
    header("Location: ventas.php");
    exit;
}

// Cancelar venta
if (isset($_GET['cancelar'])) {
    $_SESSION['carrito'] = [];
    header("Location: ventas.php");
    exit;
}

// Nueva venta
if (isset($_GET['nueva_venta'])) {
    $_SESSION['carrito'] = [];
    $mensaje = "Nueva venta iniciada.";
}

// Registrar venta
if (isset($_POST['registrar_venta']) && count($_SESSION['carrito']) > 0) {
    $cliente_id = (int)$_POST['cliente_id'];
    $total = 0;
    foreach ($_SESSION['carrito'] as $item) {
        $total += $item['precio'] * $item['cantidad'];
    }
    $fecha = date('Y-m-d H:i:s');
    $sql = "INSERT INTO ventas (cliente_id, fecha, total) VALUES (?, ?, ?)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param('isd', $cliente_id, $fecha, $total);
    if ($stmt->execute()) {
        $id_venta = $conexion->insert_id;
        $productos_vendidos = [];
        foreach ($_SESSION['carrito'] as $item) {
            $sql = "INSERT INTO detalle_venta (id_venta, id_producto, cantidad, precio_unitario) VALUES (?, ?, ?, ?)";
            $stmt2 = $conexion->prepare($sql);
            $stmt2->bind_param('iiid', $id_venta, $item['id'], $item['cantidad'], $item['precio']);
            $stmt2->execute();
            $sql = "UPDATE productos SET cantidad = cantidad - ? WHERE id = ?";
            $stmt3 = $conexion->prepare($sql);
            $stmt3->bind_param('ii', $item['cantidad'], $item['id']);
            $stmt3->execute();
            $productos_vendidos[] = [
                'producto' => $item['producto'],
                'cantidad' => $item['cantidad'],
                'precio' => $item['precio']
            ];
        }
        // Obtener todos los datos del cliente
        $sql_cliente = "SELECT nombre, apellido, cedula, telefono, correo, direccion FROM clientes WHERE id = ?";
        $stmt_cliente = $conexion->prepare($sql_cliente);
        $stmt_cliente->bind_param('i', $cliente_id);
        $stmt_cliente->execute();
        $res_cliente = $stmt_cliente->get_result();
        $cliente_data = $res_cliente && $res_cliente->fetch_assoc() ? $res_cliente->fetch_assoc() : [];
        // Guardar datos del recibo en sesión para mostrarlo después del reload
        $_SESSION['recibo_venta'] = [
            'id_venta' => $id_venta,
            'cliente_nombre' => isset($cliente_data['nombre']) && isset($cliente_data['apellido']) ? $cliente_data['nombre'] . ' ' . $cliente_data['apellido'] : '',
            'direccion' => isset($cliente_data['direccion']) ? $cliente_data['direccion'] : '',
            'telefono' => isset($cliente_data['telefono']) ? $cliente_data['telefono'] : '',
            'cedula' => isset($cliente_data['cedula']) ? $cliente_data['cedula'] : '',
            'correo' => isset($cliente_data['correo']) ? $cliente_data['correo'] : '',
            'fecha' => $fecha,
            'productos' => $productos_vendidos,
            'total' => $total
        ];
        $mensaje = 'Venta registrada correctamente';
        $_SESSION['carrito'] = [];
        header('Location: ventas.php?recibo=1');
        exit();
    } else {
        $mensaje = 'Error al registrar venta';
    }
}

// Obtener productos - Consulta simplificada
$busqueda = $_GET['busqueda'] ?? '';
$estado = $_GET['estado'] ?? '';

// Cambiado: ahora incluye imagen y codigo_barras
$sql_productos = "SELECT id, producto, tipo, precio, cantidad, estado, imagen, codigo_barras FROM productos WHERE 1=1";

if (!empty($busqueda)) {
    $busqueda = $conexion->real_escape_string($busqueda);
    $sql_productos .= " AND (producto LIKE '%$busqueda%' OR codigo_barras LIKE '%$busqueda%')";
}

if (!empty($estado)) {
    $estado = $conexion->real_escape_string($estado);
    $sql_productos .= " AND estado = '$estado'";
}

$sql_productos .= " ORDER BY producto";

$resultado = $conexion->query($sql_productos);
$productos = [];
if ($resultado) {
    $productos = $resultado->fetch_all(MYSQLI_ASSOC);
}

// Obtener clientes
$res = $conexion->query("SELECT id, nombre, apellido, cedula FROM clientes ORDER BY nombre, apellido");
$clientes = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];

// Mostrar errores del carrito si existen
if (isset($_SESSION['error_carrito'])) {
    echo '<div class="mensaje" style="background:#f8d7da;color:#721c24;">' . htmlspecialchars($_SESSION['error_carrito']) . '</div>';
    unset($_SESSION['error_carrito']);
}

// Mostrar mensaje si la venta ya fue realizada y el recibo ya no está en sesión
if (isset($_GET['recibo']) && !isset($_SESSION['recibo_venta'])) {
    echo '<div class="mensaje" style="background:#d8f3dc;padding:1rem;border-radius:8px;margin:2rem auto;max-width:400px;text-align:center;color:#1b4332;font-size:1.1rem;">La venta ya fue realizada.</div>';
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ventas - Belenismo 4S</title>
    <link rel="stylesheet" href="ventas.css">
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <a href="inicio.php">
                <img src="/iconos/logo-belenismo-negro-sinFondo.png" alt="Logo Belenismo4S" class="logo-sidebar">
            </a>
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
                <div class="menu-item active">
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
                <div class="menu-item active">
                    <a href="ventas.php">
                        <img src="/iconos/ventas-blanca.png" class="icon">
                        <span>Ventas</span>
                    </a>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="sidebar-footer">
            <div class="logout-btn">
                <a href="index.php">
                    <img src="/iconos/cerrar-sesion.png" class="icon-close">
                    <span>Cerrar Sesión</span>
                </a>
            </div>
        </div>
    </div>

    <div class="main-container">
        <h1>Ventas Belenismo 4S</h1>
        <div class="cliente-carrito-wrapper">
            <div class="form-cliente-wrapper">
                <form class="form-cliente" method="post" style="margin-bottom:0;">
                    <label for="cliente_id">Seleccionar Cliente:</label>
                    <select id="cliente_id" name="cliente_id" required>
                        <option value="">Seleccione un cliente...</option>
                        <?php foreach ($clientes as $cliente): ?>
                            <option value="<?= $cliente['id'] ?>">
                                <?= htmlspecialchars($cliente['nombre'] . ' ' . $cliente['apellido'] . ' - ' . $cliente['cedula']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="button" class="btn-accion btn-crear" onclick="abrirModalCliente()"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-add" viewBox="0 0 16 16">
                    <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m.5-5v1h1a.5.5 0 0 1 0 1h-1v1a.5.5 0 0 1-1 0v-1h-1a.5.5 0 0 1 0-1h1v-1a.5.5 0 0 1 1 0m-2-6a3 3 0 1 1-6 0 3 3 0 0 1 6 0M8 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4"/>
                    <path d="M8.256 14a4.5 4.5 0 0 1-.229-1.004H3c.001-.246.154-.986.832-1.664C4.484 10.68 5.711 10 8 10q.39 0 .74.025c.226-.341.496-.65.804-.918Q8.844 9.002 8 9c-5 0-6 3-6 4s1 1 1 1z"/>
                    </svg></button>
                    <button type="submit" name="registrar_venta" class="btn-accion" id="btn-realizar-venta" disabled><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cart3" viewBox="0 0 16                       16">
                    <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .49.598l-1 5a.5.5 0 0 1-.465.401l-9.397.472L4.415 11H13a.5.5 0 0 1 0 1H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M3.102                        4l.84 4.479 9.144-.459L13.89 4zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
                    </svg></button>
                </form>
            </div>
            <div class="carrito-wrapper">
                <div class="carrito">
                    <h2>Carrito de Compras</h2>
                    <?php if (count($_SESSION['carrito']) > 0): ?>
                        <?php
                        // Obtener lista de clientes
                        $sql_clientes = "SELECT id, nombre, apellido, cedula FROM clientes ORDER BY nombre, apellido";
                        $resultado_clientes = $conexion->query($sql_clientes);
                        $clientes = [];
                        if ($resultado_clientes) {
                            $clientes = $resultado_clientes->fetch_all(MYSQLI_ASSOC);
                        }
                        ?>
                        
                        <?php $total = 0; ?>
                        <?php foreach ($_SESSION['carrito'] as $item): ?>
                            <div class="carrito-item">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span>
                                        <?= htmlspecialchars($item['producto']) ?> x<?= $item['cantidad'] ?> - $<?= number_format($item['precio'] * $item['cantidad'], 2) ?>
                                    </span>
                                    <!-- Botón eliminar con ícono de papelera SVG -->
                                    <a href="?eliminar=<?= $item['id'] ?>" class="btn-accion cancelar"
                                       style="padding: 0.3rem 0.6rem; font-size: 0.8rem;"
                                       onclick="return confirm('¿Estás seguro de que quieres eliminar este producto del carrito?')">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                          <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
                                          <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
                                        </svg>
                                    </a>
                                    <!-- Fin del botón eliminar -->
                                </div>
                            </div>
                            <?php $total += $item['precio'] * $item['cantidad']; ?>
                        <?php endforeach; ?>
                        
                        <div class="carrito-total">Total: $<?= number_format($total, 2) ?></div>
                        <div class="carrito-botones">
                            <a href="?cancelar=1" class="btn-accion cancelar">Cancelar</a>
                        </div>
                    <?php else: ?>
                        <p>El carrito está vacío.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if (isset($mensaje)): ?>
            <div class="mensaje"><?= htmlspecialchars($mensaje) ?></div>
        <?php endif; ?>

        <!-- Mostrar recibo si existe -->
        <?php if (isset($_SESSION['recibo_venta'])): $recibo = $_SESSION['recibo_venta']; ?>
            <div id="modal-recibo" style="position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.25);z-index:9999;display:flex;align-items:center;justify-content:center;">
                <div id="recibo-venta" style="max-width:420px;width:95vw;margin:0;padding:1.2rem 1.2rem 1.5rem 1.2rem;border:1px solid #ccc;background:#fff;box-shadow:0 2px 16px #0002;color:#222;position:relative;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;font-size:13px;">
                    <button id="cerrar-modal-recibo" style="position:absolute;top:10px;right:10px;background:none;border:none;font-size:1.5rem;color:#000;cursor:pointer;">&times;</button>
                    <div style="display:flex;align-items:flex-start;">
                        <div style="flex:0 0 90px;text-align:left;">
                            <img src="iconos/logo_recibos_2.jpg" alt="Logo" style="width:80px;max-width:100%;margin-bottom:0.2rem;" />
                        </div>
                        <div style="flex:1;text-align:center;">
                            <h2 style="margin:0 0 0.2rem 0;font-size:1.25rem;font-weight:bold;">Factura de venta</h2>
                            <div style="font-size:0.98rem;font-weight:500;">BELENISMO 4S - Cali, Colombia</div>
                            <div style="font-size:0.95rem;color:#444;margin-bottom:0.2rem;">Tel: 3183649836 | Email: info@belenismo4s.com</div>
                        </div>
                    </div>
                    <div style="margin-top:0.5rem;margin-bottom:0.7rem;">
                        <ul style="list-style:none;padding:0;margin:0 0 0 0;font-size:13px;">
                            <li><strong>Factura N°:</strong> <?= $recibo['id_venta'] ?></li>
                            <li><strong>Fecha:</strong> <?= date('d/m/Y H:i', strtotime($recibo['fecha'])) ?></li>
                            <li><strong>Cliente:</strong> <?= htmlspecialchars($recibo['cliente_nombre']) ?></li>
                            <li><strong>Dirección:</strong> <?= isset($recibo['direccion']) ? htmlspecialchars($recibo['direccion']) : 'N/D' ?></li>
                            <li><strong>Teléfono:</strong> <?= isset($recibo['telefono']) ? htmlspecialchars($recibo['telefono']) : 'N/D' ?></li>
                            <li><strong>NIT/CC:</strong> <?= isset($recibo['cedula']) ? htmlspecialchars($recibo['cedula']) : 'N/D' ?></li>
                        </ul>
                    </div>
                    <table style="width:100%;margin-top:0.5rem;border-collapse:collapse;color:#222;font-size:13px;">
                        <thead>
                            <tr style="background:#f2f2f2;">
                                <th style="border:1px solid #ccc;padding:4px 2px;text-align:center;font-size:13px;">Item</th>
                                <th style="border:1px solid #ccc;padding:4px 2px;text-align:left;font-size:13px;">Descripción del producto</th>
                                <th style="border:1px solid #ccc;padding:4px 2px;text-align:center;font-size:13px;">Cantidad</th>
                                <th style="border:1px solid #ccc;padding:4px 2px;text-align:right;font-size:13px;">Precio unitario</th>
                                <th style="border:1px solid #ccc;padding:4px 2px;text-align:right;font-size:13px;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $item_num = 1; $subtotal = 0; ?>
                            <?php foreach ($recibo['productos'] as $item): ?>
                            <?php $item_subtotal = $item['precio'] * $item['cantidad']; $subtotal += $item_subtotal; ?>
                            <tr>
                                <td style="border:1px solid #ccc;padding:3px 2px;text-align:center;"><?= $item_num++ ?></td>
                                <td style="border:1px solid #ccc;padding:3px 2px;"><?= htmlspecialchars($item['producto']) ?></td>
                                <td style="border:1px solid #ccc;padding:3px 2px;text-align:center;"><?= $item['cantidad'] ?></td>
                                <td style="border:1px solid #ccc;padding:3px 2px;text-align:right;">$<?= number_format($item['precio'], 2) ?></td>
                                <td style="border:1px solid #ccc;padding:3px 2px;text-align:right;">$<?= number_format($item_subtotal, 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php $iva = $subtotal * 0.19; $total_pagar = $subtotal + $iva; ?>
                    <div style="margin-top:1.1rem;text-align:right;font-size:13px;">
                        <div><strong>Subtotal:</strong> $<?= number_format($subtotal, 2) ?></div>
                        <div><strong>IVA (19%):</strong> $<?= number_format($iva, 2) ?></div>
                        <div style="font-size:1.08rem;font-weight:bold;margin-top:0.2rem;"><strong>Total a pagar:</strong> $<?= number_format($total_pagar, 2) ?></div>
                    </div>
                    <div id="recibo-botones" style="display:flex;gap:0.5rem;justify-content:center;margin-top:1.2rem;">
                        <button id="btn-imprimir" style="font-size:0.95rem;padding:0.35rem 0.8rem;border-radius:5px;background:#fff;color:#222;border:1px solid #222;cursor:pointer;">Imprimir factura</button>
                        <button id="btn-pdf" style="font-size:0.95rem;padding:0.35rem 0.8rem;border-radius:5px;background:#fff;color:#222;border:1px solid #222;cursor:pointer;">Generar PDF</button>
                    </div>
                </div>
            </div>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
            <script>
            document.getElementById('btn-pdf')?.addEventListener('click', function() {
                var element = document.getElementById('recibo-venta');
                var botones = document.getElementById('recibo-botones');
                if (botones) botones.style.display = 'none';
                // Clonar el recibo y ajustar el ancho para PDF (sin logo)
                var clone = element.cloneNode(true);
                clone.style.maxWidth = '180mm';
                clone.style.width = '180mm';
                clone.style.margin = '0 auto';
                // Crear un contenedor temporal para el PDF
                var tempDiv = document.createElement('div');
                tempDiv.appendChild(clone);
                document.body.appendChild(tempDiv);
                html2pdf().from(clone).set({
                    margin: [10,10,10,10],
                    filename: 'recibo_venta.pdf',
                    html2canvas: { scale: 2 },
                    jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
                }).save().then(function() {
                    if (botones) botones.style.display = 'flex';
                    document.body.removeChild(tempDiv);
                });
            });
            document.getElementById('btn-imprimir')?.addEventListener('click', function() {
                var printContents = document.getElementById('recibo-venta').innerHTML;
                var printWindow = window.open('', '', 'width=340,height=600');
                printWindow.document.write('<html><head><title>Imprimir Recibo</title>');
                printWindow.document.write('<style>body{font-family:monospace;font-size:12px;color:#000;margin:0;padding:0;}table{width:100%;border-collapse:collapse;}th,td{padding:2px 0;}th{border-bottom:1px solid #000;}td,th{text-align:left;}@media print{body{margin:0;padding:0;}}</style>');
                printWindow.document.write('</head><body>' + printContents + '</body></html>');
                printWindow.document.close();
                printWindow.focus();
                printWindow.print();
            });
            document.getElementById('cerrar-modal-recibo')?.addEventListener('click', function() {
                document.getElementById('modal-recibo').style.display = 'none';
            });
            // Cerrar modal al hacer clic fuera del recibo (opcional, puedes comentar si no lo quieres)
            // document.getElementById('modal-recibo').addEventListener('click', function(e) {
            //     if (e.target === this) {
            //         this.style.display = 'none';
            //     }
            // });
            </script>
            <?php unset($_SESSION['recibo_venta']); ?>
        <?php endif; ?>

        <!-- FILTRO DE BÚSQUEDA -->
        <form class="filtro-barra" method="get">
            <input type="text" name="busqueda" placeholder="Buscar por nombre o código de barras..." value="<?= htmlspecialchars($busqueda ?? '') ?>">
            <select name="estado">
                <option value="">Todos</option>
                <option value="Disponible" <?= (isset($_GET['estado']) && $_GET['estado'] == 'Disponible') ? 'selected' : '' ?>>Disponible</option>
                <option value="Agotado" <?= (isset($_GET['estado']) && $_GET['estado'] == 'Agotado') ? 'selected' : '' ?>>Agotado</option>
            </select>
            <button type="submit">Filtrar</button>
        </form>

        <?php if (count($productos) > 0): ?>
            <div class="tabla-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Producto</th>
                            <th>Tipo</th>
                            <th>Stock Disponible</th>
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
                                <td style="<?= $p['cantidad'] <= 5 ? 'color: #ffc107; font-weight: bold;' : '' ?>">
                                    <?= htmlspecialchars($p['cantidad']) ?> unidades
                                </td>
                                <td>$<?= number_format($p['precio'], 2) ?></td>
                                <td><?= htmlspecialchars($p['estado']) ?></td>
                                <td><?= htmlspecialchars($p['codigo_barras']) ?></td>
                                <td>
                                    <?php if ($p['cantidad'] > 0): ?>
                                        <a class="btn-accion" href="?agregar=<?= $p['id'] ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-bag" viewBox="0 0 16 16">
                                              <path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4zM2 5h12v9a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1z"/>
                                            </svg>
                                        </a>
                                    <?php else: ?>
                                        <span style="color: #dc3545; font-weight: bold;">Sin Stock</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p>No hay productos disponibles que coincidan con los criterios.</p>
        <?php endif; ?>
    </div>

    <!-- Modal para crear cliente nuevo -->
    <div id="modalCliente" class="modal">
        <div class="modal-content">
            <span class="close" onclick="cerrarModalCliente()">&times;</span>
            <h2>Crear Cliente Nuevo</h2>
            <?php if (isset($mensaje_cliente)): ?>
                <div class="mensaje-cliente mensaje-exito"><?= htmlspecialchars($mensaje_cliente) ?></div>
            <?php endif; ?>
            <?php if (isset($error_cliente)): ?>
                <div class="mensaje-cliente mensaje-error"><?= htmlspecialchars($error_cliente) ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-modal-grid">
                    <div class="form-group form-modal-col">
                        <label for="nombre">Nombre *:</label>
                        <input type="text" id="nombre" name="nombre" required value="<?= isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : '' ?>">
                    </div>
                    <div class="form-group form-modal-col">
                        <label for="apellido">Apellido *:</label>
                        <input type="text" id="apellido" name="apellido" required value="<?= isset($_POST['apellido']) ? htmlspecialchars($_POST['apellido']) : '' ?>">
                    </div>
                    <div class="form-group form-modal-col">
                        <label for="cedula">Cédula *:</label>
                        <input type="text" id="cedula" name="cedula" required value="<?= isset($_POST['cedula']) ? htmlspecialchars($_POST['cedula']) : '' ?>">
                    </div>
                    <div class="form-group form-modal-col">
                        <label for="telefono">Teléfono:</label>
                        <input type="text" id="telefono" name="telefono" value="<?= isset($_POST['telefono']) ? htmlspecialchars($_POST['telefono']) : '' ?>">
                    </div>
                    <div class="form-group form-modal-col">
                        <label for="correo">Email:</label>
                        <input type="email" id="correo" name="correo" value="<?= isset($_POST['correo']) ? htmlspecialchars($_POST['correo']) : '' ?>">
                    </div>
                    <div class="form-group form-modal-col">
                        <label for="direccion">Dirección:</label>
                        <input type="text" id="direccion" name="direccion" value="<?= isset($_POST['direccion']) ? htmlspecialchars($_POST['direccion']) : '' ?>">
                    </div>
                </div>
                <button type="submit" name="crear_cliente" class="btn-crear-cliente" style="margin-top:18px;width:100%;">Crear Cliente</button>
            </form>
        </div>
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
        
        // Funciones para el modal de cliente
        function abrirModalCliente() {
            document.getElementById('modalCliente').style.display = 'block';
        }
        
        function cerrarModalCliente() {
            document.getElementById('modalCliente').style.display = 'none';
        }
        
        // Cerrar modal al hacer clic fuera de él
        window.onclick = function(event) {
            var modal = document.getElementById('modalCliente');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
        
        // Si se creó un cliente exitosamente, seleccionarlo automáticamente
        <?php if (isset($cliente_creado)): ?>
        document.addEventListener('DOMContentLoaded', function() {
            var select = document.getElementById('cliente_id');
            var option = document.createElement('option');
            option.value = '<?= $cliente_creado['id'] ?>';
            option.text = '<?= htmlspecialchars($cliente_creado['nombre'] . ' ' . $cliente_creado['apellido'] . ' - ' . $cliente_creado['cedula']) ?>';
            option.selected = true;
            select.appendChild(option);
            
            // Cerrar el modal
            cerrarModalCliente();
        });
        <?php endif; ?>

        // Habilitar el botón solo si hay productos en el carrito y cliente seleccionado
        document.addEventListener('DOMContentLoaded', function() {
            var selectCliente = document.getElementById('cliente_id');
            var btnVenta = document.getElementById('btn-realizar-venta');
            function toggleVentaBtn() {
                btnVenta.disabled = !(selectCliente.value && <?= count($_SESSION['carrito']) ?> > 0);
            }
            selectCliente.addEventListener('change', toggleVentaBtn);
            toggleVentaBtn();
        });
    </script>
    
</body>
</html>

<?php
$conexion->close();
?> 