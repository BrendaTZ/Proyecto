<?php
require_once "../config/conexion.php"; // Conexión a la BD

// Verificar si la conexión es exitosa
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

// Verificar si el usuario admin ya existe
$email_admin = "admin@tixart.com";
$consulta = $conexion->prepare("SELECT id FROM usuarios WHERE email = ?");
$consulta->bind_param("s", $email_admin);
$consulta->execute();
$consulta->store_result();

if ($consulta->num_rows == 0) { // Solo lo inserta si no existe
    // Usar password_hash para una contraseña segura
    $password = password_hash("admin123", PASSWORD_BCRYPT);
    $sql = "INSERT INTO usuarios (nombre, email, password, rol) VALUES (?, ?, ?, 'admin')";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("sss", $nombre, $email, $password);

    // Definir los valores para la inserción
    $nombre = "Admin";
    $email = $email_admin;

    // Ejecutar la consulta y verificar si se insertó correctamente
    if ($stmt->execute()) {
        echo "Usuario administrador creado correctamente.";
    } else {
        echo "Error al crear el administrador: " . $stmt->error;
    }

    // Cerrar la consulta y el statement
    $stmt->close();
} else {
    echo "El usuario administrador ya existe.";
}

// Cerrar la conexión
$consulta->close();
$conexion->close();
?>