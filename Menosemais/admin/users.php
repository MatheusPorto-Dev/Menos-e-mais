<?php
$pageTitle = 'Utilizadores';
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdmin();

// Remover utilizador
if (isset($_GET['delete'])) {
    $del_id = intval($_GET['delete']);
    if ($del_id !== $_SESSION['user_id']) {
        $conn->query("DELETE FROM users WHERE id = $del_id");
    }
    header('Location: users.php');
    exit();
}

$users = $conn->query("SELECT * FROM users ORDER BY id ASC")->fetch_all(MYSQLI_ASSOC);
require_once '../includes/header.php';
?>

<div class="admin-layout">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h2 style="font-family:'Bebas Neue',sans-serif; font-size:2.2rem; letter-spacing:2px; color:var(--azul); margin:0;">Utilizadores</h2>
                <p style="color:#aaa; margin:0; font-size:0.9rem;"><?= count($users) ?> utilizador(es) registado(s)</p>
            </div>
        </div>

        <div class="admin-table">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Utilizador</th>
                            <th>Email</th>
                            <th>Tipo</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">Nenhum utilizador encontrado</td></tr>
                        <?php else: ?>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><strong>#<?= $user['id'] ?></strong></td>
                            <td>
                                <div style="width:32px; height:32px; background:linear-gradient(135deg,var(--amarelo),var(--laranja)); border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-weight:900; color:var(--azul); font-size:0.85rem; margin-right:8px;">
                                    <?= strtoupper(substr($user['username'], 0, 1)) ?>
                                </div>
                                <?= htmlspecialchars($user['username']) ?>
                            </td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td>
                                <?php if ($user['role'] === 'admin'): ?>
                                    <span class="badge bg-danger px-3 py-2">Admin</span>
                                <?php else: ?>
                                    <span class="badge bg-primary px-3 py-2">Utilizador</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="edit_user.php?id=<?= $user['id'] ?>" class="btn-admin-edit me-1">
                                    <i class="bi bi-pencil-fill"></i> Editar
                                </a>
                                <?php if ($user['id'] !== $_SESSION['user_id']): ?>
                                <a href="users.php?delete=<?= $user['id'] ?>" class="btn-admin-delete"
                                   onclick="return confirm('Remover este utilizador?')">
                                    <i class="bi bi-trash3-fill"></i> Remover
                                </a>
                                <?php endif; ?>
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