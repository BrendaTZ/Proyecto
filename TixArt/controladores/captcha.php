<?php
session_start();

// Configuración del captcha
$captcha_text = substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789"), 0, 6);
$_SESSION['captcha'] = $captcha_text;

// Crear la imagen
$width = 100;
$height = 40;
$image = imagecreate($width, $height);

$background_color = imagecolorallocate($image, 255, 255, 255);
$text_color = imagecolorallocate($image, 0, 0, 0);

// Agregar el texto a la imagen
imagestring($image, 5, 20, 10, $captcha_text, $text_color);

// Enviar la imagen al navegador
header('Content-Type: image/png');
imagepng($image);

// Liberar memoria
imagedestroy($image);
exit;
?>
