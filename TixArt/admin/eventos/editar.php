<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Verificar autenticación
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'admin') {
    header("Location: ../../login_form.php");
    exit();
}

require_once "../../config/conexion.php";

// Obtener ID del evento
$evento_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Obtener datos del evento (versión compatible)
$evento = null;
if ($evento_id > 0) {
    $sql = "SELECT id, nombre, descripcion, fecha_evento, ubicacion, imagen FROM eventos WHERE id = $evento_id";
    $result = $conexion->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $evento = $result->fetch_assoc();
    } else {
        die("Evento no encontrado");
    }
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $descripcion = $conexion->real_escape_string($_POST['descripcion']);
    $fecha = $conexion->real_escape_string($_POST['fecha']);
    $ubicacion = $conexion->real_escape_string($_POST['ubicacion']);
    $imagen = $evento['imagen'];

    // Procesar imagen
    if (!empty($_FILES['imagen']['name'])) {
        $targetDir = "../../images";
        $fileName = uniqid() . '_' . basename($_FILES['imagen']['name']);
        $targetFile = $targetDir . $fileName;
        
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $targetFile)) {
            // Eliminar imagen anterior si existe
            if (!empty($evento['imagen'])) {
                $oldImage = $targetDir . $evento['imagen'];
                if (file_exists($oldImage)) {
                    unlink($oldImage);
                }
            }
            $imagen = $fileName;
        }
    }

    // Actualizar en base de datos
    $sql = "UPDATE eventos SET 
            nombre = '$nombre',
            descripcion = '$descripcion',
            fecha_evento = '$fecha',
            ubicacion = '$ubicacion',
            imagen = '$imagen'
            WHERE id = $evento_id";
    
    if ($conexion->query($sql)) {
        $_SESSION['mensaje_exito'] = "Evento actualizado correctamente";
        header("Location: ../eventeatro.php");
        exit();
    } else {
        die("Error al actualizar: " . $conexion->error);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Evento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Editar Evento</h2>
        
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($evento['nombre']) ?>" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" class="form-control" required><?= htmlspecialchars($evento['descripcion']) ?></textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Fecha y Hora</label>
                <input type="datetime-local" name="fecha" class="form-control" 
                       value="<?= date('Y-m-d\TH:i', strtotime($evento['fecha_evento'])) ?>" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Ubicación</label>
                <input type="text" name="ubicacion" class="form-control" value="<?= htmlspecialchars($evento['ubicacion']) ?>" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Imagen</label>
                <input type="file" name="imagen" class="form-control">
                <?php if ($evento['imagen']): ?>
                <div class="mt-2">
                    <img src="../../images<?= htmlspecialchars($evento['imagen']) ?>" style="max-height: 100px;">
                    <p class="text-muted">Imagen actual</p>
                </div>
                <?php endif; ?>
            </div>
            
            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
            <a href="../eventeatro.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</body>
</html>