<?php
session_start();
require_once '../config/db.php';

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

// Procesar formulario de evento
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? 0;
    $titulo = $conexion->real_escape_string($_POST['titulo']);
    $descripcion = $conexion->real_escape_string($_POST['descripcion']);
    $tipo = $conexion->real_escape_string($_POST['tipo']);
    $fecha_evento = $conexion->real_escape_string($_POST['fecha_evento']);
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
        // Actualizar evento existente
        $query = "UPDATE eventos SET titulo=?, descripcion=?, imagen=?, tipo=?, fecha_evento=?, activa=? WHERE id=?";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("sssssii", $titulo, $descripcion, $imagen, $tipo, $fecha_evento, $activa, $id);
    } else {
        // Insertar nuevo evento
        $query = "INSERT INTO eventos (titulo, descripcion, imagen, tipo, fecha_evento, activa) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("sssssi", $titulo, $descripcion, $imagen, $tipo, $fecha_evento, $activa);
    }
    
    if ($stmt->execute()) {
        $_SESSION['mensaje'] = 'Evento guardado correctamente';
    } else {
        $_SESSION['error'] = 'Error al guardar el evento: ' . $stmt->error;
    }
    
    header('Location: admin_eventos.php');
    exit;
}

// Eliminar/desactivar evento
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $query = "UPDATE eventos SET activa = 0 WHERE id = ?";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $_SESSION['mensaje'] = 'Evento desactivado';
    } else {
        $_SESSION['error'] = 'Error al desactivar el evento';
    }
    
    header('Location: admin_eventos.php');
    exit;
}

// Obtener lista de eventos
$eventos = $conexion->query("SELECT * FROM eventos ORDER BY fecha_evento DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Eventos - TixArt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <main class="container mt-4">
        <h2>Gestión de Eventos/Teatro</h2>
        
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
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalEvento">
                <i class="bi bi-plus-lg"></i> Agregar Evento
            </button>
        </div>
        
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Imagen</th>
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Fecha Evento</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($evento = $eventos->fetch_assoc()): ?>
                    <tr>
                        <td><?= $evento['id'] ?></td>
                        <td>
                            <?php if ($evento['imagen']): ?>
                                <img src="../uploads/<?= $evento['imagen'] ?>" width="50" alt="<?= htmlspecialchars($evento['titulo']) ?>">
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($evento['titulo']) ?></td>
                        <td><?= ucfirst(htmlspecialchars($evento['tipo'])) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($evento['fecha_evento'])) ?></td>
                        <td>
                            <span class="badge bg-<?= $evento['activa'] ? 'success' : 'secondary' ?>">
                                <?= $evento['activa'] ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="editarEvento(<?= $evento['id'] ?>)">
                                <i class="bi bi-pencil"></i> Editar
                            </button>
                            <a href="admin_eventos.php?eliminar=<?= $evento['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Desactivar este evento?')">
                                <i class="bi bi-trash"></i> Eliminar
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>

    <!-- Modal para agregar/editar evento -->
    <div class="modal fade" id="modalEvento" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="eventoId" value="0">
                    <input type="hidden" name="imagen_actual" id="imagenActual" value="">
                    
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitulo">Agregar Nuevo Evento</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label for="titulo" class="form-label">Título</label>
                                <input type="text" class="form-control" id="titulo" name="titulo" required>
                            </div>
                            <div class="col-md-4">
                                <label for="tipo" class="form-label">Tipo</label>
                                <select class="form-select" id="tipo" name="tipo" required>
                                    <option value="teatro">Teatro</option>
                                    <option value="concierto">Concierto</option>
                                    <option value="evento_especial">Evento Especial</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="descripcion" class="form-label">Descripción</label>
                                <textarea class="form-control" id="descripcion" name="descripcion" rows="4" required></textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="fecha_evento" class="form-label">Fecha y Hora del Evento</label>
                                <input type="datetime-local" class="form-control" id="fecha_evento" name="fecha_evento" required>
                            </div>
                            <div class="col-md-6">
                                <label for="imagen" class="form-label">Imagen</label>
                                <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*">
                                <small class="text-muted">Tamaño recomendado: 800x400 px</small>
                                <div id="previewImagen" class="mt-2"></div>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="activa" name="activa" checked>
                                    <label class="form-check-label" for="activa">
                                        Evento visible al público
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar Evento</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Función para editar evento
        function editarEvento(id) {
            fetch(`get_evento.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('eventoId').value = data.id;
                    document.getElementById('modalTitulo').textContent = 'Editar Evento: ' + data.titulo;
                    document.getElementById('titulo').value = data.titulo;
                    document.getElementById('descripcion').value = data.descripcion;
                    document.getElementById('tipo').value = data.tipo;
                    document.getElementById('fecha_evento').value = data.fecha_evento.replace(' ', 'T');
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
                    const modal = new bootstrap.Modal(document.getElementById('modalEvento'));
                    modal.show();
                });
        }
        
        // Resetear formulario al cerrar modal
        document.getElementById('modalEvento').addEventListener('hidden.bs.modal', function () {
            document.getElementById('eventoId').value = '0';
            document.getElementById('modalTitulo').textContent = 'Agregar Nuevo Evento';
            document.getElementById('previewImagen').innerHTML = '';
        });
    </script>
</body>
</html>