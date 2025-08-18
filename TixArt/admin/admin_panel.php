<?php
// 1. Configuración inicial (DEBE SER LO PRIMERO EN EL ARCHIVO)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 2. Manejo de sesión
session_start();

// 3. Verificación de autenticación
if (empty($_SESSION['usuario_id'])) {
    $_SESSION['error_login'] = "Debes iniciar sesión primero";
    header("Location: ../vistas/login_form.php");
    exit();
}

// 4. Verificación de permisos
if ($_SESSION['usuario_rol'] !== 'admin') {
    $_SESSION['error_login'] = "Requieres privilegios de administrador";
    header("Location: ../vistas/login_form.php");
    exit();
}

// 5. Conexión a la base de datos
require_once __DIR__.'/../config/conexion.php';

// 6. Obtener datos del usuario actual
$usuario_nombre = htmlspecialchars($_SESSION['nombre'] ?? 'Administrador');
$usuario_id = (int)$_SESSION['usuario_id'];

// 7. Funciones para obtener datos
function obtenerEstadisticas($conexion) {
    $datos = [
        'total_usuarios' => 0,
        'total_admins' => 0,
        'usuarios_recientes' => null
    ];

    try {
        // Total usuarios
        $query = "SELECT COUNT(*) as total FROM usuarios";
        $result = $conexion->query($query);
        $datos['total_usuarios'] = $result ? $result->fetch_assoc()['total'] : 0;

        // Total administradores
        $query = "SELECT COUNT(*) as total FROM usuarios WHERE rol = 'admin'";
        $result = $conexion->query($query);
        $datos['total_admins'] = $result ? $result->fetch_assoc()['total'] : 0;

        // Usuarios recientes
        $query = "SELECT id, nombre, email, rol, fecha_registro FROM usuarios ORDER BY fecha_registro DESC LIMIT 10";
        $datos['usuarios_recientes'] = $conexion->query($query);

    } catch (Exception $e) {
        error_log("Error al obtener estadísticas: " . $e->getMessage());
    }

    return $datos;
}

// 8. Obtener datos
$estadisticas = obtenerEstadisticas($conexion);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - TixArt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lobster&family=Merriweather&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Merriweather', serif;
            background-color: #3e2f2f;
            color: #fff8f0;
            background-image: url('../images/auditorio.jpeg');
            background-size: cover;
            background-attachment: fixed;
            background-position: center;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }
        .logo, h1, h2, h3, h4, h5, h6, .navbar-brand {
            font-family: 'Lobster', cursive;
            color: #f4a261;
            text-shadow: 1px 1px 3px #000;
        }
        header {
            background-color: rgba(61, 40, 30, 0.95);
            padding: 15px 0;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.5);
            border-bottom: 2px solid #f4a261;
        }
        .admin-container {
            background-color: rgba(60, 30, 20, 0.9);
            border-radius: 15px;
            padding: 30px;
            margin: 30px auto;
            max-width: 1200px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.4);
            border: 2px solid #f4a261;
        }
        .stat-card {
            background-color: rgba(244, 162, 97, 0.1);
            border: 2px solid #f4a261;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #f4a261;
            font-family: 'Lobster', cursive;
        }
        /* ... (otros estilos permanecen igual) ... */
    </style>
</head>
<body>
    <header class="py-3">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="logo">TixArt - Admin</div>
            <nav>
                <ul class="nav">
                    <li class="nav-item"><a class="nav-link" href="../../index.php"><i class="fas fa-home"></i> Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="../vistas/peliculas.php"><i class="fas fa-film"></i> Películas</a></li>
                    <li class="nav-item"><a class="nav-link" href="../vistas/eventeatro.php"><i class="fas fa-theater-masks"></i> Eventos</a></li>
                    <li class="nav-item"><a class="nav-link" href="../controladores/logout.php"><i class="fas fa-sign-out-alt"></i> Salir</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="admin-container">
            <!-- Bienvenida -->
            <div class="welcome-admin">
                <h1><i class="fas fa-user-shield admin-icon"></i>Panel de Administración</h1>
                <p class="lead">Bienvenido, <strong><?= $usuario_nombre ?></strong></p>
                <p>ID de Sesión: <?= session_id() ?></p>
            </div>

            <!-- Estadísticas -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="stat-card">
                        <div class="stat-number"><?= $estadisticas['total_usuarios'] ?></div>
                        <div class="stat-label"><i class="fas fa-users"></i> Usuarios Registrados</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="stat-card">
                        <div class="stat-number"><?= $estadisticas['total_admins'] ?></div>
                        <div class="stat-label"><i class="fas fa-user-shield"></i> Administradores</div>
                    </div>
                </div>
            </div>

            <!-- Usuarios Recientes -->
            <h3 class="section-title"><i class="fas fa-user-clock admin-icon"></i> Usuarios Recientes</h3>
            
            <?php if ($estadisticas['usuarios_recientes'] && $estadisticas['usuarios_recientes']->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-admin">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th>Registro</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($usuario = $estadisticas['usuarios_recientes']->fetch_assoc()): ?>
                            <tr>
                                <td><?= $usuario['id'] ?></td>
                                <td><?= htmlspecialchars($usuario['nombre']) ?></td>
                                <td><?= htmlspecialchars($usuario['email']) ?></td>
                                <td>
                                    <span class="badge <?= $usuario['rol'] === 'admin' ? 'bg-warning text-dark' : 'bg-info' ?>">
                                        <?= ucfirst($usuario['rol']) ?>
                                    </span>
                                </td>
                                <td><?= date('d/m/Y H:i', strtotime($usuario['fecha_registro'])) ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> No hay usuarios registrados.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
// Cerrar conexión
if (isset($conexion)) {
    $conexion->close();
}
?>