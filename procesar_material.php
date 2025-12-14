$categoria = $_POST['categoria'];

$sql = "INSERT INTO materiales 
(nombre, marca, medida, descripcion, categoria, unidad, cantidad_actual, cantidad_minima, ubicacion, seccion, fecha_registro)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssiiis", $nombre, $marca, $medida, $descripcion, $categoria, $unidad, $cantidad_actual, $cantidad_minima, $ubicacion, $seccion);
$stmt->execute();
