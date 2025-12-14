<?php
session_start();
require 'db.php';
require 'seguridad.php';

$active = "reportes";

// 1) OBTENER OPCIONES PARA LOS FILTROS
$categorias = $conn->query("SELECT id_categoria, nombre FROM categorias WHERE estado='activa' ORDER BY nombre");
$usuarios   = $conn->query("SELECT id_usuario, nombre, apellido FROM usuario WHERE estado='Activo' ORDER BY nombre");
$materiales = $conn->query("SELECT id_material, nombre_material FROM materiales ORDER BY nombre_material");

// 2) LEER FILTROS (GET)
$fecha_hoy = date('Y-m-d');
$fecha_inicio_mes = date('Y-m-01');

$fecha_desde = $_GET['fecha_desde'] ?? $fecha_inicio_mes;
$fecha_hasta = $_GET['fecha_hasta'] ?? $fecha_hoy;
$tipo        = $_GET['tipo']        ?? ''; // entrada / salida / vacío = ambos
$id_cat      = $_GET['categoria']   ?? '';
$id_user     = $_GET['usuario']     ?? '';
$id_mat      = $_GET['material']    ?? '';

// 3) ARMAR CONSULTA DINÁMICA
$where = " WHERE 1=1 ";

// Rango de fechas
if ($fecha_desde !== '' && $fecha_hasta !== '') {
    $fd = $conn->real_escape_string($fecha_desde);
    $fh = $conn->real_escape_string($fecha_hasta);
    $where .= " AND DATE(mv.fecha_movimiento) BETWEEN '$fd' AND '$fh' ";
}

// Tipo movimiento
if ($tipo === 'entrada' || $tipo === 'salida') {
    $tipo_esc = $conn->real_escape_string($tipo);
    $where .= " AND mv.tipo_movimiento = '$tipo_esc' ";
}

// Categoría
if ($id_cat !== '') {
    $id_cat_int = (int)$id_cat;
    $where .= " AND m.categoria = $id_cat_int ";
}

// Usuario
if ($id_user !== '') {
    $id_user_int = (int)$id_user;
    $where .= " AND mv.id_usuario = $id_user_int ";
}

// Material
if ($id_mat !== '') {
    $id_mat_int = (int)$id_mat;
    $where .= " AND mv.id_material = $id_mat_int ";
}

// 4) CONSULTA PRINCIPAL DE MOVIMIENTOS
$sql_mov = "
    SELECT 
        mv.id_movimiento,
        mv.tipo_movimiento,
        mv.cantidad,
        mv.descripcion,
        mv.fecha_movimiento,
        m.nombre_material,
        m.unidad_medida,
        c.nombre AS categoria_nombre,
        u.nombre AS usuario_nombre,
        u.apellido AS usuario_apellido
    FROM movimiento mv
    INNER JOIN materiales m ON mv.id_material = m.id_material
    LEFT JOIN categorias c ON m.categoria = c.id_categoria
    INNER JOIN usuario u ON mv.id_usuario = u.id_usuario
    $where
    ORDER BY mv.fecha_movimiento DESC
";

$movimientos = $conn->query($sql_mov);

// 5) RESÚMENES
$sql_resumen = "
    SELECT 
        SUM(CASE WHEN mv.tipo_movimiento = 'entrada' THEN mv.cantidad ELSE 0 END) AS total_entradas,
        SUM(CASE WHEN mv.tipo_movimiento = 'salida'  THEN mv.cantidad ELSE 0 END) AS total_salidas,
        COUNT(*) AS total_registros
    FROM movimiento mv
    INNER JOIN materiales m ON mv.id_material = m.id_material
    $where
";

$resumen = $conn->query($sql_resumen)->fetch_assoc();

$total_entradas  = $resumen['total_entradas']  ?? 0;
$total_salidas   = $resumen['total_salidas']   ?? 0;
$total_registros = $resumen['total_registros'] ?? 0;

?>
<!DOCTYPE html>
<html lang="es">
<head><link rel="icon" type="image/png" href="img/logo.png">
    <meta charset="UTF-8">
    <title>Reportes - Inventario Lavori</title>

    <link rel="stylesheet" href="css/estilos_premium.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        .filtros-card {
            border-radius: 16px;
            padding: 20px;
            background: #ffffff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        .resumen-card {
            border-radius: 16px;
            padding: 18px;
            color: #fff;
            box-shadow: 0 3px 10px rgba(0,0,0,0.10);
        }
        .resumen-entradas { background: #28a745; }
        .resumen-salidas  { background: #dc3545; }
        .resumen-total    { background: #0d6efd; }
        .badge-entrada { background:#d4edda; color:#155724; }
        .badge-salida  { background:#f8d7da; color:#721c24; }
        .table thead {
            background:#000;
            color:#fff;
        }
    </style>
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">

    <h2 class="mb-4">Reportes de Movimientos</h2>

    <!-- FILTROS -->
    <div class="filtros-card">
        <form method="GET" class="row g-3 align-items-end">

            <div class="col-md-3">
                <label class="form-label">Desde:</label>
                <input type="date" name="fecha_desde" class="form-control" value="<?= htmlspecialchars($fecha_desde) ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label">Hasta:</label>
                <input type="date" name="fecha_hasta" class="form-control" value="<?= htmlspecialchars($fecha_hasta) ?>">
            </div>

            <div class="col-md-2">
                <label class="form-label">Tipo:</label>
                <select name="tipo" class="form-select">
                    <option value="">Entradas y salidas</option>
                    <option value="entrada" <?= $tipo === 'entrada' ? 'selected' : '' ?>>Sólo entradas</option>
                    <option value="salida"  <?= $tipo === 'salida'  ? 'selected' : '' ?>>Sólo salidas</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Categoría:</label>
                <select name="categoria" class="form-select">
                    <option value="">Todas</option>
                    <?php while ($c = $categorias->fetch_assoc()): ?>
                        <option value="<?= $c['id_categoria'] ?>"
                            <?= ($id_cat !== '' && $id_cat == $c['id_categoria']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['nombre']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Usuario:</label>
                <select name="usuario" class="form-select">
                    <option value="">Todos</option>
                    <?php while ($u = $usuarios->fetch_assoc()): ?>
                        <option value="<?= $u['id_usuario'] ?>"
                            <?= ($id_user !== '' && $id_user == $u['id_usuario']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($u['nombre'] . " " . $u['apellido']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Material:</label>
                <select name="material" class="form-select">
                    <option value="">Todos</option>
                    <?php while ($m = $materiales->fetch_assoc()): ?>
                        <option value="<?= $m['id_material'] ?>"
                            <?= ($id_mat !== '' && $id_mat == $m['id_material']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($m['nombre_material']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="col-md-4 text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Aplicar filtros
                </button>
                <a href="reportes.php" class="btn btn-outline-secondary"> Limpiar
                </a>

                <a href="exportar_excel.php?<?= http_build_query($_GET) ?>" 
   class="btn btn-success">
    <i class="bi bi-file-earmark-excel"></i> Exportar a Excel
</a>

<a href="exportar_pdf.php?<?= http_build_query($_GET) ?>"
   class="btn btn-danger">
    <i class="bi bi-file-earmark-pdf"></i> Exportar PDF
</a>

            </div>
        </form>
    </div>

    <!-- CARDS RESUMEN -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="resumen-card resumen-entradas">
                <h6>Entradas totales</h6>
                <h2><?= $total_entradas ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="resumen-card resumen-salidas">
                <h6>Salidas totales</h6>
                <h2><?= $total_salidas ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="resumen-card resumen-total">
                <h6>Registros encontrados</h6>
                <h2><?= $total_registros ?></h2>
            </div>
        </div>
    </div>

    <!-- TABLA DE RESULTADOS -->
    <div class="table-responsive">
        <table class="table table-bordered table-premium align-middle">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Tipo</th>
                    <th>Material</th>
                    <th>Categoría</th>
                    <th>Cantidad</th>
                    <th>Unidad</th>
                    <th>Usuario</th>
                    <th>Descripción</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($movimientos && $movimientos->num_rows > 0): ?>
                <?php while ($mv = $movimientos->fetch_assoc()): ?>
                    <tr>
                        <td><?= $mv['fecha_movimiento'] ?></td>
                        <td>
                            <?php if ($mv['tipo_movimiento'] === 'entrada'): ?>
                                <span class="badge badge-entrada">Entrada</span>
                            <?php else: ?>
                                <span class="badge badge-salida">Salida</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($mv['nombre_material']) ?></td>
                        <td><?= htmlspecialchars($mv['categoria_nombre'] ?? 'Sin categoría') ?></td>
                        <td><?= $mv['cantidad'] ?></td>
                        <td><?= htmlspecialchars($mv['unidad_medida']) ?></td>
                        <td><?= htmlspecialchars($mv['usuario_nombre'] . " " . $mv['usuario_apellido']) ?></td>
                        <td><?= htmlspecialchars($mv['descripcion']) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="text-center">No hay movimientos con los filtros seleccionados.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>

