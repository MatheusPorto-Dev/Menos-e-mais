<?php
$pageTitle = 'Editar Produto';
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdmin();

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: products.php'); exit(); }

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$product) { header('Location: products.php'); exit(); }

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = floatval($_POST['price'] ?? 0);
    $stock       = intval($_POST['stock'] ?? 0);
    $image       = trim($_POST['image'] ?? '');

    if (empty($name) || $price <= 0) {
        $error = 'Nome e preço são obrigatórios.';
    } else {
        $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, stock=?, image=? WHERE id=?");
        $stmt->bind_param("ssdisi", $name, $description, $price, $stock, $image, $id);
        if ($stmt->execute()) {
            $success = 'Produto atualizado com sucesso!';
            $product['name']        = $name;
            $product['description'] = $description;
            $product['price']       = $price;
            $product['stock']       = $stock;
            $product['image']       = $image;
        } else {
            $error = 'Erro ao atualizar produto.';
        }
        $stmt->close();
    }
}

require_once '../includes/header.php';
?>

<div class="admin-layout">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="products.php" style="color:var(--azul); font-size:1.2rem; text-decoration:none;"><i class="bi bi-arrow-left-circle-fill"></i></a>
            <div>
                <h2 style="font-family:'Bebas Neue',sans-serif; font-size:2.2rem; letter-spacing:2px; color:var(--azul); margin:0;">Editar Produto</h2>
                <p style="color:#aaa; margin:0; font-size:0.9rem;">ID #<?= $product['id'] ?> — <?= htmlspecialchars($product['name']) ?></p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="checkout-card">

                    <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show mb-4" style="border-radius:10px;">
                        <i class="bi bi-check-circle-fill me-2"></i><?= $success ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                    <div class="alert alert-danger mb-4" style="border-radius:10px;">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error) ?>
                    </div>
                    <?php endif; ?>

                    <!-- Preview imagem -->
                    <?php if (!empty($product['image'])): ?>
                    <div class="text-center mb-4">
                        <div style="width:120px; height:120px; border-radius:16px; overflow:hidden; margin:0 auto; background:#f0f0f0;">
                            <img src="../<?= htmlspecialchars($product['image']) ?>" style="width:100%; height:100%; object-fit:cover;">
                        </div>
                    </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nome do Produto *</label>
                            <input type="text" class="form-control" name="name" required
                                   value="<?= htmlspecialchars($product['name']) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Descrição</label>
                            <textarea class="form-control" name="description" rows="3"><?= htmlspecialchars($product['description']) ?></textarea>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Preço (R$) *</label>
                                <input type="number" class="form-control" name="price" required
                                       min="0" step="0.01" value="<?= $product['price'] ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Stock *</label>
                                <input type="number" class="form-control" name="stock" required
                                       min="0" value="<?= $product['stock'] ?>">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Caminho da Imagem</label>
                            <input type="text" class="form-control" name="image"
                                   value="<?= htmlspecialchars($product['image']) ?>"
                                   placeholder="Ex: imagens/produtos/tshirt.jpg">
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn-primary-custom" style="font-size:0.95rem; padding:11px 28px;">
                                <i class="bi bi-check2-circle me-2"></i>Guardar Alterações
                            </button>
                            <a href="products.php" class="btn btn-outline-secondary" style="border-radius:50px; padding:11px 22px; font-weight:700;">
                                Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>