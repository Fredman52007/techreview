<?php
session_start();
require '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../auth.php");
    exit;
}

// Получаем ID пользователя из URL
$userId = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Получаем данные пользователя
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

if (!$user) {
    header("Location: users.php");
    exit;
}

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $password = trim($_POST['password']);
    
    // Валидация
    $errors = [];
    
    if (empty($name)) $errors[] = "Введите имя";
    if (empty($email)) $errors[] = "Введите email";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Некорректный email";
    
    // Проверка email на уникальность
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $stmt->execute([$email, $userId]);
    if ($stmt->fetch()) $errors[] = "Email уже используется";
    
    if (empty($errors)) {
        // Обновление данных
        if (!empty($password)) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, role = ?, password = ? WHERE id = ?");
            $stmt->execute([$name, $email, $role, $hashedPassword, $userId]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?");
            $stmt->execute([$name, $email, $role, $userId]);
        }
        
        header("Location: users.php?success=1");
        exit;
    }
}

$pageTitle = "Редактирование пользователя";
include '../includes/header.php';
?>

<div class="admin-container">
    <aside class="admin-sidebar">
        <!-- Сайдбар -->
    </aside>

    <main class="admin-content">
        <header class="admin-header">
            <h1>Редактирование пользователя</h1>
            <a href="users.php" class="btn-back">← Назад</a>
        </header>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" class="admin-form">
            <div class="form-group">
                <label for="name">Имя</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>

            <div class="form-group">
                <label for="role">Роль</label>
                <select id="role" name="role" required>
                    <option value="user" <?php echo $user['role'] === 'user' ? 'selected' : ''; ?>>Пользователь</option>
                    <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Администратор</option>
                </select>
            </div>

            <div class="form-group">
                <label for="password">Новый пароль (оставьте пустым, чтобы не менять)</label>
                <input type="password" id="password" name="password">
            </div>

            <button type="submit" class="btn-save">Сохранить изменения</button>
        </form>
    </main>
</div>

<?php include '../includes/footer.php'; ?>