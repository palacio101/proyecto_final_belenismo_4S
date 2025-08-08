<?php
include("conexion.php");
include("controlador.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Iniciar Sesión</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    * { box-sizing: border-box; }
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      min-height: 100vh;
      width: 100vw;
      background: url('iconos/fondoNav.jpg') no-repeat center center fixed;
      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
    }

    .social-images {
      position: fixed;
      top: 20px;
      right: 30px;
      display: flex;
      gap: 12px;
      z-index: 99;
    }

    .social-images img {
      width: 40px;
      height: 40px;
      object-fit: contain;
      cursor: pointer;
      transition: transform 0.3s;
      background: rgba(255,255,255,0.7);
      border-radius: 50%;
      padding: 4px;
    }

    .social-images img:hover {
      transform: scale(1.15);
      box-shadow: 0 2px 8px rgba(30,105,110,0.3);
    }

    .login-box {
      background: rgba(30,105,110,0.97);
      border-radius: 18px;
      box-shadow: 0 8px 32px rgba(30,105,110,0.25);
      padding: 38px 32px 30px 32px;
      width: 340px;
      max-width: 90vw;
      text-align: center;
      display: flex;
      flex-direction: column;
      align-items: center;
      backdrop-filter: blur(2px);
    }

    .login-box h1 {
      margin-bottom: 8px;
      font-size: 25px;
      color: #fff;
      letter-spacing: 1px;
    }

    .login-box h2 {
      font-weight: normal;
      margin-bottom: 22px;
      color: #e0e0e0;
      font-size: 17px;
    }

    .error-message {
      background: rgba(220, 53, 69, 0.9);
      color: #fff;
      padding: 12px 16px;
      border-radius: 8px;
      margin-bottom: 20px;
      width: 100%;
      font-size: 14px;
      font-weight: 500;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      animation: slideIn 0.3s ease-out;
      border: 1px solid rgba(220, 53, 69, 0.3);
    }

    .error-message i {
      font-size: 16px;
    }

    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateY(-10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .field-wrapper {
      position: relative;
      margin-bottom: 18px;
      width: 100%;
    }

    .field-wrapper input {
      width: 100%;
      padding: 10px 40px 10px 40px;
      border: 1px solid #fff;
      border-radius: 6px;
      background-color: #18484b;
      color: #fff;
      font-size: 15px;
      outline: none;
      transition: border 0.2s, background 0.2s;
    }

    .field-wrapper input:focus {
      border: 1.5px solid #fff;
      background: #20696e;
    }

    .field-wrapper svg {
      position: absolute;
      top: 13px;
      left: 12px;
      pointer-events: none;
      fill: #fff;
    }

    .toggle-password {
      position: absolute;
      top: 13px;
      right: 12px;
      cursor: pointer;
      color: #fff;
      font-size: 18px;
    }

    .ingresar {
      width: 100%;
      padding: 10px;
      background-color: #fff;
      border: none;
      border-radius: 6px;
      color: #1E696E;
      cursor: pointer;
      font-weight: bold;
      font-size: 16px;
      margin-top: 5px;
      transition: background-color 0.3s, color 0.3s;
    }

    .ingresar:hover {
      background-color: #e0e0e0;
      color: #18484b;
    }

    .links {
      margin-top: 12px;
      font-size: 14px;
    }

    .links a {
      color: #fff;
      text-decoration: none;
      font-weight: 500;
    }

    .links a:hover {
      text-decoration: underline;
      color: #e0e0e0;
    }

    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }

    input[type="number"] {
      appearance: textfield;
      -moz-appearance: textfield;
    }

    @media (max-width: 600px) {
      .login-box {
        padding: 22px 8vw 18px 8vw;
        width: 98vw;
      }
      .social-images {
        top: 8px;
        right: 8px;
      }
    }
  </style>
</head>
<body>

  <div class="social-images">
    <a href="https://facebook.com" target="_blank">
      <img src="iconos/faceboo.png" alt="Facebook" />
    </a>
    <a href="https://instagram.com" target="_blank">
      <img src="iconos/instagran.png" alt="Instagram" />
    </a>
    <a href="https://wa.me/573175643064" target="_blank">
      <img src="iconos/uno.png" alt="WhatsApp" />
    </a>
  </div>

  <div class="login-box">
    <h1>INICIAR SESIÓN</h1>
    <h2>Belenismo 4s</h2>
    
    <?php if (!empty($error_message)): ?>
    <div class="error-message">
      <i class="fas fa-exclamation-triangle"></i>
      <?php echo htmlspecialchars($error_message); ?>
    </div>
    <?php endif; ?>
    
    <form method="POST">
      <div class="field-wrapper">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 16 16">
          <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm4-3a4 4 0 1 1-8 0 4 4 0 0 1 8 0z"/>
          <path d="M2 13s1-1 6-1 6 1 6 1-1 2-6 2-6-2-6-2z"/>
        </svg>
        <input type="number" name="cedula" placeholder="Ingresar usuario" required />
      </div>
      <div class="field-wrapper">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 16 16">
          <path d="M8 1a2 2 0 0 1 2 2v2H6V3a2 2 0 0 1 2-2zm3 5V3a3 3 0 0 0-6 0v3a1 1 0 0 0-1 1v7a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1z"/>
        </svg>
        <input type="password" id="password" name="password" placeholder="Ingresar contraseña" required />
        <span class="toggle-password"><i class="fa fa-eye"></i></span>
      </div>
      <button class="ingresar" type="submit" name="ingresar">INGRESAR</button>
      <div class="links">
        <a href="solicitar_restablecimiento.html">¿Olvidaste tu contraseña?</a>
      </div>
    </form>
  </div>

  <script>
    const togglePassword = document.querySelector(".toggle-password");
    const passwordInput = document.getElementById("password");
    const icon = togglePassword.querySelector("i");

    togglePassword.addEventListener("click", () => {
      const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
      passwordInput.setAttribute("type", type);
      icon.classList.toggle("fa-eye");
      icon.classList.toggle("fa-eye-slash");
    });

    // Limpiar mensaje de error al hacer clic en los campos
    const inputs = document.querySelectorAll("input");
    const errorMessage = document.querySelector(".error-message");
    
    if (errorMessage) {
      inputs.forEach(input => {
        input.addEventListener("focus", () => {
          errorMessage.style.display = "none";
        });
      });
    }
  </script>
</body>
</html>