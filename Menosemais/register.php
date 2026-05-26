<?php
$pageTitle = 'Registar';
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'includes/db.php';
require_once 'includes/auth.php';

if (isLoggedIn()) {
    header('Location: profile.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (empty($username) || empty($email) || empty($password) || empty($confirm)) {
        $error = 'Preencha todos os campos.';
    } elseif (strlen($username) < 3) {
        $error = 'O nome de utilizador deve ter pelo menos 3 caracteres.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Insira um email válido.';
    } elseif (strlen($password) < 6) {
        $error = 'A senha deve ter pelo menos 6 caracteres.';
    } elseif ($password !== $confirm) {
        $error = 'As senhas não coincidem.';
    } else {
        // Verificar se username ou email já existem
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = 'Utilizador ou email já registado.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt2 = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt2->bind_param("sss", $username, $email, $hash);

            if ($stmt2->execute()) {
                header('Location: login.php?registered=1');
                exit();
            } else {
                $error = 'Erro ao criar conta. Tente novamente.';
            }
            $stmt2->close();
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Criar conta no site do Menos é Mais">
    <title>Registar | Menos é Mais</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar navbar-dark fixed-top" style="background: rgba(10,10,30,0.98); border-bottom: 3px solid #FFD700;">
    <div class="container">
        <a class="navbar-brand" href="index.php" style="font-family:'Bebas Neue',sans-serif; font-size:1.8rem; background: linear-gradient(90deg,#FFD700,#FF6B35); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; letter-spacing:2px;">
            Menos é Mais
        </a>
        <a href="index.php" class="text-white text-decoration-none" style="font-size:0.9rem; opacity:0.7;">
            <i class="bi bi-arrow-left"></i> Voltar ao site
        </a>
    </div>
</nav>

<main>
    <section class="form-section">
        <div class="container">
            <div class="form-card" style="max-width:520px;">
                <div style="text-align:center; margin-bottom:1.5rem;">
                    <div style="width:70px; height:70px; background:linear-gradient(135deg,#00A859,#1D3557); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1rem; font-size:2rem;">
                        🎶
                    </div>
                    <h2>Criar Conta</h2>
                    <p style="color:rgba(255,255,255,0.5); font-size:0.9rem;">Junte-se à família Menos é Mais</p>
                </div>

                <?php if ($error): ?>
                <div class="alert-custom-error mb-3">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error) ?>
                </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="username" class="form-label">Nome de Utilizador</label>
                        <div style="position:relative;">
                            <span style="position:absolute; left:14px; top:50%; transform:translateY(-50%); color:rgba(255,255,255,0.4);"><i class="bi bi-person-fill"></i></span>
                            <input type="text" class="form-control" id="username" name="username" placeholder="Escolha um nome de utilizador" style="padding-left:40px;" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required minlength="3">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <div style="position:relative;">
                            <span style="position:absolute; left:14px; top:50%; transform:translateY(-50%); color:rgba(255,255,255,0.4);"><i class="bi bi-envelope-fill"></i></span>
                            <input type="email" class="form-control" id="email" name="email" placeholder="seu@email.com" style="padding-left:40px;" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Senha</label>
                        <div style="position:relative;">
                            <span style="position:absolute; left:14px; top:50%; transform:translateY(-50%); color:rgba(255,255,255,0.4);"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Mínimo 6 caracteres" style="padding-left:40px;" required minlength="6">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="confirm_password" class="form-label">Confirmar Senha</label>
                        <div style="position:relative;">
                            <span style="position:absolute; left:14px; top:50%; transform:translateY(-50%); color:rgba(255,255,255,0.4);"><i class="bi bi-shield-lock-fill"></i></span>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Repita a senha" style="padding-left:40px;" required>
                        </div>
                    </div>
                    <button type="submit" class="btn-form-submit">
                        <i class="bi bi-person-plus-fill me-2"></i>Criar Conta
                    </button>
                </form>

                <div class="form-divider">— ou —</div>
                <p style="text-align:center; color:rgba(255,255,255,0.55); font-size:0.9rem;">
                    Já tem conta? <a href="login.php" class="form-link">Faça login</a>
                </p>
            </div>
        </div>
    </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>