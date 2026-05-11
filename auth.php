<?php
// Файл: auth.php
$pageTitle = "Авторизация";
$currentPage = "auth";
session_start();

require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        
        // Перенаправление в зависимости от роли
        if ($user['role'] === 'admin') {
            header("Location: admin/index.php");
        } else {
            header("Location: profile.php");
        }
        exit;
    } else {
        $error = "Неверный email или пароль";
    }
}

include 'includes/header.php';
?>

<div class="container">
    <div class="breadcrumbs">
        <a href="index.php">Главная</a> &raquo; <span>Авторизация</span>
    </div>
</div>

<section class="auth-section">
    <div class="container">
        <div class="auth-container">
            <div class="auth-header">
                <h1>Вход в аккаунт</h1>
                <p>Введите свои данные для входа</p>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
            </div>
            
            <form class="auth-form" method="POST">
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
                        <input type="password" id="password" name="password" placeholder="Ваш пароль" required>
                    </div>
                </div>
                
                <div class="remember-forgot">
                    <div class="remember-me">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Запомнить меня</label>
                    </div>
                    <div class="forgot-password">
                        <a href="forgot-password.php">Забыли пароль?</a>
                    </div>
                </div>
                
                <button type="submit" class="auth-btn">Войти</button>
                
                <div class="social-auth">
                    <p>Или войти через</p>
                    <div class="social-buttons">
                        <a href="#" class="social-btn vk"><i class="fab fa-vk"></i></a>
                        <a href="#" class="social-btn google"><i class="fab fa-google"></i></a>
                        <a href="#" class="social-btn facebook"><i class="fab fa-facebook-f"></i></a>
                    </div>
                </div>
                
                <div class="auth-footer">
                    <p>Еще нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>