<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Agregar Cliente</title>
  <style>
    body {
      margin: 0;
      background: rgba(0,0,0,0.25);
      font-family: 'Segoe UI', sans-serif;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .modal-bg {
      position: fixed;
      top: 0; left: 0; width: 100vw; height: 100vh;
      background: rgba(0,0,0,0.25);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 1000;
    }
    .modal-content {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 4px 24px rgba(27,67,50,0.12);
      padding: 2.5rem 2rem 2rem 2rem;
      min-width: 340px;
      max-width: 95vw;
      position: relative;
      text-align: left;
    }
    .modal-content h2 {
      text-align: center;
      color: #1b4332;
      margin-bottom: 1.5rem;
    }
    .modal-content label {
      display: block;
      margin-top: 1rem;
      color: #234b36;
      font-weight: 500;
    }
    .modal-content input {
      width: 100%;
      padding: 0.7rem;
      border-radius: 6px;
      border: 1px solid #ccc;
      margin-top: 0.3rem;
      font-size: 1rem;
    }
    .modal-content button {
      margin-top: 1.5rem;
      width: 100%;
      background: #2d6a4f;
      color: white;
      border: none;
      padding: 0.8rem;
      border-radius: 6px;
      font-size: 1rem;
      cursor: pointer;
      font-weight: bold;
      transition: background 0.2s;
    }
    .modal-content button:hover {
      background: #1b4332;
    }
    .close {
      position: absolute;
      top: 12px;
      right: 18px;
      font-size: 1.7rem;
      color: #aaa;
      cursor: pointer;
      font-weight: bold;
    }
    .close:hover {
      color: #1b4332;
    }
  </style>
  <script>
    function cerrarModal() {
      window.location.href = 'clientes.php';
    }
  </script>
</head>
<body>
  <div class="modal-bg">
    <div class="modal-content">
      <span class="close" onclick="cerrarModal()">&times;</span>
      <h2>Agregar Cliente</h2>
      <form method="POST" action="agregar_cliente.php">
        <label>Nombre
          <input type="text" name="nombre" required>
        </label>
        <label>Apellido
          <input type="text" name="apellido" required>
        </label>
        <label>Cédula
          <input type="text" name="cedula" required>
        </label>
        <label>Dirección
          <input type="text" name="direccion">
        </label>
        <label>Teléfono
          <input type="text" name="telefono">
        </label>
        <label>Correo
          <input type="email" name="correo">
        </label>
        <button type="submit">Agregar Cliente</button>
      </form>
    </div>
  </div>
</body>
</html> 