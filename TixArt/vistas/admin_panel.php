<?php
session_start();
require_once "../config/conexion.php";

// Verificar si el usuario está logueado y es administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'admin') {
    $_SESSION['error_login'] = "Debes ser administrador para acceder a este panel.";
    header("Location: login_form.php");
    exit();
}

$usuario_nombre = $_SESSION['nombre'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - TixArt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lobster&family=Merriweather&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Merriweather', serif;
            background-color: #f8f9fa;
        }
        .admin-container {
            margin-top: 30px;
        }
        .card {
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background-color: #f4a261;
            color: white;
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php">TixArt</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="peliculas.php">Películas</a></li>
                        <li class="nav-item"><a class="nav-link" href="eventeatro.php">Teatro/Eventos</a></li>
                        <li class="nav-item"><a class="nav-link active" href="admin_panel.php">Panel de Administración</a></li>
                        <li class="nav-item"><a class="nav-link" href="logout.php">Cerrar Sesión</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container admin-container">
        <h2 class="text-center mb-4">Panel de Administración</h2>

        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        Gestionar Películas
                    </div>
                    <div class="card-body">
                        <p class="card-text">Agregar, editar o eliminar películas.</p>
                        <a href="../vistas/peliculas.php" class="btn btn-primary">Ir a Películas</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        Gestionar Eventos
                    </div>
                    <div class="card-body">
                        <p class="card-text">Agregar, editar o eliminar eventos.</p>
                        <a href="../vistas/eventeatro.php" class="btn btn-primary">Ir a Eventos</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        Gestionar Usuarios
                    </div>
                    <div class="card-body">
                        <p class="card-text">Agregar, editar o eliminar usuarios.</p>
                        <a href="admin_usuarios.php" class="btn btn-primary">Ir a Usuarios</a>
                    </div>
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
