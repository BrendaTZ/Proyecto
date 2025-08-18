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

$id = $_GET['id'];
$sql = "SELECT * FROM peliculas WHERE id_pelicula=?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$pelicula = $result->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];

    // Manejo de la imagen
    if ($_FILES['imagen']['name']) {
        $imagen = $_FILES['imagen']['name'];
        $target_dir = "../../images/";
        $target_file = $target_dir . basename($imagen);
        move_uploaded_file($_FILES['imagen']['tmp_name'], $target_file);
        $sql = "UPDATE peliculas SET titulo=?, descripcion=?, imagen=?, fecha=?, hora=? WHERE id_pelicula=?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("sssssi", $titulo, $descripcion, $imagen, $fecha, $hora, $id);
    } else {
        $sql = "UPDATE peliculas SET titulo=?, descripcion=?, fecha=?, hora=? WHERE id_pelicula=?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssssi", $titulo, $descripcion, $fecha, $hora, $id);
    }

    if ($stmt->execute()) {
        header("Location: ../admin/peliculas/listar.php");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Película</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Editar Película</h1>
        <form method="post" action="editar.php?id=<?php echo $id; ?>" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="titulo" class="form-label">Título de la Película</label>
                <input type="text" class="form-control" id="titulo" name="titulo" value="<?php echo htmlspecialchars($pelicula['titulo']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea class="form-control" id="descripcion" name="descripcion" required><?php echo htmlspecialchars($pelicula['descripcion']); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="fecha" class="form-label">Fecha</label>
                <input type="date" class="form-control" id="fecha" name="fecha" value="<?php echo $pelicula['fecha']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="hora" class="form-label">Hora</label>
                <input type="time" class="form-control" id="hora" name="hora" value="<?php echo $pelicula['hora']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="imagen" class="form-label">Imagen</label>
                <input type="file" class="form-control" id="imagen" name="imagen">
                <img src="../../images/<?php echo htmlspecialchars($pelicula['imagen']); ?>" width="100" class="mt-2">
            </div>
            <button type="submit" class="btn btn-primary">Guardar</button>
        </form>
    </div>
</body>
</html>
