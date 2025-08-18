<?php
session_start();
require_once '../config/conexion.php';

// Debug: Verificar si el script se está ejecutando
error_log("Script registro.php accedido. Método: ".$_SERVER['REQUEST_METHOD']);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recoger y limpiar los datos del formulario
    $username = trim($_POST['username']);
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $user_captcha = trim($_POST['captcha']);

    // Debug: Mostrar datos recibidos
    error_log("Datos recibidos: Usuario: $username, Email: $email");

    // Validaciones básicas
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password) || empty($user_captcha)) {
        $_SESSION['error_registro'] = "Todos los campos son obligatorios.";
        header("Location: ../vistas/registro.php");
        exit();
    }

    // Validar CAPTCHA
    if (!isset($_SESSION['captcha']) || $user_captcha !== $_SESSION['captcha']) {
        $_SESSION['error_registro'] = "El código CAPTCHA ingresado no es correcto.";
        header("Location: ../vistas/registro.php");
        exit();
    }

    // Limpiar CAPTCHA después de validarlo
    unset($_SESSION['captcha']);

    try {
        // Verificar si el email ya existe
        $sqlCheck = "SELECT id FROM usuarios WHERE email = ?";
        $stmtCheck = $conexion->prepare($sqlCheck);
        if (!$stmtCheck) {
            throw new Exception("Error en la preparación de la consulta: " . $conexion->error);
        }
        $stmtCheck->bind_param("s", $email);
        $stmtCheck->execute();
        $stmtCheck->store_result();
        
        if ($stmtCheck->num_rows > 0) {
            $_SESSION['error_registro'] = "Ya existe una cuenta con este correo electrónico.";
            $stmtCheck->close();
            header("Location: ../vistas/registro.php");
            exit();
        }
        $stmtCheck->close();

        // Validar que las contraseñas coincidan
        if ($password !== $confirm_password) {
            $_SESSION['error_registro'] = "Las contraseñas no coinciden.";
            header("Location: ../vistas/registro.php");
            exit();
        }

        // Encriptar la contraseña
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        // Insertar el nuevo usuario en la base de datos
        $rol = 'usuario'; // Por defecto será usuario normal
        $sql = "INSERT INTO usuarios (nombre, email, password, rol, fecha_registro) VALUES (?, ?, ?, ?, NOW())";
        $stmt = $conexion->prepare($sql);
        if (!$stmt) {
            throw new Exception("Error en la preparación de la consulta: " . $conexion->error);
        }
        $stmt->bind_param("ssss", $username, $email, $passwordHash, $rol);
        
        if ($stmt->execute()) {
            // Debug: Registro exitoso
            error_log("Registro exitoso para usuario: $username ($email)");
            
            // Regenerar ID de sesión por seguridad
            session_regenerate_id(true);

            // Guardar datos en sesión
            $_SESSION['usuario_id'] = $stmt->insert_id;
            $_SESSION['nombre'] = $username;
            $_SESSION['usuario_rol'] = $rol;
            $_SESSION['email'] = $email;

            // Debug: Mostrar contenido de la sesión
            error_log("Contenido de sesión después de registro:");
            error_log(print_r($_SESSION, true));

            // Limpiar datos temporales
            unset($_SESSION['temp_username'], $_SESSION['temp_email']);

            // Mensaje de éxito
            $_SESSION['success_registro'] = "¡Registro exitoso! Bienvenido a TixArt.";

            // Redirigir a la página principal con parámetro de éxito
            header('Location: ../vistas/index.php?registro=exito');
            exit();
        } else {
            throw new Exception("Error al ejecutar la consulta: " . $stmt->error);
        }
        $stmt->close();
    } catch (Exception $e) {
        error_log("Error en registro: " . $e->getMessage());
        $_SESSION['error_registro'] = "Ha ocurrido un error durante el registro. Por favor, inténtalo de nuevo.";
        header("Location: ../vistas/registro.php");
        exit();
    }
    $conexion->close();
} else {
    // Si no es POST, redirigir al formulario
    header("Location: ../vistas/registro.php");
    exit();
}
?>