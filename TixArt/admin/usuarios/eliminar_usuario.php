<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'admin') {
    header("Location: ../login_form.php");
    exit();
}

require_once "../../config/conexion.php";

if (!isset($_GET['id'])) {
    header("Location: ../gestionar_usuarios.php");
    exit();
}

$id = intval($_GET['id']);

if ($id == $_SESSION['usuario_id']) {
    die("No puedes eliminar tu propia cuenta de administrador.");
}

$stmt = $conexion->prepare("DELETE FROM usuarios WHERE id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: ../gestionar_usuarios.php?msg=Usuario eliminado correctamente");
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
