<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (empty($_SESSION['usuario_id'])) {
    $_SESSION['error_login'] = "Debes iniciar sesión primero";
    header("Location: ../vistas/login_form.php");
    exit();
}

if (($_SESSION['usuario_rol'] ?? '') !== 'admin') {
    $_SESSION['error_login'] = "Requieres privilegios de administrador";
    header("Location: ../vistas/login_form.php");
    exit();
}
