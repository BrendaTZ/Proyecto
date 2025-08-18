<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'admin') {
    header("Location: ../login_form.php");
    exit();
}

require_once "../../config/conexion.php";

if (!isset($_GET['id'])) {
    header("Location: ../gestionar_usuarios.php");
    exit();
}

$id = intval($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $rol = $_POST['rol'];

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $conexion->prepare("UPDATE usuarios SET nombre=?, email=?, password=?, rol=? WHERE id=?");
        $stmt->bind_param("ssssi", $nombre, $email, $password, $rol, $id);
    } else {
        $stmt = $conexion->prepare("UPDATE usuarios SET nombre=?, email=?, rol=? WHERE id=?");
        $stmt->bind_param("sssi", $nombre, $email, $rol, $id);
    }

    if ($stmt->execute()) {
        header("Location: ../gestionar_usuarios.php?msg=Usuario actualizado correctamente");
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}

$stmt = $conexion->prepare("SELECT nombre, email, rol FROM usuarios WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
</head>
<body>
    <h1>Editar Usuario</h1>
    <form method="POST">
        <label>Nombre:</label><br>
        <input type="text" name="nombre" value="<?= htmlspecialchars($usuario['nombre']) ?>" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" required><br><br>

        <label>Nueva Contraseña (opcional):</label><br>
        <input type="password" name="password"><br><br>

        <label>Rol:</label><br>
        <select name="rol">
            <option value="usuario" <?= $usuario['rol'] === 'usuario' ? 'selected' : '' ?>>Usuario</option>
            <option value="admin" <?= $usuario['rol'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
        </select><br><br>

        <button type="submit">Actualizar</button>
    </form>
    <br>
    <a href="../gestionar_usuarios.php">Volver</a>
</body>
</html>
