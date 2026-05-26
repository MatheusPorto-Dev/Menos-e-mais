<?php
$pageTitle = 'Produtos';
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdmin();

// Remover produto
if (isset($_GET['delete'])) {
    $del_id = intval($_GET['delete']);
    $conn->query("DELETE FROM products WHERE id = $del_id");
    header('Location: products.php');
    exit();
}

$success = '';
$error   = '';

// Adicionar produto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = floatval($_POST['price'] ?? 0);
    $stock       = intval($_POST['stock'] ?? 0);
    $image       = trim($_POST['image'] ?? '');

    if (empty($name) || $price <= 0) {
        $error = 'Nome e preço são obrigatórios.';
    } else {
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, stock, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdis", $name, $description, $price, $stock, $image);
        if ($stmt->execute()) {
            $success = 'Produto adicionado com sucesso!';
        } else {
            $error = 'Erro ao adicionar produto.';
        }
        $stmt->close();
    }
}

$products = $conn->query("SELECT * FROM products ORDER BY id ASC")->fetch_all(MYSQLI_ASSOC);
require_once '../includes/header.php';
?>

<div class="admin-layout">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="mb-4">
            <h2 style="font-family:'Bebas Neue',sans-serif; font-size:2.2rem; letter-spacing:2px; color:var(--azul); margin:0;">Produtos</h2>
            <p style="color:#aaa; margin:0; font-size:0.9rem;"><?= count($products) ?> produto(s) no total</p>
        </div>

        <?php if ($success): ?>
        <div class="alert alert-success mb-4" style="border-radius:10px;">
            <i class="bi bi-check-circle-fill me-2"></i><?= $success ?>
        </div>
        <?php endif; ?>
        <?php if ($error): ?>
        <div class="alert alert-danger mb-4" style="border-radius:10px;">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <!-- Formulário adicionar produto -->
        <div class="checkout-card mb-4">
            <h5 style="font-weight:900; color:var(--azul); border-bottom:2px solid var(--amarelo); padding-bottom:0.75rem; margin-bottom:1.5rem;">
                <i class="bi bi-plus-circle-fill me-2 text-warning"></i>Adicionar Produto
            </h5>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nome do Produto *</label>
                        <input type="text" class="form-control" name="name" required placeholder="Ex: T-Shirt Churrasquinho">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Preço (R$) *</label>
                        <input type="number" class="form-control" name="price" required min="0" step="0.01" placeholder="0.00">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Stock *</label>
                        <input type="number" class="form-control" name="stock" required min="0" placeholder="0">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Descrição</label>
                        <textarea class="form-control" name="description" rows="2" placeholder="Descrição do produto..."></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Caminho da Imagem</label>
                        <input type="text" class="form-control" name="image" placeholder="Ex: imagens/produtos/tshirt.jpg">
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn-primary-custom" style="font-size:0.95rem; padding:11px 28px;">
                            <i class="bi bi-plus-circle me-2"></i>Adicionar Produto
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Lista de produtos -->
        <div class="admin-table">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Imagem</th>
                            <th>Nome</th>
                            <th>Preço</th>
                            <th>Stock</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($products)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Nenhum produto encontrado</td></tr>
                        <?php else: ?>
                        <?php foreach ($products as $p): ?>
                        <tr>
                            <td><strong>#<?= $p['id'] ?></strong></td>
                            <td>
                                <div style="width:50px; height:50px; border-radius:8px; overflow:hidden; background:#f0f0f0;">
                                    <?php if (!empty($p['image']) && file_exists('../' . $p['image'])): ?>
                                        <img src="../<?= htmlspecialchars($p['image']) ?>" style="width:100%; height:100%; object-fit:cover;">
                                    <?php else: ?>
                                        <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; font-size:1.5rem;">👕</div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($p['name']) ?></strong>
                                <div style="font-size:0.8rem; color:#aaa;"><?= htmlspecialchars(substr($p['description'], 0, 50)) ?>...</div>
                            </td>
                            <td><strong style="color:var(--laranja);">R$ <?= number_format($p['price'], 2, ',', '.') ?></strong></td>
                            <td>
                                <span style="background:<?= $p['stock'] > 0 ? 'rgba(0,168,89,0.1)' : 'rgba(230,57,70,0.1)' ?>; color:<?= $p['stock'] > 0 ? 'var(--verde)' : 'var(--vermelho)' ?>; padding:3px 10px; border-radius:20px; font-weight:700; font-size:0.82rem;">
                                    <?= $p['stock'] ?> un.
                                </span>
                            </td>
                            <td>
                                <a href="edit_product.php?id=<?= $p['id'] ?>" class="btn-admin-edit me-1">
                                    <i class="bi bi-pencil-fill"></i> Editar
                                </a>
                                <a href="products.php?delete=<?= $p['id'] ?>" class="btn-admin-delete"
                                   onclick="return confirm('Remover este produto?')">
                                    <i class="bi bi-trash3-fill"></i> Remover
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