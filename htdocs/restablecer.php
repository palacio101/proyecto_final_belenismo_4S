<?php
// restablecer.php
require 'conexion.php';

$error = '';
$token_valido = false;

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Verificar si el token existe y no ha expirado
    $stmt = $conexion->prepare("SELECT id FROM usuario WHERE reset_token = ? AND reset_token_expires_at > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $token_valido = true;
    } else {
        $error = "El token no es válido o ha expirado. Por favor, solicita un nuevo enlace.";
    }
    $stmt->close();
} else {
    $error = "No se proporcionó un token.";
}

// Lógica para actualizar la contraseña si el formulario se envía
if ($token_valido && $_SERVER["REQUEST_METHOD"] == "POST") {
    $password_nueva = $_POST['password'];
    $password_confirmar = $_POST['password_confirmar'];

    if ($password_nueva === $password_confirmar) {
        // Hashear la nueva contraseña
        $password_hash = password_hash($password_nueva, PASSWORD_BCRYPT);

        // Actualizar la contraseña y limpiar el token
        $stmt_update = $conexion->prepare("UPDATE usuario SET password = ?, reset_token = NULL, reset_token_expires_at = NULL WHERE reset_token = ?");
        $stmt_update->bind_param("ss", $password_hash, $token);
        $stmt_update->execute();
        
        echo '<!DOCTYPE html>
        <html lang="es">
        <head>
          <meta charset="UTF-8" />
          <title>Contraseña actualizada</title>
          <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
          <style>
            * {
              margin: 0;
              padding: 0;
              box-sizing: border-box;
              font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            }
            body {
              background-color: #f8f9fa;
              color: #1b4332;
              min-height: 100vh;
              display: flex;
              justify-content: center;
              align-items: center;
              background-image: url("iconos/fondo-navidad-2.jpg");
              background-size: cover;
              background-position: center;
            }
            .reset-container {
              width: 400px;
              border-radius: 20px;
              background-color: rgba(255,255,255,0.95);
              box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
              padding: 2rem;
              text-align: center;
            }
            .success-message {
              background-color: #d4edda;
              color: #155724;
              padding: 10px;
              border-radius: 5px;
              margin-bottom: 15px;
              font-size: 15px;
              display: block;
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
          </style>
        </head>
        <body>
          <div class="reset-container">
            <div class="success-message">
              ✅ ¡Contraseña actualizada!<br>Tu contraseña ha sido restablecida correctamente. Ya puedes iniciar sesión.
            </div>
            <div class="links">
              <a href="index.php">Ir al inicio de sesión</a>
            </div>
          </div>
          <footer style="width:100%;text-align:center;padding:1rem 0 0.5rem 0;font-size:0.95rem;color:#888;background:none;position: fixed;left:0;bottom:0;z-index:100;box-shadow:0 -2px 8px rgba(30,105,110,0.10);">
            © ConstruSoftware. Propiedad de ConstruSoftware.
          </footer>
        </body>
        </html>';
        $stmt_update->close();
        $conexion->close();
        exit(); // Termina el script para no mostrar el formulario de nuevo
    } else {
        $error = "Las contraseñas no coinciden.";
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Contraseña</title>
    <style>
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      }
      body {
        background-color: #f8f9fa;
        color: #1b4332;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background-image: url('iconos/fondo-navidad-2.jpg');
        background-size: cover;
        background-position: center;
      }
      .reset-container {
        width: 400px;
        border-radius: 20px;
        background-color: rgba(255,255,255,0.95);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        padding: 2rem;
        text-align: center;
      }
      h2 {
        margin-bottom: 20px;
        font-weight: normal;
        color: #2d6a4f;
      }
      label {
        display: block;
        margin-bottom: 8px;
        color: #1b4332;
        font-size: 15px;
        text-align: left;
      }
      input[type="password"] {
        width: 100%;
        padding: 0.8rem;
        margin-bottom: 1rem;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        background-color: #f9f9f9;
      }
      input[type="password"]:focus {
        border-color: #1b4332;
        outline: none;
        box-shadow: 0 0 0 2px rgba(27, 67, 50, 0.2);
      }
      .enviar {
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
      .enviar:hover {
        background-color: #155357;
      }
      .error {
        color: #c0392b;
        background: #f8d7da;
        border-radius: 5px;
        padding: 8px;
        margin-bottom: 15px;
        font-size: 14px;
      }
      .success-message {
        background-color: #d4edda;
        color: #155724;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 15px;
        font-size: 15px;
        display: block;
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
    </style>
</head>
<body>
    <div class="reset-container">
      <h2>Crear Nueva Contraseña</h2>
      <?php if ($token_valido): ?>
        <form method="POST" action="">
          <?php if ($error) { echo "<div class='error'>$error</div>"; } ?>
          <label for="password">Nueva Contraseña:</label>
          <input type="password" name="password" required>
          <label for="password_confirmar">Confirmar Contraseña:</label>
          <input type="password" name="password_confirmar" required>
          <input class="enviar" type="submit" value="Guardar Contraseña">
        </form>
      <?php else: ?>
        <div class="error"><?php echo $error; ?></div>
        <div class="links">
          <a href="solicitar_restablecimiento.html">Solicitar nuevo enlace</a>
        </div>
      <?php endif; ?>
    </div>
    <footer style="width:100%;text-align:center;padding:1rem 0 0.5rem 0;font-size:0.95rem;color:#888;background:none;position: fixed;left:0;bottom:0;z-index:100;box-shadow:0 -2px 8px rgba(30,105,110,0.10);">
      © ConstruSoftware. Propiedad de ConstruSoftware.
    </footer>
</body>
</html>
<?php if($token_valido) $conexion->close(); ?>
