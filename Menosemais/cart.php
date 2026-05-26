<?php
$pageTitle = 'Carrinho';
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Atualizar quantidades
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $product_id = intval($_POST['product_id'] ?? 0);

    if ($_POST['action'] === 'remove' && isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
   } elseif ($_POST['action'] === 'update' && isset($_SESSION['cart'][$product_id])) {
    $qty = intval($_POST['quantity'] ?? 1);
    if ($qty <= 0) {
        unset($_SESSION['cart'][$product_id]);
    } else {
        $_SESSION['cart'][$product_id]['quantity'] = $qty;
    }
    } elseif ($_POST['action'] === 'clear') {
        $_SESSION['cart'] = [];
    }
    header('Location: cart.php');
    exit();
}

$cart  = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

require_once 'includes/header.php';
?>

<main>
    <div class="page-header-inner" style="background: var(--gradiente-hero);">
        <div class="container position-relative" style="z-index:2;">
            <h1><i class="bi bi-cart-fill me-3"></i>Carrinho</h1>
            <p style="color:rgba(255,255,255,0.7);">Os seus produtos selecionados</p>
        </div>
    </div>

    <section class="section-pad" style="background: var(--cinza-claro);">
        <div class="container">
            <?php if (empty($cart)): ?>
            <div class="text-center py-5">
                <div style="font-size:6rem; opacity:0.15; margin-bottom:1.5rem;">🛒</div>
                <h3 style="color:#aaa; font-family:'Bebas Neue',sans-serif; font-size:2rem; letter-spacing:1px;">O carrinho está vazio</h3>
                <p style="color:#bbb;">Explore a nossa loja e adicione produtos!</p>
                <a href="loja.php" class="btn-primary-custom mt-3">
                    <i class="bi bi-shop me-2"></i>Ir para a Loja
                </a>
            </div>
            <?php else: ?>
            <div class="row g-4">
                <!-- TABELA DE PRODUTOS -->
                <div class="col-lg-8">
                    <div style="background:white; border-radius:var(--radius); box-shadow:var(--sombra); overflow:hidden;">
                        <div style="padding:1.5rem; border-bottom:1px solid #f0f0f0;">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 fw-bold">Produtos (<?= count($cart) ?>)</h5>
                                <form method="POST">
                                    <input type="hidden" name="action" value="clear">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius:8px; font-weight:700;" data-confirm="Limpar todo o carrinho?">
                                        <i class="bi bi-trash3"></i> Limpar tudo
                                    </button>
                                </form>
                            </div>
                        </div>

                        <?php foreach ($cart as $id => $item): 
    $subtotal = $item['price'] * $item['quantity'];
?>
<div style="padding:1.2rem 1.5rem; border-bottom:1px solid #f5f5f5; display:flex; align-items:center; gap:1rem; flex-wrap:wrap;">
    
    <!-- Imagem -->
    <div style="width:80px; height:80px; border-radius:12px; overflow:hidden; flex-shrink:0; background:#f0f0f0;">
        <?php if (!empty($item['image']) && file_exists($item['image'])): ?>
            <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" style="width:100%; height:100%; object-fit:cover;">
        <?php else: ?>
            <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; font-size:2rem;">👕</div>
        <?php endif; ?>
    </div>

    <!-- Info -->
    <div style="flex:1; min-width:150px;">
        <div style="font-weight:800; font-size:0.95rem;"><?= htmlspecialchars($item['name']) ?></div>
        <div style="color:var(--laranja); font-family:'Bebas Neue',sans-serif; font-size:1.3rem;">R$ <?= number_format($item['price'], 2, ',', '.') ?></div>
    </div>

    <!-- Quantidade com botões +/- -->
    <form method="POST" style="display:flex; align-items:center; gap:8px;">
        <input type="hidden" name="product_id" value="<?= $id ?>">
        <input type="hidden" name="action" value="update">
        <button type="button" onclick="alterarQtd(this, -1)"
            style="width:32px; height:32px; border-radius:50%; border:2px solid var(--laranja); background:white; color:var(--laranja); font-size:1.1rem; font-weight:900; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s;"
            onmouseover="this.style.background='var(--laranja)';this.style.color='white'"
            onmouseout="this.style.background='white';this.style.color='var(--laranja)'">−</button>

        <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1"
            style="width:50px; text-align:center; border:2px solid #eee; border-radius:8px; padding:4px; font-weight:800; font-size:1rem;">

        <button type="button" onclick="alterarQtd(this, 1)"
            style="width:32px; height:32px; border-radius:50%; border:2px solid var(--laranja); background:white; color:var(--laranja); font-size:1.1rem; font-weight:900; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s;"
            onmouseover="this.style.background='var(--laranja)';this.style.color='white'"
            onmouseout="this.style.background='white';this.style.color='var(--laranja)'">+</button>

        <button type="submit"
            style="width:32px; height:32px; border-radius:50%; border:none; background:var(--azul); color:white; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s;"
            title="Atualizar">
            <i class="bi bi-arrow-repeat"></i>
        </button>
    </form>

    <!-- Subtotal -->
    <div style="text-align:right; min-width:90px;">
        <div style="font-size:0.75rem; color:#aaa;">Subtotal</div>
        <div style="font-family:'Bebas Neue',sans-serif; font-size:1.4rem; color:var(--azul);">R$ <?= number_format($subtotal, 2, ',', '.') ?></div>
    </div>

    <!-- Remover -->
    <form method="POST">
        <input type="hidden" name="product_id" value="<?= $id ?>">
        <input type="hidden" name="action" value="remove">
        <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius:8px; width:36px; height:36px; display:flex; align-items:center; justify-content:center;">
            <i class="bi bi-trash3-fill"></i>
        </button>
    </form>
</div>
<?php endforeach; ?>

                        <div style="padding:1rem 1.5rem;">
                            <a href="loja.php" style="color:var(--azul); font-weight:700; text-decoration:none; font-size:0.9rem;">
                                <i class="bi bi-arrow-left"></i> Continuar a comprar
                            </a>
                        </div>
                    </div>
                </div>

                <!-- RESUMO DO PEDIDO -->
                <div class="col-lg-4">
                    <div class="order-summary-box">
                        <h4><i class="bi bi-receipt me-2"></i>Resumo do Pedido</h4>
                        <div style="border-top:1px solid rgba(255,215,0,0.2); padding-top:1rem; margin-top:1rem;">
                            <?php foreach ($cart as $item): ?>
                            <div class="d-flex justify-content-between mb-2" style="font-size:0.85rem; color:rgba(255,255,255,0.7);">
                                <span><?= htmlspecialchars(substr($item['name'],0,25)) ?>... (x<?= $item['quantity'] ?>)</span>
                                <span>R$ <?= number_format($item['price'] * $item['quantity'], 2, ',', '.') ?></span>
                            </div>
                            <?php endforeach; ?>
                            <hr style="border-color:rgba(255,215,0,0.2);">
                            <div class="d-flex justify-content-between align-items-center">
                                <span style="font-weight:700;">Total</span>
                                <div class="order-total">R$ <?= number_format($total, 2, ',', '.') ?></div>
                            </div>
                        </div>
                        <a href="checkout.php" class="btn-primary-custom mt-3 d-block text-center" style="font-size:1rem; padding:14px;">
                            <i class="bi bi-bag-check-fill me-2"></i>Finalizar Compra
                        </a>
                        <?php if (!isLoggedIn()): ?>
                        <p style="font-size:0.78rem; color:rgba(255,215,0,0.6); text-align:center; margin-top:0.75rem;">
                            <i class="bi bi-info-circle"></i> Precisará de fazer login para finalizar a compra.
                        </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<script>
function alterarQtd(btn, delta) {
    const input = btn.parentElement.querySelector('input[name="quantity"]');
    const novoValor = parseInt(input.value) + delta;
    if (novoValor >= 1) {
        input.value = novoValor;
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>