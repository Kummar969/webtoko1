<?php
session_start();
require_once __DIR__ . '/../config/db.php';
$pdo = getPDO();

$id = $_POST['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}

// Ambil data produk
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Produk tidak ditemukan.");
}

// Masukkan langsung ke session cart untuk 1 item ini
$_SESSION['cart'] = [[
    'id' => $product['id'],
    'title' => $product['title'],
    'price' => $product['price'],
    'quantity' => 1,
]];

// Arahkan ke halaman checkout
header("Location: checkout.php");
exit;
?>
