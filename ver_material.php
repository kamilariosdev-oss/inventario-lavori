<?php
session_start();
require 'db.php';
require 'seguridad.php';

if (!isset($_GET['id'])) {
    die("Material no encontrado.");
}

$id = intval($_GET['id']);

$sql = "
SELECT m.*, c.nombre AS categoria_nombre
FROM materiales m
LEFT JOIN categorias c ON m.categoria = c.id_categoria
WHERE m.id_material = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$material = $stmt->get_result()->fetch_assoc();

if (!$material) {
    die("Material no encontrado.");
}
?>

<?php
$ruta_foto = "uploads/materiales/";

if (!empty($material['foto']) && file_exists($ruta_foto . $material['foto'])) {
    $foto = $ruta_foto . $material['foto'];
} else {
    $foto = "img/sin_foto.png";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del Material</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos_premium.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <style>
.zoom-img {
    transform: scale(1.5);
    transition: 0.3s ease;
}
</style>

</head>
<style>
.zoom-img {
    transform: scale(1.6);
    transition: 0.3s;
    z-index: 999;
}
</style>

<body>
<?php include "sidebar.php"; ?>

<div class="content">

<h2>Detalle del material</h2>

<div class="card p-4 shadow-sm text-center">

    <h4 class="mb-3"><?= htmlspecialchars($material['nombre_material']) ?></h4>

    <img src="<?= $foto ?>" 
         class="img-fluid rounded mb-4"
         style="max-height:300px; cursor:pointer;"
         onclick="this.classList.toggle('zoom-img')">

    <div class="text-start">
        <p><strong>ID Material:</strong> <?= $material['id_material'] ?></p>
        <p><strong>Marca:</strong> <?= $material['marca'] ?: 'Pendiente' ?></p>
        <p><strong>Medida:</strong> <?= $material['medida'] ?: 'Pendiente' ?></p>
        <p><strong>Unidad:</strong> <?= $material['unidad_medida'] ?: 'Pendiente' ?></p>
        <p><strong>Categoría:</strong> <?= $material['categoria_nombre'] ?: 'Sin categoría' ?></p>
        <p><strong>Cantidad actual:</strong> <?= $material['cantidad_actual'] ?></p>
        <p><strong>Cantidad mínima:</strong> <?= $material['cantidad_minima'] ?></p>
        <p><strong>Ubicación:</strong> <?= $material['ubicacion'] ?: 'Pendiente' ?></p>
        <p><strong>Sección:</strong> <?= $material['seccion'] ?: 'Pendiente' ?></p>
        <p><strong>Descripción:</strong><br><?= nl2br($material['descripcion'] ?: 'Pendiente') ?></p>
        <p><strong>Fecha de registro:</strong> <?= $material['fecha_registro'] ?></p>
    </div>

    <a href="materiales.php" class="btn btn-secondary mt-3">Volver</a>
    
</div>

<?php
$foto = (!empty($material['foto']) && file_exists("uploads/materiales/" . $material['foto']))
    ? "uploads/materiales/" . $material['foto']
    : "img/sin_foto.png";
?>


</div>

<div class="text-center mb-4">
    <img src="<?= $foto ?>" 
         class="img-fluid rounded shadow-sm"
         style="max-height:350px; cursor:pointer"
         onclick="this.classList.toggle('zoom-img')">
</div>

    <p><strong>Nombre:</strong> <?= $material['nombre_material'] ?></p>
    <p><strong>Marca:</strong> <?= $material['marca'] ?></p>
    <p><strong>Medida:</strong> <?= $material['medida'] ?></p>
    <p><strong>Descripción:</strong> <?= $material['descripcion'] ?></p>
    <p><strong>Categoría:</strong> <?= $material['categoria_nombre'] ?></p>
    <p><strong>Unidad de medida:</strong> <?= $material['unidad_medida'] ?></p>
    <p><strong>Cantidad actual:</strong> <?= $material['cantidad_actual'] ?></p>
    <p><strong>Cantidad mínima:</strong> <?= $material['cantidad_minima'] ?></p>
    <p><strong>Ubicación:</strong> <?= $material['ubicacion'] ?></p>
    <p><strong>Sección:</strong> <?= $material['seccion'] ?></p>
    <p><strong>Fecha de registro:</strong> <?= $material['fecha_registro'] ?></p>

    <a href="materiales.php" class="btn btn-secondary mt-3">Volver</a>
</div>

</div>

</body>
</html>
