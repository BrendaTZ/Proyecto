<?php
session_start();

// Supongamos que la autenticación fue exitosa
$_SESSION['usuario_autenticado'] = true;

// Redirigir al usuario a la página principal
header('Location: ../vistas/index.php');
exit();
?>
