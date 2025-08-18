<?php

header('Content-Type: text/html; charset=utf-8'); // Forzar UTF-8 en la salida

$host = 'localhost';
$db   = 'rafaelgj_tixart';
$user = 'rafaelgj_tixart'; // Cambia esto si tienes un usuario diferente
$pass = 'BR3ND4$&JV253'; // Cambia esto si tienes una contraseña configurada

try {
    $conexion = new mysqli($host, $user, $pass, $db);

    // Verificar la conexión
    if ($conexion->connect_error) {
        throw new Exception("Error en la conexión: " . $conexion->connect_error);
    }

    $conexion->set_charset("utf8mb4");
    //echo "Conexión exitosa a la base de datos.";

} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>
