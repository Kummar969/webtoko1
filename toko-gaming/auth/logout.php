<?php
session_start();
require_once __DIR__ . '/../config/db.php';
$pdo = getPDO();

if (isset($_SESSION['user_id'])) {
    // ✅ tandai user sebagai tidak aktif
    $stmt = $pdo->prepare("UPDATE users SET is_active = 0 WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
}

// Hapus semua session
session_unset();
session_destroy();

header('Location: login.php');
exit;
