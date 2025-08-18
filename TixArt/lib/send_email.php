<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Requiere PHPMailer (si usas Composer)

$mail = new PHPMailer(true);

try {
    $mail->setFrom('tu_email@dominio.com', 'TixArt');
    $mail->addAddress($user['email']);
    $mail->addAttachment('reserva.pdf'); // Adjuntar el PDF generado

    $mail->isHTML(true);
    $mail->Subject = 'Confirmación de tu reserva';
    $mail->Body    = 'Gracias por reservar con TixArt. Tu código QR está adjunto.';

    $mail->send();
    echo 'Mensaje enviado';
} catch (Exception $e) {
    echo "Error al enviar el mensaje: {$mail->ErrorInfo}";
}
?>
