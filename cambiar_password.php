<?php
require 'seguridad.php';
require 'db.php';

if ($_SESSION['rol'] !== 'Admin') {
    die("Acceso restringido.");
}

$id = intval($_GET['id'] ?? 0);

$u = $conn->query("SELECT * FROM usuario WHERE id_usuario = $id")->fetch_assoc();
if (!$u) {
    die("Usuario no encontrado.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Cambiar contraseña</title>
<link rel="stylesheet" href="css/estilos_premium.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="content">
<h2>Cambiar contraseña a: <?= $u['nombre'] ?></h2>

<form action="actualizar_password.php" method="POST" class="card p-4" style="max-width: 400px;">
    
    <input type="hidden" name="id_usuario" value="<?= $id ?>">

    <label>Nueva contraseña:</label>
    <input type="password" name="password" class="form-control mb-3" required>

    <button class="btn btn-warning">Guardar contraseña</button>
    <a href="usuarios.php" class="btn btn-secondary">Cancelar</a>
</form>

</div>

</body>
</html>
