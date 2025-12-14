<?php
require 'seguridad.php';
require 'db.php';

$id = intval($_GET['id'] ?? 0);

$stmt = $conn->prepare("UPDATE categorias SET estado='inactiva' WHERE id_categoria=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: categorias.php");
exit;
