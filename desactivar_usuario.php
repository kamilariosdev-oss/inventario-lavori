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

// (Opcional) evitar que se desactive a sí mismo
if ($id === intval($_SESSION['usuario'])) {
    die("No puedes desactivar tu propio usuario.");
}

$stmt = $conn->prepare("UPDATE usuario SET estado = 'Inactivo' WHERE id_usuario = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: usuarios.php?desactivado=1");
exit;
