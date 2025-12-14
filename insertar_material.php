<?php
// insertar_material.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require 'db.php';
require 'seguridad.php'; // obliga a estar logueado

// Recibir POST (nombres según tu formulario)
$nombre = $_POST['nombre'] ?? '';
$marca = $_POST['marca'] ?? '';
$medida = $_POST['medida'] ?? '';
$descripcion = $_POST['descripcion'] ?? '';
$categoria = $_POST['categoria'] ?? ''; // puede ser id_categoria o nombre, depende de tu tabla
$unidad_medida = $_POST['unidad_medida'] ?? '';
$cantidad_actual = $_POST['cantidad_actual'] ?? 0;
$cantidad_minima = $_POST['cantidad_minima'] ?? 0;
$ubicacion = $_POST['ubicacion'] ?? '';
$seccion = $_POST['seccion'] ?? '';
// ============================
// PROCESAR FOTO DEL MATERIAL
// ============================

$foto_nombre = null;

if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {

    $extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);

    // nombre único para evitar sobrescribir
    $foto_nombre = uniqid("mat_") . "." . $extension;

    $ruta_destino = "uploads/materiales/" . $foto_nombre;

    move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_destino);
}

$id_usuario = intval($_SESSION['usuario']);

// validación básica
if (trim($nombre) === '') {
    die("El nombre del material es obligatorio.");
}

// Insertar en tabla materiales
$sql = "INSERT INTO materiales
(
    nombre_material,
    marca,
    medida,
    unidad_medida,
    descripcion,
    categoria,
    ubicacion,
    cantidad_actual,
    cantidad_minima,
    seccion,
    foto,
    fecha_registro
)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";



$stmt = $conn->prepare($sql);
$foto_nombre = $foto_nombre ?? null;
$stmt->bind_param(
    "sssssisiiss",
    $nombre,
    $marca,
    $medida,
    $unidad_medida,
    $descripcion,
    $categoria,
    $ubicacion,
    $cantidad_actual,
    $cantidad_minima,
    $seccion,
    $foto_nombre
);



if (!$stmt->execute()) {
    die("Error al insertar material: " . $stmt->error);
}

$id_material = $stmt->insert_id;
$stmt->close();

// Registrar movimiento (entrada inicial)
$tipo = "entrada";
$mov_desc = "Registro inicial del material";

$m = $conn->prepare("INSERT INTO movimiento (id_material, id_usuario, tipo_movimiento, cantidad, descripcion, fecha_movimiento, sincronizado) VALUES (?, ?, ?, ?, ?, NOW(), 1)");
if (!$m) {
    die("Error prepare movimiento: " . $conn->error);
}
// cantidad como entero
$m->bind_param("iisis", $id_material, $id_usuario, $tipo, $cantidad_actual, $mov_desc);
if (!$m->execute()) {
    // Si falla la inserción del movimiento, no borramos el material, pero avisamos
    $err = $m->error;
    $m->close();
    die("Material guardado pero no se pudo crear el movimiento: $err");
}
$m->close();

// Registrar en bitacora
$accion = "Agregar material";
$detalle = "Agregó el material: $nombre (ID $id_material)";
$b = $conn->prepare("INSERT INTO bitacora (id_usuario, accion, detalle, fecha_accion) VALUES (?, ?, ?, NOW())");
if (!$b) {
    die("Error prepare bitacora: " . $conn->error);
}
$b->bind_param("iss", $id_usuario, $accion, $detalle);
$b->execute();
$b->close();

// Redirigir a la lista de materiales
header("Location: materiales.php?ok=1");
exit;
?>
