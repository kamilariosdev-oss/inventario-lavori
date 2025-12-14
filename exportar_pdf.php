<?php
session_start();
require 'db.php';
require 'seguridad.php';

require_once 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// 1) Configurar opciones de Dompdf
$options = new Options();
$options->set('chroot', __DIR__);          // base de archivos = carpeta del proyecto
$options->set('isRemoteEnabled', true);    // por si usamos algo remoto después

$dompdf = new Dompdf($options);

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

// Consulta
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

$resultado = $conn->query($sql);

// Construcción del HTML del PDF
$html = "
<style>
body { font-family: 'Poppins', sans-serif; }
table { width: 100%; border-collapse: collapse; margin-top: 15px; }
th, td { border: 1px solid #777; padding: 8px; font-size: 11px; }
th { background: #2e86de; color: white; }
h2 { text-align: center; margin-bottom:5px; }
.logo { text-align:center; margin-bottom:10px; }
.subtitulo { text-align:center; font-size:12px; color:#555; }
</style>

<div class='logo'>
    <img src='img/logo.png' width='130'>
</div>

<h2>Reporte de Movimientos de Inventario</h2>
<div class='subtitulo'>
    Rango: " . ($fecha_desde ?: 'Inicio') . " al " . ($fecha_hasta ?: 'Hoy') . "
</div>

<table>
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
";

while ($row = $resultado->fetch_assoc()) {
    $html .= "
    <tr>
        <td>{$row['fecha_movimiento']}</td>
        <td>{$row['tipo_movimiento']}</td>
        <td>{$row['nombre_material']}</td>
        <td>{$row['categoria_nombre']}</td>
        <td>{$row['cantidad']}</td>
        <td>{$row['unidad_medida']}</td>
        <td>{$row['usuario_nombre']} {$row['usuario_apellido']}</td>
        <td>{$row['descripcion']}</td>
    </tr>
    ";
}

$html .= "</table>";

// Cargar HTML
$dompdf->loadHtml($html);

// Configurar papel horizontal (A4)
$dompdf->setPaper('A4', 'landscape');

// Renderizar
$dompdf->render();

// Descargar
$dompdf->stream("Reporte_Inventario.pdf", ["Attachment" => true]);
exit;
?>
