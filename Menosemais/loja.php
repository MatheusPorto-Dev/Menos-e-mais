<?php
$pageTitle = 'Loja';
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Mensagem após adicionar ao carrinho
$msg = '';
if (isset($_SESSION['cart_msg'])) {
    $msg = $_SESSION['cart_msg'];
    unset($_SESSION['cart_msg']);
}

// Buscar produtos
$result = $conn->query("SELECT * FROM products WHERE stock > 0 ORDER BY id ASC");
$products = $result->fetch_all(MYSQLI_ASSOC);

require_once 'includes/header.php';
?>

<main>
    <!-- BANNER -->
    <div class="shop-header">
        <div class="container position-relative" style="z-index:2;">
            <h1>Loja Oficial</h1>
            <p style="color:rgba(255,255,255,0.75);">Produtos exclusivos do grupo Menos é Mais</p>
        </div>
    </div>

    <section class="section-pad">
        <div class="container">

            <?php if ($msg): ?>
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius:12px;">
                <i class="bi bi-cart-check-fill me-2"></i><?= htmlspecialchars($msg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                <div>
                    <h2 class="section-title mb-0">Nossos <span>Produtos</span></h2>
                    <p style="color:#888; font-size:0.9rem; margin-top:4px;"><?= count($products) ?> produto(s) disponíveis</p>
                </div>
                <a href="cart.php" class="btn-primary-custom" style="font-size:0.9rem; padding:10px 24px;">
                    <i class="bi bi-cart-fill me-2"></i>Ver Carrinho
                </a>
            </div>

            <?php if (empty($products)): ?>
            <div class="text-center py-5">
                <div style="font-size:5rem; opacity:0.2; margin-bottom:1rem;">🛍️</div>
                <h4 style="color:#aaa;">Nenhum produto disponível no momento</h4>
            </div>
            <?php else: ?>
            <div class="row g-4">
                <?php foreach ($products as $product): 
                    $icons = ['👕','🧢','☕','💿','📿','🖼️','🎒','👟'];
                    $icon = $icons[($product['id'] - 1) % count($icons)];
                ?>
                <div class="col-xl-3 col-lg-4 col-md-6 reveal">
                    <div class="product-card">
                        <div class="img-wrap">
                            <?php if (file_exists($product['image'])): ?>
                            <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                            <?php else: ?>
                            <?= $icon ?>
                            <?php endif; ?>
                            <span class="badge-stock"><i class="bi bi-check-circle"></i> Em stock (<?= $product['stock'] ?>)</span>
                        </div>
                        <div class="card-body">
                            <h3 class="card-title"><?= htmlspecialchars($product['name']) ?></h3>
                            <p class="card-text"><?= htmlspecialchars(substr($product['description'], 0, 80)) ?>...</p>
                            <div class="d-flex justify-content-between align-items-center mt-auto mb-3">
                                <div class="price">R$ <?= number_format($product['price'], 2, ',', '.') ?></div>
                            </div>
                            <form action="add_to_cart.php" method="POST">
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                <input type="hidden" name="redirect" value="loja.php">
                               <div class="d-flex align-items-center gap-2 mb-2">
    <button type="button" onclick="alterarQtd(this, -1)" 
        style="width:32px; height:32px; border-radius:50%; border:2px solid var(--laranja); background:white; color:var(--laranja); font-size:1.1rem; font-weight:900; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s;"
        onmouseover="this.style.background='var(--laranja)';this.style.color='white'"
        onmouseout="this.style.background='white';this.style.color='var(--laranja)'">−</button>

    <input type="number" name="quantity" value="1" min="1" max="<?= $product['stock'] ?>"
        style="width:50px; text-align:center; border:2px solid #eee; border-radius:8px; padding:4px; font-weight:800; font-size:1rem;">

    <button type="button" onclick="alterarQtd(this, 1)"
        style="width:32px; height:32px; border-radius:50%; border:2px solid var(--laranja); background:white; color:var(--laranja); font-size:1.1rem; font-weight:900; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s;"
        onmouseover="this.style.background='var(--laranja)';this.style.color='white'"
        onmouseout="this.style.background='white';this.style.color='var(--laranja)'">+</button>
</div>
                                <button type="submit" class="btn-add-cart" <?= $product['stock'] <= 0 ? 'disabled' : '' ?>>
                                    <i class="bi bi-cart-plus-fill me-2"></i>Adicionar ao Carrinho
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<script>
function alterarQtd(btn, delta) {
    const input = btn.parentElement.querySelector('input[name="quantity"]');
    const novoValor = parseInt(input.value) + delta;
    const max = parseInt(input.max);
    if (novoValor >= 1 && novoValor <= max) {
        input.value = novoValor;
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>