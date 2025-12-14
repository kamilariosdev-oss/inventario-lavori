<?php
require 'seguridad.php';
require 'db.php';

$active = "usuarios";

if ($_SESSION['rol'] !== 'Admin') {
    die("Acceso denegado. Solo administradores.");
}

$sql = "SELECT id_usuario, nombre, apellido, correo, rol, estado, fecha_registro 
        FROM usuario 
        ORDER BY fecha_registro DESC";
$usuarios = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="es">
<head><link rel="icon" type="image/png" href="img/logo.png">
<meta charset="UTF-8">
<title>Gestión de Usuarios</title>

<link rel="stylesheet" href="css/estilos_premium.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
.table thead {
    background: #000;
    color: #fff;
}
.badge-activo {
    background: #4CAF50;
}
.badge-inactivo {
    background: #F44336;
}
.btn-accion {
    padding: 6px 10px;
    border-radius: 8px;
}
</style>
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Gestión de Usuarios</h2>
        <a href="agregar_usuario.php" class="btn btn-success">
            <i class="bi bi-person-plus"></i> Nuevo Usuario
        </a>
    </div>

    <div class="table-responsive">
    <table class="table table-bordered table-premium">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Estado</th>
                <th>Fecha registro</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($u = $usuarios->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($u['nombre'] . " " . $u['apellido']) ?></td>
                <td><?= htmlspecialchars($u['correo']) ?></td>
                <td><?= htmlspecialchars($u['rol']) ?></td>
                <td>
    <?php if ($u['estado'] === 'Activo'): ?>
        <span class="badge bg-success">Activo</span>
    <?php else: ?>
        <span class="badge bg-danger">Inactivo</span>
    <?php endif; ?>
</td>
                <td><?= $u['fecha_registro'] ?></td>
                <td>
                    <!-- Editar -->
                    <a href="editar_usuario.php?id=<?= $u['id_usuario'] ?>" 
                       class="btn btn-warning btn-sm btn-accion">
                        <i class="bi bi-pencil"></i>
                    </a>

                      <!-- Eliminar usuario -->
<a href="eliminar_usuario.php?id=<?= $u['id_usuario'] ?>" 
   class="btn btn-sm btn-danger"
   onclick="return confirm('¿Eliminar este usuario? Esta acción no se puede deshacer.');">
   <i class="bi bi-trash"></i>
</a>

                    <!-- Cambiar contraseña -->
                    <a href="cambiar_password.php?id=<?= $u['id_usuario'] ?>" 
                       class="btn btn-primary btn-sm btn-accion">
                        <i class="bi bi-lock"></i>
                    </a>

                    <!-- Desactivar / Reactivar -->
                    <?php if ($u['estado'] === 'Activo'): ?>
                        <a href="desactivar_usuario.php?id=<?= $u['id_usuario'] ?>" 
                           class="btn btn-danger btn-sm btn-accion"
                           onclick="return confirm('¿Desactivar este usuario?');">
                            <i class="bi bi-person-dash"></i>
                        </a>
                    <?php else: ?>
                        <a href="reactivar_usuario.php?id=<?= $u['id_usuario'] ?>" 
                           class="btn btn-success btn-sm btn-accion"
                           onclick="return confirm('¿Reactivar este usuario?');">
                            <i class="bi bi-person-check"></i>
                        </a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    </div>

</div>

</body>
</html>
