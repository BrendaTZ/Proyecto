<?php
include('phpqrcode/qrlib.php'); // Incluye la librería de PHP QR Code

// Generar QR
$qrCodeContent = 'https://tusitio.com/reserva?user_id=' . $user['id'];
$qrFilePath = 'qr_code.png';

QRcode::png($qrCodeContent, $qrFilePath); // Guardamos el QR generado como imagen
?>
