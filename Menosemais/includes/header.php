<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/auth.php';

// Determinar se estamos numa subpasta (admin)
$base = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? '../' : '';

// Contar itens no carrinho
$cartCount = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += $item['quantity'];
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Site oficial do grupo de pagode Menos é Mais - Músicas, shows, loja oficial e muito mais!">
    <meta name="keywords" content="Menos é Mais, pagode, samba, música brasileira, grupo de pagode">
    <title><?= isset($pageTitle) ? $pageTitle . ' | Menos é Mais' : 'Menos é Mais - Grupo de Pagode' ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Nunito:wght@400;600;700;800&family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= $base ?>css/style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand" href="<?= $base ?>index.php">
            <span class="brand-logo">Menos é Mais</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base ?>index.php"><i class="bi bi-house-fill"></i> Início</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base ?>sobre.php"><i class="bi bi-people-fill"></i> Sobre</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base ?>albuns.php"><i class="bi bi-music-note-beamed"></i> Álbuns</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base ?>tour.php"><i class="bi bi-geo-alt-fill"></i> Tour</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base ?>loja.php"><i class="bi bi-shop"></i> Loja</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base ?>contactos.php"><i class="bi bi-envelope-fill"></i> Contactos</a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <!-- Carrinho -->
                <li class="nav-item">
                    <a class="nav-link cart-btn" href="<?= $base ?>cart.php">
                        <i class="bi bi-cart-fill"></i>
                        <?php if ($cartCount > 0): ?>
                            <span class="badge bg-warning text-dark"><?= $cartCount ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                        <li class="nav-item">
                            <a class="nav-link btn-nav-admin" href="<?= $base ?>admin/admin.php">
                                <i class="bi bi-shield-fill"></i> Admin
                            </a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle user-dropdown-btn" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['username']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end navbar-dropdown-custom">
                            <li>
                                <a class="dropdown-item" href="<?= $base ?>profile.php">
                                    <i class="bi bi-person-fill me-2" style="color:var(--amarelo);"></i> Perfil
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="<?= $base ?>logout.php">
                                    <i class="bi bi-box-arrow-right me-2"></i> Sair
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link btn-nav-login" href="<?= $base ?>login.php">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn-nav-register" href="<?= $base ?>register.php">
                            <i class="bi bi-person-plus-fill"></i> Registar
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>