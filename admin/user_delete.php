<?php
session_start();
require '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../auth.php");
    exit;
}

$userId = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Нельзя удалить самого себя
if ($userId == $_SESSION['user_id']) {
    header("Location: users.php?error=self_delete");
    exit;
}

// Удаление пользователя
$stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
$stmt->execute([$userId]);

header("Location: users.php?success=1");
exit;
?>