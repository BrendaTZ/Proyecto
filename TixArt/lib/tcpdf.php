<?php
require_once('tcpdf/tcpdf.php'); // Incluye la librería TCPDF

$pdf = new TCPDF();
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 12);

// Añadir contenido al PDF
$pdf->Cell(0, 10, 'Datos de tu reserva:');
$pdf->Ln();
$pdf->Cell(0, 10, 'Nombre: ' . $user['nombre']);
$pdf->Ln();
$pdf->Cell(0, 10, 'Correo: ' . $user['email']);
$pdf->Ln();
$pdf->Image('qr_code.png', 10, 50, 50); // Añadir imagen QR al PDF

// Guardar o enviar el PDF
$pdf->Output('reserva.pdf', 'I'); // Muestra el PDF al usuario
?>
