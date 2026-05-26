<?php
// Detecta qual página está ativa
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<aside class="admin-sidebar">
    <h5><i class="bi bi-lightning-charge-fill"></i> Admin Panel</h5>

    <nav class="d-flex flex-column">
        <a href="admin.php" class="nav-link <?= $currentPage === 'admin.php' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="users.php" class="nav-link <?= $currentPage === 'users.php' ? 'active' : '' ?>">
            <i class="bi bi-people-fill"></i> Utilizadores
        </a>
        <a href="products.php" class="nav-link <?= $currentPage === 'products.php' ? 'active' : '' ?>">
            <i class="bi bi-box-seam-fill"></i> Produtos
        </a>
        <a href="orders.php" class="nav-link <?= $currentPage === 'orders.php' ? 'active' : '' ?>">
            <i class="bi bi-bag-fill"></i> Encomendas
        </a>

        <hr style="border-color:rgba(255,215,0,0.2); margin: 1rem 0;">

        <a href="../index.php" class="nav-link">
            <i class="bi bi-house-fill"></i> Ver Site
        </a>
        <a href="../logout.php" class="nav-link" style="color:rgba(255,100,100,0.8);">
            <i class="bi bi-box-arrow-left"></i> Sair
        </a>
    </nav>
</aside>