<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Incluir librerías
require_once '../pdf/TCPDF-main/tcpdf.php';
require_once '../phpqrcode/phpqrcode/qrlib.php';
require '../pdf/PHPMailer-6.10.0/src/Exception.php';
require '../pdf/PHPMailer-6.10.0/src/PHPMailer.php';
require '../pdf/PHPMailer-6.10.0/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Función para generar PDF
function generarPDF($reservaId, $name, $movieName, $date, $time, $asientosSeleccionados, $email, $phone, $qrFile) {
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    $pdf->SetCreator('TixArt');
    $pdf->SetAuthor('TixArt');
    $pdf->SetTitle('Ticket de Entrada');
    $pdf->SetSubject('Reserva de película');
    $pdf->SetKeywords('TixArt, Ticket, Cine, Reserva');
    
    $pdf->AddPage();
    $pdf->SetFillColor(255, 223, 186);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont('helvetica', 'B', 20);
    
    // Encabezado
    $pdf->Cell(0, 10, 'TixArt - Ticket de Entrada', 0, 1, 'C', true);
    $pdf->Ln(10);
    
    // Detalles de la reserva
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Cell(0, 10, 'Detalles de la Reserva', 0, 1, 'L');
    $pdf->Ln(5);
    $pdf->SetFont('helvetica', '', 12);
    
    $info = [
        ['ID Reserva:', '#' . $reservaId],
        ['Nombre:', $name],
        ['Película:', $movieName],
        ['Fecha:', $date],
        ['Hora:', $time],
        ['Asientos:', $asientosSeleccionados],
        ['Email:', $email],
        ['Teléfono:', $phone]
    ];
    
    foreach ($info as $row) {
        $pdf->Cell(50, 8, $row[0], 1, 0, 'L');
        $pdf->Cell(0, 8, $row[1], 1, 1, 'L');
    }
    
    $pdf->Ln(10);
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Cell(0, 10, 'Código QR de Verificación', 0, 1, 'C');
    $pdf->Ln(5);
    
    if (file_exists($qrFile)) {
        $pdf->Image($qrFile, $pdf->GetX() + 50, $pdf->GetY(), 60, 60, 'PNG');
    }
    
    return $pdf;
}

try {
    // Conexión a la base de datos
    $conexion = new mysqli('localhost', 'rafaelgj_tixart', 'BR3ND4$&JV253', 'rafaelgj_tixart');
    if ($conexion->connect_error) {
        throw new Exception("Conexión fallida: " . $conexion->connect_error);
    }
    $conexion->set_charset("utf8mb4");

    // Validar método de solicitud
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        throw new Exception("Error: Método no permitido");
    }

    // Validar campos requeridos
    $requiredFields = ['movieName', 'movieId', 'date', 'time', 'name', 'email', 'phone', 'selectedSeats'];
    foreach ($requiredFields as $field) {
        if (empty($_POST[$field])) {
            throw new Exception("Error: Campo '$field' faltante o vacío.");
        }
    }

    // Sanitizar y validar datos
    $movieName = $conexion->real_escape_string($_POST['movieName']);
    $movieId = intval($_POST['movieId']);
    $date = $conexion->real_escape_string($_POST['date']);
    $time = $conexion->real_escape_string($_POST['time']);
    $name = $conexion->real_escape_string($_POST['name']);
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    if ($email === false) {
        throw new Exception("Error: Correo electrónico inválido.");
    }
    $phone = $conexion->real_escape_string($_POST['phone']);

    // Procesar asientos
    $selectedSeats = json_decode($_POST['selectedSeats'], true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($selectedSeats)) {
        throw new Exception("Error: Formato de asientos inválido.");
    }

    // Validar y formatear asientos
    $asientosFormateados = array_map(function($asiento) {
        $asiento = strtoupper(trim($asiento));
        if (!preg_match('/^[A-Z]-\d+$/', $asiento)) {
            throw new Exception("Formato de asiento inválido: " . $asiento);
        }
        return $asiento;
    }, $selectedSeats);

    // Verificar disponibilidad de asientos
    $asientosOcupados = [];
    $checkSeatsQuery = "SELECT asientos_seleccionados FROM reservas WHERE id_pelicula = ? AND fecha = ? AND hora = ?";
    $checkSeatsStmt = $conexion->prepare($checkSeatsQuery);
    if (!$checkSeatsStmt) {
        throw new Exception("Error al preparar consulta: " . $conexion->error);
    }
    
    $checkSeatsStmt->bind_param("iss", $movieId, $date, $time);
    if (!$checkSeatsStmt->execute()) {
        throw new Exception("Error al ejecutar consulta: " . $checkSeatsStmt->error);
    }
    
    $checkSeatsStmt->bind_result($asientosJson);
    while ($checkSeatsStmt->fetch()) {
        $asientosReserva = json_decode($asientosJson, true);
        if (is_array($asientosReserva)) {
            $asientosOcupados = array_merge($asientosOcupados, $asientosReserva);
        }
    }

    // Verificar conflictos
    $asientosDisponibles = array_diff($asientosFormateados, $asientosOcupados);
    if (count($asientosDisponibles) !== count($asientosFormateados)) {
        $asientosConflictivos = array_diff($asientosFormateados, $asientosDisponibles);
        throw new Exception("Error: Los siguientes asientos ya están reservados: " . implode(', ', $asientosConflictivos));
    }

    // Insertar reserva
    $userId = isset($_SESSION['usuario_id']) ? $_SESSION['usuario_id'] : 1;
    $fechaReserva = date('Y-m-d H:i:s');
    $asientosParaBD = json_encode($asientosFormateados);
    $asientosTexto = implode(', ', $asientosFormateados);
    
    $qrText = "Ticket TixArt\nNombre: $name\nPelícula: $movieName\nAsientos: $asientosTexto\nFecha: $date\nHora: $time\nEmail: $email";
    $qrText = mb_convert_encoding($qrText, 'UTF-8');

    $query = "INSERT INTO reservas (id_usuario, id_pelicula, nombre_pelicula, fecha_reserva, nombre_usuario, email, telefono, fecha, hora, asientos_seleccionados, qr_code) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conexion->prepare($query);
    if (!$stmt) {
        throw new Exception("Error al preparar consulta: " . $conexion->error);
    }
    
    $stmt->bind_param("issssssssss", $userId, $movieId, $movieName, $fechaReserva, $name, $email, $phone, $date, $time, $asientosParaBD, $qrText);
    if (!$stmt->execute()) {
        throw new Exception("Error al guardar la reserva: " . $stmt->error);
    }

    $reservaId = $conexion->insert_id;

    // Crear carpeta temp si no existe
    $qrDir = __DIR__ . '/temp/';
    if (!file_exists($qrDir)) {
        mkdir($qrDir, 0777, true);
    }

    // Generar QR
    $qrFile = $qrDir . 'qr_' . $reservaId . '.png';
    QRcode::png($qrText, $qrFile, QR_ECLEVEL_H, 6, 2);

    // Generar PDF
    $pdfFile = $qrDir . 'ticket_' . $reservaId . '.pdf';
    $pdf = generarPDF($reservaId, $name, $movieName, $date, $time, $asientosTexto, $email, $phone, $qrFile);
    $pdf->Output($pdfFile, 'F');

    // Enviar correo
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'localhost';
        $mail->SMTPAuth = false;
        $mail->Port = 25;
        $mail->setFrom('no-reply@rafaelgj.org', 'TixArt');
        $mail->addAddress($email, $name);
        $mail->addAttachment($pdfFile, 'Ticket_TixArt.pdf');
        
        $mail->isHTML(true);
        $mail->Subject = 'Tu Reserva en TixArt - ' . $movieName;
        $mail->Body = "<html><body>
            <h1>¡Gracias por tu reserva en TixArt!</h1>
            <p>Detalles de tu reserva:</p>
            <ul>
                <li>Película: $movieName</li>
                <li>Fecha: $date</li>
                <li>Hora: $time</li>
                <li>Asientos: $asientosTexto</li>
                <li>ID Reserva: #$reservaId</li>
            </ul>
            <p>Encontrarás tu ticket adjunto.</p>
            </body></html>";
        
        $mail->send();
        
        // Mostrar confirmación
        $pdfURL = 'https://rafaelgj.org/brendatzompantzi/TixArt/vistas/temp/ticket_' . $reservaId . '.pdf';
        echo "<!DOCTYPE html><html><head><title>Reserva Exitosa</title><style>
              body { font-family: Arial, sans-serif; padding: 20px; }
              .success { background: #d4edda; padding: 15px; border-radius: 5px; }
              .btn { display: inline-block; padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; }
              </style></head>
              <body>
                <div class='success'>
                  <h2>¡Reserva Exitosa!</h2>
                  <p>ID de reserva: #$reservaId</p>
                  <a href='$pdfURL' class='btn'>Descargar Ticket</a>
                </div>
              </body></html>";
        
    } catch (Exception $e) {
        // Si falla el correo, al menos mostrar el PDF
        $pdfURL = 'https://rafaelgj.org/brendatzompantzi/TixArt/vistas/temp/ticket_' . $reservaId . '.pdf';
        echo "<!DOCTYPE html><html><head><title>Reserva Exitosa</title><style>
              body { font-family: Arial, sans-serif; padding: 20px; }
              .success { background: #d4edda; padding: 15px; border-radius: 5px; }
              .error { background: #f8d7da; padding: 15px; border-radius: 5px; }
              .btn { display: inline-block; padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; }
              </style></head>
              <body>
                <div class='success'>
                  <h2>¡Reserva Exitosa!</h2>
                  <p>ID de reserva: #$reservaId</p>
                </div>
                <div class='error'>
                  <p>Error al enviar el correo: {$e->getMessage()}</p>
                </div>
                <a href='$pdfURL' class='btn'>Descargar Ticket</a>
              </body></html>";
    }

} catch (Exception $e) {
    echo "<!DOCTYPE html><html><head><title>Error</title><style>
          body { font-family: Arial, sans-serif; padding: 20px; }
          .error { background: #f8d7da; padding: 15px; border-radius: 5px; }
          </style></head>
          <body>
            <div class='error'>
              <h2>Error en la Reserva</h2>
              <p>{$e->getMessage()}</p>
            </div>
          </body></html>";
} finally {
    if (isset($stmt)) $stmt->close();
    if (isset($checkSeatsStmt)) $checkSeatsStmt->close();
    $conexion->close();
}
?>