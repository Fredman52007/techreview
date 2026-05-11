<?php 
$pageTitle = "Регистрация";
$currentPage = "register";
session_start();
require 'db.php';

// Обработка формы регистрации
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Получаем данные из формы
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm-password']);
    $terms = isset($_POST['terms']) ? true : false;

    // Валидация данных
    if (empty($name)) {
        $errors[] = "Введите имя";
    } elseif (strlen($name) < 2) {
        $errors[] = "Имя должно содержать минимум 2 символа";
    }

    if (empty($email)) {
        $errors[] = "Введите email";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Некорректный формат email";
    } else {
        // Проверка на уникальность email
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "Этот email уже зарегистрирован";
        }
    }

    if (empty($password)) {
        $errors[] = "Введите пароль";
    } elseif (strlen($password) < 8) {
        $errors[] = "Пароль должен содержать минимум 8 символов";
    } elseif (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $errors[] = "Пароль должен содержать буквы и цифры";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Пароли не совпадают";
    }

    if (!$terms) {
        $errors[] = "Необходимо принять условия использования";
    }

    // Если ошибок нет - регистрируем пользователя
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $role = 'user'; // По умолчанию обычный пользователь
        
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $hashed_password, $role]);
            
            // Автоматическая авторизация после регистрации
            $userId = $pdo->lastInsertId();
            $_SESSION['user_id'] = $userId;
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_role'] = $role;
            
            $success = true;
            
            // Перенаправляем на страницу профиля
            header("Location: profile.php");
            exit;
        } catch (PDOException $e) {
            $errors[] = "Ошибка при регистрации: " . $e->getMessage();
        }
    }
}

include 'includes/header.php'; 
?>

<div class="container">
    <div class="breadcrumbs">
        <a href="index.php">Главная</a> &raquo; <span>Регистрация</span>
    </div>
</div>

<section class="register-section">
    <div class="container">
        <div class="register-container">
            <div class="register-header">
                <h1>Создать аккаунт</h1>
                <p>Заполните форму для регистрации</p>
                
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        Регистрация прошла успешно! Вы будете перенаправлены...
                    </div>
                <?php endif; ?>
            </div>
            
            <form class="register-form" method="POST">
                <div class="form-group">
                    <label for="name">Имя</label>
                    <div class="input-group">
                        <i class="fas fa-user"></i>
                        <input type="text" id="name" name="name" placeholder="Ваше имя" required
                               value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <div class="input-group">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" placeholder="Ваш email" required
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">Пароль</label>
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" placeholder="Придумайте пароль" required>
                    </div>
                    <p class="password-hint">Пароль должен содержать не менее 8 символов, включая цифры и буквы</p>
                </div>
                
                <div class="form-group">
                    <label for="confirm-password">Подтвердите пароль</label>
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="confirm-password" name="confirm-password" placeholder="Повторите пароль" required>
                    </div>
                </div>
                
                <div class="terms-agreement">
                    <input type="checkbox" id="terms" name="terms" <?php echo isset($_POST['terms']) ? 'checked' : ''; ?> required>
                    <label for="terms">Я согласен с <a href="terms.html">условиями использования</a> и <a href="privacy.html">политикой конфиденциальности</a></label>
                </div>
                
                <button type="submit" class="register-btn">Зарегистрироваться</button>
                
                <div class="login-link">
                    <p>Уже есть аккаунт? <a href="auth.php">Войти</a></p>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>