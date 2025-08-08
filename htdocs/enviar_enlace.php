
<?php
// enviar_enlace.php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'conexion.php';

$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $stmt = $conexion->prepare("SELECT id FROM usuario WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();
    if ($resultado->num_rows > 0) {
        $token = bin2hex(random_bytes(16));
        $expira = new DateTime();
        $expira->add(new DateInterval('PT1H'));
        $fecha_expiracion = $expira->format('Y-m-d H:i:s');
        $stmt_update = $conexion->prepare("UPDATE usuario SET reset_token = ?, reset_token_expires_at = ? WHERE email = ?");
        $stmt_update->bind_param("sss", $token, $fecha_expiracion, $email);
        $stmt_update->execute();
        $enlace = "https://belenismo4s.wuaze.com/restablecer.php?token=" . $token;
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'mariuthg9@gmail.com';
            $mail->Password   = 'arvl jpzd psaz nsdr';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;
            $mail->setFrom('mariuthg9@gmail.com', 'Belenismo 4S');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Restablecimiento de Contrasena';
            $mail->Body    = "<h2>Solicitud de Restablecimiento de Contrasena</h2>
                              <p>Hola,</p>
                              <p>Para restablecer tu contrasena, haz clic en el siguiente enlace. El enlace es valido por 1 hora:</p>
                              <p><a href='$enlace'>$enlace</a></p>
                              <p>Si no solicitaste esto, puedes ignorar este correo.</p>";
            $mail->AltBody = "Hola,\n\nPara restablecer tu contrasena, copia y pega el siguiente enlace en tu navegador:\n$enlace\n\nEl enlace es valido por 1 hora.";
            $mail->send();
        } catch (Exception $e) {
            // error_log("El mensaje no se pudo enviar. Mailer Error: {$mail->ErrorInfo}");
        }
    }
    $mensaje = "<div class='success-message'>✅ ¡Revisa tu correo!<br>Si tu correo electrónico está registrado, recibirás un enlace para restablecer tu contraseña. Puede tardar unos minutos en llegar.</div>";
    $stmt->close();
    $conexion->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Restablecer Contraseña</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
    h1 {
      font-size: 24px;
      color: #1b4332;
      margin-bottom: 10px;
    }
    h2 {
      margin-bottom: 20px;
      font-weight: normal;
      color: #2d6a4f;
    }
    p {
      margin-bottom: 20px;
      color: #155357;
      font-size: 15px;
    }
    input[type="email"] {
      width: 100%;
      padding: 0.8rem;
      margin-bottom: 1rem;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
      background-color: #f9f9f9;
    }
    input[type="email"]:focus {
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
      display: block;
    }
  </style>
</head>
<body>
  <div class="reset-container">
    <h1>Restablecer Contraseña</h1>
    <h2>Belenismo 4S</h2>
    <p>Ingresa tu correo electrónico y te enviaremos un enlace para restablecer tu contraseña.</p>
    <?php echo $mensaje; ?>
    <!-- Solo mensaje y botón volver al inicio -->
    <div class="links">
      <a href="index.php">Volver al inicio</a>
    </div>
  </div>
  <footer style="width:100%;text-align:center;padding:1rem 0 0.5rem 0;font-size:0.95rem;color:#888;background:none;position: fixed;left:0;bottom:0;z-index:100;box-shadow:0 -2px 8px rgba(30,105,110,0.10);">
    © ConstruSoftware. Propiedad de ConstruSoftware.
  </footer>
</body>
</html>
