<?php
session_start();
require 'db.php';
require 'seguridad.php';
// include "sidebar.php";
// Obtener categorias (si tu tabla se llama 'categorias' y tiene id_categoria, nombre)
$cats = $conn->query("SELECT id_categoria, nombre FROM categorias WHERE estado='activa' ORDER BY nombre");
?>
<!DOCTYPE html>
<html lang="es">
<head> <link rel="icon" type="image/png" href="img/logo.png">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos_premium.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

<meta charset="utf-8">
<title>Agregar Material</title>
<link rel="stylesheet" href="css/estilos.css">
<style>
/* RESPETA SIDEBAR */
#content {
    padding: 40px;
}

/* FORM CENTRADO DENTRO DEL CONTENT */
.form-wrapper {
    max-width: 520px;
    margin: 0 auto;
    background: #ffffff;
    padding: 35px;
    border-radius: 18px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
}

/* TÍTULO */
#content h2 {
    text-align: center;
    margin-bottom: 25px;
    font-weight: 600;
}

/* CAMPOS */
.form-group {
    margin-bottom: 16px;
}

.form-group label {
    font-weight: 500;
    margin-bottom: 6px;
    display: block;
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 10px 14px;
    border-radius: 10px;
    border: 1px solid #ddd;
    font-size: 14px;
}

.form-group textarea {
    resize: none;
    height: 90px;
}

/* BOTÓN */
.btn-main {
    width: 100%;
    padding: 12px;
    border-radius: 12px;
    background: #198754;
    color: white;
    font-size: 15px;
    border: none;
}

.btn-main:hover {
    background: #157347;
}

/* MOBILE */
@media (max-width: 768px) {
    #content {
        padding: 20px;
    }
}
/* CENTRADO REAL DEL FORMULARIO */
.form-center {
    max-width: 520px;
    margin: 0 auto;
}

.form-wrapper {
    background: #ffffff;
    padding: 32px;
    border-radius: 18px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

.nice-form .form-group {
    margin-bottom: 18px;
}

.nice-form input,
.nice-form textarea,
.nice-form select {
    border-radius: 12px;
    padding: 12px;
}

</style>



</head>
<body>
    <?php include "sidebar.php"; ?>
<div id="content">
    <div class="form-center">

        <h2 class="text-center mb-4">Agregar Material</h2>

        <div class="form-wrapper">

    <form action="insertar_material.php" method="POST" enctype="multipart/form-data" class="nice-form">
        <div class="form-group">
            <label>Nombre del material</label>
            <input type="text" name="nombre" required>
        </div>

        <div class="form-group">
            <label>Marca</label>
            <input type="text" name="marca">
        </div>

        <div class="form-group">
            <label>Medida</label>
            <input type="text" name="medida" placeholder="Ej. 15 pulgadas">
        </div>

        <div class="form-group">
            <label>Unidad de medida</label>
            <input type="text" name="unidad_medida" placeholder="PIEZA, KG, JUEGO" required>
        </div>

        <div class="form-group">
            <label>Descripción</label>
            <textarea name="descripcion"> </textarea>
        </div>

        <div class="form-group">
            <label>Categoría</label>
            <select name="categoria" required>
                <option value="">Seleccione...</option>
                <?php while ($c = $cats->fetch_assoc()): ?>
                    <option value="<?= $c['id_categoria'] ?>">
                        <?= htmlspecialchars($c['nombre']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Ubicación</label>
            <input type="text" name="ubicacion" placeholder="Ej. Estante A">
        </div>

        <div class="form-group">
            <label>Cantidad actual</label>
            <input type="number" name="cantidad_actual" required>
        </div>

        <div class="form-group">
            <label>Cantidad mínima</label>
            <input type="number" name="cantidad_minima">
        </div>

        <div class="form-group">
            <label>Sección</label>
            <input type="text" name="seccion">
        </div>

        <div class="form-group">
            <label>Foto del material</label>
            <input type="file" name="foto" accept="image/*">
        </div>

        <button type="submit" class="btn-main">Guardar material</button>

    </form>
</div>
</div>
</body>
</html>
