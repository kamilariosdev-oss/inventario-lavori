<?php
// Este código sirve para crear una nueva categoría

require 'seguridad.php';
require 'db.php';

$active = "categorias";
?>
<!DOCTYPE html>
<html lang="es">
<head><link rel="icon" type="image/png" href="img/logo.png">
<meta charset="UTF-8">
<title>Nueva categoría</title>

<!-- Bootstrap + Iconos -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

<!-- Fuente Poppins -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Tu estilo premium -->
<link rel="stylesheet" href="css/estilos_premium.css">
</head>
<body>

<?php include "sidebar.php"; ?>

<button id="menu-toggle" class="menu-btn">
    <i class="bi bi-list"></i>
</button>

<div class="content">
    <h2>Nueva categoría</h2>

    <form action="insertar_categoria.php" method="POST" class="card p-4" style="max-width: 450px;">
        <div class="mb-3">
            <label>Nombre de la categoría:</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Estado inicial:</label>
            <select name="estado" class="form-select">
                <option value="activa">Activa</option>
                <option value="inactiva">Inactiva</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">
            <i class="bi bi-check2-circle"></i> Guardar
        </button>
        <a href="categorias.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<script>
document.getElementById("menu-toggle").onclick = function () {
    document.getElementById("sidebar").classList.toggle("active");
    document.querySelector(".content").classList.toggle("expanded");
};
</script>

</body>
</html>
