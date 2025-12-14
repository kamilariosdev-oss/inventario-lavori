<?php
require 'seguridad.php';
require 'db.php';

if ($_SESSION['rol'] !== 'Admin') {
    die("Acceso restringido.");
}

$id = intval($_POST['id_usuario'] ?? 0);
$password = $_POST['password'] ?? '';

if ($id <= 0 || trim($password) === '') {
    die("Datos inválidos.");
}

$new_hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE usuario SET password_hash=? WHERE id_usuario=?");
$stmt->bind_param("si", $new_hash, $id);

if (!$stmt->execute()) {
    die("Error al actualizar contraseña: " . $stmt->error);
}

$stmt->close();

header("Location: usuarios.php?pass=1");
exit;
?>
