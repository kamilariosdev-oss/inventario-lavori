<?php
// Este es el formulario para agregar un usuario nuevo 
require 'seguridad.php';
require 'db.php';

$active = "usuarios";

if ($_SESSION['rol'] !== 'Admin') {
    die("Acceso restringido solo para administradores.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head><link rel="icon" type="image/png" href="img/logo.png">
    <meta charset="UTF-8">
    <title>Agregar Usuario</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos_premium.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<button id="menu-toggle" class="menu-btn">
    <i class="bi bi-list"></i>
</button>

<script>
document.getElementById("menu-toggle").onclick = function() {
    document.getElementById("sidebar").classList.toggle("active");
};
</script>

<div class="content">

    <h2>Nuevo usuario</h2>

    <form action="insertar_usuario.php" method="POST" class="card p-4" style="max-width: 500px;">
        <div class="mb-3">
            <label>Nombre:</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Apellido:</label>
            <input type="text" name="apellido" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Correo:</label>
            <input type="email" name="correo" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Contraseña:</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Rol:</label>
            <select name="rol" class="form-select" required>
                <option value="">Seleccione...</option>
                <option value="Admin">Admin</option>
                <option value="Empleado">Empleado</option>
            </select>
        </div>

        <div class="mb-3">
           <label>Estado:</label>
<select name="estado" class="form-select" required>
    <option value="Activo">Activo</option>
    <option value="Inactivo">Inactivo</option>
</select>
        </div>

        <button type="submit" class="btn btn-success">
            <i class="bi bi-check2-circle"></i> Guardar
        </button>
        <a href="usuarios.php" class="btn btn-secondary">Cancelar</a>
    </form>

</div>

</body>
</html>
