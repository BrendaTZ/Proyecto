<?php
$ruta = __DIR__ . '/../TixArt/phpqrcode/qrlib.php';

if (file_exists($ruta)) {
    echo "✅ FPDF encontrado en: " . $ruta;
} else {
    echo "❌ No se encontró FPDF en: " . $ruta;
}
?>
