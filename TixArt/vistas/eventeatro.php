<?php
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    $_SESSION['error_login'] = "Debes iniciar sesión para acceder a los eventos y obras de teatro.";
    header("Location: login_form.php");
    exit();
}

require_once "../config/conexion.php";

$usuario_nombre = $_SESSION['nombre'];
$usuario_rol = $_SESSION['usuario_rol'];
$esAdmin = ($usuario_rol === 'admin');
$esusuario = ($usuario_rol === 'usuario');

// Obtener todos los eventos
try {
    $sql = "SELECT id, nombre, descripcion, fecha_evento, ubicacion, imagen  FROM eventos ORDER BY fecha_evento ASC";
    $result = $conexion->query($sql);
    $eventos = [];
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $eventos[] = $row;
        }
    }
} catch (Exception $e) {
    error_log("Error al obtener eventos: " . $e->getMessage());
    $eventos = [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TixArt - Teatro/Eventos</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Lobster&family=Merriweather&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Tu archivo CSS personalizado -->
    <link rel="stylesheet" href="../css/styles.css?v=1.0">
    <style>
        /* Estilos adicionales para controles de admin */
        .admin-controls {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 10;
            display: flex;
            gap: 5px;
        }

        .admin-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0.8;
            transition: all 0.3s;
        }

        .admin-btn:hover {
            opacity: 1;
            transform: scale(1.1);
        }

        .edit-btn {
            background-color: #ffc107;
            color: #000;
        }

        .delete-btn {
            background-color: #dc3545;
            color: #fff;
        }

        .evento-card {
            position: relative;
            transition: transform 0.3s;
        }

        .evento-card:hover {
            transform: translateY(-5px);
        }

        /* Mostrar controles solo a admins */
        .admin-controls {
            display: <?= $esAdmin ? 'flex' : 'none' ?>;
        }
    </style>
</head>
<body>
    <header>
        <!-- Menú de navegación -->
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php">TixArt</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="peliculas.php">Películas</a></li>
                        <li class="nav-item"><a class="nav-link active" href="eventeatro.php">Teatro/Eventos</a></li>
                        <?php if ($esAdmin): ?>
                        <li class="nav-item"><a class="nav-link" href="../admin/eventos/crear.php"><i class="fas fa-plus-circle"></i> Nuevo Evento</a></li>
                        <?php endif; ?>
                        <li class="nav-item"><a class="nav-link" href="../controladores/logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <main>

    <h2>Eventos Disponibles</h2>
    
    <div class="contenedor-eventos">
        <?php while ($evento = $result->fetch_assoc()): ?>
            <div class="card">
                <img src="../admin/<?php echo htmlspecialchars($evento['imagen']); ?>" 
                     alt="<?php echo htmlspecialchars($evento['nombre']); ?>" 
                     class="card-img">
    
                <div class="card-body">
                    <h5><?php echo htmlspecialchars($evento['nombre']); ?></h5>
                    <p><?php echo htmlspecialchars($evento['descripcion']); ?></p>
    
                    <p><strong>Fecha:</strong> 
                       <?php echo date("d/m/Y", strtotime($evento['fecha_evento'])); ?>
                    </p>
                    <p><strong>Hora:</strong> 
                       <?php echo date("H:i", strtotime($evento['fecha_evento'])); ?>
                    </p>
                    <p><strong>Ubicación:</strong> 
                       Tlalmanalco de Velázquez, Casa De Cultura "Xochipilli"
                    </p>

                <!-- Botón para reservar asientos -->
                <a href="reservar.php?id=<?php echo $evento['id']; ?>" class="btn-reservar">Reservar</a>
            </div>
        </div>
    <?php endwhile; ?>
</div>
        <!-- Sección de Reservación -->
        <section id="reservation" class="reservation-section mt-5">
            <h2 class="text-center mb-4 section-title">Reserva tu Evento</h2>
            <div class="row">
                <div class="col-lg-6">
                    <div class="form-container">
                        <form id="reservationForm" class="row g-3" method="POST" action="crear_reservas.php">
                            <div class="col-md-12">
                                <label for="movieName" class="form-label">Evento seleccionado</label>
                                <input type="text" class="form-control" id="movieName" name="movieName" readonly>
                                <input type="hidden" id="movieId" name="movieId">
                            </div>
                            <div class="col-md-6">
                                <label for="date" class="form-label">Fecha</label>
                                <input type="date" class="form-control" id="date" name="date" required>
                            </div>
                            <div class="col-md-6">
                                <label for="time" class="form-label">Hora</label>
                                <select class="form-control" id="time" name="time" required>
                                    <option value="">Seleccione hora</option>
                                    <option value="14:00">14:00</option>
                                    <option value="16:30">16:30</option>
                                    <option value="19:00">19:00</option>
                                    <option value="21:30">21:30</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="name" class="form-label">Nombre completo</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Correo electrónico</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Teléfono</label>
                                <input type="tel" class="form-control" id="phone" name="phone" required>
                            </div>
                            <div class="col-12">
                                <div id="selectedSeats">Asientos seleccionados: Ninguno</div>
                                <input type="hidden" id="selectedSeatsInput" name="selectedSeats">
                            </div>
                            <div class="mb-3">
                                <label for="captcha" class="form-label">Ingrese el CAPTCHA:</label>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                  <img src="../controladores/captcha.php" alt="CAPTCHA" class="captcha-img" style="height: 50px;" />
                                  <button type="button" class="btn btn-secondary btn-sm" onclick="reloadCaptcha()">Recargar</button>
                                </div>
                                <input type="text" id="captcha" name="captcha" class="form-control" required />
                            </div>
                            <div class="col-12 text-center mt-4">
                                <button type="submit" class="btn btn-primary">Completar Reserva</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="seat-container">
                        <h4 class="text-center mb-3">Selecciona tus asientos</h4>
                        <!-- Escenario/Pantalla -->
                        <div class="screen">
                            <span style="color: white; font-weight: bold;">PANTALLA</span>
                        </div>
                        <!-- Leyenda -->
                        <div class="legend">
                            <div class="legend-item">
                                <div class="legend-color" style="background-color: #a0a0a0;"></div>
                                <span>Disponible</span>
                            </div>
                            <div class="legend-item">
                                <div class="legend-color" style="background-color: #2196F3;"></div>
                                <span>Seleccionado</span>
                            </div>
                            <div class="legend-item">
                                <div class="legend-color" style="background-color: #f44336;"></div>
                                <span>Reservado</span>
                            </div>
                        </div>
                        <!-- Contenedor de asientos -->
                        <div id="seatsContainer"></div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <footer class="text-center mt-5 py-3 bg-light">
        <div class="container">
            <p>&copy; 2025 TixArt. Todos los derechos reservados.</p>
        </div>
    </footer>
    <!-- Bootstrap JS y jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const seatsContainer = document.getElementById('seatsContainer');
        const selectedSeatsElement = document.getElementById('selectedSeats');
        const selectedSeatsInput = document.getElementById('selectedSeatsInput');
        const movieNameInput = document.getElementById('movieName');
        const movieIdInput = document.getElementById('movieId');
        // Configuración de filas y asientos
        const rowConfigurations = [
            { row: 1, seats: 6 },
            { row: 2, seats: 8 },
            { row: 3, seats: 8 },
            { row: 4, seats: 8 },
            { row: 5, seats: 9 },
            { row: 6, seats: 9 },
            { row: 7, seats: 9 },
            { row: 8, seats: 9 },
            { row: 9, seats: 9 },
            { row: 10, seats: 9 },
            { row: 11, seats: 9 },
            { row: 12, seats: 9 },
            { row: 13, seats: 6, hasAisle: true },
            { row: 14, seats: 6, hasAisle: true },
            { row: 15, seats: 6, hasAisle: true },
            { row: 16, seats: 6, hasAisle: true },
            { row: 17, seats: 6, hasAisle: true },
            { row: 18, seats: 6, hasAisle: true },
            { row: 19, seats: 6, hasAisle: true },
            { row: 20, seats: 6, hasAisle: true },
            { row: 21, seats: 8 }
        ];
        let selectedSeats = [];
        // Usamos PHP para pasar la variable de asientos reservados a JavaScript
        let reservedSeats = <?php echo json_encode($reservedSeats ?? []); ?>;
        // Crear el mapa de asientos según la configuración original
        createSeatMap();
        function createSeatMap() {
            // Limpiar el contenedor de asientos antes de recrearlo
            seatsContainer.innerHTML = '';

            rowConfigurations.forEach(config => {
                const rowElement = document.createElement('div');
                rowElement.className = 'seats-row';
                const rowLabel = document.createElement('div');
                rowLabel.className = 'row-label';
                rowLabel.textContent = String.fromCharCode(64 + config.row); // Convierte números a letras: 1=A, 2=B, etc.
                rowElement.appendChild(rowLabel);
                // Para filas con pasillo
                if (config.hasAisle) {
                    // Lado izquierdo - 3 asientos
                    for (let j = 1; j <= 3; j++) {
                        createSeat(rowElement, config.row, j);
                    }
                    // Pasillo
                    const aisle = document.createElement('div');
                    aisle.className = 'aisle-space';
                    rowElement.appendChild(aisle);
                    // Lado derecho - 3 asientos
                    for (let j = 4; j <= 6; j++) {
                        createSeat(rowElement, config.row, j);
                    }
                } else {
                    // Filas normales sin pasillo
                    for (let j = 1; j <= config.seats; j++) {
                        createSeat(rowElement, config.row, j);
                    }
                }
                seatsContainer.appendChild(rowElement);
            });
        }
        function createSeat(rowElement, rowNum, seatNum) {
            const seat = document.createElement('div');
            seat.className = 'seat';
            const seatId = `${String.fromCharCode(64 + rowNum)}-${seatNum}`;
            seat.dataset.id = seatId;
            seat.textContent = seatNum;
            // Verificar si el asiento está reservado
            if (reservedSeats && reservedSeats.includes(seatId)) {
                seat.classList.add('reserved');
            } else {
                seat.addEventListener('click', function() {
                    toggleSeat(this);
                });
            }
            rowElement.appendChild(seat);
        }
        // Función para seleccionar/deseleccionar un asiento
        function toggleSeat(seat) {
            const seatId = seat.dataset.id;
            if (seat.classList.contains('selected')) {
                seat.classList.remove('selected');
                selectedSeats = selectedSeats.filter(id => id !== seatId);
            } else {
                seat.classList.add('selected');
                selectedSeats.push(seatId);
            }
            updateSelectedSeats();
        }
        // Actualizar el texto de asientos seleccionados
        function updateSelectedSeats() {
            if (selectedSeats.length === 0) {
                selectedSeatsElement.textContent = 'Asientos seleccionados: Ninguno';
            } else {
                selectedSeatsElement.textContent = `Asientos seleccionados: ${selectedSeats.join(', ')}`;
            }
            selectedSeatsInput.value = JSON.stringify(selectedSeats);
        }
        // Validar el formulario antes de enviar
        document.getElementById('reservationForm').addEventListener('submit', function(event) {
            const movieName = movieNameInput.value;
            const date = document.getElementById('date').value;
            const time = document.getElementById('time').value;
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const captcha = document.getElementById('captcha').value;
            if (!movieName) {
                alert('Por favor, selecciona un evento.');
                event.preventDefault();
                return;
            }
            if (!date) {
                alert('Por favor, selecciona una fecha.');
                event.preventDefault();
                return;
            }
            if (!time) {
                alert('Por favor, selecciona una hora.');
                event.preventDefault();
                return;
            }
            if (!name) {
                alert('Por favor, ingresa tu nombre completo.');
                event.preventDefault();
                return;
            }
            if (!email) {
                alert('Por favor, ingresa tu correo electrónico.');
                event.preventDefault();
                return;
            }
            if (!phone) {
                alert('Por favor, ingresa tu teléfono.');
                event.preventDefault();
                return;
            }
            if (selectedSeats.length === 0) {
                alert('Por favor, selecciona al menos un asiento.');
                event.preventDefault();
                return;
            }
            if (!captcha) {
                alert('Por favor, ingresa el CAPTCHA.');
                event.preventDefault();
                return;
            }
        });
    });

    // Función para seleccionar un evento
    function selectEvento(eventoName, eventoId) {
        document.getElementById('movieName').value = eventoName;
        document.getElementById('movieId').value = eventoId;

        // Scroll hasta la sección de reserva
        document.getElementById('reservation').scrollIntoView({
            behavior: 'smooth'
        });
    }

    // Función para recargar el CAPTCHA
    function reloadCaptcha() {
        document.querySelector('.captcha-img').src = '../controladores/captcha.php?' + new Date().getTime();
    }
    </script>
</body>
</html>