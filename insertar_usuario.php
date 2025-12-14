<?php
require 'seguridad.php';
require 'db.php';

if ($_SESSION['rol'] !== 'Admin') {
    die("Acceso restringido.");
}

$nombre   = trim($_POST['nombre']   ?? '');
$apellido = trim($_POST['apellido'] ?? '');
$correo   = trim($_POST['correo']   ?? '');
$password = $_POST['password']      ?? '';
$rol      = $_POST['rol']           ?? '';
$estado   = $_POST['estado']        ?? 'Activo'; // viene del select

if ($nombre === '' || $correo === '' || $password === '' || $rol === '') {
    die("Faltan datos obligatorios.");
}

// Verificar que el estado sea válido
$estado   = $_POST['estado'] ?? 'Activo'; // valor por defecto

if ($estado !== 'Activo' && $estado !== 'Inactivo') {
    $estado = 'Activo';
}

// Verificar que no exista el mismo correo
$check = $conn->prepare("SELECT id_usuario FROM usuario WHERE correo = ? LIMIT 1");
$check->bind_param("s", $correo);
$check->execute();
$res = $check->get_result();
if ($res->num_rows > 0) {
    $check->close();
    die("Ya existe un usuario con ese correo.");
}
$check->close();

// Hashear contraseña
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Insertar
$sql = "INSERT INTO usuario (nombre, apellido, correo, password_hash, rol, estado, fecha_registro)
        VALUES (?, ?, ?, ?, ?, ?, NOW())";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssss", $nombre, $apellido, $correo, $password_hash, $rol, $estado);

if (!$stmt->execute()) {
    die("Error al insertar usuario: " . $stmt->error);
}
$stmt->close();

header("Location: usuarios.php?ok=1");
exit;
