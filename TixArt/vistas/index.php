<?php
session_start(); // Iniciar sesión
$usuario_rol = isset($_SESSION['usuario_rol']) ? $_SESSION['usuario_rol'] : null;
$usuario_id = isset($_SESSION['usuario_id']) ? $_SESSION['usuario_id'] : null;
$usuario_nombre = isset($_SESSION['nombre']) ? $_SESSION['nombre'] : 'Invitado';

// Verificar si el usuario es administrador
$esAdmin = ($usuario_rol === 'usuario');

// Debug de redirecciones
if(isset($_GET['login']) && $_GET['login'] == 'exito') {
    error_log("Redirección desde login exitosa detectada");
    $_SESSION['login_exitoso'] = true;
}

if(isset($_GET['registro']) && $_GET['registro'] == 'exito') {
    error_log("Redirección desde registro exitosa detectada");
    $_SESSION['registro_exitoso'] = true;
}

// Mostrar mensaje de éxito de login si corresponde
if(isset($_SESSION['login_exitoso']) && $_SESSION['login_exitoso']) {
    $_SESSION['mensaje_login'] = "¡Inicio de sesión exitoso! Bienvenido de nuevo.";
    unset($_SESSION['login_exitoso']);
}

// Mostrar mensaje de éxito de registro si corresponde
if(isset($_SESSION['registro_exitoso']) && $_SESSION['registro_exitoso']) {
    $_SESSION['success_registro'] = "¡Registro exitoso! Bienvenido a TixArt.";
    unset($_SESSION['registro_exitoso']);
}



?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TixArt - Auditorio Tlalmanalco</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lobster&family=Merriweather&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Merriweather', serif;
            background-color: #3e2f2f;
            color: #fff8f0;
            background-image: url('https://rafaelgj.org/brendatzompantzi/TixArt/images/auditorio.jpeg');
            background-size: cover;
            background-attachment: fixed;
            background-position: center;
            margin: 0;
            padding: 0;
        }

        .logo, h1, h2, h3, h4, h5, h6, .navbar-brand {
            font-family: 'Lobster', cursive;
            color: #f4a261;
            text-shadow: 1px 1px 3px #000;
        }

        header {
            background-color: rgba(61, 40, 30, 0.9);
            padding: 15px 0;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.5);
        }

        .logo {
            font-weight: bold;
            font-size: 1.8rem;
            color: #f4a261;
            text-shadow: 1px 1px 3px #000;
            padding-left: 20px;
        }

        nav {
            text-align: right;
            padding-right: 30px;
        }

        .nav-link {
            color: #ffe8d6 !important;
            margin: 0 15px;
            font-weight: bold;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 8px;
            transition: background-color 0.3s;
        }

        .nav-link:hover {
            background-color: #e76f51;
            color: white !important;
        }

        .nav-link.admin {
            background-color: #f4a261;
            color: #3e2f2f !important;
        }

        .nav-link.admin:hover {
            background-color: #e76f51;
            color: white !important;
        }

        #banner {
            color: #fff3e0;
            padding: 100px 20px;
            text-align: center;
            backdrop-filter: blur(4px);
        }

        .welcome-card {
            background-color: rgba(60, 30, 20, 0.8);
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.4);
            margin: 20px auto;
            max-width: 800px;
            border: 1px solid #f4a261;
        }

        .btn-primary, .btn-secondary {
            background-color: #e76f51;
            border: none;
            color: #fff8f0;
            padding: 12px 24px;
            border-radius: 25px;
            margin: 8px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .btn-primary:hover, .btn-secondary:hover {
            background-color: #f4a261;
            color: #ffffff;
            transform: translateY(-2px);
        }

        footer {
            background-color: rgba(61, 40, 30, 0.95);
            color: #fff8f0;
            padding: 20px 0;
            text-align: center;
            border-top: 2px solid #f4a261;
        }

        .carousel-item img {
            height: 450px;
            object-fit: contain;
            width: 100%;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.6);
        }

        @media (max-width: 768px) {
            .carousel-item img {
                height: 300px;
            }
            
            .logo {
                font-size: 1.5rem;
                padding-left: 10px;
            }
            
            nav {
                padding-right: 10px;
            }
            
            .nav-link {
                margin: 0 5px;
                font-size: 0.9rem;
            }
        }

        a {
            color: #f4a261;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
            color: #ffe8d6;
        }

        .carousel-control-prev-icon, .carousel-control-next-icon {
            background-color: rgba(0, 0, 0, 0.6);
            border-radius: 50%;
            width: 50px;
            height: 50px;
        }

        .alert {
            border-radius: 10px;
            margin: 20px auto;
            max-width: 800px;
        }

        .alert-success {
            background-color: rgba(25, 135, 84, 0.1);
            border-color: #198754;
            color: #198754;
        }

        .alert-info {
            background-color: rgba(13, 202, 240, 0.1);
            border-color: #0dcaf0;
            color: #0dcaf0;
        }

        .user-status {
            background-color: rgba(244, 162, 97, 0.1);
            padding: 10px 20px;
            border-radius: 8px;
            border: 1px solid #f4a261;
            margin-bottom: 15px;
        }

        .admin-badge {
            background-color: #f4a261;
            color: #3e2f2f;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: bold;
            margin-left: 8px;
        }
    </style>
</head>
<body>
<header class="py-3">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="logo">TixArt</div>
        <nav>
            <ul class="nav">
                <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-home"></i> Home</a></li>
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="peliculas.php"><i class="fas fa-film"></i> Películas</a></li>
                    <li class="nav-item"><a class="nav-link" href="eventeatro.php"><i class="fas fa-theater-masks"></i> Teatro/Eventos</a></li>
                    <?php if ($esAdmin): ?>
                        <li class="nav-item"><a class="nav-link admin" href="admin_panel.php"><i class="fas fa-user-shield"></i> Admin</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="nav-link" href="login_form.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="registro.php"><i class="fas fa-user-plus"></i> Registrarse</a></li>
                    <li class="nav-item"><a class="nav-link" href="login_form.php"><i class="fas fa-sign-in-alt"></i> Iniciar Sesión</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>

<section id="banner" class="text-center py-5">
    <div class="container">
        <h1 class="display-4">Auditorio Tlalmanalco</h1>
        <p class="lead">EXPLORA LOS ESTRENOS DE PELÍCULAS Y EVENTOS U OBRAS DE TEATRO IMPERDIBLES</p>
        
        <?php
        // Mostrar mensajes de sesión
        if (isset($_SESSION['mensaje_logout'])) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> ' . htmlspecialchars($_SESSION['mensaje_logout']) . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                  </div>';
            unset($_SESSION['mensaje_logout']);
        }
        
        if (isset($_SESSION['success_registro'])) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> ' . htmlspecialchars($_SESSION['success_registro']) . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                  </div>';
            unset($_SESSION['success_registro']);
        }
        ?>
        
        <div class="card welcome-card text-center my-4">
            <div class="card-body">
                <?php if ($usuario_id): ?>
                    <div class="user-status">
                        <h5><i class="fas fa-user"></i> Bienvenido, <?php echo htmlspecialchars($usuario_nombre); ?>! 
                        <?php if ($esAdmin): ?>
                            <span class="admin-badge"><i class="fas fa-crown"></i> ADMIN</span>
                        <?php endif; ?>
                        </h5>
                    </div>
                    <p class="card-text">
                        ¡Perfecto! Ya tienes acceso completo a todas nuestras funciones. Puedes explorar nuestro catálogo de películas y eventos.
                    </p>
                    <?php if ($esAdmin): ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            <strong>Modo Administrador:</strong> Tienes acceso completo al panel de administración para gestionar el sistema.
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="card-text">
                        Bienvenido a nuestro auditorio, un espacio versátil donde la magia del cine, el arte del teatro y la cultura se unen para ofrecer experiencias inolvidables.
                    </p>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>¡Regístrate o inicia sesión!</strong> Para acceder a nuestro catálogo completo de películas y eventos, necesitas crear una cuenta o iniciar sesión.
                    </div>
                <?php endif; ?>
                <p class="card-text"><strong>¡TE ESPERAMOS EN EL AUDITORIO DE TLALMANALCO!</strong></p>
            </div>
        </div>
        
        <?php if ($usuario_id): ?>
            <div class="mt-4">
                <a href="peliculas.php" class="btn btn-primary">
                    <i class="fas fa-film"></i> Explorar Películas
                </a>
                <a href="eventeatro.php" class="btn btn-secondary">
                    <i class="fas fa-theater-masks"></i> Explorar Eventos/Teatro
                </a>
                <?php if ($esAdmin): ?>
                    <a href="admin_panel.php" class="btn btn-primary">
                        <i class="fas fa-user-shield"></i> Panel de Administración
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="mt-4">
                <a href="registro.php" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> Crear Cuenta
                </a>
                <a href="login_form.php" class="btn btn-secondary">
                    <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<main class="container my-5">
    <h2 class="text-center mb-4">Películas Disponibles</h2>
    <div class="carousel-container">
        <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner rounded">
                <div class="carousel-item active">
                    <img src="https://rafaelgj.org/brendatzompantzi/TixArt/images/up.jpg" class="d-block w-100" alt="UP">
                </div>
                <div class="carousel-item">
                    <img src="https://rafaelgj.org/brendatzompantzi/TixArt/images/coco.jpg" class="d-block w-100" alt="Coco">
                </div>
                <div class="carousel-item">
                    <img src="https://rafaelgj.org/brendatzompantzi/TixArt/images/moana.jpg" class="d-block w-100" alt="Moana">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Anterior</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Siguiente</span>
            </button>
        </div>
    </div>
    
    <?php if (!$usuario_id): ?>
        <div class="text-center mt-4">
            <div class="alert alert-info">
                <i class="fas fa-lock"></i>
                <strong>Contenido Protegido:</strong> Para ver más detalles y hacer reservas, necesitas <a href="registro.php">registrarte</a> o <a href="login_form.php">iniciar sesión</a>.
            </div>
        </div>
    <?php endif; ?>
</main>

<footer class="text-center py-5">
    <div class="container">
        <div class="newsletter-section mb-4">
            <h2>Suscríbete aquí</h2>
            <form class="d-flex justify-content-center mt-3" action="#" method="POST">
                <input type="email" class="form-control w-50 me-2" placeholder="Tu correo electrónico..." required name="newsletter_email">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-envelope"></i> Suscribirse
                </button>
            </form>
        </div>
        <div class="footer-content mt-4">
            <p>&copy; 2025 TixArt - Auditorio Tlalmanalco. Todos los derechos reservados.</p>
            <p>
                <i class="fas fa-map-marker-alt"></i> Tlalmanalco, Estado de México | 
                <i class="fas fa-phone"></i> Tel: (55) 1234-5678 | 
                <i class="fas fa-envelope"></i> info@tixart.com
            </p>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Auto-cerrar alertas después de 5 segundos
    setTimeout(function() {
        $('.alert').alert('close');
    }, 5000);
    
    // Inicializar carousel con auto-play
    $('#carouselExample').carousel({
        interval: 4000,
        wrap: true
    });
</script>
</body>
</html>