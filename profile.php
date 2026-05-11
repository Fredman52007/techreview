<?php
// Файл: profile.php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

$pageTitle = "Личный кабинет";
$currentPage = "profile";
include 'includes/header.php';
?>

<div class="container">
    <div class="breadcrumbs">
        <a href="index.php">Главная</a> &raquo; <span>Личный кабинет</span>
    </div>
</div>

<section class="profile-section">
    <div class="container">
        <div class="profile-container">
            <h1>Добро пожаловать, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
            <p>Email: <?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
            <a href="logout.php" class="btn">Выйти</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>