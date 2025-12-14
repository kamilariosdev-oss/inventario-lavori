<?php
require 'seguridad.php';
require 'db.php';

$id = intval($_POST['id_categoria'] ?? 0);
$nombre = trim($_POST['nombre'] ?? '');
$estado = $_POST['estado'] ?? 'activa';

if ($id <= 0 || $nombre === '') {
    die("Datos inválidos.");
}

if ($estado !== 'activa' && $estado !== 'inactiva') {
    $estado = 'activa';
}

$stmt = $conn->prepare("UPDATE categorias SET nombre=?, estado=? WHERE id_categoria=?");
$stmt->bind_param("ssi", $nombre, $estado, $id);

if (!$stmt->execute()) {
    die("Error al actualizar categoría: " . $stmt->error);
}
$stmt->close();

header("Location: categorias.php?editada=1");
exit;
