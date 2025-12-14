<?php
session_start();
require 'db.php';
require 'seguridad.php';

// --- Recibir filtros ---
$fecha_desde = $_GET['fecha_desde'] ?? '';
$fecha_hasta = $_GET['fecha_hasta'] ?? '';
$tipo        = $_GET['tipo'] ?? '';
$categoria   = $_GET['categoria'] ?? '';
$usuario     = $_GET['usuario'] ?? '';
$material    = $_GET['material'] ?? '';

$where = " WHERE 1=1 ";

if ($fecha_desde != '' && $fecha_hasta != '') {
    $where .= " AND DATE(mv.fecha_movimiento) BETWEEN '$fecha_desde' AND '$fecha_hasta' ";
}

if ($tipo != '') {
    $where .= " AND mv.tipo_movimiento = '$tipo' ";
}

if ($categoria != '') {
    $where .= " AND m.categoria = $categoria ";
}

if ($usuario != '') {
    $where .= " AND mv.id_usuario = $usuario ";
}

if ($material != '') {
    $where .= " AND mv.id_material = $material ";
}

// --- Consulta para exportación ---
$sql = "
SELECT 
    mv.fecha_movimiento,
    mv.tipo_movimiento,
    mv.cantidad,
    mv.descripcion,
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

$res = $conn->query($sql);

// --- ENCABEZADOS PARA FORZAR DESCARGA ---
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=reporte_inventario.xls");
header("Pragma: no-cache");
header("Expires: 0");

// --- COMIENZA TABLA EXCEL ---
echo "<table border='1'>";
echo "<tr style='font-weight:bold; background:#d9d9d9'>
        <td>Fecha</td>
        <td>Tipo</td>
        <td>Material</td>
        <td>Categoría</td>
        <td>Cantidad</td>
        <td>Unidad</td>
        <td>Usuario</td>
        <td>Descripción</td>
      </tr>";

while ($row = $res->fetch_assoc()) {
    echo "<tr>
            <td>{$row['fecha_movimiento']}</td>
            <td>{$row['tipo_movimiento']}</td>
            <td>{$row['nombre_material']}</td>
            <td>{$row['categoria_nombre']}</td>
            <td>{$row['cantidad']}</td>
            <td>{$row['unidad_medida']}</td>
            <td>{$row['usuario_nombre']} {$row['usuario_apellido']}</td>
            <td>{$row['descripcion']}</td>
          </tr>";
}

echo "</table>";
exit;
?>
