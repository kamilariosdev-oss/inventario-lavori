<?php
require 'seguridad.php';
require 'db.php';

$nombre = trim($_POST['nombre'] ?? '');
$estado = $_POST['estado'] ?? 'activa';

if ($nombre === '') {
    die("El nombre de la categoría es obligatorio.");
}

if ($estado !== 'activa' && $estado !== 'inactiva') {
    $estado = 'activa';
}

$stmt = $conn->prepare("INSERT INTO categorias (nombre, estado) VALUES (?, ?)");
$stmt->bind_param("ss", $nombre, $estado);

if (!$stmt->execute()) {
    die("Error al insertar categoría: " . $stmt->error);
}
$stmt->close();

header("Location: categorias.php?ok=1");
exit;
