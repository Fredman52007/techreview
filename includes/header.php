<?php
// Стартуем сессию, если она еще не начата
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Определяем базовый URL для корректных ссылок в админ-панели
$isAdminPage = strpos($_SERVER['REQUEST_URI'], '/admin/') !== false;
$baseUrl = $isAdminPage ? '../' : '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechReview - <?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>style/style.css">
    <?php if ($isAdminPage): ?>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>../style/style.css">
    <?php endif; ?>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="logo">
                <a href="<?php echo $baseUrl; ?>index.php">
                    <h1>TechReview</h1>
                    <p>Обзоры новинок и новости IT</p>
                </a>
            </div>
            
            <?php if (!$isAdminPage): ?>
            <nav class="main-nav">
                <ul>
                    <li><a href="<?php echo $baseUrl; ?>index.php" <?php if($currentPage == 'index') echo 'class="active"'; ?>>Главная</a></li>
                    <li><a href="<?php echo $baseUrl; ?>reviews.php" <?php if($currentPage == 'reviews') echo 'class="active"'; ?>>Обзоры</a></li>
                    <li><a href="<?php echo $baseUrl; ?>news.php" <?php if($currentPage == 'news') echo 'class="active"'; ?>>Новости</a></li>
                    <li><a href="<?php echo $baseUrl; ?>contacts.php" <?php if($currentPage == 'contacts') echo 'class="active"'; ?>>Контакты</a></li>
                </ul>
            </nav>
            <?php endif; ?>
            
            <div class="header-actions">
                <?php if (!$isAdminPage): ?>
                <div class="search">
                    <form action="<?php echo $baseUrl; ?>search.php" method="GET">
                        <input type="text" name="query" placeholder="Поиск...">
                        <button type="submit"><i class="fas fa-search"></i></button>
                    </form>
                </div>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="user-menu">
                        <span class="user-greeting">Привет, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                        <div class="dropdown">
                            <button class="dropdown-toggle">
                                <i class="fas fa-user-circle"></i>
                                <i class="fas fa-caret-down"></i>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a href="<?php echo $baseUrl; ?>profile.php"><i class="fas fa-user"></i> Профиль</a></li>
                                <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                                <li><a href="<?php echo $baseUrl; ?>admin/"><i class="fas fa-cog"></i> Админ-панель</a></li>
                                <?php endif; ?>
                                <li><a href="<?php echo $baseUrl; ?>logout.php"><i class="fas fa-sign-out-alt"></i> Выйти</a></li>
                            </ul>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?php echo $baseUrl; ?>auth.php" class="auth-btn">
                        <i class="fas fa-user"></i>
                        <span>Войти</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>