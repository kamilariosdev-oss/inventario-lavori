<?php
session_start();
require 'db.php';
require 'seguridad.php';
$active = "bitacora";

// ---- FILTROS ----
$search = $_GET['search'] ?? "";
$filtro_accion = $_GET['accion'] ?? "";
$filtro_fecha = $_GET['fecha'] ?? "";
$filtro_usuario = $_GET['usuario'] ?? "";

// ---- CONSULTA PRINCIPAL ----
$sql = "
SELECT b.*, u.nombre, u.apellido 
FROM bitacora b
LEFT JOIN usuario u ON b.id_usuario = u.id_usuario
WHERE 1=1
";

if ($search !== "") {
    $s = "%{$search}%";
    $sql .= " AND (
                u.nombre LIKE '$s' 
                OR u.apellido LIKE '$s'
                OR b.accion LIKE '$s'
                OR b.detalle LIKE '$s'
                OR b.fecha_accion LIKE '$s'
            )";
}

if ($filtro_accion !== "") {
    $sql .= " AND b.accion LIKE '%$filtro_accion%'";
}

if ($filtro_fecha !== "") {
    $sql .= " AND DATE(b.fecha_accion) = '$filtro_fecha'";
}

if ($filtro_usuario !== "") {
    $sql .= " AND b.id_usuario = '$filtro_usuario'";
}

$sql .= " ORDER BY b.fecha_accion DESC";

$bitacora = $conn->query($sql);
$usuarios_filtro = $conn->query("SELECT id_usuario, nombre, apellido FROM usuario ORDER BY nombre");
?>
<!DOCTYPE html>
<html lang="es">
<head><link rel="icon" type="image/png" href="img/logo.png">
<meta charset="UTF-8">
<title>Bitácora del Sistema</title>

<link rel="stylesheet" href="css/estilos_premium.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f5f6fb;
}

/* CORRECCIÓN: NO fijar margin-left */
.content {
    padding: 30px;
    transition: .3s ease;
}

/* Estilo de filtros */
.filter-card {
    background: white;
    padding: 20px;
    border-radius: 14px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    margin-bottom: 25px;
}

.table-premium thead {
    background: #1c1f26;
    color: white;
}

.table-premium tbody tr:nth-child(even) {
    background: #f0f2ff;
}

.table-premium td, .table-premium th {
    padding: 14px;
}
</style>

</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">

<h2 class="fw-bold mb-3">Bitácora del Sistema</h2>
<p class="text-muted">Registro de todas las acciones realizadas por los usuarios.</p>

<div class="filter-card">
<form method="GET">
    <div class="row g-3">

        <div class="col-md-4">
            <input type="text" name="search" class="form-control"
                   placeholder="Buscar por usuario, acción, detalle o fecha..."
                   value="<?= htmlspecialchars($search) ?>">
        </div>

        <div class="col-md-3">
            <input type="date" name="fecha" class="form-control"
                   value="<?= htmlspecialchars($filtro_fecha) ?>">
        </div>

        <div class="col-md-3">
            <select name="usuario" class="form-select">
                <option value="">Todos los usuarios</option>
                <?php while($u = $usuarios_filtro->fetch_assoc()): ?>
                <option value="<?= $u['id_usuario'] ?>"
                    <?= ($filtro_usuario == $u['id_usuario']) ? 'selected' : '' ?>>
                    <?= $u['nombre'] . " " . $u['apellido'] ?>
                </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="col-md-2 d-grid">
            <button class="btn btn-dark"><i class="bi bi-search"></i> Buscar</button>
            <a href="bitacora.php" class="btn btn-outline-secondary mt-2">Limpiar</a>
        </div>

    </div>
</form>
</div>

<div class="table-responsive shadow-sm">
<table class="table table-premium table-bordered">
    <thead>
        <tr>
            <th>Usuario</th>
            <th>Acción</th>
            <th>Detalle</th>
            <th>Fecha</th>
        </tr>
    </thead>

    <tbody>
        <?php while ($b = $bitacora->fetch_assoc()): ?>
        <tr>
            <td><?= $b['nombre'] . " " . $b['apellido'] ?></td>
            <td><?= $b['accion'] ?></td>
            <td><?= $b['detalle'] ?></td>
            <td><?= $b['fecha_accion'] ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
</div>

</div>

</body>
</html>
