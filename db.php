<?php
// Файл: db.php
$host = 'localhost';
$dbname = 'techreview_db'; // Ваше название БД
$username = 'root'; // Стандартный пользователь XAMPP
$password = ''; // Пустой пароль по умолчанию в XAMPP

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}
?>