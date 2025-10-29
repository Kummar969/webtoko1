<?php
session_start();
require_once __DIR__ . '/../config/db.php';
$pdo = getPDO();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header('Location: ../auth/login.php');
  exit;
}

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
$stmt->execute([$id]);

header('Location: index.php');
exit;
?>
