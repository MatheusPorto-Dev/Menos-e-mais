<?php
$pageTitle = 'Checkout';
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireLogin();

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    header('Location: loja.php');
    exit();
}

$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

$success = false;
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['finalizar'])) {
    // Criar encomenda
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total, status) VALUES (?, ?, 'pending')");
    $stmt->bind_param("id", $_SESSION['user_id'], $total);

    if ($stmt->execute()) {
        $order_id = $stmt->insert_id;
        $stmt->close();

        // Inserir itens da encomenda
        $stmtItem = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        foreach ($cart as $product_id => $item) {
            $stmtItem->bind_param("iiid", $order_id, $product_id, $item['quantity'], $item['price']);
            $stmtItem->execute();

            // Atualizar stock
            $conn->query("UPDATE products SET stock = stock - {$item['quantity']} WHERE id = $product_id AND stock >= {$item['quantity']}");
        }
        $stmtItem->close();

        // Limpar carrinho
        unset($_SESSION['cart']);
        $success = true;
    } else {
        $error = 'Erro ao processar a encomenda. Tente novamente.';
    }
}

require_once 'includes/header.php';
?>

<main>
    <div class="page-header-inner">
        <div class="container position-relative" style="z-index:2;">
            <h1><i class="bi bi-bag-check-fill me-3"></i>Checkout</h1>
            <p style="color:rgba(255,255,255,0.7);">Reveja e finalize a sua encomenda</p>
        </div>
    </div>

    <section class="checkout-section">
        <div class="container">

            <?php if ($success): ?>
            <!-- SUCESSO -->
            <div class="text-center py-5">
                <div style="width:100px; height:100px; background:linear-gradient(135deg,var(--verde),#00c97a); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1.5rem; font-size:3rem; box-shadow:0 8px 30px rgba(0,168,89,0.4);">
                    ✅
                </div>
                <h2 style="font-family:'Bebas Neue',sans-serif; font-size:3rem; letter-spacing:2px; color:var(--verde);">Encomenda Realizada!</h2>
                <p style="color:#666; font-size:1.1rem; max-width:500px; margin:0 auto 2rem;">
                    Obrigado pela sua compra! A sua encomenda foi registada com sucesso e será processada em breve.
                </p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="profile.php" class="btn-primary-custom">
                        <i class="bi bi-person-circle me-2"></i>Ver Minhas Encomendas
                    </a>
                    <a href="loja.php" class="btn-outline-custom" style="color:var(--azul); border-color:var(--azul);">
                        <i class="bi bi-shop me-2"></i>Continuar a Comprar
                    </a>
                </div>
            </div>

            <?php else: ?>

            <?php if ($error): ?>
            <div class="alert alert-danger mb-4" style="border-radius:12px;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <div class="row g-4">
                <!-- COLUNA ESQUERDA -->
                <div class="col-lg-7">
                    <!-- Dados do utilizador -->
                    <div class="checkout-card">
                        <h5><i class="bi bi-person-fill me-2 text-warning"></i>Dados do Comprador</h5>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-muted" style="font-size:0.8rem;">UTILIZADOR</label>
                                <div class="form-control bg-light"><?= htmlspecialchars($_SESSION['username']) ?></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-muted" style="font-size:0.8rem;">EMAIL</label>
                                <?php
                                $stmt = $conn->prepare("SELECT email FROM users WHERE id = ?");
                                $stmt->bind_param("i", $_SESSION['user_id']);
                                $stmt->execute();
                                $u = $stmt->get_result()->fetch_assoc();
                                $stmt->close();
                                ?>
                                <div class="form-control bg-light"><?= htmlspecialchars($u['email']) ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- Produtos -->
                    <div class="checkout-card">
                        <h5><i class="bi bi-bag-fill me-2 text-warning"></i>Itens da Encomenda</h5>
                        <?php foreach ($cart as $id => $item): ?>
<div style="display:flex; align-items:center; gap:1rem; padding:0.8rem 0; border-bottom:1px solid #f5f5f5;">
    <div style="width:55px; height:55px; border-radius:10px; overflow:hidden; flex-shrink:0; background:#f0f0f0;">
        <?php if (!empty($item['image']) && file_exists($item['image'])): ?>
            <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" style="width:100%; height:100%; object-fit:cover;">
        <?php else: ?>
            <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; font-size:1.8rem;">👕</div>
        <?php endif; ?>
    </div>
                            <div style="flex:1;">
                                <div style="font-weight:800; font-size:0.9rem;"><?= htmlspecialchars($item['name']) ?></div>
                                <div style="font-size:0.8rem; color:#aaa;">Qtd: <?= $item['quantity'] ?> × R$ <?= number_format($item['price'], 2, ',', '.') ?></div>
                            </div>
                            <div style="font-family:'Bebas Neue',sans-serif; font-size:1.3rem; color:var(--laranja);">
                                R$ <?= number_format($item['price'] * $item['quantity'], 2, ',', '.') ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Forma de pagamento (visual apenas) -->
                    <div class="checkout-card">
    <h5><i class="bi bi-credit-card-fill me-2 text-warning"></i>Forma de Pagamento</h5>
    <div class="row g-2">
        <?php
        $pagamentos = [
            ['icon' => 'bi-credit-card-2-front-fill', 'label' => 'Cartão de Crédito'],
            ['icon' => 'bi-qr-code-scan', 'label' => 'PIX'],
            ['icon' => 'bi-bank2', 'label' => 'Boleto'],
        ];
        foreach ($pagamentos as $i => $p): ?>
        <div class="col-4">
            <div class="pagamento-option <?= $i === 0 ? 'active' : '' ?>" 
                 onclick="selecionarPagamento(this)"
                 style="border:2px solid <?= $i === 0 ? 'var(--amarelo)' : '#e0e0e0' ?>; border-radius:10px; padding:0.75rem; text-align:center; cursor:pointer; transition:all 0.2s; background:<?= $i === 0 ? 'rgba(255,215,0,0.05)' : 'white' ?>;">
                <i class="bi <?= $p['icon'] ?>" style="font-size:1.5rem; color:<?= $i === 0 ? 'var(--amarelo)' : '#aaa' ?>;"></i>
                <div style="font-size:0.75rem; font-weight:700; margin-top:4px; color:<?= $i === 0 ? 'var(--azul)' : '#999' ?>;"><?= $p['label'] ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
                </div>

                <!-- COLUNA DIREITA - RESUMO -->
                <div class="col-lg-5">
                    <div class="checkout-total-box mb-4">
                        <div style="font-family:'Bebas Neue',sans-serif; font-size:1.5rem; letter-spacing:2px; opacity:0.7; margin-bottom:0.5rem;">RESUMO</div>
                        <?php foreach ($cart as $item): ?>
                        <div class="d-flex justify-content-between mb-1" style="font-size:0.82rem; opacity:0.75;">
                            <span><?= htmlspecialchars(substr($item['name'],0,22)) ?>... ×<?= $item['quantity'] ?></span>
                            <span>R$ <?= number_format($item['price'] * $item['quantity'], 2, ',', '.') ?></span>
                        </div>
                        <?php endforeach; ?>
                        <hr style="border-color:rgba(255,255,255,0.2); margin:1rem 0;">
                        <div class="d-flex justify-content-between align-items-center">
                            <span style="font-weight:700; font-size:1rem;">Frete</span>
                            <span style="color:#4ade80; font-weight:700;">GRÁTIS</span>
                        </div>
                        <hr style="border-color:rgba(255,255,255,0.2); margin:1rem 0;">
                        <div class="total-label">TOTAL</div>
                        <div class="total-value">R$ <?= number_format($total, 2, ',', '.') ?></div>
                    </div>

                    <form method="POST">
                        <input type="hidden" name="finalizar" value="1">
                        <button type="submit" class="btn-checkout-final">
                            <i class="bi bi-bag-check-fill me-2"></i>Confirmar Encomenda
                        </button>
                    </form>

                    <a href="cart.php" style="display:block; text-align:center; margin-top:1rem; color:#888; font-size:0.88rem; text-decoration:none; font-weight:600;">
                        <i class="bi bi-arrow-left me-1"></i>Voltar ao Carrinho
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<script>
function selecionarPagamento(el) {
    // Remove active de todos
    document.querySelectorAll('.pagamento-option').forEach(function(opt) {
        opt.style.border = '2px solid #e0e0e0';
        opt.style.background = 'white';
        opt.querySelector('i').style.color = '#aaa';
        opt.querySelector('div').style.color = '#999';
    });

    // Aplica active ao clicado
    el.style.border = '2px solid var(--amarelo)';
    el.style.background = 'rgba(255,215,0,0.05)';
    el.querySelector('i').style.color = 'var(--amarelo)';
    el.querySelector('div').style.color = 'var(--azul)';
}
</script>

<?php require_once 'includes/footer.php'; ?>