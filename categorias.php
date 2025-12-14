<?php
require 'seguridad.php';
require 'db.php';

$active = "categorias";

$cats = $conn->query("
    SELECT id_categoria, nombre, estado
    FROM categorias
    ORDER BY nombre ASC
");
?>
<!DOCTYPE html>
<html lang="es">
<head><link rel="icon" type="image/png" href="img/logo.png">
<meta charset="UTF-8">
<title>Categorías - Inventario Lavori</title>

<link rel="stylesheet" href="css/estilos_premium.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
.table thead { background: #000; color: #fff; }
.badge-activa { background: #4CAF50; }
.badge-inactiva { background: #F44336; }
.btn-accion { padding: 6px 10px; border-radius: 8px; }
</style>
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Categorías de Materiales</h2>
        <a href="agregar_categoria.php" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Nueva categoría
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-premium">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Estado</th>
                    <th style="width: 160px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($c = $cats->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($c['nombre']) ?></td>
                    <td>
                        <?php if ($c['estado'] === 'activa'): ?>
                            <span class="badge badge-activa">Activa</span>
                        <?php else: ?>
                            <span class="badge badge-inactiva">Inactiva</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="editar_categoria.php?id=<?= $c['id_categoria'] ?>" class="btn btn-sm btn-warning btn-accion">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <?php if ($c['estado'] === 'activa'): ?>
                            <a href="desactivar_categoria.php?id=<?= $c['id_categoria'] ?>" class="btn btn-sm btn-danger btn-accion" onclick="return confirm('¿Desactivar esta categoría?');">
                                <i class="bi bi-x-circle"></i>
                            </a>
                        <?php else: ?>
                            <a href="activar_categoria.php?id=<?= $c['id_categoria'] ?>" class="btn btn-sm btn-success btn-accion" onclick="return confirm('¿Activar esta categoría?');">
                                <i class="bi bi-check-circle"></i>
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
