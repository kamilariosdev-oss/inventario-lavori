<?php
session_start();
require 'db.php';
require 'seguridad.php';

// Validar que venga el ID
if (!isset($_POST['id_material'])) {
    die("ID inválido");
}

$id = intval($_POST['id_material']);

$nombre          = $_POST['nombre']          ?? '';
$marca           = $_POST['marca']           ?? '';
$medida          = $_POST['medida']          ?? '';
$descripcion     = $_POST['descripcion']     ?? '';
$categoria       = intval($_POST['categoria'] ?? 0);
$unidad_medida   = $_POST['unidad_medida']   ?? '';
$cantidad_actual = intval($_POST['cantidad_actual'] ?? 0);
$cantidad_minima = intval($_POST['cantidad_minima'] ?? 0);
$ubicacion       = $_POST['ubicacion']       ?? '';
$seccion         = $_POST['seccion']         ?? '';
// --- FOTO (opcional) ---
// 1) Obtener la foto actual del material (para no perderla si no suben nueva)
$stmtFoto = $conn->prepare("SELECT foto FROM materiales WHERE id_material = ? LIMIT 1");
$stmtFoto->bind_param("i", $id);
$stmtFoto->execute();
$foto_actual = $stmtFoto->get_result()->fetch_assoc();
$stmtFoto->close();

$foto_nombre = $foto_actual['foto'] ?? null;

// 2) Si subieron una nueva foto, guardarla y actualizar nombre
if (isset($_FILES['foto']) && !empty($_FILES['foto']['name'])) {
    $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
    $permitidas = ['jpg','jpeg','png','webp'];

    if (in_array($ext, $permitidas)) {
        $foto_nombre = "mat_" . uniqid() . "." . $ext;
        $destino = __DIR__ . "/uploads/materiales/" . $foto_nombre;
        move_uploaded_file($_FILES['foto']['tmp_name'], $destino);
    }
}

$id_usuario = $_SESSION['usuario'];

// ---- UPDATE CORRECTO ----
$sql = "UPDATE materiales SET
    nombre_material = ?,
    marca           = ?,
    medida          = ?,
    descripcion     = ?,
    categoria       = ?,
    unidad_medida   = ?,
    cantidad_actual = ?,
    cantidad_minima = ?,
    ubicacion       = ?,
    seccion         = ?,
    foto            = ?
WHERE id_material = ?"

;

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Error en prepare: " . $conn->error);
}

/*
Tipos de datos (en orden):
1  nombre_material  -> s
2  marca            -> s
3  medida           -> s
4  descripcion      -> s
5  categoria        -> i (entero)
6  unidad_medida    -> s
7  cantidad_actual  -> i
8  cantidad_minima  -> i
9  ubicacion        -> s
10 seccion          -> s
11 id_material      -> i
*/
$stmt->bind_param(
    "ssssississsi",
    $nombre,
    $marca,
    $medida,
    $descripcion,
    $categoria,
    $unidad_medida,
    $cantidad_actual,
    $cantidad_minima,
    $ubicacion,
    $seccion,
    $foto_nombre,
    $id
);




if (!$stmt->execute()) {
    die("Error al actualizar: " . $stmt->error);
}
$stmt->close();

// BITÁCORA
$accion  = "Editar material";
$detalle = "Editó el material: $nombre (ID $id)";
$b = $conn->prepare("INSERT INTO bitacora (id_usuario, accion, detalle, fecha_accion) VALUES (?, ?, ?, NOW())");
$b->bind_param("iss", $id_usuario, $accion, $detalle);
$b->execute();
$b->close();

header("Location: materiales.php?edit=1");
exit;
?>
