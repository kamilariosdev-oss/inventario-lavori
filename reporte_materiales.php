<?php
require 'db.php';
require 'dompdf/vendor/autoload.php';

use Dompdf\Dompdf;

// ===============================
// 1. CONSULTAR MATERIALES
// ===============================
$sql = "
SELECT m.*, c.nombre AS categoria_nombre
FROM materiales m
LEFT JOIN categorias c ON m.categoria = c.id_categoria
ORDER BY m.nombre_material ASC
";
$result = $conn->query($sql);

// ===============================
// 2. PREPARAR LOGO
// ===============================
$logo_path = realpath("img/logo.png");
$logo_base64 = "";

if ($logo_path && file_exists($logo_path)) {
    $logo_data = file_get_contents($logo_path);
    $logo_base64 = 'data:image/png;base64,' . base64_encode($logo_data);
}

// ===============================
// 3. INICIO DEL HTML
// ===============================
$html = '
<html>
<head>
<meta charset="UTF-8">
<style>
@page {
    margin: 25px;
}

body {
    font-family: Helvetica, Arial, sans-serif;
    color: #333;
}

/* TÍTULOS */
.titulo {
    text-align: center;
    font-size: 26px;
    font-weight: bold;
    color: #1f3c88;
    margin-bottom: 5px;
}

.subtitulo {
    text-align: center;
    font-size: 13px;
    color: #666;
    margin-bottom: 20px;
}

/* LOGO */
.logo {
    width: 120px;
    display: block;
    margin: 0 auto 10px auto;
}

/* TABLA */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
    font-size: 12px;
}

th {
    background: #1f3c88;
    color: white;
    padding: 8px;
    font-size: 13px;
    border: 1px solid #162a63;
}

td {
    border: 1px solid #ddd;
    padding: 7px;
}

tr:nth-child(even) {
    background: #f2f5ff;
}

/* ESTADOS */
.bajo { color: #d90429; font-weight: bold; }
.ok { color: #2e8b57; font-weight: bold; }

/* FOOTER */
.footer {
    margin-top: 25px;
    text-align: center;
    font-size: 11px;
    color: #555;
}
</style>
</head>

<body>';

// LOGO
if ($logo_base64 !== "") {
    $html .= '<img src="'.$logo_base64.'" class="logo">';
}

// TITULOS
$html .= '
<div class="titulo">Reporte General de Materiales</div>
<div class="subtitulo">Generado automáticamente por el Sistema de Inventario LAVORI S.A. DE C.V.</div>
';

// ===============================
// 4. TABLA DE DATOS
// ===============================
$html .= '
<table>
<tr>
    <th>Material</th>
    <th>Marca</th>
    <th>Unidad</th>
    <th>Descripción</th>
    <th>Categoría</th>
    <th>Cantidad</th>
    <th>Mínima</th>
    <th>Ubicación</th>
    <th>Sección</th>
    <th>Estado</th>
</tr>
';

while ($row = $result->fetch_assoc()) {

    $estado = ($row['cantidad_actual'] <= $row['cantidad_minima'])
        ? "<span class='bajo'>Bajo</span>"
        : "<span class='ok'>OK</span>";

    $html .= "
    <tr>
        <td>{$row['nombre_material']}</td>
        <td>{$row['marca']}</td>
        <td>{$row['unidad_medida']}</td>
        <td>{$row['descripcion']}</td>
        <td>{$row['categoria_nombre']}</td>
        <td>{$row['cantidad_actual']}</td>
        <td>{$row['cantidad_minima']}</td>
        <td>{$row['ubicacion']}</td>
        <td>{$row['seccion']}</td>
        <td>$estado</td>
    </tr>";
}

$html .= '
</table>

<div class="footer">
    Reporte generado el '.date("d/m/Y H:i").'
    — CONSTRUCTORA LAVORI S.A. DE C.V.
</div>

</body>
</html>
';

// ===============================
// 5. GENERAR PDF
// ===============================
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper("A4", "landscape"); // Horizontal para que quepa mejor
$dompdf->render();

// Mostrar en nueva pestaña
$dompdf->stream("reporte_materiales.pdf", ["Attachment" => false]);
?>

