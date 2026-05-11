<?php
session_start();
require '../db.php';

// Проверка прав администратора
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../auth.php");
    exit;
}

// Получение списка пользователей
$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();
$currentPage = "users";
$pageTitle = "Управление пользователями";
include '../includes/header.php';
?>



    <main class="admin-content">
        <header class="admin-header">
            <h1>Управление пользователями</h1>
            <div class="admin-actions">
                <a href="user_add.php" class="btn"><i class="fas fa-plus"></i> Добавить пользователя</a>
            </div>
        </header>

        <div class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Имя</th>
                        <th>Email</th>
                        <th>Роль</th>
                        <th>Дата регистрации</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo htmlspecialchars($user['name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td>
                            <span class="role-badge <?php echo $user['role']; ?>">
                                <?php echo $user['role'] === 'admin' ? 'Админ' : 'Пользователь'; ?>
                            </span>
                        </td>
                        <td><?php echo date('d.m.Y H:i', strtotime($user['created_at'])); ?></td>
                        <td class="actions">
                            <a href="user_edit.php?id=<?php echo $user['id']; ?>" class="btn-edit"><i class="fas fa-edit"></i></a>
                            <a href="user_delete.php?id=<?php echo $user['id']; ?>" class="btn-delete" onclick="return confirm('Вы уверены?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<?php include '../includes/footer.php'; ?>