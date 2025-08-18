<?php
session_start();
require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Limpiar y validar datos de entrada
    $nombre = trim($_POST['nombre']);
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $password = $_POST["password"];
    $userCaptcha = trim($_POST['captcha']);

    // Guardar datos temporalmente para recargar el formulario en caso de error
    $_SESSION['temp_nombre'] = $nombre;
    $_SESSION['temp_email'] = $email;

    // Validaciones básicas
    if (empty($nombre) || empty($email) || empty($password) || empty($userCaptcha)) {
        $_SESSION['error_login'] = "Todos los campos son obligatorios.";
        header("Location: ../vistas/login_form.php");
        exit();
    }

    // Validar email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error_login'] = "El formato del correo electrónico no es válido.";
        header("Location: ../vistas/login_form.php");
        exit();
    }

    // Validar CAPTCHA
    if (!isset($_SESSION['captcha']) || $userCaptcha !== $_SESSION['captcha']) {
        $_SESSION['error_login'] = "El código CAPTCHA ingresado no es correcto.";
        header("Location: ../vistas/login_form.php");
        exit();
    }

    // Limpiar CAPTCHA después de validarlo
    unset($_SESSION['captcha']);

    try {
        // Buscar usuario por email y nombre
        $sql = "SELECT id, nombre, password, rol FROM usuarios WHERE email = ? AND nombre = ?";
        $stmt = $conexion->prepare($sql);

        if (!$stmt) {
            throw new Exception("Error en la preparación de la consulta: " . $conexion->error);
        }

        $stmt->bind_param("ss", $email, $nombre);
        $stmt->execute();

        // Usar bind_result en lugar de get_result
        $id = null;
        $nombreBD = null;
        $passwordBD = null;
        $rol = null;
        $stmt->bind_result($id, $nombreBD, $passwordBD, $rol);
        $stmt->fetch();

        if ($id) {
            // Verificar contraseña
            if (password_verify($password, $passwordBD)) {
                // Regenerar ID de sesión por seguridad
                session_regenerate_id(true);

                // Guardar datos en sesión
                $_SESSION["usuario_id"] = $id;
                $_SESSION["nombre"] = $nombreBD;
                $_SESSION["usuario_rol"] = $rol;
                $_SESSION["email"] = $email;

                // Limpiar datos temporales
                unset($_SESSION['temp_nombre'], $_SESSION['temp_email']);

                // Redirigir según el rol
                if ($rol === 'admin') {
                    header("Location: ../admin/admin_panel.php");
                } else {
                    header("Location: ../vistas/index.php");
                }
                exit();
            } else {
                $_SESSION['error_login'] = "Contraseña incorrecta.";
            }
        } else {
            $_SESSION['error_login'] = "No se encontró un usuario con ese nombre y correo electrónico.";
        }

        $stmt->close();
    } catch (Exception $e) {
        error_log("Error en login: " . $e->getMessage());
        $_SESSION['error_login'] = "Ha ocurrido un error durante el inicio de sesión. Por favor, inténtalo de nuevo.";
    }

    $conexion->close();

    // Redirigir de vuelta al formulario de login con error
    header("Location: ../vistas/login_form.php");
    exit();
} else {
    // Si no es POST, redirigir al formulario
    header("Location: ../vistas/login_form.php");
    exit();
}
?>