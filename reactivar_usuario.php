<?php
require 'seguridad.php';
require 'db.php';

if ($_SESSION['rol'] !== 'Admin') {
    die("Acceso restringido.");
}

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    die("ID inválido.");
}

$stmt = $conn->prepare("UPDATE usuario SET estado = 'Activo' WHERE id_usuario = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: usuarios.php?activo=1");
exit;
