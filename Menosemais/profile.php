<?php
$pageTitle = 'Perfil';
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireLogin();

// Buscar dados do utilizador
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Buscar encomendas do utilizador
$stmt2 = $conn->prepare("
    SELECT o.*, COUNT(oi.id) as total_items 
    FROM orders o 
    LEFT JOIN order_items oi ON oi.order_id = o.id
    WHERE o.user_id = ?
    GROUP BY o.id
    ORDER BY o.order_date DESC
");
$stmt2->bind_param("i", $_SESSION['user_id']);
$stmt2->execute();
$orders = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt2->close();

require_once 'includes/header.php';
?>

<main>
    <!-- HEADER DE PERFIL -->
    <section class="profile-header-section">
        <div class="container position-relative" style="z-index:2;">
            <div class="text-center text-white">
                <div class="profile-avatar">
                    <?= strtoupper(substr($user['username'], 0, 1)) ?>
                </div>
                <div class="profile-name"><?= htmlspecialchars($user['username']) ?></div>
                <div class="profile-badge mt-2">
                    <i class="bi bi-<?= $user['role'] === 'admin' ? 'shield-fill' : 'person-fill' ?>"></i>
                    <?= $user['role'] === 'admin' ? 'Administrador' : 'Utilizador' ?>
                </div>
                <p style="color:rgba(255,255,255,0.55); margin-top:0.5rem; font-size:0.9rem;">
                    <i class="bi bi-envelope-fill"></i> <?= htmlspecialchars($user['email']) ?>
                </p>
            </div>
        </div>
    </section>

    <section class="section-pad" style="background: var(--cinza-claro); min-height: 400px;">
        <div class="container">
            <div class="row g-4">
                <!-- INFORMAÇÕES DA CONTA -->
                <div class="col-lg-4">
                    <div class="checkout-card">
                        <h5><i class="bi bi-person-circle me-2 text-warning"></i>Dados da Conta</h5>
                        <table class="table table-sm" style="font-size:0.9rem;">
                            <tr>
                                <td class="fw-bold text-muted">Utilizador</td>
                                <td><?= htmlspecialchars($user['username']) ?></td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Email</td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Tipo</td>
                                <td>
                                    <span class="badge <?= $user['role'] === 'admin' ? 'bg-danger' : 'bg-primary' ?>">
                                        <?= ucfirst($user['role']) ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Membro desde</td>
                                <td><?= date('d/m/Y', strtotime($user['created_at'])) ?></td>
                            </tr>
                        </table>

                        <div class="d-grid gap-2 mt-3">
                            <?php if (isAdmin()): ?>
                            <a href="admin/admin.php" class="btn btn-sm" style="background:var(--roxo); color:white; border-radius:8px; font-weight:700; padding:8px;">
                                <i class="bi bi-shield-fill"></i> Área de Admin
                            </a>
                            <?php endif; ?>
                            <a href="loja.php" class="btn-primary-custom text-center" style="font-size:0.9rem; padding:9px;">
                                <i class="bi bi-shop"></i> Ir para a Loja
                            </a>
                            <a href="logout.php" class="btn btn-sm btn-outline-danger" style="border-radius:8px; font-weight:700;">
                                <i class="bi bi-box-arrow-right"></i> Terminar Sessão
                            </a>
                        </div>
                    </div>
                </div>

                <!-- ENCOMENDAS -->
                <div class="col-lg-8">
                    <h4 style="font-family:'Bebas Neue',sans-serif; font-size:2rem; letter-spacing:1px; color:var(--azul); margin-bottom:1.5rem;">
                        <i class="bi bi-bag-fill text-warning me-2"></i>Minhas Encomendas
                    </h4>

                    <?php if (empty($orders)): ?>
                    <div style="background:white; border-radius:var(--radius); padding:3rem; text-align:center; box-shadow:var(--sombra);">
                        <div style="font-size:4rem; margin-bottom:1rem; opacity:0.3;">🛍️</div>
                        <h5 style="color:#aaa;">Ainda não fez nenhuma encomenda</h5>
                        <a href="loja.php" class="btn-primary-custom mt-3" style="font-size:0.9rem;">Ver a Loja</a>
                    </div>
                    <?php else: ?>
                        <?php foreach ($orders as $order): ?>
                        <div class="order-card">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                                <div>
                                    <div class="order-id"><i class="bi bi-receipt"></i> Encomenda #<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></div>
                                    <div style="font-size:0.85rem; color:#aaa; margin-top:2px;">
                                        <i class="bi bi-calendar3"></i> <?= date('d/m/Y H:i', strtotime($order['order_date'])) ?>
                                        &nbsp;|&nbsp;
                                        <i class="bi bi-box-seam"></i> <?= $order['total_items'] ?> item(s)
                                    </div>
                                </div>
                                <div class="text-end">
                                    <span class="<?= $order['status'] === 'completed' ? 'badge-completed' : 'badge-pending' ?>">
                                        <?= $order['status'] === 'completed' ? '✅ Concluída' : '⏳ Pendente' ?>
                                    </span>
                                    <div style="font-family:'Bebas Neue',sans-serif; font-size:1.5rem; color:var(--laranja); margin-top:4px;">
                                        R$ <?= number_format($order['total'], 2, ',', '.') ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>