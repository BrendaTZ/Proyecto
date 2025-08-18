<?php
header('Content-Type: application/json; charset=utf-8');

function fail($code, $msg) {
    http_response_code($code);
    echo json_encode(['error' => $msg], JSON_UNESCAPED_UNICODE);
    exit;
}

// ⚠️ Cambia la contraseña; no publiques credenciales reales
$conexion = @new mysqli('localhost', 'rafaelgj_tixart', '***CAMBIA_ESTA_CLAVE***', 'rafaelgj_tixart');
if ($conexion->connect_errno) fail(500, 'Error en la conexión');
$conexion->set_charset('utf8mb4');

// --- Entrada ---
$movieId = isset($_GET['movieId']) ? trim($_GET['movieId']) : '';
$dateRaw = isset($_GET['date'])    ? trim($_GET['date'])    : '';
$timeRaw = isset($_GET['time'])    ? trim($_GET['time'])    : '';
if ($movieId === '' || $dateRaw === '' || $timeRaw === '') fail(400, 'Parámetros incompletos');

// Normaliza fecha (acepta DD/MM/YYYY con o sin espacios)
$clean = preg_replace('/\s+/', '', $dateRaw);
if (preg_match('/^\d{2}[\/-]\d{2}[\/-]\d{4}$/', $clean)) {
    $parts = preg_split('/[\/-]/', $clean);
    $date  = sprintf('%04d-%02d-%02d', (int)$parts[2], (int)$parts[1], (int)$parts[0]);
} else {
    $date = $dateRaw;
}
$dt = DateTime::createFromFormat('Y-m-d', $date);
if (!$dt || $dt->format('Y-m-d') !== $date) fail(400, 'Fecha inválida');

// Normaliza hora ("HH:MM" → "HH:MM:00")
$time = $timeRaw;
if (preg_match('/^\d{2}:\d{2}$/', $timeRaw)) $time .= ':00';
if (!preg_match('/^\d{2}:\d{2}:\d{2}$/', $time)) fail(400, 'Hora inválida');

// --- Query: fecha exacta y hora al minuto (ignora segundos) ---
$sql = "
    SELECT asientos_seleccionados
      FROM reservas
     WHERE id_pelicula = ?
       AND DATE(fecha) = DATE(?)
       AND DATE_FORMAT(TIME(hora), '%H:%i') = DATE_FORMAT(TIME(?), '%H:%i')
";
$stmt = $conexion->prepare($sql);
if (!$stmt) fail(500, 'Error preparando consulta');
$stmt->bind_param('iss', $movieId, $date, $time);
$stmt->execute();
$result = $stmt->get_result();

$reservedSeats = array();
while ($row = $result->fetch_assoc()) {
    $raw = trim((string)$row['asientos_seleccionados']);

    // 1) Intenta JSON
    $decoded = json_decode($raw, true);
    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
        $reservedSeats = array_merge($reservedSeats, $decoded);
        continue;
    }

    // 2) Fallback CSV: "A-1,A-2"
    if (strpos($raw, ',') !== false) {
        $parts = explode(',', $raw);
        // trim de cada elemento
        foreach ($parts as &$p) { $p = trim($p); }
        unset($p);
        // elimina vacíos (sin arrow functions)
        $parts = array_values(array_filter($parts, 'strlen'));
        $reservedSeats = array_merge($reservedSeats, $parts);
    }
}
$stmt->close();
$conexion->close();

// Normaliza "A1" -> "A-1"
foreach ($reservedSeats as &$s) {
    $s = strtoupper(trim((string)$s));
    if (preg_match('/^[A-Z]\d+$/', $s)) {
        $s = preg_replace('/^([A-Z])(\d+)$/', '$1-$2', $s);
    }
}
unset($s);

$reservedSeats = array_values(array_unique($reservedSeats));
echo json_encode(['reservedSeats' => $reservedSeats], JSON_UNESCAPED_UNICODE);

?>
