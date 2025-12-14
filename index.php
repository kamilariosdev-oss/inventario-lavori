<?php
include "db.php";

$consulta = $conexion->query("SELECT * FROM materiales ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head><link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <meta charset="UTF-8">
    <title>Sistema de Inventario</title>
    <link rel="stylesheet" href="estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>

<body>

<div class="contenedor">
    <h2>Agregar Material</h2>

    <form action="agregar_material.php" method="POST">
        <input type="text" name="nombre" placeholder="Nombre" required>

        <input type="text" name="descripcion" placeholder="Descripción">

        <input type="number" name="cantidad" placeholder="Cantidad" required>

        <select name="unidad" required>
            <option value="">Selecciona unidad</option>
            <option value="Pieza">Pieza</option>
            <option value="Caja">Caja</option>
            <option value="Metro">Metro</option>
        </select>

        <button type="submit">Guardar</button>
    </form>

    <h2>Inventario</h2>

    <table class="tabla">
        <thead>
            <tr>
                <th>Material</th>
                <th>Descripción</th>
                <th>Cantidad</th>
                <th>Unidad</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            <?php while ($row = $consulta->fetch_assoc()): ?>
            <tr>
                <td><?= $row["nombre"] ?></td>
                <td><?= $row["descripcion"] ?></td>
                <td><?= $row["cantidad"] ?></td>
                <td><?= $row["unidad"] ?></td>

                <td class="acciones">
                    <a class="editar" href="editar.php?id=<?= $row['id'] ?>">Editar</a>
                    <a class="eliminar" href="eliminar.php?id=<?= $row['id'] ?>">Eliminar</a>
                </td>
            </tr>
            <?php endwhile ?>
        </tbody>
    </table>

</div>

</body>
</html>
