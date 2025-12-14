<?php
session_start();
require 'db.php';
require 'seguridad.php';
include "sidebar.php";


$id = intval($_GET['id'] ?? 0);
$id_usuario = $_SESSION['usuario'];

if ($id <= 0) {
    header("Location: materiales.php");
    exit;
}

// Obtener nombre para bitácora
$stmt = $conn->prepare("SELECT nombre_material FROM materiales WHERE id_material = ? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$material = $res->fetch_assoc();
$stmt->close();

if (!$material) {
    header("Location: materiales.php");
    exit;
}

// Borrado del material
$delete = $conn->prepare("DELETE FROM materiales WHERE id_material = ?");
$delete->bind_param("i", $id);

if (!$delete->execute()) {
    die("Error al eliminar material: " . $delete->error);
}

$delete->close();


// Registrar en bitácora
$accion = "Eliminar material";
$detalle = "Eliminó el material: $nombre (ID $id_material)";
$bit = $conn->prepare("INSERT INTO bitacora (id_usuario, accion, detalle, fecha_accion) VALUES (?, ?, ?, NOW())");
$bit->bind_param("iss", $id_usuario, $accion, $detalle);
$bit->execute();
$bit->close();

// Redirigir con mensaje
header("Location: materiales.php?del=1");
exit;
?>

