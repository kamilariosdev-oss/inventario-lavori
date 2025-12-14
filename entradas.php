<?php
session_start();
require 'seguridad.php';
require 'db.php';
$active = 'entradas';

// Obtener todas las entradas
$entradas = $conn->query("
    SELECT m.id_movimiento, ma.nombre_material, m.cantidad, m.descripcion, m.fecha_movimiento
    FROM movimiento m
    INNER JOIN materiales ma ON ma.id_material = m.id_material
    WHERE m.tipo_movimiento = 'entrada'
    ORDER BY m.fecha_movimiento DESC
");
?>
<!DOCTYPE html>
<html lang='es'>
<head><link rel="icon" type="image/png" href="img/logo.png">
<meta charset='UTF-8'>
<title>Entradas</title>

<link rel="stylesheet" href="css/estilos_premium.css">
<link rel="stylesheet" href="css/sidebar.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

.content {
    padding: 30px;
}

/* TARJETA CONTENEDORA */
.table-container {
    background: #ffffff;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    margin-top: 25px;
    overflow-x: auto;
}

.table-modern {
    width: 100%;
    border-collapse: collapse;
    font-family: 'Poppins', sans-serif;
}

.table-modern thead {
    background: #f3f6ff;
}

.table-modern th {
    padding: 14px;
    font-size: 15px;
    font-weight: 600;
    color: #333;
    border-bottom: 2px solid #e2e6f5;
}

.table-modern td {
    padding: 12px;
    font-size: 14px;
    border-bottom: 1px solid #eee;
}

.table-modern tr:hover {
    background: #f8faff;
}

.table-modern tr:last-child td {
    border-bottom: none;
}

.btn-new {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #0b7a0b;
    padding: 10px 18px;
    border-radius: 10px;
    color: white;
    text-decoration: none;
    font-weight: 600;
    transition: 0.25s;
}

.btn-new:hover {
    background: #0a630a;
}

</style>
</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="content">

    <h2>Entradas de Material</h2>

    <a href="nueva_entrada.php" class="btn-new">
        <i class="bi bi-plus-circle"></i> Nueva entrada
    </a>

    <div class="table-container">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>Material</th>
                    <th>Cantidad</th>
                    <th>Descripción</th>
                    <th>Fecha</th>
                </tr>
            </thead>

            <tbody>
            <?php while ($s = $entradas->fetch_assoc()): ?>
                <tr>
                    <td><?= $s['nombre_material'] ?></td>
                    <td><?= $s['cantidad'] ?></td>
                    <td><?= $s['descripcion'] ?></td>
                    <td><?= $s['fecha_movimiento'] ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>

