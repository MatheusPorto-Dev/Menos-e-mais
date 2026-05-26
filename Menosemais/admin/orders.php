<?php
$pageTitle = 'Encomendas';
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdmin();

// Marcar como processada
if (isset($_GET['mark'])) {
    $mark_id = intval($_GET['mark']);
    $conn->query("UPDATE orders SET status='completed' WHERE id = $mark_id");
    header('Location: orders.php');
    exit();
}

$orders = $conn->query("
    SELECT o.*, u.username 
    FROM orders o 
    JOIN users u ON u.id = o.user_id 
    ORDER BY o.order_date DESC
")->fetch_all(MYSQLI_ASSOC);

require_once '../includes/header.php';
?>

<div class="admin-layout">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="mb-4">
            <h2 style="font-family:'Bebas Neue',sans-serif; font-size:2.2rem; letter-spacing:2px; color:var(--azul); margin:0;">Encomendas</h2>
            <p style="color:#aaa; margin:0; font-size:0.9rem;"><?= count($orders) ?> encomenda(s) no total</p>
        </div>

        <div class="admin-table">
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
                        <?php if (empty($orders)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Nenhuma encomenda ainda</td></tr>
                        <?php else: ?>
                        <?php foreach ($orders as $order): ?>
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
                                <?php if ($order['status'] === 'pending'): ?>
                                <a href="orders.php?mark=<?= $order['id'] ?>" class="btn-admin-success"
                                   style="text-decoration:none; font-size:0.78rem; padding:4px 10px;"
                                   onclick="return confirm('Marcar como processada?')">
                                    <i class="bi bi-check2"></i> Processar
                                </a>
                                <?php else: ?>
                                <span style="color:#aaa; font-size:0.82rem;">Concluída</span>
                                <?php endif; ?>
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