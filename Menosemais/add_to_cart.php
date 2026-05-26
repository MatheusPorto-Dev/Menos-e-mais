<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'includes/db.php';
require_once 'includes/auth.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = (int) $_POST['product_id'];
    $quantity   = max(1, (int) $_POST['quantity']);
    $redirect   = isset($_POST['redirect']) ? $_POST['redirect'] : 'loja.php';

    // Buscar produto na BD
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ? AND stock > 0");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    if ($product) {
        // Inicializar carrinho se não existir
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Se produto já está no carrinho, aumenta quantidade
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += $quantity;
        } else {
            // Adiciona produto ao carrinho
            $_SESSION['cart'][$product_id] = [
                'id'       => $product['id'],
                'name'     => $product['name'],
                'price'    => $product['price'],
                'image'    => $product['image'],
                'quantity' => $quantity,
            ];
        }

        $_SESSION['cart_msg'] = '"' . $product['name'] . '" adicionado ao carrinho!';
    } else {
        $_SESSION['cart_msg'] = 'Produto não encontrado ou fora de stock.';
    }

    header("Location: " . $redirect);
    exit;
}

// Se aceder diretamente sem POST, redireciona para a loja
header("Location: loja.php");
exit;