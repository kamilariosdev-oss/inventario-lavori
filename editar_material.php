<?php
session_start();
require 'db.php';
require 'seguridad.php';
include "sidebar.php";

// Validar ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: materiales.php");
    exit;
}

$id = intval($_GET['id']);

// Obtener datos del material
$stmt = $conn->prepare("SELECT * FROM materiales WHERE id_material = ? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$material = $result->fetch_assoc();
$stmt->close();

if (!$material) {
    die("Material no encontrado.");
}

// Obtener categorías
$cats = $conn->query("SELECT id_categoria, nombre FROM categorias WHERE estado='activa' ORDER BY nombre");
?>
<!DOCTYPE html>
<html lang="es">
<head> <link rel="icon" type="image/png" href="img/logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/estilos_premium.css">

<meta charset="UTF-8">
<title>Editar Material</title>
<style>
body { font-family: Arial; background:#f0f0f0; }
.container { background:white; width:450px; padding:20px; margin:40px auto; border-radius:8px; box-shadow:0 0 10px #ccc; }
input, textarea, select { width:100%; padding:10px; margin-bottom:12px; border:1px solid #ccc; border-radius:6px; }
button { width:100%; padding:12px; background:#28a745; color:white; border:none; border-radius:6px; cursor:pointer; }
button:hover { background:#1e7e34; }
h2 { text-align:center; }
</style>
</head>
<body>
<div id="content">

<div class="container">
    <h2>Editar Material</h2>

<form action="actualizar_material.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id_material" value="<?= $material['id_material'] ?>">

        <label>Nombre:</label>
        <input name="nombre" value="<?= htmlspecialchars($material['nombre_material']) ?>" required>

        <label>Marca:</label>
        <input name="marca" value="<?= htmlspecialchars($material['marca']) ?>">

        <label>Medida:</label>
        <input name="medida" value="<?= htmlspecialchars($material['medida']) ?>">

        <label>Descripción:</label>
        <textarea name="descripcion"><?= htmlspecialchars($material['descripcion']) ?></textarea>

        <label>Categoría:</label>
        <select name="categoria" required>
            <?php while ($c = $cats->fetch_assoc()):
                $sel = ($material['categoria'] == $c['id_categoria']) ? "selected" : "";
            ?>
                <option value="<?= $c['id_categoria'] ?>" <?= $sel ?>>
                    <?= htmlspecialchars($c['nombre']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Unidad de Medida:</label>
        <input name="unidad_medida" value="<?= htmlspecialchars($material['unidad_medida']) ?>">

        <label>Cantidad Actual:</label>
        <input type="number" name="cantidad_actual" value="<?= $material['cantidad_actual'] ?>">

        <label>Cantidad Mínima:</label>
        <input type="number" name="cantidad_minima" value="<?= $material['cantidad_minima'] ?>">

        <label>Ubicación:</label>
        <input name="ubicacion" value="<?= htmlspecialchars($material['ubicacion']) ?>">

        <label>Sección:</label>
        <input name="seccion" value="<?= htmlspecialchars($material['seccion']) ?>">

        <label>Foto actual:</label><br>
<?php if (!empty($material['foto'])): ?>
    <img src="uploads/<?= $material['foto'] ?>" style="max-width:150px;" class="mb-2">
<?php else: ?>
    <p class="text-muted">Sin foto</p>
<?php endif; ?>

<label>Cambiar foto (opcional):</label>
<input type="file" name="foto" accept="image/*">


        <button type="submit">Actualizar</button>
    </form>
</div>
</div>

</body>
</html>

