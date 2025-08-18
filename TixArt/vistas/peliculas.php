<?php
session_start();


// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    $_SESSION['error_login'] = "Debes iniciar sesión para acceder a las películas.";
    header("Location: ../vistas/login_form.php");
    exit();
}

require_once "../config/conexion.php";

$usuario_nombre = $_SESSION['nombre'];
$usuario_rol = $_SESSION['usuario_rol'];
$esAdmin = ($usuario_rol === 'usuario');

// Obtener todas las películas
try {
    $sql = "SELECT id_pelicula, titulo, descripcion, imagen, hora, fecha FROM peliculas ORDER BY fecha ASC";
    $result = $conexion->query($sql);
    $peliculas = [];
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $peliculas[] = $row;
        }
    }
} catch (Exception $e) {
    error_log("Error al obtener películas: " . $e->getMessage());
    $peliculas = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TixArt - Películas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles.css?v=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Lobster&family=Merriweather&display=swap" rel="stylesheet">
    <style>
        .seat {
            background-color: #a0a0a0;
            color: white;
            width: 35px;
            height: 35px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 3px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
            border: 2px solid transparent;
            transition: all 0.3s ease;
            user-select: none;
        }
        .seat:hover:not(.reserved) {
            transform: scale(1.1);
            border-color: #007bff;
        }
        .seat.selected {
            background-color: #2196F3;
            border-color: #1976D2;
            transform: scale(1.05);
            box-shadow: 0 0 10px rgba(33, 150, 243, 0.5);
        }
        .seat.reserved {
            background-color: #f44336;
            border-color: #d32f2f;
            cursor: not-allowed;
        }
        .seat.loading {
            background-color: #ff9800;
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }
        .seats-row {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 5px;
        }
        .aisle-space {
            width: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #666;
            font-size: 12px;
        }
        .row-label {
            width: 30px;
            margin-right: 15px;
            text-align: center;
            font-weight: bold;
            color: #333;
            font-size: 16px;
        }
        .screen {
            background: linear-gradient(45deg, #333, #555);
            color: white;
            text-align: center;
            padding: 15px;
            margin-bottom: 30px;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
        }
        .legend {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }
        .legend-item {
            display: flex;
            align-items: center;
            font-weight: 500;
        }
        .legend-color {
            width: 25px;
            height: 25px;
            margin-right: 8px;
            border-radius: 5px;
            border: 2px solid #ccc;
        }
        
        .legend span {
            font-size: 14px;
            color: #333; /* Cambia el color del texto a un color oscuro para que sea legible */
        }
        
        .seat-container {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .seats-total {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            text-align: center;
        }
        .loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.8);
            display: none;
            justify-content: center;
            align-items: center;
            border-radius: 15px;
            z-index: 1000;
        }
        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #3498db;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .form-container {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .alert-info {
            background-color: #d1ecf1;
            border-color: #bee5eb;
            color: #0c5460;
            margin-bottom: 20px;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php">TixArt</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link active" href="peliculas.php">Películas</a></li>
                        <li class="nav-item"><a class="nav-link" href="eventeatro.php">Teatro/Eventos</a></li>
                        <li class="nav-item"><a class="nav-link" href="registro.php">Registrarse</a></li>
                        <li class="nav-item"><a class="nav-link" href="login_form.php">Iniciar Sesión</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-5">
        <h2 class="text-center mb-4 section-title">Películas Disponibles</h2>
        <div id="carouselExample" class="carousel slide mb-5" data-bs-ride="carousel">
            <div class="carousel-inner">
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
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>

        <h3 class="text-center mb-4">Catálogo</h3>
        <div class="row">
            <div class="col-md-4">
                <div class="movie-card">
                    <img src="https://rafaelgj.org/brendatzompantzi/TixArt/images/up.jpg" alt="UP" class="card-img-top">
                    <div class="movie-info">
                        <h5>UP</h5>
                        <p>Un anciano aventurero y un niño explorador viajan a Sudamérica en una casa voladora.</p>
                        <button class="btn btn-primary select-movie" data-movie="UP" data-movie-id="1">Seleccionar</button>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="movie-card">
                    <img src="https://rafaelgj.org/brendatzompantzi/TixArt/images/coco.jpg" alt="Coco" class="card-img-top">
                    <div class="movie-info">
                        <h5>Coco</h5>
                        <p>Un niño viaja al mundo de los muertos para conocer a sus ancestros músicos.</p>
                        <button class="btn btn-primary select-movie" data-movie="Coco" data-movie-id="2">Seleccionar</button>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="movie-card">
                    <img src="https://rafaelgj.org/brendatzompantzi/TixArt/images/moana.jpg" alt="Moana" class="card-img-top">
                    <div class="movie-info">
                        <h5>Moana</h5>
                        <p>Una joven se embarca en una misión para salvar a su pueblo en las islas del Pacífico Sur.</p>
                        <button class="btn btn-primary select-movie" data-movie="Moana" data-movie-id="3">Seleccionar</button>
                    </div>
                </div>
            </div>
        </div>

        <section id="reservation" class="reservation-section mt-5">
            <h2 class="text-center mb-4 section-title">Reserva tu Película</h2>
            <div class="row">
                <div class="col-lg-6">
                    <div class="form-container">
                        <form id="reservationForm" class="row g-3" method="POST" action="crear_reservas.php">
                            <div class="col-md-12">
                                <label for="movieName" class="form-label">Película seleccionada</label>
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
                                <input type="text" class="form-control" id="name" name="name" placeholder="Ejemplo: Juan Pérez" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Correo electrónico</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Ejemplo: juan.perez@email.com" required>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Teléfono (10 dígitos)</label>
                                <input type="tel" class="form-control" id="phone" name="phone" placeholder="Ejemplo: 5512345678" pattern="[0-9]{10}" title="Ingrese exactamente 10 dígitos" required>
                            </div>
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <strong>Instrucciones:</strong> Selecciona primero la película, fecha y hora para ver los asientos disponibles. Los asientos en rojo están ocupados y los azules son tus selecciones.
                                </div>
                                <div id="selectedSeats" class="seats-total">
                                    <strong>Asientos seleccionados:</strong> Ninguno
                                </div>
                                <input type="hidden" id="selectedSeatsInput" name="selectedSeats">
                            </div>
                            <div class="mb-3">
                                <label for="captcha" class="form-label">Ingrese el CAPTCHA:</label>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                  <img src="../controladores/captcha.php" alt="CAPTCHA" class="captcha-img" style="height: 50px;" />
                                  <button type="button" class="btn btn-secondary btn-sm" onclick="reloadCaptcha()">Recargar</button>
                                </div>
                                <input type="text" id="captcha" name="captcha" class="form-control" required placeholder="Ingrese el texto del CAPTCHA">
                            </div>
                            <div class="col-12 text-center mt-4">
                                <button type="submit" class="btn btn-success btn-lg">Completar Reserva</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="seat-container position-relative">
                        <div class="loading-overlay" id="loadingOverlay">
                            <div class="spinner"></div>
                        </div>
                        <h4 class="text-center mb-3">Selecciona tus asientos</h4>
                        <div class="screen">
                            <span>🎬 PANTALLA 🎬</span>
                        </div>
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
                                <span>Ocupado</span>
                            </div>
                        </div>
                        <div id="seatsContainer">
                            <div class="text-center text-muted">
                                <p>Selecciona una película, fecha y hora para ver los asientos disponibles</p>
                            </div>
                        </div>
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

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const seatsContainer = document.getElementById('seatsContainer');
        const selectedSeatsElement = document.getElementById('selectedSeats');
        const selectedSeatsInput = document.getElementById('selectedSeatsInput');
        const movieNameInput = document.getElementById('movieName');
        const movieIdInput = document.getElementById('movieId');
        const dateInput = document.getElementById('date');
        const timeInput = document.getElementById('time');
        const loadingOverlay = document.getElementById('loadingOverlay');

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
        let reservedSeats = [];
        let currentMovieId = null;
        let currentDate = null;
        let currentTime = null;

        function showLoading() {
            loadingOverlay.style.display = 'flex';
        }

        function hideLoading() {
            loadingOverlay.style.display = 'none';
        }

        function createSeatsStructure() {
            seatsContainer.innerHTML = '';
            rowConfigurations.forEach(config => {
                const rowElement = document.createElement('div');
                rowElement.className = 'seats-row';
                const rowLabel = document.createElement('div');
                rowLabel.className = 'row-label';
                rowLabel.textContent = String.fromCharCode(64 + config.row);
                rowElement.appendChild(rowLabel);

                if (config.hasAisle) {
                    for (let j = 1; j <= 3; j++) {
                        createSeat(rowElement, config.row, j);
                    }
                    const aisle = document.createElement('div');
                    aisle.className = 'aisle-space';
                    aisle.textContent = '||';
                    rowElement.appendChild(aisle);
                    for (let j = 4; j <= 6; j++) {
                        createSeat(rowElement, config.row, j);
                    }
                } else {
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
            seat.title = `Asiento ${seatId}`;
            seat.addEventListener('click', function() {
                if (!seat.classList.contains('reserved')) {
                    toggleSeat(this);
                }
            });

            if (reservedSeats.includes(seatId)) {
                seat.classList.add('reserved');
            }

            rowElement.appendChild(seat);
        }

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

        function updateSelectedSeats() {
            if (selectedSeats.length === 0) {
                selectedSeatsElement.innerHTML = '<strong>Asientos seleccionados:</strong> Ninguno';
            } else {
                selectedSeatsElement.innerHTML = `<strong>Asientos seleccionados:</strong> ${selectedSeats.join(', ')} <br><small class="text-muted">(${selectedSeats.length} asiento${selectedSeats.length > 1 ? 's' : ''})</small>`;
            }
            selectedSeatsInput.value = JSON.stringify(selectedSeats);
        }

        async function loadReservedSeats() {
            if (!currentMovieId || !currentDate || !currentTime) {
                return;
            }

            showLoading();

            try {
                const response = await fetch(`../vistas/get_reserved_seats.php?movieId=${currentMovieId}&date=${currentDate}&time=${currentTime}`);

                if (!response.ok) {
                    throw new Error('Error en la respuesta del servidor');
                }

                const data = await response.json();
                if (data.error) {
                    throw new Error(data.error);
                }

                reservedSeats = Array.isArray(data.reservedSeats) ? data.reservedSeats : [];
                updateSeatsDisplay();
            } catch (error) {
                console.error('Error al cargar asientos reservados:', error);
                alert('Error al cargar la información de asientos. Por favor, intenta nuevamente.');
                reservedSeats = [];
            } finally {
                hideLoading();
            }
        }

        function updateSeatsDisplay() {
            document.querySelectorAll('.seat').forEach(seat => {
                const seatId = seat.dataset.id;
                seat.classList.remove('reserved', 'selected');

                if (reservedSeats.includes(seatId)) {
                    seat.classList.add('reserved');
                } else if (selectedSeats.includes(seatId)) {
                    seat.classList.add('selected');
                }
            });
        }

        function resetSeatSelection() {
            selectedSeats = [];
            updateSelectedSeats();
            updateSeatsDisplay();
        }

        function handleFormChange() {
            const movieId = movieIdInput.value;
            const date = dateInput.value;
            const time = timeInput.value;

            if (movieId && date && time &&
                (movieId !== currentMovieId || date !== currentDate || time !== currentTime)) {

                currentMovieId = movieId;
                currentDate = date;
                currentTime = time;

                resetSeatSelection();
                loadReservedSeats();
            } else if (!movieId || !date || !time) {
                currentMovieId = null;
                currentDate = null;
                currentTime = null;
                reservedSeats = [];
                resetSeatSelection();
            }
        }

        document.querySelectorAll('.select-movie').forEach(button => {
            button.addEventListener('click', function() {
                const movieName = this.getAttribute('data-movie');
                const movieId = this.getAttribute('data-movie-id');
                movieNameInput.value = movieName;
                movieIdInput.value = movieId;

                dateInput.value = '';
                timeInput.value = '';

                if (!seatsContainer.querySelector('.seat')) {
                    createSeatsStructure();
                }

                handleFormChange();

                document.getElementById('reservation').scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        dateInput.addEventListener('change', handleFormChange);
        timeInput.addEventListener('change', handleFormChange);

        document.getElementById('reservationForm').addEventListener('submit', function(event) {
            const movieName = movieNameInput.value;
            const date = dateInput.value;
            const time = timeInput.value;
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const captcha = document.getElementById('captcha').value;

            if (!movieName || !date || !time || !name || !email || !phone || !captcha || selectedSeats.length === 0) {
                alert('Por favor, complete todos los campos del formulario y seleccione al menos un asiento.');
                event.preventDefault();
                return;
            }

            const confirmMessage = `¿Confirmar reserva?\n\nPelícula: ${movieName}\nFecha: ${date}\nHora: ${time}\nAsientos: ${selectedSeats.join(', ')}\nTotal: ${selectedSeats.length} asiento${selectedSeats.length > 1 ? 's' : ''}`;

            if (!confirm(confirmMessage)) {
                event.preventDefault();
                return;
            }

            showLoading();
        });

        window.reloadCaptcha = function() {
            const img = document.querySelector('.captcha-img');
            img.src = '../controladores/captcha.php?' + new Date().getTime();
        };

        const today = new Date().toISOString().split('T')[0];
        dateInput.setAttribute('min', today);
    });
    </script>
</body>
</html>
