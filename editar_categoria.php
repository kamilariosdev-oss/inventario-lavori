<?php
require 'seguridad.php';
require 'db.php';

$active = "categorias";

$id = intval($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM categorias WHERE id_categoria = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$categoria = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$categoria) {
    die("Categoría no encontrada.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head><link rel="icon" type="image/png" href="img/logo.png">
<meta charset="UTF-8">
<title>Editar categoría</title>
<link rel="stylesheet" href="css/estilos_premium.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>

<?php include "sidebar.php"; ?>

<button id="menu-toggle" class="menu-btn">
    <i class="bi bi-list"></i>
</button>
<script>
document.getElementById("menu-toggle").onclick = function() {
    document.getElementById("sidebar").classList.toggle("active");
};
</script>

<div class="content">
    <h2>Editar categoría</h2>

    <form action="actualizar_categoria.php" method="POST" class="card p-4" style="max-width: 450px;">
        <input type="hidden" name="id_categoria" value="<?= $categoria['id_categoria'] ?>">

        <div class="mb-3">
            <label>Nombre:</label>
            <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($categoria['nombre']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Estado:</label>
            <select name="estado" class="form-select">
                <option value="activa" <?= $categoria['estado'] === 'activa' ? 'selected' : '' ?>>Activa</option>
                <option value="inactiva" <?= $categoria['estado'] === 'inactiva' ? 'selected' : '' ?>>Inactiva</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Guardar cambios
        </button>
        <a href="categorias.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

</body>
</html>
