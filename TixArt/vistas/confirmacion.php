<?php
session_start();

// Verificar que el usuario esté logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login_form.php");
    exit();
}

$reservaId = isset($_GET['reserva_id']) ? intval($_GET['reserva_id']) : 0;
$success = isset($_GET['success']);
$emailError = isset($_GET['email_error']);

// Conexión a la base de datos para obtener detalles
$conexion = new mysqli('localhost', 'rafaelgj_tixart', 'BR3ND4$&JV253', 'rafaelgj_tixart');
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

$reservaDetails = null;
if ($reservaId > 0) {
    $query = "SELECT r.*, p.titulo as pelicula_titulo 
              FROM reservas r 
              LEFT JOIN peliculas p ON r.id_pelicula = p.id 
              WHERE r.id_reserva = ? AND r.id_usuario = ?";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param("ii", $reservaId, $_SESSION['usuario_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $reservaDetails = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmación de Reserva - TixArt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Lobster&family=Merriweather&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php">TixArt</a>
                <div class="collapse navbar-collapse">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="peliculas.php">Películas</a></li>
                        <li class="nav-item"><a class="nav-link" href="eventeatro.php">Teatro/Eventos</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <?php if ($success && $reservaDetails): ?>
                    <div class="alert alert-success text-center">
                        <h2>¡Reserva Confirmada!</h2>
                        <p>Tu reserva ha sido procesada exitosamente.</p>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3>Detalles de tu Reserva</h3>
                        </div>
                        <div class="card-body">
                            <p><strong>ID de Reserva:</strong> #<?php echo $reservaId; ?></p>
                            <p><strong>Película:</strong> <?php echo htmlspecialchars($reservaDetails['pelicula_titulo']); ?></p>
                            <p><strong>Asientos:</strong> <?php echo htmlspecialchars($reservaDetails['asientos_seleccionados']); ?></p>
                            <p><strong>Fecha de Reserva:</strong> <?php echo date('d/m/Y H:i', strtotime($reservaDetails['fecha_reserva'])); ?></p>
                        </div>
                    </div>
                    
                    <div class="alert alert-info mt-3">
                        <h5>📧 Correo Enviado</h5>
                        <p>Hemos enviado tu ticket con código QR a tu correo electrónico. Si no lo encuentras, revisa tu carpeta de spam.</p>
                    </div>
                    
                <?php elseif ($emailError && $reservaDetails): ?>
                    <div class="alert alert-warning text-center">
                        <h2>Reserva Guardada</h2>
                        <p>Tu reserva se guardó correctamente, pero hubo un problema al enviar el correo.</p>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3>Detalles de tu Reserva</h3>
                        </div>
                        <div class="card-body">
                            <p><strong>ID de Reserva:</strong> #<?php echo $reservaId; ?></p>
                            <p><strong>Película:</strong> <?php echo htmlspecialchars($reservaDetails['pelicula_titulo']); ?></p>
                            <p><strong>Asientos:</strong> <?php echo htmlspecialchars($reservaDetails['asientos_seleccionados']); ?></p>
                            <p><strong>Fecha de Reserva:</strong> <?php echo date('d/m/Y H:i', strtotime($reservaDetails['fecha_reserva'])); ?></p>
                        </div>
                    </div>
                    
                    <div class="alert alert-warning mt-3">
                        <h5>⚠️ Problema con el Correo</h5>
                        <p>No pudimos enviar el ticket a tu correo. Por favor, contacta al administrador con tu ID de reserva.</p>
                    </div>
                    
                <?php else: ?>
                    <div class="alert alert-danger text-center">
                        <h2>Error</h2>
                        <p>No se pudo procesar tu reserva o no tienes permisos para ver esta información.</p>
                    </div>
                <?php endif; ?>
                
                <div class="text-center mt-4">
                    <a href="peliculas.php" class="btn btn-primary">Hacer Otra Reserva</a>
                    <a href="index.php" class="btn btn-secondary">Volver al Inicio</a>
                </div>
            </div>
        </div>
    </main>

    <footer class="text-center mt-5 py-3 bg-light">
        <div class="container">
            <p>&copy; 2025 TixArt. Todos los derechos reservados.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>