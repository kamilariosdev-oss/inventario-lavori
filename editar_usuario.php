<?php
require 'seguridad.php';
require 'db.php';

$active = "usuarios";

// Solo Admin puede editar
if ($_SESSION['rol'] !== 'Admin') {
    die("Acceso restringido solo para administradores.");
}

$id = intval($_GET['id'] ?? 0);

// Obtener datos del usuario
$stmt = $conn->prepare("SELECT * FROM usuario WHERE id_usuario = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$usuario) {
    die("Usuario no encontrado.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head><link rel="icon" type="image/png" href="img/logo.png">
<meta charset="UTF-8">
<title>Editar Usuario</title>
<link rel="stylesheet" href="css/estilos_premium.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>

<body>

<?php include "sidebar.php"; ?>

<button id="menu-toggle" class="menu-btn"><i class="bi bi-list"></i></button>
<script>
document.getElementById("menu-toggle").onclick = function () {
    document.getElementById("sidebar").classList.toggle("active");
};
</script>

<div class="content">

<h2>Editar Usuario</h2>

<form action="actualizar_usuario.php" method="POST" class="card p-4" style="max-width: 500px;">
    
    <input type="hidden" name="id_usuario" value="<?= $usuario['id_usuario'] ?>">

    <label>Nombre:</label>
    <input class="form-control mb-2" type="text" name="nombre" value="<?= $usuario['nombre'] ?>" required>

    <label>Apellido:</label>
    <input class="form-control mb-2" type="text" name="apellido" value="<?= $usuario['apellido'] ?>" required>

    <label>Correo:</label>
    <input class="form-control mb-2" type="email" name="correo" value="<?= $usuario['correo'] ?>" required>

    <label>Rol:</label>
    <select class="form-select mb-2" name="rol" required>
        <option value="Admin" <?= $usuario['rol'] === 'Admin' ? 'selected' : '' ?>>Admin</option>
        <option value="Empleado" <?= $usuario['rol'] === 'Empleado' ? 'selected' : '' ?>>Empleado</option>
    </select>

    <label>Estado:</label>
    <select class="form-select mb-3" name="estado">
        <option value="activo" <?= $usuario['estado'] === 'activo' ? 'selected' : '' ?>>Activo</option>
        <option value="inactivo" <?= $usuario['estado'] === 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
    </select>

    <button class="btn btn-primary"><i class="bi bi-save"></i> Guardar cambios</button>
    <a href="usuarios.php" class="btn btn-secondary">Cancelar</a>

</form>

<!-- BOTÓN CAMBIAR CONTRASEÑA -->
<div class="mt-4">
    <a href="cambiar_password.php?id=<?= $usuario['id_usuario'] ?>" class="btn btn-warning">
        <i class="bi bi-lock"></i> Cambiar contraseña
    </a>
</div>

</div>

</body>
</html>
