<?php
require_once __DIR__ . '/../config/db.php';
$pdo = getPDO();

header('Content-Type: application/json; charset=utf-8');

try {
    $stmt = $pdo->query('SELECT id, title, price, stock FROM products ORDER BY id DESC');
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['status' => 'success', 'data' => $products], JSON_PRETTY_PRINT);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Gagal mengambil data produk',
        'error' => $e->getMessage()
    ]);
}
