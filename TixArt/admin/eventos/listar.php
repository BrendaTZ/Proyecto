<?php
session_start();
// Verifica si el usuario está autenticado y si es administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] != 'admin') {
    header("Location: ../../login_form.php");
    exit();
}

// Conexión a la base de datos
$conexion = new mysqli('localhost', 'rafaelgj_tixart', 'BR3ND4$&JV253', 'rafaelgj_tixart');

// Verifica la conexión
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

// Establece el charset
$conexion->set_charset("utf8mb4");

$sql = "SELECT * FROM eventos";
$result = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listar Eventos</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Listar Eventos</h1>
        <a href="crear.php" class="btn btn-primary mb-3">Agregar Evento</a>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Fecha del Evento</th>
                    <th>Ubicación</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($row['descripcion']); ?></td>
                    <td><?php echo $row['fecha_evento']; ?></td>
                    <td><?php echo htmlspecialchars($row['ubicacion']); ?></td>
                    <td>
                        <a href="admin/eventos/editar.php?id=<?php echo $row['id']; ?>" class="btn btn-warning">Editar</a>
                        <a href="admin/eventos/eliminar.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">Eliminar</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
