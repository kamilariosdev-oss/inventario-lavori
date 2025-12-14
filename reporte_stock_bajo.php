<?php
require 'db.php';
require 'dompdf/vendor/autoload.php';

use Dompdf\Dompdf;

// 📌 Convertir logo a Base64 para asegurar que sí aparezca
$logo_path = "img/logo.png";

if (file_exists($logo_path)) {
    $logo_data = base64_encode(file_get_contents($logo_path));
    $logo_src = "data:image/png;base64," . $logo_data;
} else {
    $logo_src = "";  // evita error si falta el archivo
}

// CONSULTA DE STOCK BAJO
$sql = "
SELECT m.*, c.nombre AS categoria_nombre
FROM materiales m
LEFT JOIN categorias c ON m.categoria = c.id_categoria
WHERE m.cantidad_actual <= m.cantidad_minima
ORDER BY m.nombre_material ASC
";
$result = $conn->query($sql);

// HTML PREMIUM
$html = '
<html>
<head>
<style>
body {
    font-family: Poppins, Arial, sans-serif;
    background: #ffffff;
    padding: 20px 40px;
    color: #333;
}

.titulo {
    text-align: center;
    font-size: 28px;
    font-weight: 700;
    color: #2a4d8f;
    margin-bottom: 5px;
}

.subtitulo {
    text-align: center;
    font-size: 14px;
    color: #777;
    margin-bottom: 25px;
}

.logo {
    width: 140px;
    margin: 0 auto 10px;
    display: block;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th {
    background: #2a4d8f;
    color: white;
    padding: 10px;
}

td {
    padding: 8px;
    border-bottom: 1px solid #eee;
    font-size: 12px;
}

tr:nth-child(even) {
    background: #f4f7ff;
}

.footer {
    margin-top: 25px;
    text-align: center;
    font-size: 11px;
    color: #777;
}
</style>
</head>

<body>';

if ($logo_src !== "") {
    $html .= '<img src="'.$logo_src.'" class="logo">';
}

$html .= '
<div class="titulo">Reporte de Materiales con Stock Bajo</div>
<div class="subtitulo">Generado automáticamente por el Sistema de Inventario Lavori</div>

<table>
<tr>
    <th>Material</th>
    <th>Categoría</th>
    <th>Cantidad</th>
    <th>Mínima</th>
    <th>Ubicación</th>
    <th>Sección</th>
</tr>
';

while ($row = $result->fetch_assoc()) {
    $html .= "
    <tr>
        <td>{$row['nombre_material']}</td>
        <td>{$row['categoria_nombre']}</td>
        <td>{$row['cantidad_actual']}</td>
        <td>{$row['cantidad_minima']}</td>
        <td>{$row['ubicacion']}</td>
        <td>{$row['seccion']}</td>
    </tr>";
}

$html .= '
</table>

<div class="footer">
    Reporte generado el '.date("d/m/Y H:i").' — Lavori Constructora
</div>

</body>
</html>
';

// DOMPDF
$dompdf = new Dompdf();
$dompdf->set_option('isRemoteEnabled', true);
$dompdf->loadHtml($html);
$dompdf->setPaper("A4", "portrait");
$dompdf->render();
$dompdf->stream("stock_bajo.pdf", ["Attachment" => false]);
