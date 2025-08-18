<?php
session_start();
header('Content-Type: text/html; charset=utf-8');

// Habilitar la visualización de errores para diagnóstico
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$host = 'localhost';
$db = 'rafaelgj_tixart';
$user = 'rafaelgj_tixart';
$pass = 'BR3ND4$&JV253';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // Forzar excepciones

try {
    $conexion = new mysqli($host, $user, $pass, $db);
    $conexion->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Error en la conexión: " . $e->getMessage());
}

// Verificar si el formulario ha sido enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validar el CAPTCHA
    if ($_POST["captcha"] != $_SESSION['captcha']) {
        die("El texto del CAPTCHA no es correcto.");
    }

    // Obtener los datos del formulario
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $selectedSeats = isset($_POST['selectedSeats']) ? json_decode($_POST['selectedSeats'], true) : [];

    // Guardar la reserva en la base de datos
    if (!empty($selectedSeats)) {
        foreach ($selectedSeats as $seatId) {
            $sql = "INSERT INTO asientos_reservados (asiento_id, nombre, correo, telefono) VALUES (?, ?, ?, ?)";
            try {
                $stmt = $conexion->prepare($sql);
                $stmt->bind_param("ssss", $seatId, $name, $email, $phone);

                if (!$stmt->execute()) {
                    echo "Error al guardar la reserva para el asiento $seatId: " . $stmt->error;
                }
                $stmt->close();
            } catch (Exception $e) {
                echo "Error al preparar la consulta: " . $e->getMessage();
            }
        }
        // Mostrar solo la confirmación final
        echo "Reserva confirmada\nNombre: $name, Email: $email, Teléfono: $phone, Asientos: " . implode(', ', $selectedSeats);
        exit; // Terminar la ejecución después de mostrar la confirmación
    }
}

// Obtener asientos reservados de la base de datos
function obtenerAsientosReservados($conexion) {
    $reservedSeats = [];
    $sql = "SELECT asiento_id FROM asientos_reservados";
    $result = $conexion->query($sql);

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $reservedSeats[] = $row['asiento_id'];
        }
    }
    return $reservedSeats;
}

$reservedSeats = obtenerAsientosReservados($conexion);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Reserva de Asientos</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 20px;
    }

    .seat-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-bottom: 20px;
    }

    .row {
      display: flex;
      justify-content: center;
      margin-bottom: 10px;
    }

    .seat {
      width: 40px;
      height: 40px;
      margin: 5px;
      display: flex;
      justify-content: center;
      align-items: center;
      background-color: #a0a0a0; /* Color gris para asientos vacíos */
      color: white;
      cursor: pointer;
    }

    .seat.selected {
      background-color: #2196F3; /* Color azul para asientos seleccionados */
    }

    .seat.reserved {
      background-color: #f44336; /* Color rojo para asientos reservados */
    }

    .row-label {
      width: 30px;
      text-align: center;
      font-weight: bold;
      margin-right: 10px;
    }

    .legend {
      display: flex;
      align-items: center;
      margin-bottom: 20px;
    }

    .legend-item {
      display: flex;
      align-items: center;
      margin-right: 20px;
    }

    .legend-color {
      width: 20px;
      height: 20px;
      margin-right: 5px;
    }

    .form-container {
      width: 300px;
      margin-top: 20px;
    }

    .form-group {
      margin-bottom: 15px;
    }

    .form-group label {
      display: block;
      margin-bottom: 5px;
    }

    .form-group input {
      width: 100%;
      padding: 8px;
      box-sizing: border-box;
    }

    .button-group {
      display: flex;
      justify-content: space-between;
    }

    .button {
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      color: white;
    }

    .cancel-button {
      background-color: #f44336;
    }

    .confirm-button {
      background-color: #2196F3;
    }

    #confirmation {
      display: none;
      margin-top: 20px;
      padding: 10px;
      background-color: #e8f5e9;
      border-radius: 5px;
    }
  </style>
</head>
<body>
  <h1>Sistema de Reserva de Asientos</h1>
  <div class="seat-container">
    <!-- Escenario -->
    <div style="width: 300px; height: 50px; background-color: #4CAF50; display: flex; justify-content: center; align-items: center; border-radius: 10px 10px 0 0;">
      <span style="color: white; font-weight: bold;">ESCENARIO</span>
    </div>
    <!-- Contenedor de asientos -->
    <div id="seatsContainer"></div>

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

    <div id="selectedSeats">Asientos seleccionados: Ninguno</div>

    <!-- Formulario de reserva -->
    <div class="form-container">
      <h3>Información para reserva</h3>
      <div class="form-group">
        <label for="name">Nombre completo:</label>
        <input type="text" id="name" name="name" placeholder="Nombre completo">
      </div>
      <div class="form-group">
        <label for="email">Correo electrónico:</label>
        <input type="email" id="email" name="email" placeholder="Correo electrónico">
      </div>
      <div class="form-group">
        <label for="phone">Teléfono:</label>
        <input type="tel" id="phone" name="phone" placeholder="Teléfono">
      </div>
      <!-- Incluir el CAPTCHA en el formulario -->
      <div class="form-group">
          <label for="captcha">Captcha:</label>
          <img src="captcha.php" alt="CAPTCHA">
          <input type="text" id="captcha" name="captcha" placeholder="Ingrese el texto del CAPTCHA" required>
      </div>
      <div class="button-group">
        <button class="button cancel-button" id="cancelBtn">Cancelar selección</button>
        <button class="button confirm-button" id="reserveBtn">Confirmar reserva</button>
      </div>
    </div>

    <!-- Confirmación de reserva -->
    <div id="confirmation">
      <h3>Reserva confirmada</h3>
      <p id="confirmationDetails"></p>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
        const seatsContainer = document.getElementById('seatsContainer');
        const selectedSeatsElement = document.getElementById('selectedSeats');
        const cancelBtn = document.getElementById('cancelBtn');
        const reserveBtn = document.getElementById('reserveBtn');
        const confirmation = document.getElementById('confirmation');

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
        let reservedSeats = <?php echo json_encode($reservedSeats); ?>;

        // Recuperar los asientos seleccionados de localStorage
        const savedSelectedSeats = localStorage.getItem('selectedSeats');
        if (savedSelectedSeats) {
            selectedSeats = JSON.parse(savedSelectedSeats);
        }

        // Crear el mapa de asientos según la configuración especificada
        rowConfigurations.forEach(config => {
            const rowElement = document.createElement('div');
            rowElement.className = 'row';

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
                aisle.style.width = '40px';
                aisle.style.height = '25px';
                aisle.style.margin = '0 5px';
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

        function createSeat(rowElement, rowNum, seatNum) {
            const seat = document.createElement('div');
            seat.className = 'seat';
            const seatId = `${String.fromCharCode(64 + rowNum)}-${seatNum}`;
            seat.dataset.id = seatId;
            seat.textContent = seatNum;

            // Verificar si el asiento está reservado
            if (reservedSeats.includes(seatId)) {
                seat.classList.add('reserved');
            } else {
                seat.addEventListener('click', function() {
                    toggleSeat(this);
                });
            }

            // Marcar los asientos seleccionados en la interfaz de usuario
            if (selectedSeats.includes(seatId)) {
                seat.classList.add('selected');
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

            // Guardar los asientos seleccionados en localStorage
            localStorage.setItem('selectedSeats', JSON.stringify(selectedSeats));

            updateSelectedSeats();
        }

        // Actualizar el texto de asientos seleccionados
        function updateSelectedSeats() {
            if (selectedSeats.length === 0) {
                selectedSeatsElement.textContent = 'Asientos seleccionados: Ninguno';
            } else {
                selectedSeatsElement.textContent = `Asientos seleccionados: ${selectedSeats.join(', ')}`;
            }
        }

        // Cancelar selección
        cancelBtn.addEventListener('click', function() {
            const selectedSeatElements = document.querySelectorAll('.seat.selected');
            selectedSeatElements.forEach(seat => {
                seat.classList.remove('selected');
            });
            selectedSeats = [];
            localStorage.removeItem('selectedSeats');
            updateSelectedSeats();
            confirmation.style.display = 'none';
        });

        // Confirmar reserva
        reserveBtn.addEventListener('click', function() {
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const captcha = document.getElementById('captcha').value;

            if (selectedSeats.length === 0) {
                alert('Por favor, selecciona al menos un asiento.');
                return;
            }

            if (!name || !email || !phone || !captcha) {
                alert('Por favor, completa todos los campos del formulario.');
                return;
            }

            // Enviar los datos del formulario al servidor
            const formData = new FormData();
            formData.append('name', name);
            formData.append('email', email);
            formData.append('phone', phone);
            formData.append('captcha', captcha);
            formData.append('selectedSeats', JSON.stringify(selectedSeats));

            fetch('sistema.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                document.getElementById('confirmationDetails').textContent = data;
                confirmation.style.display = 'block';

                // Marcar asientos como reservados
                selectedSeats.forEach(seatId => {
                    const seat = document.querySelector(`.seat[data-id="${seatId}"]`);
                    seat.classList.remove('selected');
                    seat.classList.add('reserved');
                    seat.removeEventListener('click', function() {
                        toggleSeat(this);
                    });
                    reservedSeats.push(seatId);
                });

                // Limpiar los asientos seleccionados de localStorage
                localStorage.removeItem('selectedSeats');

                selectedSeats = [];
                updateSelectedSeats();
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });
    });
  </script>
</body>
</html>