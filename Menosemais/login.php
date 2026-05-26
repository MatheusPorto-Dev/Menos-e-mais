<?php
$pageTitle = 'Login';
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Se já está logado, redirecionar
if (isLoggedIn()) {
    header('Location: profile.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Preencha todos os campos.';
    } else {
        $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];

            $redirect = $_GET['redirect'] ?? 'profile.php';
            header('Location: ' . $redirect);
            exit();
        } else {
            $error = 'Utilizador ou senha incorretos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login na conta do Menos é Mais">
    <title>Login | Menos é Mais</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Navbar mínima -->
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
            <div class="form-card">
                <div style="text-align:center; margin-bottom:1.5rem;">
                    <div style="width:70px; height:70px; background:linear-gradient(135deg,#FFD700,#FF6B35); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1rem; font-size:2rem;">
                        🎵
                    </div>
                    <h2>Entrar</h2>
                    <p style="color:rgba(255,255,255,0.5); font-size:0.9rem;">Aceda à sua conta</p>
                </div>

                <?php if ($error): ?>
                <div class="alert-custom-error mb-3">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error) ?>
                </div>
                <?php endif; ?>

                <?php if (isset($_GET['registered'])): ?>
                <div class="alert-custom-success mb-3">
                    <i class="bi bi-check-circle-fill me-2"></i>Conta criada com sucesso! Faça login.
                </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="username" class="form-label">Utilizador ou Email</label>
                        <div style="position:relative;">
                            <span style="position:absolute; left:14px; top:50%; transform:translateY(-50%); color:rgba(255,255,255,0.4); font-size:1rem;"><i class="bi bi-person-fill"></i></span>
                            <input type="text" class="form-control" id="username" name="username" placeholder="Utilizador ou email" style="padding-left:40px;" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Senha</label>
                        <div style="position:relative;">
                            <span style="position:absolute; left:14px; top:50%; transform:translateY(-50%); color:rgba(255,255,255,0.4); font-size:1rem;"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" class="form-control" id="password" name="password" placeholder="A sua senha" style="padding-left:40px;" required>
                        </div>
                    </div>
                    <button type="submit" class="btn-form-submit">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Entrar
                    </button>
                </form>

                <div class="form-divider">— ou —</div>
                <p style="text-align:center; color:rgba(255,255,255,0.55); font-size:0.9rem;">
                    Não tem conta? <a href="register.php" class="form-link">Registar agora</a>
                </p>
                <p style="text-align:center; font-size:0.78rem; color:rgba(255,255,255,0.3); margin-top:1.5rem;">
                    Admin demo: <code style="color:rgba(255,215,0,0.6);">admin / admin123</code><br>
                    Utilizador demo: <code style="color:rgba(255,215,0,0.6);">fanpagode / user123</code>
                </p>
            </div>
        </div>
    </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>