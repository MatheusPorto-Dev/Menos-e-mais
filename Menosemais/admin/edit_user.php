<?php
$pageTitle = 'Editar Utilizador';
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdmin();

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: users.php'); exit(); }

// Buscar utilizador
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) { header('Location: users.php'); exit(); }

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $role     = $_POST['role'] ?? 'user';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($email)) {
        $error = 'Nome de utilizador e email são obrigatórios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email inválido.';
    } else {
        // Verificar duplicados (excluindo o próprio utilizador)
        $stmtChk = $conn->prepare("SELECT id FROM users WHERE (username=? OR email=?) AND id != ?");
        $stmtChk->bind_param("ssi", $username, $email, $id);
        $stmtChk->execute();
        $stmtChk->store_result();

        if ($stmtChk->num_rows > 0) {
            $error = 'Utilizador ou email já em uso por outra conta.';
        } else {
            if (!empty($password)) {
                // Atualizar com nova senha
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmtUp = $conn->prepare("UPDATE users SET username=?, email=?, role=?, password=? WHERE id=?");
                $stmtUp->bind_param("ssssi", $username, $email, $role, $hash, $id);
            } else {
                // Sem alterar senha
                $stmtUp = $conn->prepare("UPDATE users SET username=?, email=?, role=? WHERE id=?");
                $stmtUp->bind_param("sssi", $username, $email, $role, $id);
            }

            if ($stmtUp->execute()) {
                $success = 'Utilizador atualizado com sucesso!';
                // Atualizar dados locais
                $user['username'] = $username;
                $user['email']    = $email;
                $user['role']     = $role;
            } else {
                $error = 'Erro ao atualizar. Tente novamente.';
            }
            $stmtUp->close();
        }
        $stmtChk->close();
    }
}

require_once '../includes/header.php';
?>

<div class="admin-layout">
    <?php include 'sidebar.php'; ?>

    <div class="admin-content">
        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="users.php" style="color:var(--azul); font-size:1.2rem; text-decoration:none;"><i class="bi bi-arrow-left-circle-fill"></i></a>
            <div>
                <h2 style="font-family:'Bebas Neue',sans-serif; font-size:2.2rem; letter-spacing:2px; color:var(--azul); margin:0;">Editar Utilizador</h2>
                <p style="color:#aaa; margin:0; font-size:0.9rem;">ID #<?= $user['id'] ?> — <?= htmlspecialchars($user['username']) ?></p>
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

                    <!-- Avatar / Info -->
                    <div class="text-center mb-4">
                        <div style="width:75px; height:75px; background:linear-gradient(135deg,var(--amarelo),var(--laranja)); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:2rem; font-weight:900; color:var(--azul); margin:0 auto 0.75rem;">
                            <?= strtoupper(substr($user['username'], 0, 1)) ?>
                        </div>
                        <span class="badge <?= $user['role'] === 'admin' ? 'bg-danger' : 'bg-primary' ?> px-3 py-2">
                            <?= ucfirst($user['role']) ?>
                        </span>
                        <p style="font-size:0.8rem; color:#aaa; margin-top:0.5rem;">
                            Membro desde <?= date('d/m/Y', strtotime($user['created_at'])) ?>
                        </p>
                    </div>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nome de Utilizador</label>
                            <input type="text" class="form-control" name="username"
                                   value="<?= htmlspecialchars($user['username']) ?>" required minlength="3">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" class="form-control" name="email"
                                   value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tipo de Conta</label>
                            <select class="form-select" name="role">
                                <option value="user"  <?= $user['role'] === 'user'  ? 'selected' : '' ?>>Utilizador</option>
                                <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Nova Senha <span style="color:#aaa; font-weight:400;">(deixe vazio para não alterar)</span></label>
                            <input type="password" class="form-control" name="password"
                                   placeholder="Nova senha (mínimo 6 caracteres)" minlength="6">
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn-primary-custom" style="font-size:0.95rem; padding:11px 28px;">
                                <i class="bi bi-check2-circle me-2"></i>Guardar Alterações
                            </button>
                            <a href="users.php" class="btn btn-outline-secondary" style="border-radius:50px; padding:11px 22px; font-weight:700;">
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