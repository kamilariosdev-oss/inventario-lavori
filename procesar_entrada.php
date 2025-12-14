<?php
session_start();
require 'seguridad.php';
require 'db.php';

$id_material = $_POST['id_material'];
$cantidad = intval($_POST['cantidad']);
$descripcion = $_POST['descripcion'];
$id_usuario = $_SESSION['usuario'];

// 1. Actualizar inventario
$update = $conn->prepare("UPDATE materiales SET cantidad_actual = cantidad_actual + ? WHERE id_material = ?");
$update->bind_param("ii", $cantidad, $id_material);
$update->execute();

// 2. Registrar movimiento
$mov = $conn->prepare("
    INSERT INTO movimiento (id_material, id_usuario, tipo_movimiento, cantidad, descripcion, fecha_movimiento, sincronizado)
    VALUES (?, ?, 'entrada', ?, ?, NOW(), 1)
");
$mov->bind_param("iiss", $id_material, $id_usuario, $cantidad, $descripcion);
$mov->execute();

// Obtener nombre del material
$consulta_mat = $conn->prepare("SELECT nombre_material FROM materiales WHERE id_material = ?");
$consulta_mat->bind_param("i", $id_material);
$consulta_mat->execute();
$consulta_mat->bind_result($nombre_material);
$consulta_mat->fetch();
$consulta_mat->close();

// 3. Registrar bitácora
$accion = "Entrada de material";
$detalle = "Se agregó $cantidad unidad(es) del material $nombre_material (ID $id_material)";
$bit = $conn->prepare("INSERT INTO bitacora (id_usuario, accion, detalle, fecha_accion) VALUES (?, ?, ?, NOW())");
$bit->bind_param("iss", $id_usuario, $accion, $detalle);
$bit->execute();

// 4. Redirigir
header("Location: entradas.php?ok=1");
exit;
?>
