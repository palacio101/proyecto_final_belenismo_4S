<?php
session_start();

// Destruir todos los datos de sesión
session_unset();
session_destroy();

// Evitar el caché al regresar con "Atrás"
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Redirigir al login
header("Location: index.php?logout=1");
exit();
?>
