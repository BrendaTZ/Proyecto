<?php
session_start();
// Verifica si el usuario está autenticado y si es administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] != 'admin') {
    header("Location: ../../login_form.php");
    exit();
}

// Conexión la base de datos
$conexion = new mysqli('localhost', 'rafaelgj_tixart', 'BR3ND4$&JV253', 'rafaelgj_tixart');

// Verifica la conexión
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

$id = $_GET['id'];
$sql = "DELETE FROM peliculas WHERE id_pelicula=?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: ../admin/peliculas/listar.php");
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
?>
