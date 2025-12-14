<?php
session_start();
require 'db.php';
require 'seguridad.php';

$id = $_GET['id'] ?? 0;
$id = intval($id);

// 1. PREVENIR ELIMINAR AL ADMIN PRINCIPAL
$check = $conn->prepare("SELECT rol FROM usuario WHERE id_usuario = ?");
$check->bind_param("i", $id);
$check->execute();
$res = $check->get_result()->fetch_assoc();

if (!$res) {
    die("Usuario no encontrado.");
}

if ($res['rol'] === 'Admin') {
    die("<script>alert('No se puede eliminar al administrador principal'); window.location='usuarios.php';</script>");
}

// 2. ELIMINAR USUARIO
$stmt = $conn->prepare("DELETE FROM usuario WHERE id_usuario = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<script>alert('Usuario eliminado correctamente'); window.location='usuarios.php';</script>";
} else {
    echo "<script>alert('Error al eliminar'); window.location='usuarios.php';</script>";
}

$stmt->close();
?>
