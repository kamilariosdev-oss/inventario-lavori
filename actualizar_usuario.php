<?php
// Este código actualiza y procesa los cambios en los usuarios hechos por el admin
require 'seguridad.php';
require 'db.php';

if ($_SESSION['rol'] !== 'Admin') {
    die("Acceso restringido.");
}

$id = intval($_POST['id_usuario'] ?? 0);
$nombre = $_POST['nombre'] ?? '';
$apellido = $_POST['apellido'] ?? '';
$correo = $_POST['correo'] ?? '';
$rol = $_POST['rol'] ?? '';
$estado = $_POST['estado'] ?? 'activo';

// Validaciones básicas
if ($id <= 0 || trim($nombre) === '' || trim($correo) === '') {
    die("Datos incompletos.");
}

// Actualizar
$sql = "UPDATE usuario SET nombre=?, apellido=?, correo=?, rol=?, estado=? WHERE id_usuario=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssi", $nombre, $apellido, $correo, $rol, $estado, $id);

if (!$stmt->execute()) {
    die("Error al actualizar: " . $stmt->error);
}

$stmt->close();

header("Location: usuarios.php?editado=1");
exit;
?>
