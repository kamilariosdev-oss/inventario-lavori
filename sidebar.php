<?php 
if (!isset($active)) $active = "";
?>

<link rel="stylesheet" href="css/sidebar.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

<!-- Botón hamburguesa -->
<button id="menu-toggle" class="menu-btn">
    <i class="bi bi-list"></i>
</button>

<!-- Sidebar -->
<aside id="sidebar" class="sidebar">

    <div class="logo-container">
        <img src="img/logo.png" class="logo-img">
        <h3 class="brand">LAVORI S.A. DE C.V.</h3>
    </div>

    <nav class="nav">
        <a class="nav-item <?= $active == 'dashboard' ? 'active' : '' ?>" href="dashboard.php">
            <i class="bi bi-speedometer2"></i><span>Dashboard</span>
        </a>

        <a class="nav-item <?= $active == 'materiales' ? 'active' : '' ?>" href="materiales.php">
            <i class="bi bi-box-seam"></i><span>Materiales</span>
        </a>

        <a class="nav-item <?= $active == 'categorias' ? 'active' : '' ?>" href="categorias.php">
            <i class="bi bi-tags"></i><span>Categorías</span>
        </a>

        <a class="nav-item <?= $active == 'entradas' ? 'active' : '' ?>" href="entradas.php">
            <i class="bi bi-arrow-down-circle"></i><span>Entradas</span>
        </a>

        <a class="nav-item <?= $active == 'salidas' ? 'active' : '' ?>" href="salidas.php">
            <i class="bi bi-arrow-up-circle"></i><span>Salidas</span>
        </a>

        <a class="nav-item <?= $active == 'bitacora' ? 'active' : '' ?>" href="bitacora.php">
            <i class="bi bi-journal-text"></i><span>Bitácora</span>
        </a>

        <a class="nav-item <?= $active == 'usuarios' ? 'active' : '' ?>" href="usuarios.php">
            <i class="bi bi-people"></i><span>Usuarios</span>
        </a>

        <a class="nav-item <?= $active == 'reportes' ? 'active' : '' ?>" href="reportes.php">
            <i class="bi bi-bar-chart-line"></i><span>Reportes</span>
        </a>
    </nav>

<div class="sidebar-bottom">
    <a href="logout.php" class="nav-item logout">
        <i class="bi bi-box-arrow-right"></i>
        <span>Cerrar sesión</span>
    </a>
</div>

</aside>

<script>
document.getElementById("menu-toggle").onclick = function () {
    document.getElementById("sidebar").classList.toggle("active");
    document.querySelector(".content").classList.toggle("expanded");
};
</script>
