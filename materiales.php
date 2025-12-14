<?php
session_start();
require 'db.php';
require 'seguridad.php';

// CONSULTA ESTADÍSTICAS
$total_materiales = $conn->query("SELECT COUNT(*) AS total FROM materiales")->fetch_assoc()['total'];

$stock_bajo = $conn->query("
    SELECT COUNT(*) AS bajas 
    FROM materiales 
    WHERE cantidad_actual <= cantidad_minima
")->fetch_assoc()['bajas'];

// CONSULTA PRINCIPAL
$sql = "
SELECT m.*, c.nombre AS categoria_nombre
FROM materiales m
LEFT JOIN categorias c ON m.categoria = c.id_categoria
ORDER BY m.nombre_material ASC
";

$materiales = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head> <link rel="icon" type="image/png" href="img/logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/estilos_premium.css">

<meta charset="UTF-8">
<title>Gestión de Materiales</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
    @media (max-width: 768px) {
    #sidebar {
        position: absolute;
        left: -260px;
        transition: left .3s;
    }

    #sidebar.active {
        left: 0;
    }

.content {
    margin-left: 260px !important;
    padding: 30px;
    font-family: 'Poppins', sans-serif;
}
}



body {
    font-family: 'Poppins', sans-serif;
    background: #f6f7fb;
}

.table thead {
    background: #000;
    color: white;
}

.badge-bajo {
    background: #ffb3b3;
    color: #c70000;
    padding: 6px 12px;
    border-radius: 8px;
}

.badge-ok {
    background: #c6ffc6;
    color: #0b7a0b;
    padding: 6px 12px;
    border-radius: 8px;
}

.btn-accion {
    border-radius: 8px;
    padding: 6px 10px;
}

.table-premium tbody tr:hover {
    background: #f1f5ff;
}

.table-premium td {
    vertical-align: middle;
}

.btn-sm {
    margin-right: 4px;
}

</style>

</head>

<body>
<?php $active = "materiales"; ?>
<?php include 'sidebar.php'; ?>

<div class="content">

    <h2>Gestión de Materiales</h2>

    <!-- CARDS SUPERIORES -->
    <div class="row g-4 my-3">

        <div class="col-md-3">
            <div class="card p-3 text-center shadow">
                <h5>Total de materiales</h5>
                <h2><?= $total_materiales ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 text-center shadow">
                <h5>Stock bajo</h5>
                <h2><?= $stock_bajo ?></h2>
            </div>
        </div>

    </div>

    <!-- BUSCADOR Y BOTÓN -->
    <div class="d-flex justify-content-between mb-3">
<input id="buscar" type="text" class="form-control w-50 shadow-sm"
placeholder="Buscar por nombre, marca, categoría, ubicación o sección…">
        <a href="agregar_material.php" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Nuevo Material
        </a>

        <a href="reporte_stock_bajo.php" class="btn btn-outline-primary" target="_blank">
    <i class="bi bi-filetype-pdf"></i> Exportar Stock Bajo
</a>

<a href="reporte_materiales.php" target="_blank" class="btn btn-danger">
    <i class="bi bi-file-earmark-pdf"></i> Exportar PDF
</a>


    </div>



    <!-- TABLA -->
    <div class="table-responsive">
<table class="table table-premium table-bordered">
    <thead class="table-light">
        <tr>
            <th>Nombre</th>
            <th>Marca</th>
            <th>Cantidad</th>
            <th>Unidad / Medida</th>
            <th>Descripción</th>
            <th>Categoría</th>
            <th>Mínima existente</th>
            <th>Ubicación</th>
            <th>Sección</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        <?php while ($m = $materiales->fetch_assoc()): ?>

        <tr>
            <td><?= htmlspecialchars($m['nombre_material']) ?></td>
            <td><?= $m['marca'] ?: 'Pendiente' ?></td>
            <td><?= $m['cantidad_actual'] ?></td>
            <td><?= $m['unidad_medida'] ?: 'Pendiente' ?></td>
            <td><?= $m['descripcion'] ?: 'Pendiente' ?></td>

            <!-- CATEGORÍA CORRECTA -->
<td><?= $m['categoria_nombre'] ?></td>

            <td><?= $m['cantidad_minima'] ?></td>
            <td><?= $m['ubicacion'] ?: 'Pendiente' ?></td>
            <td><?= $m['seccion'] ?: 'Pendiente' ?></td>

            <!-- ESTADO (Alto / Bajo) -->
            <td>
                <?php if ($m['cantidad_actual'] <= $m['cantidad_minima']): ?>
                    <span class="badge bg-danger">Bajo</span>
                <?php else: ?>
                    <span class="badge bg-success">OK</span>
                <?php endif; ?>
            </td>

            <td>
                <button 
    type="button"
    class="btn btn-sm btn-primary btn-ver-material"
    data-nombre="<?= htmlspecialchars($m['nombre_material']) ?>"
    data-marca="<?= htmlspecialchars($m['marca']) ?>"
    data-descripcion="<?= htmlspecialchars($m['descripcion']) ?>"
    data-unidad="<?= htmlspecialchars($m['unidad_medida']) ?>"
    data-foto="<?= htmlspecialchars($m['foto']) ?>"
>
    <i class="bi bi-eye"></i>
</button>

                <a href="editar_material.php?id=<?= $m['id_material'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                <a href="eliminar_material.php?id=<?= $m['id_material'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar material?')"><i class="bi bi-trash"></i></a>
            </td>
        </tr>

        <?php endwhile; ?>
    </tbody>
</table>

    </div>

</div>
<script>
    
document.getElementById("buscar").addEventListener("keyup", function() {
    let filtro = this.value.toLowerCase();
    let filas = document.querySelectorAll("table tbody tr");

    filas.forEach(fila => {
        let textoFila = fila.innerText.toLowerCase();
        fila.style.display = textoFila.includes(filtro) ? "" : "none";
    });
});
</script>
<script>
document.querySelectorAll('.btn-ver-material').forEach(btn => {
    btn.addEventListener('click', () => {

        document.getElementById('modalTitulo').innerText = btn.dataset.nombre;
        document.getElementById('modalMarca').innerText = btn.dataset.marca || 'Pendiente';
        document.getElementById('modalUnidad').innerText = btn.dataset.unidad || 'Pendiente';
        document.getElementById('modalDescripcion').innerText = btn.dataset.descripcion || 'Pendiente';

        const foto = btn.dataset.foto;
        document.getElementById('modalFoto').src = foto 
            ? 'uploads/materiales/' + foto 
            : 'img/no-image.png';

        new bootstrap.Modal(document.getElementById('modalMaterial')).show();
    });
});
</script>

<!-- MODAL VER MATERIAL -->
<div class="modal fade" id="modalMaterial" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="modalTitulo"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body text-center">
        <img 
          id="modalFoto"
          src=""
          class="img-fluid rounded mb-3"
          style="max-height:350px"
        >

        <p><strong>Marca:</strong> <span id="modalMarca"></span></p>
        <p><strong>Unidad:</strong> <span id="modalUnidad"></span></p>
        <p><strong>Descripción:</strong></p>
        <p id="modalDescripcion"></p>
      </div>

    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
