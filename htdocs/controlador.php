<?php
session_start();

$error_message = "";

// Verificar que la conexión esté disponible
if (!isset($conexion) || $conexion->connect_error) {
    $error_message = "Error de conexión a la base de datos";
} else {
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["ingresar"])) {
        $cedula = $_POST["cedula"];
        $password = $_POST["password"];

        if (empty($cedula) || empty($password)) {
            $error_message = "Por favor, complete todos los campos";
        } else {
            try {
                $stmt = $conexion->prepare("SELECT password, rol FROM usuario WHERE cedula = ?");
                if (!$stmt) {
                    $error_message = "Error en la preparación de la consulta";
                } else {
                    $stmt->bind_param("s", $cedula);
                    $stmt->execute();
                    $resultado = $stmt->get_result();
                    
                    if (!$resultado) {
                        $error_message = "Error en la consulta de base de datos";
                    } else {
                        if ($resultado->num_rows === 1) {
                            $usuario = $resultado->fetch_assoc();
                            // Permite login con hash o texto plano
                            if (password_verify($password, $usuario["password"]) || $password === $usuario["password"]) {
                                $_SESSION["cedula"] = $cedula;
                                $_SESSION["rol"] = $usuario["rol"];
                                header("Location: inicio.php");
                                exit();
                            } else {
                                $error_message = "Contraseña o Usuario incorrecto";
                            }
                        } else {
                            $error_message = "Contraseña o Usuario incorrecto";
                        }
                    }
                    $stmt->close();
                }
            } catch (Exception $e) {
                $error_message = "Error en el sistema: " . $e->getMessage();
            }
        }
    }
}
?>