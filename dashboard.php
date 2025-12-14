<?php
session_start();
require 'db.php';
$active = "dashboard";
require 'seguridad.php';

// --- CONSULTAS DEL DASHBOARD --- 
$total_materiales = $conn->query("SELECT COUNT(*) AS total FROM materiales")->fetch_assoc()['total'];
$existencias_bajas = $conn->query("SELECT COUNT(*) AS bajas FROM materiales WHERE cantidad_actual <= cantidad_minima")->fetch_assoc()['bajas'];
$entradas_hoy = $conn->query("SELECT COUNT(*) AS total FROM movimiento WHERE tipo_movimiento='entrada' AND DATE(fecha_movimiento)=CURDATE()")->fetch_assoc()['total'];
$salidas_hoy = $conn->query("SELECT COUNT(*) AS total FROM movimiento WHERE tipo_movimiento='salida' AND DATE(fecha_movimiento)=CURDATE()")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="es">
<head> <link rel="icon" type="image/png" href="img/logo.png">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/estilos_premium.css">
<meta charset="UTF-8">
<title>Dashboard - Inventario Lavori</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
/* ======== AJUSTE GENERAL ======== */
body {
    font-family: 'Poppins', sans-serif;
    background: #f5f6fb;
    margin: 0;
    padding: 0;
}

.content {
    margin-left: 260px;
    padding: 35px;
    transition: .3s ease;
}

#sidebar.active ~ .content {
    margin-left: 90px;
}

/* ======== TITULO ======== */
h2 {
    font-weight: 700;
    color: #1d1d1d;
    margin-bottom: 25px;
}

/* ======== TARJETAS PREMIUM ======== */
.card-box {
    background: white;
    padding: 25px;
    border-radius: 18px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.08);
    transition: .25s ease;
    color: #fff;
    height: 135px;
}

.card-box:hover {
    transform: translateY(-4px);
    box-shadow: 0 6px 20px rgba(255, 252, 252, 0.12);
}

.card-blue { background: linear-gradient(135deg,#007bff,#005ad1); }
.card-teal { background: linear-gradient(135deg,#17a2b8,#0f7c8c); }
.card-green { background: linear-gradient(135deg,#28a745,#1d7a34); }
.card-yellow { background: linear-gradient(135deg,#ffc107,#e0a600); }

/* Num grande */
.card-box h2 {
    font-size: 40px;
    font-weight: 700;
    margin-top: 10px;
}

/* Ajustes responsive */
@media(max-width: 768px){
    .content {
        margin-left: 0 !important;
        padding: 25px;
    }
}
</style>

</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">

    <h2>Panel principal</h2>

    <div class="row g-4">

        <div class="col-md-3 col-6">
            <div class="card-box card-blue">
                Total materiales
                <h2><?= $total_materiales ?></h2>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card-box card-teal">
                Existencias bajas
                <h2><?= $existencias_bajas ?></h2>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card-box card-green">
                Entradas hoy
                <h2><?= $entradas_hoy ?></h2>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card-box card-yellow">
                Salidas hoy
                <h2><?= $salidas_hoy ?></h2>
            </div>
        </div>

    </div>

</div>

</body>
</html>
