<?php
$pageTitle = 'Painel Admin';
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdmin();

$totalUsers    = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
$totalProducts = $conn->query("SELECT COUNT(*) as c FROM products")->fetch_assoc()['c'];
$totalOrders   = $conn->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc()['c'];
$totalRevenue  = $conn->query("SELECT SUM(total) as s FROM orders WHERE status='completed'")->fetch_assoc()['s'] ?? 0;
$pendingOrders = $conn->query("SELECT COUNT(*) as c FROM orders WHERE status='pending'")->fetch_assoc()['c'];

$recentOrders = $conn->query("
    SELECT o.*, u.username 
    FROM orders o 
    JOIN users u ON u.id = o.user_id 
    ORDER BY o.order_date DESC LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

require_once '../includes/header.php';
?>

<div class="admin-layout">
    <?php include 'sidebar.php'; ?>

    <div class="admin-content">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h2 style="font-family:'Bebas Neue',sans-serif; font-size:2.2rem; letter-spacing:2px; color:var(--azul); margin:0;">Dashboard</h2>
                <p style="color:#aaa; margin:0; font-size:0.9rem;">Bem-vindo, <?= htmlspecialchars($_SESSION['username']) ?>!</p>
            </div>
            <span style="font-size:0.85rem; color:#aaa;"><i class="bi bi-clock"></i> <?= date('d/m/Y H:i') ?></span>
        </div>

        <!-- ESTATÍSTICAS -->
        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="admin-stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-label">Utilizadores</div>
                            <div class="stat-number"><?= $totalUsers ?></div>
                        </div>
                        <i class="bi bi-people-fill stat-icon" style="color:var(--azul);"></i>
                    </div>
                    <a href="users.php" style="font-size:0.8rem; color:var(--azul); font-weight:700; text-decoration:none;">Ver todos <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="admin-stat-card" style="border-top-color:var(--verde);">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-label">Produtos</div>
                            <div class="stat-number" style="color:var(--verde);"><?= $totalProducts ?></div>
                        </div>
                        <i class="bi bi-box-seam-fill stat-icon" style="color:var(--verde);"></i>
                    </div>
                    <a href="products.php" style="font-size:0.8rem; color:var(--verde); font-weight:700; text-decoration:none;">Ver todos <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="admin-stat-card" style="border-top-color:var(--roxo);">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-label">Encomendas</div>
                            <div class="stat-number" style="color:var(--roxo);"><?= $totalOrders ?></div>
                        </div>
                        <i class="bi bi-bag-fill stat-icon" style="color:var(--roxo);"></i>
                    </div>
                    <a href="orders.php" style="font-size:0.8rem; color:var(--roxo); font-weight:700; text-decoration:none;"><?= $pendingOrders ?> pendente(s) <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="admin-stat-card" style="border-top-color:var(--verde);">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-label">Receita Total</div>
                            <div class="stat-number" style="color:var(--verde); font-size:1.8rem;">R$ <?= number_format($totalRevenue, 2, ',', '.') ?></div>
                        </div>
                        <i class="bi bi-currency-dollar stat-icon" style="color:var(--verde);"></i>
                    </div>
                    <span style="font-size:0.8rem; color:#aaa;">Encomendas concluídas</span>
                </div>
            </div>
        </div>

        <!-- ÚLTIMAS ENCOMENDAS -->
        <div class="admin-table">
            <div style="padding:1.2rem 1.5rem; border-bottom:1px solid #f0f0f0; display:flex; justify-content:space-between; align-items:center;">
                <h5 class="mb-0 fw-bold">Últimas Encomendas</h5>
                <a href="orders.php" style="font-size:0.85rem; color:var(--azul); font-weight:700; text-decoration:none;">Ver todas <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Utilizador</th>
                            <th>Data</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentOrders)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Nenhuma encomenda ainda</td></tr>
                        <?php else: ?>
                        <?php foreach ($recentOrders as $order): ?>
                        <tr>
                            <td><strong>#<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></strong></td>
                            <td><i class="bi bi-person-circle text-muted me-1"></i><?= htmlspecialchars($order['username']) ?></td>
                            <td style="font-size:0.85rem; color:#aaa;"><?= date('d/m/Y H:i', strtotime($order['order_date'])) ?></td>
                            <td><strong style="color:var(--laranja);">R$ <?= number_format($order['total'], 2, ',', '.') ?></strong></td>
                            <td>
                                <?php if ($order['status'] === 'completed'): ?>
                                    <span class="badge-completed">✅ Concluída</span>
                                <?php else: ?>
                                    <span class="badge-pending">⏳ Pendente</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="orders.php?mark=<?= $order['id'] ?>" class="btn-admin-success" style="font-size:0.78rem; padding:4px 10px; text-decoration:none;">
                                    <i class="bi bi-check2"></i> Processar
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>