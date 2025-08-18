<?php
session_start();
require_once "../config/conexion.php";

// Verificar si es administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] != 'admin') {
    header('Location: ../login_form.php');
    exit;
}

// Conexión a la base de datos
$conexion = new mysqli('localhost', 'rafaelgj_tixart', 'BR3ND4$&JV253', 'rafaelgj_tixart');
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}
$conexion->set_charset("utf8mb4");

// Procesar formulario de película
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? 0;
    $titulo = $conexion->real_escape_string($_POST['titulo']);
    $descripcion = $conexion->real_escape_string($_POST['descripcion']);
    $duracion = intval($_POST['duracion']);
    $clasificacion = $conexion->real_escape_string($_POST['clasificacion']);
    $activa = isset($_POST['activa']) ? 1 : 0;
    
    // Procesar imagen
    $imagen = $_POST['imagen_actual'] ?? '';
    if ($_FILES['imagen']['error'] == UPLOAD_ERR_OK) {
        $nombreArchivo = uniqid() . '_' . basename($_FILES['imagen']['name']);
        $rutaDestino = '../uploads/' . $nombreArchivo;
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino)) {
            $imagen = $nombreArchivo;
        }
    }
    
    if ($id > 0) {
        // Actualizar película existente
        $query = "UPDATE peliculas SET titulo=?, descripcion=?, imagen=?, duracion=?, clasificacion=?, activa=? WHERE id=?";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("sssissi", $titulo, $descripcion, $imagen, $duracion, $clasificacion, $activa, $id);
    } else {
        // Insertar nueva película
        $query = "INSERT INTO peliculas (titulo, descripcion, imagen, duracion, clasificacion, activa) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("sssisi", $titulo, $descripcion, $imagen, $duracion, $clasificacion, $activa);
    }
    
    if ($stmt->execute()) {
        $_SESSION['mensaje'] = 'Película guardada correctamente';
    } else {
        $_SESSION['error'] = 'Error al guardar la película: ' . $stmt->error;
    }
    
    header('Location: ../vistas/admin_peliculas.php');
    exit;
}

// Eliminar/desactivar película
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $query = "UPDATE peliculas SET activa = 0 WHERE id = ?";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $_SESSION['mensaje'] = 'Película desactivada';
    } else {
        $_SESSION['error'] = 'Error al desactivar la película';
    }
    
    header('Location: ../vistas/admin_peliculas.php');
    exit;
}

// Obtener lista de películas
$peliculas = $conexion->query("SELECT * FROM peliculas ORDER BY titulo");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Películas - TixArt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <main class="container mt-4">
        <h2>Gestión de Películas</h2>
        
        <?php if (isset($_SESSION['mensaje'])): ?>
            <div class="alert alert-success"><?= $_SESSION['mensaje'] ?></div>
            <?php unset($_SESSION['mensaje']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error'] ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        
        <div class="d-flex justify-content-between mb-3">
            <a href="admin.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Volver al Panel
            </a>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalPelicula">
                <i class="bi bi-plus-lg"></i> Agregar Película
            </button>
        </div>
        
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Imagen</th>
                        <th>Título</th>
                        <th>Duración</th>
                        <th>Clasificación</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($pelicula = $peliculas->fetch_assoc()): ?>
                    <tr>
                        <td><?= $pelicula['id'] ?></td>
                        <td>
                            <?php if ($pelicula['imagen']): ?>
                                <img src="../uploads/<?= $pelicula['imagen'] ?>" width="50" alt="<?= htmlspecialchars($pelicula['titulo']) ?>">
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($pelicula['titulo']) ?></td>
                        <td><?= $pelicula['duracion'] ?> min</td>
                        <td><?= htmlspecialchars($pelicula['clasificacion']) ?></td>
                        <td>
                            <span class="badge bg-<?= $pelicula['activa'] ? 'success' : 'secondary' ?>">
                                <?= $pelicula['activa'] ? 'Activa' : 'Inactiva' ?>
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="editarPelicula(<?= $pelicula['id'] ?>)">
                                <i class="bi bi-pencil"></i> Editar
                            </button>
                            <a href="../vistas/admin_peliculas.php?eliminar=<?= $pelicula['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Desactivar esta película?')">
                                <i class="bi bi-trash"></i> Eliminar
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>

    <!-- Modal para agregar/editar película -->
    <div class="modal fade" id="modalPelicula" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="peliculaId" value="0">
                    <input type="hidden" name="imagen_actual" id="imagenActual" value="">
                    
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitulo">Agregar Nueva Película</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label for="titulo" class="form-label">Título</label>
                                <input type="text" class="form-control" id="titulo" name="titulo" required>
                            </div>
                            <div class="col-md-4">
                                <label for="clasificacion" class="form-label">Clasificación</label>
                                <select class="form-select" id="clasificacion" name="clasificacion" required>
                                    <option value="A">A (Todo público)</option>
                                    <option value="B">B (+12 años)</option>
                                    <option value="B15">B15 (+15 años)</option>
                                    <option value="C">C (+18 años)</option>
                                    <option value="D">D (Contenido fuerte)</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="descripcion" class="form-label">Descripción</label>
                                <textarea class="form-control" id="descripcion" name="descripcion" rows="4" required></textarea>
                            </div>
                            <div class="col-md-4">
                                <label for="duracion" class="form-label">Duración (minutos)</label>
                                <input type="number" class="form-control" id="duracion" name="duracion" required>
                            </div>
                            <div class="col-md-8">
                                <label for="imagen" class="form-label">Imagen (Poster)</label>
                                <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*">
                                <small class="text-muted">Tamaño recomendado: 300x450 px</small>
                                <div id="previewImagen" class="mt-2"></div>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="activa" name="activa" checked>
                                    <label class="form-check-label" for="activa">
                                        Película visible al público
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar Película</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Función para editar película
        function editarPelicula(id) {
            fetch(`get_pelicula.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('peliculaId').value = data.id;
                    document.getElementById('modalTitulo').textContent = 'Editar Película: ' + data.titulo;
                    document.getElementById('titulo').value = data.titulo;
                    document.getElementById('descripcion').value = data.descripcion;
                    document.getElementById('duracion').value = data.duracion;
                    document.getElementById('clasificacion').value = data.clasificacion;
                    document.getElementById('activa').checked = data.activa == 1;
                    document.getElementById('imagenActual').value = data.imagen;
                    
                    // Mostrar preview de imagen actual
                    const preview = document.getElementById('previewImagen');
                    preview.innerHTML = '';
                    if (data.imagen) {
                        preview.innerHTML = `
                            <p>Imagen actual:</p>
                            <img src="../uploads/${data.imagen}" width="100" class="img-thumbnail">
                        `;
                    }
                    
                    // Mostrar modal
                    const modal = new bootstrap.Modal(document.getElementById('modalPelicula'));
                    modal.show();
                });
        }
        
        // Resetear formulario al cerrar modal
        document.getElementById('modalPelicula').addEventListener('hidden.bs.modal', function () {
            document.getElementById('peliculaId').value = '0';
            document.getElementById('modalTitulo').textContent = 'Agregar Nueva Película';
            document.getElementById('previewImagen').innerHTML = '';
        });
    </script>
</body>
</html>