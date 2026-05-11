<?php
session_start();
require '../db.php';

// Проверка прав администратора
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../auth.php");
    exit;
}
$currentPage = "admin";
$pageTitle = "Админ панель";
include '../includes/header.php';
?>

<div class="admin-container">
    <aside class="admin-sidebar">
        <div class="admin-logo">TechReview Admin</div>
        <nav class="admin-nav">
            <ul>
                <li class="active"><a href="index.php"><i class="fas fa-tachometer-alt"></i> Главная</a></li>
                <li><a href="users.php"><i class="fas fa-users"></i> Пользователи</a></li>
                <li><a href="news.php"><i class="fas fa-newspaper"></i> Новости</a></li>
                <li><a href="reviews.php"><i class="fas fa-star"></i> Обзоры</a></li>
                <li><a href="comments.php"><i class="fas fa-comments"></i> Комментарии</a></li>
                <li><a href="settings.php"><i class="fas fa-cog"></i> Настройки</a></li>
            </ul>
        </nav>
    </aside>

    <main class="admin-content">
        <header class="admin-header">
            <h1>Главная панель</h1>
            <div class="admin-user">
                <span><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="../logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i></a>
            </div>
        </header>

        <div class="dashboard-stats">
            <div class="stat-card">
                <div class="stat-icon users"><i class="fas fa-users"></i></div>
                <div class="stat-info">
                    <h3>Пользователи</h3>
                    <span>
                        <?php 
                        $stmt = $pdo->query("SELECT COUNT(*) FROM users");
                        echo $stmt->fetchColumn(); 
                        ?>
                    </span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon news"><i class="fas fa-newspaper"></i></div>
                <div class="stat-info">
                    <h3>Новости</h3>
                    <span>24</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon reviews"><i class="fas fa-star"></i></div>
                <div class="stat-info">
                    <h3>Обзоры</h3>
                    <span>15</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon comments"><i class="fas fa-comments"></i></div>
                <div class="stat-info">
                    <h3>Комментарии</h3>
                    <span>128</span>
                </div>
            </div>
        </div>

        <div class="recent-activity">
            <h2>Последние действия</h2>
            <table>
                <tr>
                    <th>Пользователь</th>
                    <th>Действие</th>
                    <th>Дата</th>
                </tr>
                <tr>
                    <td>Иван Иванов</td>
                    <td>Добавил новую статью</td>
                    <td>10.05.2023</td>
                </tr>
                <tr>
                    <td>Петр Петров</td>
                    <td>Оставил комментарий</td>
                    <td>09.05.2023</td>
                </tr>
            </table>
        </div>
    </main>
</div>

<?php include '../includes/footer.php'; ?>